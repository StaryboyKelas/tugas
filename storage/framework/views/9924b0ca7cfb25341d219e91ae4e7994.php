<div class="sidebar-wrapper" id="sidebar">
    <!-- Brand Logo / Identity -->
    <a href="index.html" class="sidebar-brand">
        <i class="bi bi-asterisk"></i>
        <span>Spark Admin</span>
    </a>

    <!-- Navigation Menu -->
    <div class="flex-grow-1 overflow-y-auto">
        <!-- Group: Menu -->
        <div class="sidebar-menu-section">
            <div class="sidebar-menu-title">Menu</div>
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="/" class="sidebar-menu-link <?php echo e(request()->is('/') ? 'active' : ''); ?>" id="menu-overview" title="Overview">
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Group: Components -->
        <div class="sidebar-menu-section">
            <div class="sidebar-menu-title">Components</div>
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="/jurusan" class="sidebar-menu-link <?php echo e(Request::is('jurusan') ? 'active' : ''); ?>" id="menu-jurusan" title="Jurusan">
                        <i class="bi bi-diagram-3-fill"></i>
                        <span>Jurusan</span>
                    </a>
                </li>

                <li class="sidebar-menu-item">
                    <a href="/kelas" class="sidebar-menu-link <?php echo e(Request::is('kelas') ? 'active' : ''); ?>" id="menu-kelas" title="Kelas">
                        <i class="bi bi-easel-fill"></i>
                        <span>Kelas</span>
                    </a>
                </li>

                <li class="sidebar-menu-item">
                    <a href="/guru" class="sidebar-menu-link <?php echo e(Request::is('guru') ? 'active' : ''); ?>" id="menu-guru" title="Guru">
                        <i class="bi bi-person-badge-fill"></i>
                        <span>Guru</span>
                    </a>
                </li>

                <li class="sidebar-menu-item">
                    <a href="/siswa" class="sidebar-menu-link <?php echo e(Request::is('siswa') ? 'active' : ''); ?>" id="menu-siswa" title="Siswa">
                        <i class="bi bi-people-fill"></i>
                        <span>Siswa</span>
                    </a>
                </li>

                <li class="sidebar-menu-item">
                    <a href="/mapel" class="sidebar-menu-link <?php echo e(Request::is('mapel') ? 'active' : ''); ?>" id="menu-jadwal" title="Jadwal">
                        <i class="bi bi-calendar-week-fill"></i>
                        <span>Mata Pelajaran</span>
                    </a>
                </li>
            </ul>
        </div>

    </div>

    <!-- Sidebar Profile Card (Dynamic Footer) -->
    <div class="sidebar-profile">
        <img src="assets/images/avatar.png" alt="Administrator" class="sidebar-profile-img"
            onerror="this.src='https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=256&auto=format&fit=crop'">
        <div class="sidebar-profile-info">
            <div class="sidebar-profile-name">Administrator</div>
            <div class="sidebar-profile-email">admin@email.com</div>
        </div>
    </div>
</div><?php /**PATH C:\laragon\www\CRUD\resources\views/layouts/sidebar.blade.php ENDPATH**/ ?>