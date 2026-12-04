

<?php $__env->startSection('content'); ?>
    <div class="table-card-custom">

        <!-- Header Form -->
        <div class="table-header-control">
            <h4>Tambah Siswa</h4>
        </div>

        <!-- Isi Form -->
        <div class="p-4">
            <form action="<?php echo e(route('siswa.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>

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
                        <?php $__currentLoopData = $jurusans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jurusan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($jurusan->id); ?>">
                                <?php echo e($jurusan->nama_jurusan); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <!-- Pilih Kelas -->
                <div class="mb-4">
                    <label for="kelas_id" class="form-label mb-2">
                        Kelas
                    </label>

                    <select class="form-select" id="kelas_id" name="kelas_id" required>
                        <option value="">Pilih Kelas</option>
                        <?php $__currentLoopData = $kelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($k->id); ?>">
                                <?php echo e($k->nama_kelas); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <!-- Tombol Aksi -->
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="<?php echo e(route('siswa.index')); ?>" class="btn btn-secondary">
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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\CRUD\resources\views/pages/siswa/siswa_tambah.blade.php ENDPATH**/ ?>