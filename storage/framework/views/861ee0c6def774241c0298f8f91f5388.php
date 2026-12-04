<?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

    <div class="modal fade" id="modalEdit<?php echo e($key->id); ?>" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <!-- Header Form -->
                <div class="table-header-control">
                    <h4>Edit Siswa</h4>
                </div>

                <!-- Isi Form -->
                <div class="p-4">
                    <form action="<?php echo e(route('siswa.update', $key->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        <!-- Input NISN -->
                        <div class="mb-3">
                            <label for="nisn<?php echo e($key->id); ?>" class="form-label mb-2">
                                NISN
                            </label>

                            <input type="text" class="form-control" id="nisn<?php echo e($key->id); ?>" name="nisn"
                                value="<?php echo e($key->nisn); ?>" maxlength="10" required placeholder="Masukkan NISN">
                        </div>

                        <!-- Input Nama Siswa -->
                        <div class="mb-3">
                            <label for="nama<?php echo e($key->id); ?>" class="form-label mb-2">
                                Nama Siswa
                            </label>

                            <input type="text" class="form-control" id="nama<?php echo e($key->id); ?>" name="nama"
                                value="<?php echo e($key->nama); ?>" required placeholder="Masukkan nama siswa">
                        </div>

                        <!-- Pilih Jenis Kelamin -->
                        <div class="mb-3">
                            <label for="jenis_kelamin<?php echo e($key->id); ?>" class="form-label mb-2">
                                Jenis Kelamin
                            </label>

                            <select class="form-select" id="jenis_kelamin<?php echo e($key->id); ?>" name="jenis_kelamin" required>

                                <option value="Laki-laki" <?php echo e($key->jenis_kelamin == 'Laki-laki' ? 'selected' : ''); ?>>
                                    Laki-laki
                                </option>

                                <option value="Perempuan" <?php echo e($key->jenis_kelamin == 'Perempuan' ? 'selected' : ''); ?>>
                                    Perempuan
                                </option>
                            </select>
                        </div>

                        <!-- Pilih Jurusan -->
                        <div class="mb-3">
                            <label for="jurusan_id<?php echo e($key->id); ?>" class="form-label mb-2">
                                Jurusan
                            </label>

                            <select class="form-select" id="jurusan_id<?php echo e($key->id); ?>" name="jurusan_id" required>

                                <?php $__currentLoopData = $jurusans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jurusan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($jurusan->id); ?>" <?php echo e($key->jurusan_id == $jurusan->id ? 'selected' : ''); ?>>
                                        <?php echo e($jurusan->nama_jurusan); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <!-- Pilih Kelas -->
                        <div class="mb-4">
                            <label for="kelas_id<?php echo e($key->id); ?>" class="form-label mb-2">
                                Kelas
                            </label>

                            <select class="form-select" id="kelas_id<?php echo e($key->id); ?>" name="kelas_id" required>

                                <?php $__currentLoopData = $kelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($k->id); ?>" <?php echo e($key->kelas_id == $k->id ? 'selected' : ''); ?>>
                                        <?php echo e($k->nama_kelas); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php /**PATH C:\laragon\www\CRUD\resources\views/pages/siswa/siswa_edit.blade.php ENDPATH**/ ?>