@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Daftar Pelamar</h3>
  <a href="{{ route('applicants.create') }}" class="btn btn-success">+ Tambah Pelamar</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
  <thead class="table-dark">
    <tr>
      <th>#</th>
      <th>Nama</th>
      <th>Lulus dari</th>
      <th>IPK</th>
      <th>Portfolio</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($applicants as $applicant)
    <tr>
      <td>{{ $loop->iteration }}</td>
      <td>{{ $applicant->name }}</td>
      <td>{{ $applicant->graduated_from }}</td>
      <td>{{ $applicant->gpa }}</td>
      <td>{{ $applicant->portfolio }}</td>
      <td>
        <a href="{{ route('applicants.edit', $applicant->id) }}" class="btn btn-sm btn-warning">Edit</a>
        <form action="{{ route('applicants.destroy', $applicant->id) }}" method="POST" class="d-inline">
          @csrf
          @method('DELETE')
          <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')">Hapus</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
@endsection
