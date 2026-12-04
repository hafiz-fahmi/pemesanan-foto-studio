
<?php

require_once __DIR__ . '/../config/koneksi.php';

admin_only();

$total = (int)$pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();

$waiting = (int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'Menunggu'")->fetchColumn();

$confirmed = (int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'Dikonfirmasi'")->fetchColumn();

$revenue = (float)$pdo->query("SELECT COALESCE(SUM(total_price),0) FROM bookings WHERE status IN ('Dikonfirmasi','Selesai')")->fetchColumn();

$recent = $pdo->query("SELECT b.*, s.name AS service_name FROM bookings b JOIN services s ON s.id=b.service_id ORDER BY b.created_at DESC LIMIT 7")->fetchAll();

admin_header('Dasbor', 'dashboard');

?>

<div class="admin-welcome">
    <div>
        <span class="eyebrow">RINGKASAN</span>

        <h2 class="mt-2">
            Selamat datang, <?= e($_SESSION['admin_name']) ?>.
        </h2>

        <p class="text-muted mb-0">
            Berikut ringkasan aktivitas pemesanan NILAM FOTO STUDIO.
        </p>
    </div>

    <a href="pesanan.php" class="btn btn-dark rounded-pill px-4">
        Kelola Pesanan
        <i class="bi bi-arrow-right ms-1"></i>
    </a>
</div>

<div class="row g-3 mt-3">

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-calendar2-check"></i>
            </div>

            <small>Jumlah Pesanan</small>

            <h3><?= $total ?></h3>

            <span>Semua pemesanan</span>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon stat-icon-gold">
                <i class="bi bi-hourglass-split"></i>
            </div>

            <small>Menunggu</small>

            <h3><?= $waiting ?></h3>

            <span>Perlu diperiksa</span>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon stat-icon-green">
                <i class="bi bi-check2-circle"></i>
            </div>

            <small>Dikonfirmasi</small>

            <h3><?= $confirmed ?></h3>

            <span>Pesanan dikonfirmasi</span>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon stat-icon-dark">
                <i class="bi bi-wallet2"></i>
            </div>

            <small>Perkiraan Pendapatan</small>

            <h3 class="revenue-number">
                <?= rupiah($revenue) ?>
            </h3>

            <span>Pesanan dikonfirmasi dan selesai</span>
        </div>
    </div>

</div>

<div class="admin-card mt-4">

    <div class="admin-card-header">
        <div>
            <h5>Pesanan Terbaru</h5>

            <p>Daftar pemesanan yang baru masuk.</p>
        </div>

        <a href="pesanan.php" class="text-link">
            Lihat semua
            <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="table-responsive">

        <table class="table admin-table align-middle">

            <thead>
                <tr>
                    <th>KODE</th>
                    <th>PELANGGAN</th>
                    <th>LAYANAN</th>
                    <th>TANGGAL</th>
                    <th>STATUS</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($recent as $r): ?>

                    <tr>
                        <td class="fw-semibold">
                            <?= e($r['booking_code']) ?>
                        </td>

                        <td>
                            <?= e($r['customer_name']) ?>

                            <small class="d-block text-muted">
                                <?= e($r['phone']) ?>
                            </small>
                        </td>

                        <td>
                            <?= e($r['service_name']) ?>
                        </td>

                        <td>
                            <?= date('d M Y', strtotime($r['booking_date'])) ?>
                        </td>

                        <td>
                            <span class="status-pill status-<?= strtolower($r['status']) ?>">
                                <?= e($r['status']) ?>
                            </span>
                        </td>
                    </tr>

                <?php endforeach; ?>

                <?php if (!$recent): ?>

                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Belum ada pesanan masuk.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php admin_footer(); ?>
