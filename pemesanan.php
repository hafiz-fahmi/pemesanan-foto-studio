
<?php

require_once __DIR__ . '/config/koneksi.php';

$services = $pdo->query("SELECT id, name, price, duration FROM services WHERE is_active = 1 ORDER BY name")->fetchAll();

$selectedService = (int)($_GET['layanan'] ?? $_POST['service_id'] ?? 0);

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $name = trim($_POST['customer_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $serviceId = (int)($_POST['service_id'] ?? 0);
    $date = $_POST['booking_date'] ?? '';
    $time = $_POST['booking_time'] ?? '';
    $people = max(1, min(20, (int)($_POST['people_count'] ?? 1)));
    $notes = trim($_POST['notes'] ?? '');

    if ($name === '' || mb_strlen($name) < 3) {
        $errors[] = 'Nama lengkap minimal 3 karakter.';
    }

    if (!preg_match('/^[0-9+\-\s]{9,20}$/', $phone)) {
        $errors[] = 'Nomor WhatsApp tidak valid.';
    }

    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    }

    if ($date === '' || $date < date('Y-m-d')) {
        $errors[] = 'Tanggal booking harus hari ini atau setelahnya.';
    }

    if ($time === '') {
        $errors[] = 'Silakan pilih jam booking.';
    }

    $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ? AND is_active = 1");
    $stmt->execute([$serviceId]);
    $service = $stmt->fetch();

    if (!$service) {
        $errors[] = 'Paket layanan tidak ditemukan.';
    }

    if (!$errors) {
        $code = 'LMR' . date('ymd') . strtoupper(bin2hex(random_bytes(3)));
        $total = (float)$service['price'];

        $insert = $pdo->prepare("INSERT INTO bookings (booking_code, customer_name, phone, email, service_id, booking_date, booking_time, people_count, notes, total_price) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $insert->execute([
            $code,
            $name,
            $phone,
            $email ?: null,
            $serviceId,
            $date,
            $time,
            $people,
            $notes ?: null,
            $total
        ]);

        redirect('cek_pesanan.php?kode=' . urlencode($code) . '&baru=1');
    }
}

site_header('Pemesanan');

?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow">PESAN SESI FOTO</span>

        <h1 class="section-title mt-3">
            Mari abadikan<br><em>cerita Anda.</em>
        </h1>

        <p class="section-description">
            Isi detail pemesanan di bawah ini. Anda tidak perlu membuat akun untuk memesan.
        </p>
    </div>
</section>

<section class="section-padding pt-0">
    <div class="container">
        <div class="row g-5">

            <div class="col-lg-7">
                <div class="form-panel">

                    <?php if ($errors): ?>
                        <div class="alert alert-danger">
                            <strong>Periksa kembali:</strong>

                            <ul class="mb-0 mt-2">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= e($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="post" class="needs-validation" novalidate>

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= e(csrf_token()) ?>"
                        >

                        <div class="form-section-title">
                            <span>01</span>

                            <div>
                                <h5>Informasi Pemesan</h5>
                                <small>Masukkan data yang dapat kami hubungi.</small>
                            </div>
                        </div>

                        <div class="row g-3 mt-2">

                            <div class="col-12">
                                <label class="form-label">Nama Lengkap *</label>

                                <input
                                    type="text"
                                    name="customer_name"
                                    class="form-control form-control-lg"
                                    placeholder="Nama Anda"
                                    value="<?= e($_POST['customer_name'] ?? '') ?>"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Nomor WhatsApp *</label>

                                <input
                                    type="tel"
                                    name="phone"
                                    class="form-control form-control-lg"
                                    placeholder="08xxxxxxxxxx"
                                    value="<?= e($_POST['phone'] ?? '') ?>"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Surel (opsional)</label>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control form-control-lg"
                                    placeholder="nama@email.com"
                                    value="<?= e($_POST['email'] ?? '') ?>"
                                >
                            </div>

                        </div>

                        <hr class="form-divider">

                        <div class="form-section-title">
                            <span>02</span>

                            <div>
                                <h5>Detail Sesi Foto</h5>
                                <small>Pilih paket dan jadwal yang Anda inginkan.</small>
                            </div>
                        </div>

                        <div class="row g-3 mt-2">

                            <div class="col-12">
                                <label class="form-label">Pilih Paket Foto *</label>

                                <select
                                    name="service_id"
                                    class="form-select form-select-lg"
                                    required
                                >
                                    <option value="">Pilih layanan</option>

                                    <?php foreach ($services as $s): ?>
                                        <option
                                            value="<?= (int)$s['id'] ?>"
                                            <?= $selectedService === (int)$s['id'] ? 'selected' : '' ?>
                                        >
                                            <?= e($s['name']) ?> — <?= rupiah($s['price']) ?>
                                        </option>
                                    <?php endforeach; ?>

                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Tanggal Pemesanan *</label>

                                <input
                                    type="date"
                                    name="booking_date"
                                    min="<?= date('Y-m-d') ?>"
                                    class="form-control form-control-lg"
                                    value="<?= e($_POST['booking_date'] ?? '') ?>"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Jam Pemesanan *</label>

                                <select
                                    name="booking_time"
                                    class="form-select form-select-lg"
                                    required
                                >
                                    <option value="">Pilih jam</option>

                                    <?php foreach (['09:00', '10:00', '11:00', '13:00', '14:00', '15:00', '16:00', '17:00'] as $t): ?>
                                        <option
                                            value="<?= $t ?>"
                                            <?= ($_POST['booking_time'] ?? '') === $t ? 'selected' : '' ?>
                                        >
                                            <?= $t ?> WIB
                                        </option>
                                    <?php endforeach; ?>

                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Jumlah Orang</label>

                                <input
                                    type="number"
                                    name="people_count"
                                    min="1"
                                    max="20"
                                    class="form-control form-control-lg"
                                    value="<?= e($_POST['people_count'] ?? '1') ?>"
                                >
                            </div>

                            <div class="col-12">
                                <label class="form-label">Catatan Tambahan</label>

                                <textarea
                                    name="notes"
                                    rows="4"
                                    class="form-control"
                                    placeholder="Contoh: konsep foto, request khusus, dan lainnya..."
                                ><?= e($_POST['notes'] ?? '') ?></textarea>
                            </div>

                        </div>

                        <div class="mt-4">
                            <button class="btn btn-dark btn-lg rounded-pill px-5" type="submit">
                                Kirim Pemesanan <i class="bi bi-arrow-right ms-2"></i>
                            </button>
                        </div>

                        <p class="form-hint mt-3">
                            <i class="bi bi-shield-check me-1"></i>
                            Data Anda hanya digunakan untuk keperluan pemesanan.
                        </p>

                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="booking-aside">

                    <img
                        src="https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=1000"
                        alt="Camera"
                    >

                    <div class="booking-aside-content">
                        <span class="eyebrow text-white-50">
                            THE NILAM EXPERIENCE
                        </span>

                        <h3 class="mt-3">
                            Momen hari ini.<br>Kenangan selamanya.
                        </h3>

                        <ul>
                            <li>
                                <i class="bi bi-check-circle"></i>
                                Proses booking mudah
                            </li>

                            <li>
                                <i class="bi bi-check-circle"></i>
                                Dikonfirmasi oleh admin
                            </li>

                            <li>
                                <i class="bi bi-check-circle"></i>
                                Periksa status dengan kode pemesanan
                            </li>
                        </ul>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<?php site_footer(); ?>