
<?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

    <div class="modal fade" id="modalEdit<?php echo e($key->id); ?>" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <!-- Header Form -->
                <div class="table-header-control">
                    <h4>Edit Mata Pelajaran</h4>
                </div>

                <!-- Isi Form -->
                <div class="p-4">
                    <form action="<?php echo e(route('mapel.update', $key->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        <!-- Input Nama Mata Pelajaran -->
                        <div class="mb-4">
                            <label for="nama_mapel<?php echo e($key->id); ?>" class="form-label mb-2">
                                Nama Mata Pelajaran
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="nama_mapel<?php echo e($key->id); ?>"
                                name="nama_mapel"
                                value="<?php echo e($key->nama_mapel); ?>"
                                required
                                placeholder="Masukkan nama mata pelajaran">
                        </div>

                        <!-- Pilihan Guru Pengajar -->
                        <div class="mb-4">
                            <label for="gurus<?php echo e($key->id); ?>" class="form-label mb-2">
                                Guru Pengajar
                            </label>

                            <select
                                class="form-select"
                                id="gurus<?php echo e($key->id); ?>"
                                name="gurus[]"
                                multiple
                                required>

                                <?php $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($guru->id); ?>"
                                        <?php echo e($key->gurus->contains('id', $guru->id) ? 'selected' : ''); ?>>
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

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php /**PATH C:\laragon\www\CRUD\resources\views/pages/mapel/mapel_edit.blade.php ENDPATH**/ ?>