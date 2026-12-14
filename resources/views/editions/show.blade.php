<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · ATL Electronics</title>
    @include('partials.assets')
    <style>
        @page { size: A4 {{ count($report['columns']) > 7 ? 'landscape' : 'portrait' }}; margin: 12mm; }
        @media print { body { background: #fff !important; } .sheet { box-shadow: none !important; border: 0 !important; margin: 0 !important; padding: 0 !important; max-width: none !important; } thead { display: table-header-group; } tr { break-inside: avoid; } }
        .doc th, .doc td { padding: 5px 8px; border-bottom: 1px solid #e2e8f0; font-size: 11.5px; }
        .doc th { text-align: left; font-weight: 600; color: #475569; background: #f8fafc; border-bottom: 1px solid #cbd5e1; white-space: nowrap; }
        .doc td.n, .doc th.n { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
        .doc tr.group td { background: #eef0ff; color: #15038a; font-weight: 600; }
        .doc tr.sub td { font-weight: 600; background: #f8fafc; }
        .doc tfoot td { font-weight: 700; border-top: 2px solid #1800a6; border-bottom: 0; font-size: 12px; }
    </style>
</head>
<body class="bg-page text-slate-900">
<div class="print:hidden sticky top-0 z-10 bg-white border-b border-slate-200">
    <div class="max-w-5xl mx-auto px-4 py-3 flex flex-wrap items-center gap-2">
        <a href="{{ route('editions.index') }}" class="btn-light">← Éditions</a>
        <span class="flex-1"></span>
        <a href="{{ request()->fullUrlWithQuery(['format' => 'csv']) }}" class="btn-light">Excel</a>
        <button onclick="window.print()" class="btn-primary">Imprimer / PDF</button>
    </div>
</div>

<div class="sheet max-w-5xl mx-auto sm:my-6 bg-white sm:border border-slate-200 sm:rounded-xl p-4 sm:p-10">
    <header class="flex flex-wrap items-start justify-between gap-4 pb-5 border-b-2 border-brand-700">
        <div>
            <x-logo class="h-12 w-auto" />
            <p class="text-xs text-slate-500 mt-2">{{ $user->currentStore()->name }} · {{ $user->currentStore()->address ?? 'Abidjan, Côte d\'Ivoire' }}</p>
        </div>
        <div class="text-right">
            <h1 class="text-xl font-bold tracking-tight">{{ $title }}</h1>
            <p class="text-sm text-slate-600">@if($usesPeriod)Du {{ $from->format('d/m/Y') }} au {{ $to->format('d/m/Y') }}@else Au {{ now()->format('d/m/Y à H:i') }}@endif</p>
            @if($category)<p class="text-sm text-slate-600">Catégorie : {{ $category->name }}</p>@endif
        </div>
    </header>

    <dl class="grid grid-cols-2 sm:grid-cols-4 gap-3 my-5">
        @foreach($report['summary'] as $label => $value)
            <div class="rounded-lg border border-slate-200 px-3 py-2"><dt class="text-[11px] uppercase tracking-wider text-slate-500">{{ $label }}</dt><dd class="text-base font-bold tabular-nums">{{ $value }}</dd></div>
        @endforeach
    </dl>

    @php
        $fmt = function ($i, $v) use ($report) {
            if ($v === null || $v === '') return '—';
            if (in_array($i, $report['money'] ?? [], true)) return number_format((int) $v, 0, ',', ' ');
            if (in_array($i, $report['signed'] ?? [], true) && is_numeric($v) && $v > 0) return '+'.number_format($v, 0, ',', ' ');
            return is_int($v) ? number_format($v, 0, ',', ' ') : $v;
        };
        $num = fn ($i, $rows) => collect($rows)->every(fn ($r) => $r[$i] === null || is_int($r[$i]));
        $allRows = collect($report['groups'])->flatMap(fn ($g) => $g['rows'])->all();
        $ncols = count($report['columns']);
    @endphp

    @if(empty($allRows))
        <p class="py-10 text-center text-slate-500">Aucune donnée pour cette sélection.</p>
    @else
    <div class="overflow-x-auto print:overflow-visible">
    <table class="doc w-full border-collapse">
        <thead><tr>@foreach($report['columns'] as $i => $c)<th class="{{ $num($i, $allRows) ? 'n' : '' }}">{{ $c }}{{ in_array($i, $report['money'] ?? [], true) ? ' (FCFA)' : '' }}</th>@endforeach</tr></thead>
        <tbody>
        @foreach($report['groups'] as $group => $g)
            @if($group !== '')<tr class="group"><td colspan="{{ $ncols }}">{{ $group }}</td></tr>@endif
            @foreach($g['rows'] as $row)
                <tr>@foreach($row as $i => $v)<td class="{{ $num($i, $allRows) ? 'n' : '' }} {{ in_array($i, $report['signed'] ?? [], true) && is_numeric($v) ? ($v < 0 ? 'text-red-700' : ($v > 0 ? 'text-emerald-700' : '')) : '' }}">{{ $fmt($i, $v) }}</td>@endforeach</tr>
            @endforeach
            @if($g['totals'] && count($report['groups']) > 1)
                <tr class="sub">@for($i = 0; $i < $ncols; $i++)<td class="{{ $num($i, $allRows) ? 'n' : '' }}">{{ $i === 0 ? 'Sous-total '.$group : (array_key_exists($i, $g['totals']) ? $fmt($i, $g['totals'][$i]) : '') }}</td>@endfor</tr>
            @endif
        @endforeach
        </tbody>
        <tfoot><tr>@for($i = 0; $i < $ncols; $i++)<td class="{{ $num($i, $allRows) ? 'n' : '' }}">{{ $i === 0 ? 'TOTAL' : (array_key_exists($i, $report['totals']) ? $fmt($i, $report['totals'][$i]) : '') }}</td>@endfor</tr></tfoot>
    </table>
    </div>
    @endif

    @if(! empty($report['detail']['rows']))
        <h2 class="font-semibold mt-8 mb-2">{{ $report['detail']['title'] }}</h2>
        <div class="overflow-x-auto print:overflow-visible">
        <table class="doc w-full border-collapse">
            <thead><tr>@foreach($report['detail']['columns'] as $c)<th>{{ $c }}</th>@endforeach</tr></thead>
            <tbody>@foreach($report['detail']['rows'] as $row)<tr>@foreach($row as $v)<td>{{ $v }}</td>@endforeach</tr>@endforeach</tbody>
        </table>
        </div>
    @endif

    <div class="grid grid-cols-2 gap-8 mt-12 text-sm" style="break-inside: avoid">
        <div><p class="text-slate-500">Établi par</p><p class="font-medium">{{ $user->name }}</p><div class="h-16 border-b border-slate-300"></div></div>
        <div><p class="text-slate-500">Visa du responsable</p><p class="font-medium">&nbsp;</p><div class="h-16 border-b border-slate-300"></div></div>
    </div>
    <p class="text-[11px] text-slate-400 mt-8 flex justify-between"><span>ATL Stock · édité le {{ now()->format('d/m/Y à H:i') }}</span><span>Développé par Codyng</span></p>
</div>
</body>
</html>
