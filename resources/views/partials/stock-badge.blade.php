@switch($product->stockStatus())
    @case('rupture')<span class="badge bg-red-50 text-red-700 ring-1 ring-red-200">Rupture</span>@break
    @case('alerte')<span class="badge bg-amber-50 text-amber-800 ring-1 ring-amber-200">Stock bas</span>@break
    @default<span class="badge bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200">En stock</span>
@endswitch
