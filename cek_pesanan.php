
<?php

require_once __DIR__ . '/config/koneksi.php';

$booking = null;
$searched = false;
$code = strtoupper(trim($_GET['kode'] ?? $_POST['booking_code'] ?? ''));

if ($code !== '') {
    $searched = true;

    $stmt = $pdo->prepare("SELECT b.*, s.name AS service_name FROM bookings b JOIN services s ON s.id = b.service_id WHERE b.booking_code = ?");
    $stmt->execute([$code]);
    $booking = $stmt->fetch();
}

site_header('Cek Pesanan');

?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow">LACAK PEMESANAN</span>
        <h1 class="section-title mt-3">Lacak <em>pesanan.</em></h1>
        <p class="section-description">
            Masukkan kode booking yang Anda dapatkan setelah mengirim formulir pemesanan.
        </p>
    </div>
</section>

<section class="section-padding pt-0">
    <div class="container">
        <div class="tracker-wrap">

            <?php if (isset($_GET['baru'])): ?>
                <div class="alert alert-success">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    Pemesanan berhasil dikirim! Simpan kode pemesanan Anda.
                </div>
            <?php endif; ?>

            <form method="post" class="tracker-form">
                <label class="form-label">Kode Pemesanan</label>

                <div class="input-group input-group-lg">
                    <input
                        type="text"
                        name="booking_code"
                        class="form-control text-uppercase"
                        placeholder="Contoh: LMR260101ABC123"
                        value="<?= e($code) ?>"
                        required
                    >

                    <button class="btn btn-dark px-4" type="submit">
                        Cari <i class="bi bi-search ms-1"></i>
                    </button>
                </div>
            </form>

            <?php if ($searched && !$booking): ?>
                <div class="alert alert-warning mt-4 mb-0">
                    Kode pemesanan tidak ditemukan. Periksa kembali kode yang Anda masukkan.
                </div>
            <?php endif; ?>

            <?php if ($booking): ?>
                <div class="booking-result mt-4">

                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                        <div>
                            <small class="text-muted">KODE BOOKING</small>
                            <h4 class="booking-code">
                                <?= e($booking['booking_code']) ?>
                            </h4>
                        </div>

                        <span class="status-pill status-<?= strtolower($booking['status']) ?>">
                            <?= e($booking['status']) ?>
                        </span>
                    </div>

                    <hr>

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <small class="text-muted">Nama Pemesan</small>
                            <strong><?= e($booking['customer_name']) ?></strong>
                        </div>

                        <div class="col-sm-6">
                            <small class="text-muted">Paket Foto</small>
                            <strong><?= e($booking['service_name']) ?></strong>
                        </div>

                        <div class="col-sm-6">
                            <small class="text-muted">Tanggal</small>
                            <strong>
                                <?= date('d M Y', strtotime($booking['booking_date'])) ?>
                            </strong>
                        </div>

                        <div class="col-sm-6">
                            <small class="text-muted">Jam</small>
                            <strong>
                                <?= date('H:i', strtotime($booking['booking_time'])) ?> WIB
                            </strong>
                        </div>

                        <div class="col-sm-6">
                            <small class="text-muted">Jumlah Orang</small>
                            <strong><?= (int)$booking['people_count'] ?> orang</strong>
                        </div>

                        <div class="col-sm-6">
                            <small class="text-muted">Total Biaya</small>
                            <strong><?= rupiah($booking['total_price']) ?></strong>
                        </div>
                    </div>

                    <?php if ($booking['notes']): ?>
                        <div class="mt-3">
                            <small class="text-muted">Catatan</small>
                            <p class="mb-0">
                                <?= nl2br(e($booking['notes'])) ?>
                            </p>
                        </div>
                    <?php endif; ?>

                </div>
            <?php endif; ?>

        </div>
    </div>
</section>

<?php site_footer(); ?>
