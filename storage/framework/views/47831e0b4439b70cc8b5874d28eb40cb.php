
<?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

    <div class="modal fade" id="modalEdit<?php echo e($key->id); ?>" tabindex="-1"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <!-- Header Form -->
                <div class="table-header-control">
                    <h4>Edit Jurusan</h4>
                </div>

                <!-- Isi Form -->
                <div class="p-4">
                    <form action="<?php echo e(route('jurusan.update', $key->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        <!-- Input Nama Jurusan -->
                        <div class="mb-4">
                            <label for="nama_jurusan<?php echo e($key->id); ?>" class="form-label mb-2">
                                Nama Jurusan
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="nama_jurusan<?php echo e($key->id); ?>"
                                name="nama_jurusan"
                                value="<?php echo e($key->nama_jurusan); ?>"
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

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php /**PATH C:\laragon\www\CRUD\resources\views/pages/jurusan/jurusan_edit.blade.php ENDPATH**/ ?>