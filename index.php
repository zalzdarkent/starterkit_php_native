<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once(__DIR__ . "/config/db_koneksi.php");
include_once(__DIR__ . "/config/middleware/auth_middleware.php");
check_auth();
?>
<!DOCTYPE html>
<html lang="en">

<?php
include("components/fragments/head.php");
?>

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <?php
        include("components/ui/sidebar.php");
        ?>
        <!-- End Sidebar -->

        <div class="main-panel">
            <div class="main-header">
                <div class="main-header-logo">
                    <!-- Logo Header -->
                    <?php
                    include("components/ui/logo.php");
                    ?>
                    <!-- End Logo Header -->
                </div>
                <!-- Navbar Header -->
                <?php
                include("components/ui/navbar.php");
                ?>
                <!-- End Navbar -->
            </div>

            <!-- Script JS -->
            <?php
            include("components/fragments/script.php");
            ?>
            <!-- End script JS -->

            <div class="container">
                <!-- content -->
                <?php
                $page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

                $routes = [
                    'dashboard' => 'module/md_dashboard.php',
                    'profile' => 'module/md_profile.php',
                ];

                if (array_key_exists($page, $routes)) {
                    $file = $routes[$page];
                } else {
                    $file = "module/md_" . $page . ".php";
                }

                if (file_exists($file)) {
                    include($file);
                } else {
                    echo "<div class='page-inner'><div class='alert alert-danger shadow-sm rounded-3 mt-4'>
                            <h4 class='fw-bold mb-1'><i class='fas fa-exclamation-circle me-2'></i>Halaman Tidak Ditemukan</h4>
                            <p class='mb-0'>Halaman <strong>" . htmlspecialchars($page) . "</strong> belum dibuat.</p>
                          </div></div>";
                }
                ?>
                <!-- End content -->
            </div>

            <!-- footer -->
            <?php
            include("components/ui/footer.php");
            ?>
            <!-- End footer -->
        </div>
    </div>

    <script>
    $(document).ready(function() {
        // Logout Handler
        $('#logoutBtn').on('click', function(e) {
            e.preventDefault();
            swal({
                title: 'Apakah anda yakin?',
                text: "Sesi anda akan segera berakhir!",
                type: 'warning',
                buttons: {
                    cancel: {
                        visible: true,
                        text: 'Tidak, tetap disini',
                        className: 'btn btn-danger'
                    },
                    confirm: {
                        text: 'Ya, Logout!',
                        className: 'btn btn-success'
                    }
                }
            }).then((willLogout) => {
                if (willLogout) {
                    window.location.href = 'actions/auth/ac_auth.php?action=logout';
                }
            });
        });

        // Flash message notification
        <?php if (isset($_SESSION['success'])): ?>
            $.notify({
                icon: 'fas fa-check-circle',
                title: 'Sukses',
                message: '<?= $_SESSION['success'] ?>',
            }, {
                type: 'success',
                placement: { from: "top", align: "right" },
                time: 1000,
            });
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            $.notify({
                icon: 'fas fa-exclamation-triangle',
                title: 'Peringatan',
                message: '<?= $_SESSION['error'] ?>',
            }, {
                type: 'danger',
                placement: { from: "top", align: "right" },
                time: 1000,
            });
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
    });
    </script>
</body>

</html>
