@extends('layouts.app')

@section('content')
    <div class="table-card-custom">

        <!-- Header Form -->
        <div class="table-header-control">
            <h4>Tambah Guru</h4>
        </div>

        <!-- Isi Form -->
        <div class="p-4">
            <form action="{{ route('guru.store') }}" method="POST">
                @csrf

                <!-- Input NIP -->
                <div class="mb-4">
                    <label for="nip" class="form-label mb-2">
                        NIP
                    </label>

                    <input type="text" class="form-control" id="nip" name="nip" required pattern="[0-9]{18}" maxlength="18"
                        minlength="18" title="NIP harus terdiri dari 18 angka" placeholder="Masukkan NIP">
                </div>

                <!-- Input Nama Guru -->
                <div class="mb-4">
                    <label for="nama_guru" class="form-label mb-2">
                        Nama Guru
                    </label>

                    <input type="text" class="form-control" id="nama_guru" name="nama_guru" required
                        placeholder="Masukkan nama guru">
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

                <!-- Input Alamat -->
                <div class="mb-4">
                    <label for="alamat" class="form-label mb-2">
                        Alamat
                    </label>

                    <textarea class="form-control" id="alamat" name="alamat" rows="3" required
                        placeholder="Masukkan alamat guru"></textarea>
                </div>

                <!-- Tombol Aksi -->
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('guru.index') }}" class="btn btn-secondary">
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