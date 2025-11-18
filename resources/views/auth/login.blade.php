@extends('layouts.auth', ['title' => 'Login'])

@section('content')
    <div class="card">
        <div class="card-body p-0 bg-black auth-header-box rounded-top">
            <div class="text-center p-3">
                <a href="" class="logo logo-admin">
                    <img src="/images/logo-sm.png" height="50" alt="logo" class="auth-logo">
                </a>
                <h4 class="mt-3 mb-1 fw-semibold text-white fs-18">Laundry Syariah</h4>
                <p class="text-muted fw-medium mb-0">Silahkan masuk ke Laundry Syariah - App.</p>
            </div>
        </div>
        <div class="card-body pt-0">
            <form class="my-4" method="POST" action="{{ route('login') }}">
                @csrf
                @if ($errors->any())
                    @foreach ($errors->all() as $error)
                        <p class="text-danger mb-3">{{ $error }}</p>
                    @endforeach
                @endif

                <div class="form-group mb-2">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" class="form-control" id="email" placeholder="Enter email" name="email"
                        value="{{ old('email') }}" required autofocus>
                </div><!--end form-group-->

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" class="form-control" name="password" id="password" placeholder="Enter password"
                        required>
                </div><!--end form-group-->

                <div class="form-group row mt-3">
                    <div class="col-sm-6">
                        <div class="form-check form-switch form-switch-success">
                            <input class="form-check-input" type="checkbox" id="customSwitchSuccess" name="remember">
                            <label class="form-check-label" for="customSwitchSuccess">Remember me</label>
                        </div>
                    </div><!--end col-->
                    <div class="col-sm-6 text-end">
                        <a href="#" class="text-muted font-13"><i class="dripicons-lock"></i> Lupa password?</a>
                    </div><!--end col-->
                </div><!--end form-group-->

                <div class="form-group mb-0 row">
                    <div class="col-12">
                        <div class="d-grid mt-3">
                            <button class="btn btn-primary" type="submit">Masuk <i class="fas fa-sign-in-alt ms-1"></i>
                            </button>
                        </div>
                    </div><!--end col-->
                </div> <!--end form-group-->
            </form><!--end form-->
            <div class="text-center mb-2">
                <p class="text-muted">Tidak punya akun ? <a href="{{ route('register') }}"
                        class="text-primary ms-2">Daftar</a></p>
            </div>
        </div><!--end card-body-->
    </div><!--end card-->
@endsection