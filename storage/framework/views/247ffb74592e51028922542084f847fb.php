<?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

    <div class="modal fade" id="modalEdit<?php echo e($key->id); ?>" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <!-- Header Form -->
                <div class="table-header-control">
                    <h4>Edit Guru</h4>
                </div>

                <!-- Isi Form -->
                <div class="p-4">
                    <form action="<?php echo e(route('guru.update', $key->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        <!-- Input NIP -->
                        <div class="mb-4">
                            <label for="nip<?php echo e($key->id); ?>" class="form-label mb-2">
                                NIP
                            </label>

                            <input type="text" class="form-control" id="nip<?php echo e($key->id); ?>" name="nip"
                                value="<?php echo e($key->nip); ?>" required pattern="[0-9]{18}" maxlength="18" minlength="18"
                                title="NIP harus terdiri dari 18 angka" placeholder="Masukkan NIP">
                        </div>

                        <!-- Input Nama Guru -->
                        <div class="mb-4">
                            <label for="nama_guru<?php echo e($key->id); ?>" class="form-label mb-2">
                                Nama Guru
                            </label>

                            <input type="text" class="form-control" id="nama_guru<?php echo e($key->id); ?>" name="nama_guru"
                                value="<?php echo e($key->nama_guru); ?>" placeholder="Masukkan nama guru">
                        </div>

                        <!-- Input Jenis Kelamin -->
                        <div class="mb-4">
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

                        <!-- Input Alamat -->
                        <div class="mb-4">
                            <label for="alamat<?php echo e($key->id); ?>" class="form-label mb-2">
                                Alamat
                            </label>

                            <textarea class="form-control" id="alamat<?php echo e($key->id); ?>" name="alamat" rows="3" required
                                placeholder="Masukkan alamat guru"><?php echo e($key->alamat); ?></textarea>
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

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php /**PATH C:\laragon\www\CRUD\resources\views/pages/guru/guru_edit.blade.php ENDPATH**/ ?>