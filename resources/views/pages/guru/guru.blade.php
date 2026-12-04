@extends('layouts.app')

@section('content')
    <div class="table-card-custom">
        <!-- Header Controls -->
        <div class="table-header-control">
            <h4>Daftar Guru</h4>
            <a href="/guru/create" class="btn btn-primary">
                <i class="bi bi-plus"></i> Tambah Guru
            </a>
        </div>

        <!-- Responsive Table Wrapper -->
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIP</th>
                        <th>Nama Guru</th>
                        <th>Jenis Kelamin</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody class="table-border-bottom-0">
                    @foreach ($data as $key)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $key->nip }}</td>
                            <td>{{ $key->nama_guru }}</td>
                            <td>{{ $key->jenis_kelamin }}</td>
                            <td>{{ $key->alamat }}</td>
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
        @include('pages.guru.guru_edit')
        @include('component.modals.guru_hapus')
    </div>
@endsection