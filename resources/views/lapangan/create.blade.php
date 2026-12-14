@extends('layouts.app')

@section('title', 'Tambah Lapangan - Wakanda Olahraga')

@section('content')
<section class="page-header">
    <div>
        <span class="badge">MODUL LAPANGAN</span>
        <h1>Tambah Lapangan</h1>
    </div>
    <a href="{{ route('lapangan.index') }}" class="back-button">&larr; Kembali</a>
</section>

<section class="content-card">
    <form action="{{ route('lapangan.store') }}" method="POST">
        @csrf
        @include('lapangan._form')
        <button type="submit" class="primary-button">Simpan Data</button>
    </form>
</section>
@endsection
