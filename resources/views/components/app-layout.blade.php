{{-- resources/views/components/app-layout.blade.php --}}
@extends('layouts.dashboard')

@section('page-title', 'Halaman')

@section('content')
    {{ $slot }}
@endsection