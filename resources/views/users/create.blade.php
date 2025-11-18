@extends('layouts.vertical', ['title' => 'Tambah User'])

@section('content')
  <div class="row justify-content-center">
    <div class="col-lg-6">
      <div class="card mb-4 mt-4">
        <div class="card-header bg-primary text-white">
          <h4 class="card-title mb-0">Tambah User</h4>
        </div>
        <div class="card-body">
          @if($errors->any())
            <div class="alert alert-danger">
              <ul class="mb-0">
                @foreach($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif
          <form action="{{ route('users.store') }}" method="POST" class="needs-validation" novalidate>
            @csrf
            <div class="row g-3">
              <div class="col-12">
                <label for="name" class="form-label">Nama</label>
                <input type="text" name="name" class="form-control" required>
                @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
              </div>
              <div class="col-12">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
                @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
              </div>
              <div class="col-12">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
                @error('password')<div class="text-danger small">{{ $message }}</div>@enderror
              </div>
              <div class="col-12">
                <label for="role" class="form-label">Role</label>
                <select name="role" class="form-select" required>
                  <option value="admin">Admin</option>
                  <option value="karyawan">Karyawan</option>
                  <option value="user">User</option>
                </select>
                @error('role')<div class="text-danger small">{{ $message }}</div>@enderror
              </div>
              <div class="col-12 d-flex justify-content-between">
                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="{{ route('users.index') }}" class="btn btn-secondary">Kembali</a>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection