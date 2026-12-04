@foreach ($data as $key)

    <div class="modal fade" id="modalEdit{{ $key->id }}" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <!-- Header Form -->
                <div class="table-header-control">
                    <h4>Edit Siswa</h4>
                </div>

                <!-- Isi Form -->
                <div class="p-4">
                    <form action="{{ route('siswa.update', $key->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Input NISN -->
                        <div class="mb-3">
                            <label for="nisn{{ $key->id }}" class="form-label mb-2">
                                NISN
                            </label>

                            <input type="text" class="form-control" id="nisn{{ $key->id }}" name="nisn"
                                value="{{ $key->nisn }}" maxlength="10" required placeholder="Masukkan NISN">
                        </div>

                        <!-- Input Nama Siswa -->
                        <div class="mb-3">
                            <label for="nama{{ $key->id }}" class="form-label mb-2">
                                Nama Siswa
                            </label>

                            <input type="text" class="form-control" id="nama{{ $key->id }}" name="nama"
                                value="{{ $key->nama }}" required placeholder="Masukkan nama siswa">
                        </div>

                        <!-- Pilih Jenis Kelamin -->
                        <div class="mb-3">
                            <label for="jenis_kelamin{{ $key->id }}" class="form-label mb-2">
                                Jenis Kelamin
                            </label>

                            <select class="form-select" id="jenis_kelamin{{ $key->id }}" name="jenis_kelamin" required>

                                <option value="Laki-laki" {{ $key->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>

                                <option value="Perempuan" {{ $key->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>
                                    Perempuan
                                </option>
                            </select>
                        </div>

                        <!-- Pilih Jurusan -->
                        <div class="mb-3">
                            <label for="jurusan_id{{ $key->id }}" class="form-label mb-2">
                                Jurusan
                            </label>

                            <select class="form-select" id="jurusan_id{{ $key->id }}" name="jurusan_id" required>

                                @foreach ($jurusans as $jurusan)
                                    <option value="{{ $jurusan->id }}" {{ $key->jurusan_id == $jurusan->id ? 'selected' : '' }}>
                                        {{ $jurusan->nama_jurusan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Pilih Kelas -->
                        <div class="mb-4">
                            <label for="kelas_id{{ $key->id }}" class="form-label mb-2">
                                Kelas
                            </label>

                            <select class="form-select" id="kelas_id{{ $key->id }}" name="kelas_id" required>

                                @foreach ($kelas as $k)
                                    <option value="{{ $k->id }}" {{ $key->kelas_id == $k->id ? 'selected' : '' }}>
                                        {{ $k->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </button>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>

    </div>

@endforeach