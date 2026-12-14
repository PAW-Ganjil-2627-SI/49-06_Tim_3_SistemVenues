@extends('layouts.app')

@section('title', 'Tambah Instruktur - Wakanda Olahraga')

@section('content')
<section class="page-header">
    <div>
        <span class="badge">MODUL INSTRUKTUR &amp; COACH</span>
        <h1>Tambah Instruktur</h1>
    </div>
    <a href="{{ route('instruktur.index') }}" class="back-button">&larr; Kembali</a>
</section>

<section class="content-card">
    <form action="{{ route('instruktur.store') }}" method="POST">
        @csrf
        @include('instruktur._form')
        <button type="submit" class="primary-button">Simpan Data</button>
    </form>
</section>
@endsection
