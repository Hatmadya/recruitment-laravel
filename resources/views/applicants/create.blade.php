@extends('layouts.app')

@section('content')
<h3>Tambah Pelamar</h3>

<form action="{{ route('applicants.store') }}" method="POST">
  @csrf
  <div class="mb-3">
    <label>Nama Pelamar</label>
    <input type="text" name="name" class="form-control" required>
  </div>

  <div class="mb-3">
    <label>Lulus dari</label>
    <input type="text" name="graduated_from" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Jumlah IPK</label>
    <input type="number" name="gpa" class="form-control" step="0.01" max="4" 
           value="{{ old('gpa', $applicant->gpa ?? '') }}" required>
    @error('gpa')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>


  <div class="mb-3">
    <label>Catatan Portfolio</label>
    <textarea name="portfolio" class="form-control"></textarea>
  </div>

  <button class="btn btn-success">Simpan</button>
  <a href="{{ route('applicants.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
