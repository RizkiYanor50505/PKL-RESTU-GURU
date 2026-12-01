@extends('penyewaanreklame.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1 class="text-2xl font-bold tracking-tight text-teal">Dashboard Penyewaan Reklame</h1>
    <p class="mt-1 text-sm text-muted">Halaman ini masih kosong dan siap diisi.</p>

    <dl class="mt-6 grid gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-teal/15 bg-surface p-4">
            <dt class="text-xs font-semibold text-muted">Controller</dt>
            <dd class="mt-1 font-mono text-sm text-ink">app/Http/Controllers/PenyewaanReklame/</dd>
        </div>
        <div class="rounded-xl border border-teal/15 bg-surface p-4">
            <dt class="text-xs font-semibold text-muted">Views</dt>
            <dd class="mt-1 font-mono text-sm text-ink">resources/views/penyewaanreklame/</dd>
        </div>
        <div class="rounded-xl border border-teal/15 bg-surface p-4">
            <dt class="text-xs font-semibold text-muted">Routes</dt>
            <dd class="mt-1 font-mono text-sm text-ink">routes/penyewaanreklame.php</dd>
        </div>
    </dl>
@endsection
