@extends('layouts.app')

@section('content')
  <div class="table-card-custom">
    <!-- Header Controls -->
    <div class="table-header-control">
      <h4>Daftar Jurusan</h4>
      <a href="/jurusan/create" class="btn btn-primary">
        <i class="bi bi-plus"></i> Tambah Jurusan
      </a>
    </div>

    <!-- Responsive Table Wrapper -->
    <div class="table-responsive">
      <table class="table-custom">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Jurusan</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody class="table-border-bottom-0">
          @foreach ($data as $key)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td>{{ $key->nama_jurusan }}</td>
              <td>
                <button type="button" class="btn btn-warning" data-bs-toggle="modal"
                  data-bs-target="#modalEdit{{ $key->id }}">
                  <i class="bi bi-pencil"></i> Edit
                </button>
                <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                  data-bs-target="#hapusModal{{ $key->id }}">
                  <i class="bi bi-trash"></i> Hapus
                </button>
              </td>
              </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @include('pages.jurusan.jurusan_edit')
    @include('component.modals.jurusan_hapus')
  </div>
@endsection