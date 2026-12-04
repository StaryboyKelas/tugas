@extends('layouts.app')

@section('content')
    <div class="table-card-custom">
        <!-- Header Controls -->
        <div class="table-header-control">
            <h4>Daftar Mata Pelajaran</h4>
            <a href="/mapel/create" class="btn btn-primary">
                <i class="bi bi-plus"></i> Tambah Mata Pelajaran
            </a>
        </div>

        <!-- Responsive Table Wrapper -->
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Mata Pelajaran</th>
                        <th>Guru Pengajar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody class="table-border-bottom-0">
                    @foreach ($data as $key)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $key->nama_mapel }}</td>
                            <td>
                                @foreach ($key->gurus as $guru)
                                    {{ $guru->nama_guru }}@if (!$loop->last), @endif
                                @endforeach
                            </td>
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
        @include('pages.mapel.mapel_edit')
        @include('component.modals.mapel_hapus')
    </div>
@endsection