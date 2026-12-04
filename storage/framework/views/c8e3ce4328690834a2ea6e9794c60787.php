

<?php $__env->startSection('content'); ?>
    <div class="table-card-custom">

        <!-- Header Form -->
        <div class="table-header-control">
            <h4>Tambah Guru</h4>
        </div>

        <!-- Isi Form -->
        <div class="p-4">
            <form action="<?php echo e(route('guru.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>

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
                    <a href="<?php echo e(route('guru.index')); ?>" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                </div>

            </form>
        </div>

    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\CRUD\resources\views/pages/guru/guru_tambah.blade.php ENDPATH**/ ?>