@extends('layouts.vertical', ['title' => 'Edit User'])

@section('content')
  <div class="row justify-content-center">
    <div class="col-lg-6">
      <div class="card mb-4 mt-4">
        <div class="card-header bg-warning text-dark">
          <h4 class="card-title mb-0">Edit User</h4>
        </div>
        <div class="card-body">
          <form action="{{ route('users.update', $user->id) }}" method="POST" class="needs-validation" novalidate>
            @csrf
            @method('PUT')
            <div class="row g-3">
              <div class="col-12">
                <label for="name" class="form-label">Nama</label>
                <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
              </div>
              <div class="col-12">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
              </div>
              <div class="col-12">
                <label for="password" class="form-label">Password (isi jika ingin ganti)</label>
                <input type="password" name="password" class="form-control">
                @error('password')<div class="text-danger small">{{ $message }}</div>@enderror
              </div>
              <div class="col-12">
                <label for="role" class="form-label">Role</label>
                <select name="role" class="form-select" required>
                  <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                  <option value="karyawan" {{ $user->role == 'karyawan' ? 'selected' : '' }}>Karyawan</option>
                  <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
                </select>
                @error('role')<div class="text-danger small">{{ $message }}</div>@enderror
              </div>
              <div class="col-12 d-flex justify-content-between">
                <button type="submit" class="btn btn-success">Update</button>
                <a href="{{ route('users.index') }}" class="btn btn-secondary">Kembali</a>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection