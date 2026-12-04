
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Jakarta');

$host = 'localhost';
$dbname = 'db_nilam_foto_studio';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    exit(
        'Koneksi database gagal. Pastikan database db_nilam_foto_studio sudah di-import melalui phpMyAdmin. Detail: '
        . htmlspecialchars($e->getMessage())
    );
}

function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function rupiah($value): string
{
    return 'Rp ' . number_format((float)$value, 0, ',', '.');
}

function redirect(string $url): never
{
    header("Location: {$url}");
    exit;
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function show_flash(): void
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        $allowed = ['success', 'danger', 'warning', 'info'];
        $type = in_array($flash['type'], $allowed, true) ? $flash['type'] : 'info';

        echo '<div class="alert alert-' . $type . ' alert-dismissible fade show shadow-sm" role="alert">'
            . e($flash['message']) .
            '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';

        unset($_SESSION['flash']);
    }
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';

    if (!$token || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        exit('Permintaan tidak valid. Silakan kembali dan coba lagi.');
    }
}

function admin_only(): void
{
    if (empty($_SESSION['admin_id'])) {
        set_flash('warning', 'Silakan login sebagai admin terlebih dahulu.');
        redirect('login.php');
    }
}

function site_header(string $title = 'NILAM FOTO STUDIO', string $active = ''): void
{
    $pageTitle = e($title);
    $homeClass = $active === 'home' ? 'active' : '';
    $serviceClass = $active === 'layanan' ? 'active' : '';

    echo <<<HTML
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{$pageTitle} | NILAM FOTO STUDIO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light site-nav sticky-top">
    <div class="container">
        <a class="navbar-brand brand-mark" href="index.php">
            NILAM FOTO STUDIO
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                <li class="nav-item"><a class="nav-link {$homeClass}" href="index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {$serviceClass}" href="layanan.php">Layanan</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#tentang">Tentang</a></li>
                <li class="nav-item"><a class="nav-link" href="cek_pesanan.php">Cek Pesanan</a></li>
                <li class="nav-item ms-lg-2"><a class="btn btn-dark rounded-pill px-4" href="pemesanan.php">Pesan Sesi Foto <i class="bi bi-arrow-up-right ms-1"></i></a></li>
            </ul>
        </div>
    </div>
</nav>
<main>
HTML;
}

function site_footer(): void
{
    echo <<<HTML
</main>
<footer class="site-footer">
    <div class="container py-5">
        <div class="row g-4 align-items-start">
            <div class="col-lg-5">
                <a class="brand-mark text-white" href="index.php">
                    NILAM FOTO STUDIO
                </a>
                <p class="footer-muted mt-3 mb-0">Mengabadikan cerita, menghadirkan kenangan yang bertahan selamanya.</p>
            </div>
            <div class="col-6 col-lg-3">
                <h6 class="text-white mb-3">Jelajahi</h6>
                <a class="footer-link" href="layanan.php">Layanan Foto</a>
                <a class="footer-link" href="pemesanan.php">Pemesanan</a>
                <a class="footer-link" href="cek_pesanan.php">Cek Pesanan</a>
            </div>
            <div class="col-6 col-lg-4">
                <h6 class="text-white mb-3">Hubungi Kami</h6>
                <p class="footer-muted mb-2"><i class="bi bi-whatsapp me-2"></i> 082310367323</p>
                <p class="footer-muted mb-2"><i class="bi bi-geo-alt me-2"></i> Indonesia</p>
                <a class="footer-link mt-2" href="admin/login.php">Masuk Admin</a>
            </div>
        </div>
        <div class="footer-bottom mt-5 pt-4">© <span id="year"></span> NILAM FOTO STUDIO. All rights reserved.</div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
HTML;
}

function admin_header(string $title, string $active = ''): void
{
    $pageTitle = e($title);
    $adminName = e($_SESSION['admin_name'] ?? 'Administrator');

    $links = [
        'dashboard' => ['dashboard.php', 'grid-1x2', 'Dasbor'],
        'pesanan' => ['pesanan.php', 'calendar-check', 'Data Pesanan'],
        'layanan' => ['layanan.php', 'camera', 'Layanan Foto'],
    ];

    echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>' . $pageTitle . ' | Admin Nilam Foto Studio</title>';

    echo '<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet"><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"><link href="../assets/css/style.css" rel="stylesheet"></head><body class="admin-body">';

    echo '<aside class="admin-sidebar">
        <a class="brand-mark text-white d-block mb-5" href="dashboard.php">
            NILAM FOTO STUDIO
        </a>
        <div class="sidebar-label">MENU UTAMA</div>';

    foreach ($links as $key => $link) {
        echo '<a class="sidebar-link ' . ($active === $key ? 'active' : '') . '" href="' . $link[0] . '"><i class="bi bi-' . $link[1] . '"></i>' . $link[2] . '</a>';
    }

    echo '<div class="sidebar-bottom">
        <div class="sidebar-label">AKUN</div>
        <a class="sidebar-link" href="../index.php" target="_blank"><i class="bi bi-box-arrow-up-right"></i>Lihat Situs</a>
        <a class="sidebar-link" href="logout.php"><i class="bi bi-box-arrow-right"></i>Keluar</a>
    </div></aside>';

    echo '<div class="admin-main">
        <header class="admin-topbar">
            <div>
                <div class="small text-muted">NILAM FOTO STUDIO / ADMIN</div>
                <h5 class="mb-0 mt-1">' . $pageTitle . '</h5>
            </div>
            <div class="admin-user">
                <span class="admin-avatar"><i class="bi bi-person"></i></span>
                <span class="d-none d-sm-inline">' . $adminName . '</span>
            </div>
        </header>
        <div class="admin-content">';

    show_flash();
}

function admin_footer(): void
{
    echo '</div></div><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script><script src="../assets/js/script.js"></script></body></html>';
}
