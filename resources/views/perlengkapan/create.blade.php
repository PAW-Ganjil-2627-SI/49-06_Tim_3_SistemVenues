@extends('layouts.app')

@section('title', 'Tambah Perlengkapan - Wakanda Olahraga')

@section('content')
<section class="page-header">
    <div>
        <span class="badge">MODUL ALAT &amp; RENTAL</span>
        <h1>Tambah Perlengkapan</h1>
    </div>
    <a href="{{ route('perlengkapan.index') }}" class="back-button">&larr; Kembali</a>
</section>

<section class="content-card">
    <form action="{{ route('perlengkapan.store') }}" method="POST">
        @csrf
        @include('perlengkapan._form')
        <button type="submit" class="primary-button">Simpan Data</button>
    </form>
</section>
@endsection
