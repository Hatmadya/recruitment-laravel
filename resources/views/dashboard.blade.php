@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-body">
    <h4>Selamat datang, {{ Auth::user()->name }} 👋</h4>
    <p class="text-muted">
      Anda login sebagai <strong>{{ Auth::user()->role }}</strong>.
    </p>
    <a href="{{ route('applicants.index') }}" class="btn btn-primary">Kelola Data Pelamar</a>
    @if(Auth::user()->role === 'superadmin')
    <a href="{{ route('users.index') }}" class="btn btn-warning">Kelola User</a>
@endif

  </div>
</div>
@endsection
