@switch($product->stockStatus())
    @case('rupture')<span class="badge bg-red-100 text-red-700">Rupture</span>@break
    @case('alerte')<span class="badge bg-amber-100 text-amber-800">Stock bas</span>@break
    @default<span class="badge bg-emerald-100 text-emerald-700">En stock</span>
@endswitch
