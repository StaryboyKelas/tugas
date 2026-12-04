

<?php $__env->startSection('content'); ?>
    <div class="table-card-custom">

        <!-- Header Form -->
        <div class="table-header-control">
            <h4>Tambah Mata Pelajaran</h4>
        </div>

        <!-- Isi Form -->
        <div class="p-4">
            <form action="<?php echo e(route('mapel.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>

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

                        <?php $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($guru->id); ?>">
                                <?php echo e($guru->nama_guru); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </select>

                    <small class="text-muted">
                        Tekan Ctrl untuk memilih lebih dari satu guru.
                    </small>
                </div>

                <!-- Tombol Aksi -->
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="<?php echo e(route('mapel.index')); ?>" class="btn btn-secondary">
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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\CRUD\resources\views/pages/mapel/mapel_tambah.blade.php ENDPATH**/ ?>