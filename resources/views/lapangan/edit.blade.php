@extends('layouts.app')

@section('title', 'Edit Lapangan - Wakanda Olahraga')

@section('content')
<section class="page-header">
    <div>
        <span class="badge">MODUL LAPANGAN</span>
        <h1>Edit Lapangan</h1>
    </div>
    <a href="{{ route('lapangan.index') }}" class="back-button">&larr; Kembali</a>
</section>

<section class="content-card">
    <form action="{{ route('lapangan.update', $lapangan->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('lapangan._form', ['lapangan' => $lapangan])
        <button type="submit" class="primary-button">Update Data</button>
    </form>
</section>
@endsection
