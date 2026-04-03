{{--
    app.blade.php — Wrapper tipis yang meneruskan ke layouts.dashboard
    Dipakai oleh komponen Breeze bawaan yang masih referensi x-app-layout
--}}
@extends('layouts.dashboard')

@section('page-title', isset($header) ? strip_tags($header) : 'Halaman')

@section('content')
    {{ $slot }}
@endsection