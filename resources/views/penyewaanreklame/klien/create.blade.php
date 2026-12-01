@extends('penyewaanreklame.layouts.app')

@section('title', 'Tambah Klien')

@section('content')
    <div>
        <div class="flex items-center gap-2 text-xs font-medium text-muted">
            <a href="{{ route('penyewaanreklame.dashboard') }}" class="hover:text-teal">Dashboard</a>
            <span>/</span>
            <a href="{{ route('penyewaanreklame.klien.index') }}" class="hover:text-teal">Data Klien</a>
            <span>/</span>
            <span class="font-semibold text-ink">Tambah</span>
        </div>
        <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-ink">Tambah Data Klien Baru</h1>
    </div>

    <form method="POST" action="{{ route('penyewaanreklame.klien.store') }}"
          class="sage-card mt-6 p-6">
        @csrf
        @include('penyewaanreklame.klien._form')

        <div class="mt-6 flex items-center justify-end gap-3 border-t border-sage-border pt-5">
            <a href="{{ route('penyewaanreklame.klien.index') }}" class="btn-secondary px-5 text-sm">
                Batal
            </a>
            <button type="submit" class="btn-cta px-6 text-sm">
                Simpan Klien
            </button>
        </div>
    </form>
@endsection
