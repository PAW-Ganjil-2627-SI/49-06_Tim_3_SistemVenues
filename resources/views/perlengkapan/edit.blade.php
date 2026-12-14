@extends('layouts.app')

@section('title', 'Edit Perlengkapan - Wakanda Olahraga')

@section('content')
<section class="page-header">
    <div>
        <span class="badge">MODUL ALAT &amp; RENTAL</span>
        <h1>Edit Perlengkapan</h1>
    </div>
    <a href="{{ route('perlengkapan.index') }}" class="back-button">&larr; Kembali</a>
</section>

<section class="content-card">
    <form action="{{ route('perlengkapan.update', $perlengkapan->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('perlengkapan._form', ['perlengkapan' => $perlengkapan])
        <button type="submit" class="primary-button">Update Data</button>
    </form>
</section>
@endsection
