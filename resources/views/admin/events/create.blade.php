@extends('layouts.admin')

@section('title', 'Buat Acara Baru')
@section('header', 'Buat Acara Baru')
@section('subheader', 'Lengkapi rincian acara, tema Palembang, susunan acara, dan informasi lokasi.')

@section('content')
<form method="POST" action="{{ route('admin.events.store') }}" enctype="multipart/form-data">
    @csrf
    @include('admin.events._form')
</form>
@endsection
