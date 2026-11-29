@extends('penyewaanreklame.layouts.app')

@section('title', 'Edit Titik ' . $titikReklame->kode_titik)

@section('content')
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs font-medium text-muted">
                <a href="{{ route('penyewaanreklame.dashboard') }}" class="hover:text-teal">Dashboard</a>
                <span>/</span>
                <a href="{{ route('penyewaanreklame.titik-reklame.index') }}" class="hover:text-teal">Titik Reklame</a>
                <span>/</span>
                <span class="font-semibold text-ink">Edit {{ $titikReklame->kode_titik }}</span>
            </div>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-ink">Edit Titik Reklame</h1>
        </div>
    </div>

    <form method="POST" action="{{ route('penyewaanreklame.titik-reklame.update', $titikReklame) }}" enctype="multipart/form-data"
          class="sage-card mt-6 p-6">
        @csrf
        @method('PUT')
        @include('penyewaanreklame.titik_reklame._form')

        <div class="mt-6 flex items-center justify-end gap-3 border-t border-sage-border pt-5">
            <a href="{{ route('penyewaanreklame.titik-reklame.show', $titikReklame) }}" class="btn-secondary px-5 text-sm">
                Batal
            </a>
            <button type="submit" class="btn-cta px-6 text-sm">
                Simpan Perubahan
            </button>
        </div>
    </form>
@endsection
