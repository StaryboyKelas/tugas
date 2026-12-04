
@foreach ($data as $key)

    <div class="modal fade" id="modalEdit{{ $key->id }}" tabindex="-1"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <!-- Header Form -->
                <div class="table-header-control">
                    <h4>Edit Jurusan</h4>
                </div>

                <!-- Isi Form -->
                <div class="p-4">
                    <form action="{{ route('jurusan.update', $key->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Input Nama Jurusan -->
                        <div class="mb-4">
                            <label for="nama_jurusan{{ $key->id }}" class="form-label mb-2">
                                Nama Jurusan
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="nama_jurusan{{ $key->id }}"
                                name="nama_jurusan"
                                value="{{ $key->nama_jurusan }}"
                                required
                                placeholder="Masukkan nama jurusan">
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="button" class="btn btn-secondary"
                                data-bs-dismiss="modal">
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
