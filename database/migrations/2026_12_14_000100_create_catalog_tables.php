<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Points de vente : le siège pour l'instant. Structure prête pour les boutiques ATL
        // hors siège, les dépôts et les boutiques partenaires (réseau multi-boutiques, v2).
        Schema::create('stores', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 20)->unique();
            $table->string('type', 20)->default('siege'); // siege, boutique, depot, partenaire
            $table->string('city', 80)->nullable();
            $table->string('address')->nullable();
            $table->string('phone', 40)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 40)->nullable()->after('email');
            $table->foreignId('store_id')->nullable()->after('role')->constrained()->nullOnDelete();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('position')->default(0);
            $table->timestamps();
        });

        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('contact_name')->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('email')->nullable();
            $table->string('country', 80)->nullable();
            $table->string('address')->nullable();
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 40)->unique();
            $table->string('title')->index();
            $table->string('brand', 80)->nullable()->index();
            $table->string('model', 80)->nullable();
            $table->string('barcode', 40)->nullable()->index();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('purchase_price')->default(0);
            $table->unsignedInteger('sale_price')->default(0);
            $table->unsignedInteger('quantity')->default(0);
            $table->unsignedInteger('alert_threshold')->default(3);
            $table->unsignedSmallInteger('warranty_months')->default(0);
            $table->boolean('track_serial')->default(false);
            $table->text('specs')->nullable();
            $table->string('image_url', 500)->nullable();
            $table->string('location', 60)->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('categories');
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('store_id');
            $table->dropColumn('phone');
        });
        Schema::dropIfExists('stores');
    }
};
