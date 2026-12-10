@extends('layouts.app')

@section('title', $title)

@section('content')
    <h1 class="h3 mb-3">{{ $title }}</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            Selamat datang, <strong>{{ auth()->user()->name }}</strong>.
            Isi dashboard akan dibuat pada tahap berikutnya.
        </div>
    </div>
@endsection