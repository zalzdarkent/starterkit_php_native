<div class="page-inner">
    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
        <div>
            <h3 class="fw-bold mb-3">Profil</h3>
            <h6 class="op-7 mb-2">Selamat datang kembali,
                <strong><?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?></strong>!</h6>
        </div>
        <div class="ms-md-auto py-2 py-md-0">
            <span class="badge bg-success px-3 py-2 fs-6"><i class="fas fa-shield-alt me-1"></i> Mode Basic Auth
                Aktif</span>
        </div>
    </div>

    <!-- Quick Overview Stats -->
    <div class="row">
        <div class="col-sm-6 col-md-4">
            <div class="card card-stats card-round shadow-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-icon">
                            <div class="icon-big text-center icon-primary bubble-shadow-small">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                        <div class="col col-stats ms-3 ms-sm-0">
                            <div class="numbers">
                                <p class="card-category">Status Sesi</p>
                                <h4 class="card-title"><?= htmlspecialchars($_SESSION['user_role'] ?? 'User') ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4">
            <div class="card card-stats card-round shadow-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-icon">
                            <div class="icon-big text-center icon-info bubble-shadow-small">
                                <i class="fas fa-user-check"></i>
                            </div>
                        </div>
                        <div class="col col-stats ms-3 ms-sm-0">
                            <div class="numbers">
                                <p class="card-category">Username</p>
                                <h4 class="card-title"><?= htmlspecialchars($_SESSION['user_username'] ?? 'User') ?>
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4">
            <div class="card card-stats card-round shadow-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-icon">
                            <div class="icon-big text-center icon-success bubble-shadow-small">
                                <i class="fas fa-database"></i>
                            </div>
                        </div>
                        <div class="col col-stats ms-3 ms-sm-0">
                            <div class="numbers">
                                <p class="card-category">Koneksi Database</p>
                                <h4 class="card-title">
                                    <?= isset($koneksi) && $koneksi !== false ? 'Terhubung' : 'Fallback (Demo)' ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Instructions / Starter Kit Information Card -->
    <div class="row mt-3">
        <div class="col-md-12">
            <div class="card card-round shadow-sm">
                <div class="card-header bg-primary text-white rounded-top">
                    <div class="card-title text-white"><i class="fas fa-rocket me-2"></i> Petunjuk Penggunaan Starter
                        Kit</div>
                </div>
                <div class="card-body">
                    <p class="lead">
                        Repositori ini telah dibersihkan dari query dan logika sebelumnya. Sekarang
                        repositori ini berfungsi sebagai <strong>Starter Kit PHP Native</strong> yang siap Anda gunakan
                        untuk membangun aplikasi baru.
                    </p>
                    <hr>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <h5 class="fw-bold text-primary"><i class="fas fa-lock me-2"></i> Sistem Otentikasi</h5>
                            <ul>
                                <li><strong>Auth Middleware:</strong> Terletak pada
                                    <code>config/middleware/auth_middleware.php</code> (Fungsi <code>check_auth()</code>
                                    dan <code>check_admin()</code>).</li>
                                <li><strong>Proses Auth:</strong> Terletak pada <code>actions/auth/ac_auth.php</code>
                                    (Mendukung MySQL <code>password_verify()</code> dan fallback akun demo).</li>
                                <li><strong>Form Login:</strong> Terletak pada <code>login.php</code>.</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h5 class="fw-bold text-primary"><i class="fas fa-database me-2"></i> Database & Modul Baru
                            </h5>
                            <ul>
                                <li><strong>Koneksi Database:</strong> Dikonfigurasi pada
                                    <code>config/db_koneksi.php</code>.</li>
                                <li><strong>Skema Table Users:</strong> Tersedia pada file <code>database.sql</code>.
                                </li>
                                <li><strong>Menambah Modul Baru:</strong> Buat file baru di dalam folder
                                    <code>module/</code> dan tambahkan routenya di <code>index.php</code>.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>