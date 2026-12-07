@extends('layouts.app')
@section('title', 'Tambah Pengguna | Verifikasi Audit ISPO')
@section('eyebrow', 'AKSES TIM')
@section('heading', 'Tambah pengguna')
@section('actions')<a class="back-button" href="{{ route('users.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg><span>Kembali</span></a>@endsection
@section('content')
<section class="panel panel--pad form-card"><form class="form" method="POST" action="{{ route('users.store') }}">@csrf @include('users._form', ['user' => null])<button class="btn btn--primary form-submit" type="submit">Simpan pengguna</button></form></section>
@endsection
