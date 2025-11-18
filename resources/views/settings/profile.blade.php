@extends('layouts.vertical', ['title' => 'Profile'])

@section('css')
  @vite(['node_modules/tobii/dist/css/tobii.min.css'])
@endsection

@section('content')

  <div class="row">
    <div class="col-sm-12">
      <div class="page-title-box d-md-flex justify-content-md-between align-items-center">
        <h4 class="page-title">Profile</h4>
        <div class="">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('index') }}">Laundry Syariah</a></li>
            <li class="breadcrumb-item"><a href="{{ route('profile.index') }}">Settings</a></li><!--end nav-item-->
            <li class="breadcrumb-item active">Profile</li>
          </ol>
        </div>
      </div><!--end page-title-box-->
    </div><!--end col-->
  </div><!--end row-->

  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card">
        <div class="card-body p-4  rounded text-center img-bg">

        </div><!--end card-body-->
        <div class="position-relative">
          <div class="shape overflow-hidden text-card-bg">
            <svg viewBox="0 0 2880 48" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M0 48H1437.5H2880V0H2160C1442.5 52 720 0 720 0H0V48Z" fill="currentColor"></path>
            </svg>
          </div>
        </div>
        <div class="card-body mt-n6">
          <div class="row align-items-center">
            <div class="col ">
              <div class="d-flex align-items-center">
                <div class="position-relative mb-3">
                  <img src="{{ Avatar::create(Auth::user()->name)->toBase64() }}" alt="Avatar Inisial"
                    class="rounded-circle img-fluid">
                </div>
                <div class="flex-grow-1 text-truncate ms-1 align-self-end">
                  <h5 class="m-0 fs-2 fw-bold">{{ Auth::user()->name }}</h5>
                  <p class="text-muted mb-0">{{ '@' . Str::slug(Auth::user()->role) }}</p>
                </div>
              </div>
            </div>
          </div>
          <div class="row align-items-center">
            <div class="col-lg-12">
              <div class="mt-3">
                <div class="text-body mb-2 d-flex align-items-center">
                  <i class="iconoir-city fs-20 me-1 text-muted"></i>
                  <span class="text-body fw-semibold"
                    style="white-space: pre-line;">{{ Auth::user()->address ?? '-' }}</span>
                </div>
                <div class="text-muted mb-2 d-flex align-items-center">
                  <i class="iconoir-mail-out fs-20 me-1"></i>
                  <span class="text-body fw-semibold">{{ Auth::user()->email }}</span>
                </div>
                <div class="text-body mb-3 d-flex align-items-center">
                  <i class="iconoir-phone fs-20 me-1 text-muted"></i>
                  <span class="text-body fw-semibold">{{ Auth::user()->phone_number ?? '-' }}</span>

                </div>
              </div>
            </div>
          </div>
        </div><!--end card-body-->
      </div><!--end card-->
    </div> <!--end col-->
    <div class="col-md-7">
      @php
        $changePasswordActive = session('password_success') || $errors->has('new_password') || $errors->has('new_password_confirmation');
      @endphp
      <ul class="nav nav-tabs mb-3" role="tablist">
        <li class="nav-item">
          <a class="nav-link fw-medium {{ !$changePasswordActive ? 'active' : '' }}" data-bs-toggle="tab" href="#settings"
            role="tab" aria-selected="{{ !$changePasswordActive ? 'true' : 'false' }}">Settings</a>
        </li>
        <li class="nav-item">
          <a class="nav-link fw-medium {{ $changePasswordActive ? 'active' : '' }}" data-bs-toggle="tab"
            href="#change-password" role="tab" aria-selected="{{ $changePasswordActive ? 'true' : 'false' }}">Ganti
            Password</a>
        </li>
      </ul>
      <!-- Tab panes -->
      <div class="tab-content">
        <div class="tab-pane {{ !$changePasswordActive ? 'active' : '' }}" id="settings" role="tabpanel">
          <div class="card">
            <div class="card-header">
              <div class="row align-items-center">
                <div class="col">
                  <h4 class="card-title">Personal Information</h4>
                </div>
              </div>
            </div>
            <div class="card-body pt-0">
              <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf
                <div class="form-group mb-3 row">
                  <label class="col-xl-3 col-lg-3 mb-lg-0 align-self-center form-label">First Name</label>
                  <div class="col-lg-9 col-xl-8">
                    <input class="form-control" type="text" name="name" value="{{ Auth::user()->name }}">
                  </div>
                </div>
                <div class="form-group mb-3 row">
                  <label class="col-xl-3 col-lg-3 mb-lg-0 align-self-center form-label">Address</label>
                  <div class="col-lg-9 col-xl-8">
                    <textarea class="form-control" name="address" rows="3">{{ Auth::user()->address }}</textarea>
                    <span class="form-text text-muted font-12">Masukkan alamat Anda.</span>
                  </div>
                </div>
                <div class="form-group mb-3 row">
                  <label class="col-xl-3 col-lg-3 mb-lg-0 align-self-center form-label">Contact Phone</label>
                  <div class="col-lg-9 col-xl-8">
                    <div class="input-group">
                      <span class="input-group-text"><i class="las la-phone"></i></span>
                      <input type="text" class="form-control" name="phone_number" value="{{ Auth::user()->phone_number }}"
                        placeholder="Phone" aria-describedby="basic-addon1">
                    </div>
                  </div>
                </div>
                <div class="form-group mb-3 row">
                  <label class="col-xl-3 col-lg-3 mb-lg-0 align-self-center form-label">Email Address</label>
                  <div class="col-lg-9 col-xl-8">
                    <div class="input-group">
                      <span class="input-group-text"><i class="las la-at"></i></span>
                      <input type="email" class="form-control" name="email" value="{{ Auth::user()->email }}"
                        placeholder="Email" aria-describedby="basic-addon1">
                    </div>
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-lg-9 col-xl-8 offset-lg-3">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <button type="button" class="btn btn-danger">Cancel</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
        <div class="tab-pane {{ $changePasswordActive ? 'active' : '' }}" id="change-password" role="tabpanel">
          <div class="card">
            <div class="card-header">
              <h4 class="card-title">Change Password</h4>
            </div>
            <div class="card-body pt-0">
              <form method="POST" action="{{ route('profile.changePassword') }}">
                @csrf
                <div class="form-group mb-3 row">
                  <label class="col-xl-3 col-lg-3 text-end mb-lg-0 align-self-center form-label">New Password</label>
                  <div class="col-lg-9 col-xl-8 position-relative">
                    <input class="form-control" type="password" name="new_password" id="new_password"
                      placeholder="New Password">
                    <span class="position-absolute top-50 end-0 translate-middle-y me-3" style="cursor:pointer;"
                      onclick="togglePassword('new_password')">
                      <i class="las la-eye" id="eye_new_password"></i>
                    </span>
                  </div>
                </div>
                <div class="form-group mb-3 row">
                  <label class="col-xl-3 col-lg-3 text-end mb-lg-0 align-self-center form-label">Confirm Password</label>
                  <div class="col-lg-9 col-xl-8 position-relative">
                    <input class="form-control" type="password" name="new_password_confirmation" id="confirm_password"
                      placeholder="Re-Password">
                    <span class="position-absolute top-50 end-0 translate-middle-y me-3" style="cursor:pointer;"
                      onclick="togglePassword('confirm_password')">
                      <i class="las la-eye" id="eye_confirm_password"></i>
                    </span>
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-lg-9 col-xl-8 offset-lg-3">
                    <button type="submit" class="btn btn-primary">Change Password</button>
                    <button type="button" class="btn btn-danger">Cancel</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div> <!--end col-->
  </div><!--end row-->

@endsection

@section('script-bottom')
  @vite(['resources/js/pages/profile.init.js'])
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      @if (session('success'))
        Swal.fire({
          icon: 'success',
          title: 'Berhasil',
          text: '{{ session('success') }}',
          timer: 2000,
          showConfirmButton: false
        });
      @endif

      @if (session('profile_success'))
        Swal.fire({
          icon: 'success',
          title: 'Berhasil',
          text: '{{ session('profile_success') }}',
          timer: 2000,
          showConfirmButton: false
        });
      @endif

      @if (session('password_success'))
        Swal.fire({
          icon: 'success',
          title: 'Berhasil',
          text: '{{ session('password_success') }}',
          timer: 2000,
          showConfirmButton: false
        });
      @endif

      @if ($errors->any())
        Swal.fire({
          icon: 'error',
          title: 'Gagal',
          html: `{!! implode('<br>', $errors->all()) !!}`,
        });
      @endif
                                                  });

    function togglePassword(id) {
      const input = document.getElementById(id);
      const eye = document.getElementById('eye_' + id);
      if (input.type === "password") {
        input.type = "text";
        eye.classList.remove('la-eye');
        eye.classList.add('la-eye-slash');
      } else {
        input.type = "password";
        eye.classList.remove('la-eye-slash');
        eye.classList.add('la-eye');
      }
    }
  </script>
@endsection