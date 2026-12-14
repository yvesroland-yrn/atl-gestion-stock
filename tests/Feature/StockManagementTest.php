<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockManagementTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role): User
    {
        return User::create(['name' => ucfirst($role), 'email' => "$role@test.local", 'password' => 'password', 'role' => $role]);
    }

    private function product(int $quantity = 0, int $threshold = 5): Product
    {
        $p = Product::create(['reference' => 'REF-'.uniqid(), 'title' => 'Climatiseur split 1 CV', 'sale_price' => 4000, 'purchase_price' => 2500, 'alert_threshold' => $threshold]);
        $p->forceFill(['quantity' => $quantity])->save();

        return $p;
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_user_can_log_in(): void
    {
        $this->user('admin');
        $this->post('/login', ['email' => 'admin@test.local', 'password' => 'password'])->assertRedirect('/');
        $this->assertAuthenticated();
    }

    public function test_stock_entry_increases_quantity_and_is_logged(): void
    {
        $manager = $this->user('gestionnaire');
        $product = $this->product(3);

        $this->actingAs($manager)->post('/mouvements/entree', ['product_id' => $product->id, 'quantity' => 10, 'reason' => 'BL 123'])
            ->assertRedirect(route('movements.index'));

        $this->assertSame(13, $product->fresh()->quantity);
        $this->assertDatabaseHas('stock_movements', ['product_id' => $product->id, 'type' => 'entree', 'quantity' => 10, 'stock_after' => 13, 'user_id' => $manager->id]);
    }

    public function test_sale_decrements_stock_and_creates_numbered_sale(): void
    {
        $cashier = $this->user('caissier');
        $product = $this->product(10);

        $this->actingAs($cashier)->post('/ventes', [
            'items' => [['product_id' => $product->id, 'quantity' => 2]],
            'payment_method' => 'especes',
            'amount_paid' => 10000,
        ])->assertRedirect();

        $sale = Sale::first();
        $this->assertSame(8, $product->fresh()->quantity);
        $this->assertSame(8000, $sale->total);
        $this->assertSame(2000, $sale->change_due);
        $this->assertMatchesRegularExpression('/^V-\d{8}-0001$/', $sale->number);
        $this->actingAs($cashier)->get(route('sales.receipt', $sale))->assertOk()->assertSee('ATL ELECTRONICS');
    }

    public function test_sale_above_available_stock_is_refused(): void
    {
        $cashier = $this->user('caissier');
        $product = $this->product(1);

        $this->actingAs($cashier)->from('/ventes/nouvelle')->post('/ventes', [
            'items' => [['product_id' => $product->id, 'quantity' => 3]],
            'payment_method' => 'mobile_money',
        ])->assertRedirect('/ventes/nouvelle')->assertSessionHasErrors('quantity');

        $this->assertSame(1, $product->fresh()->quantity);
        $this->assertSame(0, Sale::count());
    }

    public function test_cancelling_a_sale_restores_stock(): void
    {
        $cashier = $this->user('caissier');
        $admin = $this->user('admin');
        $product = $this->product(5);
        $this->actingAs($cashier)->post('/ventes', ['items' => [['product_id' => $product->id, 'quantity' => 4]], 'payment_method' => 'carte']);
        $sale = Sale::first();

        $this->actingAs($cashier)->post(route('sales.cancel', $sale))->assertForbidden();
        $this->actingAs($admin)->post(route('sales.cancel', $sale))->assertRedirect();

        $this->assertSame(5, $product->fresh()->quantity);
        $this->assertTrue($sale->fresh()->isCancelled());
    }

    public function test_low_stock_products_appear_in_alerts(): void
    {
        $user = $this->user('caissier');
        $low = $this->product(2, 5);
        $ok = $this->product(50, 5);
        $ok->update(['title' => 'Stock confortable']);

        $this->actingAs($user)->get('/alertes')->assertOk()->assertSee($low->title)->assertDontSee('Stock confortable');
    }

    public function test_exit_cannot_make_stock_negative(): void
    {
        $manager = $this->user('gestionnaire');
        $product = $this->product(2);

        $this->actingAs($manager)->post('/mouvements/sortie', ['product_id' => $product->id, 'quantity' => 5, 'reason' => 'Perte / vol'])
            ->assertSessionHasErrors('quantity');
        $this->assertSame(2, $product->fresh()->quantity);
    }

    public function test_inventory_adjusts_stock_with_trace(): void
    {
        $manager = $this->user('gestionnaire');
        $product = $this->product(10);

        $this->actingAs($manager)->post('/inventaire', ['counts' => [$product->id => 7]])->assertRedirect();

        $this->assertSame(7, $product->fresh()->quantity);
        $this->assertDatabaseHas('stock_movements', ['product_id' => $product->id, 'type' => 'ajustement', 'quantity' => -3]);
    }

    public function test_cashier_cannot_access_management_pages(): void
    {
        $cashier = $this->user('caissier');
        foreach (['/fournisseurs', '/utilisateurs', '/mouvements/entree', '/rapports', '/articles/nouveau'] as $url) {
            $this->actingAs($cashier)->get($url)->assertForbidden();
        }
    }

    public function test_all_pages_render_for_admin_with_demo_data(): void
    {
        $this->seed();
        $admin = User::where('role', 'admin')->first();
        $product = Product::first();
        $sale = Sale::first();
        $urls = ['/', '/articles', '/articles/nouveau', "/articles/{$product->id}", "/articles/{$product->id}/modifier", '/alertes',
            '/ventes', '/ventes/nouvelle', "/ventes/{$sale->id}", '/mouvements', '/mouvements/entree', '/mouvements/sortie',
            '/inventaire', '/categories', '/categories/create', '/fournisseurs', '/fournisseurs/create', '/fournisseurs/1',
            '/rapports', '/utilisateurs', '/utilisateurs/create'];
        foreach ($urls as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
        $this->actingAs($admin)->get('/rapports/export')->assertOk();
    }

    public function test_serial_numbers_are_required_and_unique_for_tracked_products(): void
    {
        $cashier = $this->user('caissier');
        $product = $this->product(5);
        $product->update(['track_serial' => true, 'warranty_months' => 24]);

        $this->actingAs($cashier)->from('/ventes/nouvelle')->post('/ventes', [
            'items' => [['product_id' => $product->id, 'quantity' => 2, 'serials' => 'SN001']],
            'payment_method' => 'mobile_money',
        ])->assertSessionHasErrors('serials');

        $this->actingAs($cashier)->post('/ventes', [
            'items' => [['product_id' => $product->id, 'quantity' => 2, 'serials' => 'sn001, SN002']],
            'payment_method' => 'mobile_money',
            'customer_phone' => '0701020304',
        ])->assertSessionHasNoErrors();

        $sale = Sale::first();
        $this->assertSame('+225 07 01 02 03 04', $sale->customer_phone);
        $this->assertSame(['SN001', 'SN002'], $sale->items->first()->serials());
        $this->assertTrue($sale->items->first()->underWarranty());

        $this->actingAs($cashier)->from('/ventes/nouvelle')->post('/ventes', [
            'items' => [['product_id' => $product->id, 'quantity' => 1, 'serials' => 'SN002']],
            'payment_method' => 'mobile_money',
        ])->assertSessionHasErrors('serials');

        $this->actingAs($cashier)->get('/garanties?q=SN002')->assertOk()->assertSee('Sous garantie')->assertSee($sale->number);
        $this->actingAs($cashier)->get('/garanties?q=0701020304')->assertOk()->assertSee($sale->number);
    }

    public function test_all_main_pages_render_for_admin(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@atl.test')->first();
        $product = Product::first();
        $sale = Sale::first();
        foreach (['/', '/articles', '/articles/nouveau', "/articles/{$product->id}", "/articles/{$product->id}/modifier",
            '/alertes', '/garanties', '/ventes', '/ventes/nouvelle', "/ventes/{$sale->id}", "/ventes/{$sale->id}/ticket",
            '/mouvements', '/mouvements/entree', '/mouvements/sortie', '/inventaire', '/categories', '/fournisseurs',
            '/fournisseurs/1', '/rapports', '/editions', '/editions/etat-du-stock', '/editions/synthese',
            '/editions/sorties', '/editions/entrees', '/editions/inventaires', '/editions/etat-du-stock?format=csv&in_stock=1',
            '/editions/sorties?format=csv&from='.now()->subMonth()->toDateString(), '/utilisateurs', '/utilisateurs/1/edit'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_editions_show_stock_values_and_inventory_gaps(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@atl.test')->first();
        $value = Product::all()->sum(fn ($p) => $p->quantity * $p->sale_price);

        $this->actingAs($admin)->get('/editions/etat-du-stock')->assertOk()
            ->assertSee(number_format($value, 0, ',', ' ').' FCFA')->assertSee('Climatisation');
        $this->actingAs($admin)->get('/editions/inventaires?from='.now()->subDays(3)->toDateString())->assertOk()
            ->assertSee('Unités manquantes')->assertSee('UBI-U6LITE');
        $this->actingAs($admin)->get('/editions/sorties?from='.now()->subDays(10)->toDateString())->assertOk()
            ->assertSee('Échange SAV');
        $csv = $this->actingAs($admin)->get('/editions/etat-du-stock?format=csv')->streamedContent();
        $this->assertStringContainsString('ATL-AC09', $csv);

        $cashier = User::where('email', 'caissier@atl.test')->first();
        $this->actingAs($cashier)->get('/editions')->assertForbidden();
    }
}
