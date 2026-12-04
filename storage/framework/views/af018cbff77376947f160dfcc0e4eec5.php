<?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

    <div class="modal fade" id="modalEdit<?php echo e($key->id); ?>" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <!-- Header Form -->
                <div class="table-header-control">
                    <h4>Edit Kelas</h4>
                </div>

                <!-- Isi Form -->
                <div class="p-4">
                    <form action="<?php echo e(route('kelas.update', $key->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        <!-- Input Nama Kelas -->
                        <div class="mb-4">
                            <label for="nama_kelas<?php echo e($key->id); ?>" class="form-label mb-2">
                                Nama Kelas
                            </label>

                            <input type="text" class="form-control" id="nama_kelas<?php echo e($key->id); ?>" name="nama_kelas"
                                value="<?php echo e($key->nama_kelas); ?>" required placeholder="Masukkan nama kelas (X, XI, XII)">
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

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php /**PATH C:\laragon\www\CRUD\resources\views/pages/kelas/kelas_edit.blade.php ENDPATH**/ ?>