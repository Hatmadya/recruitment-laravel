@extends('layouts.app')

@section('content')
<h3>Edit Pelamar</h3>

<form action="{{ route('applicants.update', $applicant->id) }}" method="POST">
  @csrf
  @method('PUT')

  <div class="mb-3">
    <label>Nama Pelamar</label>
    <input type="text" name="name" class="form-control" value="{{ $applicant->name }}" required>
  </div>

  <div class="mb-3">
    <label>Lulus dari</label>
    <input type="text" name="graduated_from" class="form-control" value="{{ $applicant->graduated_from }}" required>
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
    <textarea name="portfolio" class="form-control">{{ $applicant->portfolio }}</textarea>
  </div>

  <button class="btn btn-primary">Update</button>
  <a href="{{ route('applicants.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
