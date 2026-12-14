@extends('layouts.app')

@section('title', 'Edit Member - Wakanda Olahraga')

@section('content')
<section class="page-header">
    <div>
        <span class="badge">MODUL PELANGGAN &amp; MEMBER</span>
        <h1>Edit Member</h1>
    </div>
    <a href="{{ route('member.index') }}" class="back-button">&larr; Kembali</a>
</section>

<section class="content-card">
    <form action="{{ route('member.update', $member->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('member._form', ['member' => $member])
        <button type="submit" class="primary-button">Update Data</button>
    </form>
</section>
@endsection
