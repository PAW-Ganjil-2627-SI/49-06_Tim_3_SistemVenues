@extends('layouts.app')

@section('title', 'Tambah Member - Wakanda Olahraga')

@section('content')
<section class="page-header">
    <div>
        <span class="badge">MODUL PELANGGAN &amp; MEMBER</span>
        <h1>Tambah Member</h1>
    </div>
    <a href="{{ route('member.index') }}" class="back-button">&larr; Kembali</a>
</section>

<section class="content-card">
    <form action="{{ route('member.store') }}" method="POST">
        @csrf
        @include('member._form')
        <button type="submit" class="primary-button">Simpan Data</button>
    </form>
</section>
@endsection
