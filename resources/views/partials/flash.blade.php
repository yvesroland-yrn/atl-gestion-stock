@if(session('success'))
    <div class="mb-5 flex items-start gap-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm print:hidden" role="status">
        <svg viewBox="0 0 24 24" class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/></svg><span>{{ session('success') }}</span>
    </div>
@endif
@if(session('error'))
    <div class="mb-5 flex items-start gap-3 rounded-lg bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm print:hidden" role="alert">
        <svg viewBox="0 0 24 24" class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16h.01"/></svg><span>{{ session('error') }}</span>
    </div>
@endif
@if($errors->any())
    <div class="mb-5 rounded-lg bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm print:hidden" role="alert">
        <ul class="list-disc pl-5 space-y-0.5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif
