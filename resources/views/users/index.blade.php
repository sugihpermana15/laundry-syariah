@extends('layouts.vertical', ['title' => 'Daftar User'])

@section('css')
  @vite(['node_modules/simple-datatables/dist/style.css', 'node_modules/animate.css/animate.min.css', 'node_modules/sweetalert2/dist/sweetalert2.min.css'])
@endsection

@section('content')
  <div class="row">
    <div class="col-sm-12">
      <div class="page-title-box d-md-flex justify-content-md-between align-items-center">
        <h4 class="page-title">Daftar User</h4>
        <div>
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('index') }}">Laundry Syariah</a></li>
            <li class="breadcrumb-item active">Daftar User</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
  <div class="row justify-content-center">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-header">
          <div class="row align-items-center">
            <div class="col">
              <h4 class="card-title">Daftar User</h4>
            </div>
            <div class="col-auto">
              <a href="{{ route('users.create') }}" class="btn btn-primary">Tambah User</a>
            </div>
          </div>
        </div>
        <div class="card-body pt-0">
          <div class="table-responsive">
            <table class="table datatable table-bordered table-striped align-middle text-center" id="datatable_users"
              style="width:100%">
              <thead class="table-light">
                <tr>
                  <th>No</th>
                  <th>Nama</th>
                  <th>Email</th>
                  <th>Role</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                @forelse($users as $i => $user)
                  <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                      <span
                        class="badge bg-{{ $user->role == 'admin' ? 'danger' : ($user->role == 'karyawan' ? 'info' : 'secondary') }} text-white">
                        {{ ucfirst($user->role) }}
                      </span>
                    </td>
                    <td>
                      <div class="d-flex flex-row align-items-center justify-content-center gap-2">
                        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                          <i class="las la-pen fs-20"></i>
                        </a>
                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="delete-user-form"
                          style="display:inline-block;">
                          @csrf
                          @method('DELETE')
                          <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                            data-bs-target="#deleteModal{{ $user->id }}" title="Hapus">
                            <i class="las la-trash-alt fs-20"></i>
                          </button>
                          <div class="modal fade" id="deleteModal{{ $user->id }}" tabindex="-1"
                            aria-labelledby="deleteModalLabel{{ $user->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                              <div class="modal-content">
                                <div class="modal-header bg-danger text-white">
                                  <h5 class="modal-title" id="deleteModalLabel{{ $user->id }}">Konfirmasi Hapus User</h5>
                                  <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                                </div>
                                <div class="modal-body text-center">
                                  <h6 class="mb-2">Apakah Anda yakin ingin menghapus user <span
                                      class="fw-bold">{{ $user->name }}</span>?</h6>
                                  <p class="mb-0 text-muted">Data yang dihapus tidak dapat dikembalikan.</p>
                                </div>
                                <div class="modal-footer justify-content-center">
                                  <button type="button" class="btn btn-secondary btn-sm"
                                    data-bs-dismiss="modal">Batal</button>
                                  <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </div>
                              </div>
                            </div>
                          </div>
                        </form>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="5" class="text-center">Belum ada data user.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('script-bottom')
  @vite(['resources/js/pages/datatable.init.js', 'resources/js/pages/sweet-alert.init.js'])
  @if(session('success'))
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        function showSwalSuccess() {
          Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: @json(session('success')),
            timer: 2000,
            showConfirmButton: false
          });
        }
        if (typeof Swal === 'undefined') {
          var script = document.createElement('script');
          script.src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11';
          script.onload = showSwalSuccess;
          document.head.appendChild(script);
        } else {
          showSwalSuccess();
        }
      });
    </script>
  @endif
  <script>
    // Prevent form submit except via modal confirm
    document.querySelectorAll('.delete-user-form').forEach(function (form) {
      form.addEventListener('submit', function (e) {
        var modal = form.querySelector('.modal');
        if (modal && !modal.classList.contains('show')) {
          e.preventDefault();
        }
      });
    });
  </script>
@endsection