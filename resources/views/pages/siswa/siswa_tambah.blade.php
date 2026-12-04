@extends('layouts.app')

@section('content')
    <div class="table-card-custom">

        <!-- Header Form -->
        <div class="table-header-control">
            <h4>Tambah Siswa</h4>
        </div>

        <!-- Isi Form -->
        <div class="p-4">
            <form action="{{ route('siswa.store') }}" method="POST">
                @csrf

                <!-- Input NISN -->
                <div class="mb-4">
                    <label for="nisn" class="form-label mb-2">
                        NISN
                    </label>

                    <input type="text" class="form-control" id="nisn" name="nisn" maxlength="10" pattern="[0-9]{10}"
                        required placeholder="Masukkan NISN">
                </div>

                <!-- Input Nama Siswa -->
                <div class="mb-4">
                    <label for="nama" class="form-label mb-2">
                        Nama Siswa
                    </label>

                    <input type="text" class="form-control" id="nama" name="nama" required
                        placeholder="Masukkan nama siswa">
                </div>

                <!-- Input Jenis Kelamin -->
                <div class="mb-4">
                    <label for="jenis_kelamin" class="form-label mb-2">
                        Jenis Kelamin
                    </label>

                    <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>

                <!-- Pilih Jurusan -->
                <div class="mb-4">
                    <label for="jurusan_id" class="form-label mb-2">
                        Jurusan
                    </label>

                    <select class="form-select" id="jurusan_id" name="jurusan_id" required>
                        <option value="">Pilih Jurusan</option>
                        @foreach ($jurusans as $jurusan)
                            <option value="{{ $jurusan->id }}">
                                {{ $jurusan->nama_jurusan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Pilih Kelas -->
                <div class="mb-4">
                    <label for="kelas_id" class="form-label mb-2">
                        Kelas
                    </label>

                    <select class="form-select" id="kelas_id" name="kelas_id" required>
                        <option value="">Pilih Kelas</option>
                        @foreach ($kelas as $k)
                            <option value="{{ $k->id }}">
                                {{ $k->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Tombol Aksi -->
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('siswa.index') }}" class="btn btn-secondary">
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