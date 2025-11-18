@extends('layouts.auth', ['title' => 'Register'])

@section('content')
    <div class="card">
        <div class="card-body p-0 bg-black auth-header-box rounded-top">
            <div class="text-center p-3">
                <a href="" class="logo logo-admin">
                    <img src="/images/logo-sm.png" height="50" alt="logo" class="auth-logo">
                </a>
                <h4 class="mt-3 mb-1 fw-semibold text-white fs-18">Buat akun</h4>
                <p class="text-muted fw-medium mb-0">Masukkan detail Anda untuk membuat akun hari ini.</p>
            </div>
        </div>
        <div class="card-body pt-0">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form class="my-4" method="POST" action="{{ route('register') }}">
                @csrf
                <div class="form-group mb-2">
                    <label class="form-label" for="name">Nama</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Masukkan Nama"
                        value="{{ old('name') }}" required>
                </div><!--end form-group-->

                <div class="form-group mb-2">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan email"
                        value="{{ old('email') }}" required>
                </div><!--end form-group-->

                <div class="form-group mb-2">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" class="form-control" name="password" id="password"
                        placeholder="Masukkan password" required>
                </div><!--end form-group-->

                <div class="form-group mb-2">
                    <label class="form-label" for="password_confirmation">Confirm Password</label>
                    <input type="password" class="form-control" name="password_confirmation" id="password_confirmation"
                        placeholder="Enter Confirm password" required>
                </div><!--end form-group-->

                <div class="form-group mb-2">
                    <label class="form-label" for="mobileNo">Nomer HP</label>
                    <input type="text" class="form-control" id="mobileNo" name="mobileNo" placeholder="Masukan No HP">
                </div><!--end form-group-->

                {{-- <div class="form-group row mt-3">
                    <div class="col-12">
                        <div class="form-check form-switch form-switch-success">
                            <input class="form-check-input" type="checkbox" id="customSwitchSuccess" required>
                            <label class="form-check-label" for="customSwitchSuccess">By registering you agree to the Approx
                                <a href="#" class="text-primary">Terms of Use</a></label>
                        </div>
                    </div><!--end col-->
                </div><!--end form-group--> --}}

                <div class="form-group mb-0 row">
                    <div class="col-12">
                        <div class="d-grid mt-3">
                            <button class="btn btn-primary" type="submit">Daftar <i
                                    class="fas fa-user-plus ms-1"></i></button>
                        </div>
                    </div><!--end col-->
                </div> <!--end form-group-->
            </form><!--end form-->
            <div class="text-center">
                <p class="text-muted">Sudah punya akun ? <a href="{{ route('login') }}" class="text-primary ms-2">Masuk</a>
                </p>
            </div>
        </div><!--end card-body-->
    </div><!--end card-->
@endsection