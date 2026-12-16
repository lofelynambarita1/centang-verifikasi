@extends('layouts.app')

@section('title', 'Tambah Perusahaan | Verifikasi Audit ISPO')
@section('eyebrow', 'PERUSAHAAN')
@section('heading', 'Tambah perusahaan')

@section('content')
    <section class="panel panel--pad form-card">
        <form class="form" method="POST" action="{{ route('companies.store') }}">
            @csrf
            @include('companies._form', ['company' => null])
            <div class="form-actions">
                <button class="btn btn--primary form-submit" type="submit">Simpan Perusahaan</button>
                <a class="back-button" href="{{ route('companies.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg><span>Kembali</span></a>
            </div>
        </form>
    </section>
@endsection
