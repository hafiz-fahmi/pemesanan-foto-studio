
<?php

require_once __DIR__ . '/../config/koneksi.php';

if (!empty($_SESSION['admin_id'])) {
    redirect('dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);

    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {

        session_regenerate_id(true);

        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];

        redirect('dashboard.php');
    }

    $error = 'Username atau password yang Anda masukkan salah.';
}

?>

<!doctype html>
<html lang="id">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Masuk Admin | NILAM FOTO STUDIO</title>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <link href="../assets/css/style.css" rel="stylesheet">

</head>

<body class="login-page">

    <div class="login-image">

        <div class="login-image-overlay">

            <a class="brand-mark text-white" href="../index.php">
                NILAM FOTO STUDIO<span>.</span>
            </a>

            <div class="login-quote">

                <span class="eyebrow text-white-50">
                    HALAMAN PENGELOLAAN ADMIN
                </span>

                <h1>
                    Setiap bingkai<br>
                    memiliki cerita.
                </h1>

                <p>
                    Kelola pemesanan dan layanan studio Anda dari satu tempat.
                </p>

            </div>

            <small>© NILAM FOTO STUDIO</small>

        </div>

    </div>

    <div class="login-form-side">

        <div class="login-form-box">

            <a
                class="brand-mark d-lg-none mb-5 d-inline-block"
                href="../index.php"
            >
                NILAM<span>.</span>
            </a>

            <span class="eyebrow">
                SELAMAT DATANG KEMBALI
            </span>

            <h2 class="login-title mt-3">
                Login <em>Admin.</em>
            </h2>

            <p class="text-muted mb-4">
                Masuk untuk mengelola kegiatan studio.
            </p>

            <?php if ($error): ?>

                <div class="alert alert-danger">
                    <?= e($error) ?>
                </div>

            <?php endif; ?>

            <?php show_flash(); ?>

            <form method="post">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e(csrf_token()) ?>"
                >

                <div class="mb-3">

                    <label class="form-label">
                        Username
                    </label>

                    <input
                        class="form-control form-control-lg"
                        type="text"
                        name="username"
                        placeholder="Masukkan username"
                        autocomplete="username"
                        required
                        autofocus
                    >

                </div>

                <div class="mb-4">

                    <label class="form-label">
                        Password
                    </label>

                    <div class="password-wrap">

                        <input
                            class="form-control form-control-lg"
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            data-toggle-password="password"
                        >
                            <i class="bi bi-eye"></i>
                        </button>

                    </div>

                </div>

                <button
                    class="btn btn-dark btn-lg rounded-pill w-100"
                    type="submit"
                >
                    Masuk ke Panel Admin
                    <i class="bi bi-arrow-right ms-2"></i>
                </button>

            </form>

            <a
                href="../index.php"
                class="back-link mt-4 d-inline-block"
            >
                <i class="bi bi-arrow-left me-2"></i>
                Kembali ke halaman utama
            </a>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="../assets/js/script.js"></script>

</body>

</html>
