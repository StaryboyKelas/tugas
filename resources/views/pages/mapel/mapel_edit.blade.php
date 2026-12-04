
@foreach ($data as $key)

    <div class="modal fade" id="modalEdit{{ $key->id }}" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <!-- Header Form -->
                <div class="table-header-control">
                    <h4>Edit Mata Pelajaran</h4>
                </div>

                <!-- Isi Form -->
                <div class="p-4">
                    <form action="{{ route('mapel.update', $key->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Input Nama Mata Pelajaran -->
                        <div class="mb-4">
                            <label for="nama_mapel{{ $key->id }}" class="form-label mb-2">
                                Nama Mata Pelajaran
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="nama_mapel{{ $key->id }}"
                                name="nama_mapel"
                                value="{{ $key->nama_mapel }}"
                                required
                                placeholder="Masukkan nama mata pelajaran">
                        </div>

                        <!-- Pilihan Guru Pengajar -->
                        <div class="mb-4">
                            <label for="gurus{{ $key->id }}" class="form-label mb-2">
                                Guru Pengajar
                            </label>

                            <select
                                class="form-select"
                                id="gurus{{ $key->id }}"
                                name="gurus[]"
                                multiple
                                required>

                                @foreach ($gurus as $guru)
                                    <option value="{{ $guru->id }}"
                                        {{ $key->gurus->contains('id', $guru->id) ? 'selected' : '' }}>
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
