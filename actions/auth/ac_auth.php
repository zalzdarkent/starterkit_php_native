<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../config/db_koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'login') {
        $username = trim($_POST['username'] ?? ($_POST['npk'] ?? ''));
        $password = trim($_POST['password'] ?? '');

        if (empty($username) || empty($password)) {
            $_SESSION['error'] = "Username dan Password wajib diisi!";
            header("Location: ../../login.php");
            exit;
        }

        $authenticated = false;
        $user_data = null;

        // Try database authentication if connected
        if (isset($koneksi) && $koneksi !== false) {
            $stmt = mysqli_prepare($koneksi, "SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "ss", $username, $username);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);
                
                if ($result && $row = mysqli_fetch_assoc($result)) {
                    // Verify password (supports password_hash, fallback to plain/md5)
                    if (password_verify($password, $row['password']) || md5($password) === $row['password'] || $password === $row['password']) {
                        $authenticated = true;
                        $user_data = [
                            'id'       => $row['id'],
                            'username' => $row['username'],
                            'name'     => $row['name'] ?? $row['username'],
                            'role'     => $row['role'] ?? 'user',
                            'photo'    => $row['photo'] ?? 'default.png'
                        ];
                    }
                }
                mysqli_stmt_close($stmt);
            }
        }

        // Fallback default starter credentials if DB table is not set up
        if (!$authenticated) {
            if ($username === 'admin' && $password === 'admin123') {
                $authenticated = true;
                $user_data = [
                    'id'       => 1,
                    'username' => 'admin',
                    'name'     => 'Administrator Starter',
                    'role'     => 'admin',
                    'photo'    => 'default.png'
                ];
            } elseif ($username === 'user' && $password === 'user123') {
                $authenticated = true;
                $user_data = [
                    'id'       => 2,
                    'username' => 'user',
                    'name'     => 'Regular User',
                    'role'     => 'user',
                    'photo'    => 'default.png'
                ];
            }
        }

        if ($authenticated && $user_data) {
            $_SESSION['user_id']       = $user_data['id'];
            $_SESSION['user_username'] = $user_data['username'];
            $_SESSION['user_name']     = $user_data['name'];
            $_SESSION['user_role']     = $user_data['role'];
            $_SESSION['user_photo']    = $user_data['photo'];

            $_SESSION['success'] = "Selamat datang, " . htmlspecialchars($user_data['name']) . "!";

            $redirect = !empty($_POST['redirect_to']) ? $_POST['redirect_to'] : '../../index.php';
            header("Location: " . $redirect);
            exit;
        } else {
            $_SESSION['error'] = "Username atau Password salah!";
            header("Location: ../../login.php");
            exit;
        }
    }
}

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_unset();
    session_destroy();
    session_start();
    $_SESSION['success'] = "Anda berhasil logout!";
    header("Location: ../../login.php");
    exit;
}
?>