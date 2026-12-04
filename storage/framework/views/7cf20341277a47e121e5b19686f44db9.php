<?php $__env->startSection('content'); ?>
    <div class="table-card-custom">

        <!-- Header Form -->
        <div class="table-header-control">
            <h4>Tambah Jurusan</h4>
        </div>

        <!-- Isi Form -->
        <div class="p-4">
            <form action="<?php echo e(route('jurusan.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <!-- Input Nama Jurusan -->
                <div class="mb-4">
                    <label for="nama_jurusan" class="form-label mb-2">
                        Nama Jurusan
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        id="nama_jurusan"
                        name="nama_jurusan"
                        required
                        placeholder="Masukkan nama jurusan">
                </div>

                <!-- Tombol Aksi -->
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="<?php echo e(route('jurusan.index')); ?>" class="btn btn-secondary">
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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\CRUD\resources\views/pages/jurusan/jurusan_tambah.blade.php ENDPATH**/ ?>