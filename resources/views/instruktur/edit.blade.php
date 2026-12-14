@extends('layouts.app')

@section('title', 'Edit Instruktur - Wakanda Olahraga')

@section('content')
<section class="page-header">
    <div>
        <span class="badge">MODUL INSTRUKTUR &amp; COACH</span>
        <h1>Edit Instruktur</h1>
    </div>
    <a href="{{ route('instruktur.index') }}" class="back-button">&larr; Kembali</a>
</section>

<section class="content-card">
    <form action="{{ route('instruktur.update', $instruktur->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('instruktur._form', ['instruktur' => $instruktur])
        <button type="submit" class="primary-button">Update Data</button>
    </form>
</section>
@endsection
