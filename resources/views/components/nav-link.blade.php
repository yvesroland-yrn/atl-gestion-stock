@props(['route', 'icon' => '', 'pattern' => null, 'badge' => 0])
@php($active = request()->routeIs(...explode('|', $pattern ?? $route)))
<a href="{{ route($route) }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ $active ? 'bg-slate-800 text-white' : 'hover:bg-slate-800/60' }}">
    <span class="w-5 text-center">{{ $icon }}</span>
    <span class="flex-1">{{ $slot }}</span>
    @if($badge)<span class="badge bg-red-500 text-white">{{ $badge }}</span>@endif
</a>
