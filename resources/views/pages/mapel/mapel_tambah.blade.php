@extends('layouts.app')

@section('content')
    <div class="table-card-custom">

        <!-- Header Form -->
        <div class="table-header-control">
            <h4>Tambah Mata Pelajaran</h4>
        </div>

        <!-- Isi Form -->
        <div class="p-4">
            <form action="{{ route('mapel.store') }}" method="POST">
                @csrf

                <!-- Input Nama Mata Pelajaran -->
                <div class="mb-4">
                    <label for="nama_mapel" class="form-label mb-2">
                        Nama Mata Pelajaran
                    </label>

                    <input type="text" class="form-control" id="nama_mapel" name="nama_mapel" required
                        placeholder="Masukkan nama mata pelajaran">
                </div>

                <!-- Pilihan Guru Pengampu -->
                <div class="mb-4">
                    <label for="gurus" class="form-label mb-2">
                        Guru Pengajar
                    </label>

                    <select class="form-select" id="gurus" name="gurus[]" multiple required>

                        @foreach ($gurus as $guru)
                            <option value="{{ $guru->id }}">
                                {{ $guru->nama_guru }}
                            </option>
                        @endforeach

                    </select>

                    <small class="text-muted">
                        Tekan Ctrl untuk memilih lebih dari satu guru.
                    </small>
                </div>

                <!-- Tombol Aksi -->
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('mapel.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                </div>

            </form>
        </div>

    </div>
@endsection