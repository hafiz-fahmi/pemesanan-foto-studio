
<?php

require_once __DIR__ . '/../config/koneksi.php';

admin_only();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $id = (int)($_POST['booking_id'] ?? 0);
    $status = $_POST['status'] ?? '';

    $allowed = ['Menunggu', 'Dikonfirmasi', 'Selesai', 'Dibatalkan'];

    if (in_array($status, $allowed, true)) {

        $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);

        set_flash('success', 'Status pesanan berhasil diperbarui.');

    } else {

        set_flash('danger', 'Status pesanan tidak valid.');
    }

    redirect('pesanan.php');
}

$filter = $_GET['status'] ?? '';

$sql = "SELECT b.*, s.name AS service_name FROM bookings b JOIN services s ON s.id=b.service_id";

$params = [];

if (in_array($filter, ['Menunggu', 'Dikonfirmasi', 'Selesai', 'Dibatalkan'], true)) {

    $sql .= " WHERE b.status = ?";
    $params[] = $filter;
}

$sql .= " ORDER BY b.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$bookings = $stmt->fetchAll();

admin_header('Data Pesanan', 'pesanan');

?>

<div class="admin-welcome">

    <div>

        <span class="eyebrow">PENGELOLAAN PEMESANAN</span>

        <h2 class="mt-2">Data Pesanan</h2>

        <p class="text-muted mb-0">
            Periksa rincian dan perbarui status pemesanan pelanggan.
        </p>

    </div>

    <span class="total-chip">
        <?= count($bookings) ?> pesanan
    </span>

</div>

<div class="admin-card mt-4">

    <div class="admin-card-header flex-wrap">

        <div>

            <h5>Semua Pemesanan</h5>

            <p>Daftar pemesanan dari pelanggan situs.</p>

        </div>

        <form method="get" class="d-flex gap-2">

            <select
                class="form-select"
                name="status"
                onchange="this.form.submit()"
            >

                <option value="">Semua Status</option>

                <?php foreach (['Menunggu', 'Dikonfirmasi', 'Selesai', 'Dibatalkan'] as $s): ?>

                    <option
                        value="<?= $s ?>"
                        <?= $filter === $s ? 'selected' : '' ?>
                    >
                        <?= $s ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </form>

    </div>

    <div class="table-responsive">

        <table class="table admin-table align-middle">

            <thead>

                <tr>
                    <th>KODE / PELANGGAN</th>
                    <th>LAYANAN</th>
                    <th>JADWAL</th>
                    <th>TOTAL</th>
                    <th>STATUS</th>
                    <th>AKSI</th>
                </tr>

            </thead>

            <tbody>

                <?php foreach ($bookings as $b): ?>

                    <tr>

                        <td>

                            <strong>
                                <?= e($b['booking_code']) ?>
                            </strong>

                            <small class="d-block">
                                <?= e($b['customer_name']) ?>
                            </small>

                            <small class="text-muted">
                                <?= e($b['phone']) ?>
                            </small>

                        </td>

                        <td>

                            <?= e($b['service_name']) ?>

                            <small class="d-block text-muted">
                                <?= (int)$b['people_count'] ?> orang
                            </small>

                        </td>

                        <td>

                            <?= date('d M Y', strtotime($b['booking_date'])) ?>

                            <small class="d-block text-muted">
                                <?= date('H:i', strtotime($b['booking_time'])) ?> WIB
                            </small>

                        </td>

                        <td>
                            <?= rupiah($b['total_price']) ?>
                        </td>

                        <td>

                            <span class="status-pill status-<?= strtolower($b['status']) ?>">
                                <?= e($b['status']) ?>
                            </span>

                        </td>

                        <td>

                            <button
                                class="btn btn-sm btn-outline-dark rounded-pill"
                                data-bs-toggle="modal"
                                data-bs-target="#edit<?= (int)$b['id'] ?>"
                            >
                                Ubah Status
                            </button>

                        </td>

                    </tr>

                    <div class="modal fade" id="edit<?= (int)$b['id'] ?>" tabindex="-1">

                        <div class="modal-dialog modal-dialog-centered">

                            <div class="modal-content">

                                <form method="post">

                                    <div class="modal-header">

                                        <h5 class="modal-title">
                                            Detail & Status Pesanan
                                        </h5>

                                        <button
                                            type="button"
                                            class="btn-close"
                                            data-bs-dismiss="modal"
                                        ></button>

                                    </div>

                                    <div class="modal-body">

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= e(csrf_token()) ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="booking_id"
                                            value="<?= (int)$b['id'] ?>"
                                        >

                                        <p>
                                            <strong>
                                                <?= e($b['booking_code']) ?>
                                            </strong>
                                            ·
                                            <?= e($b['customer_name']) ?>
                                        </p>

                                        <p class="small text-muted mb-2">
                                            WhatsApp: <?= e($b['phone']) ?>
                                            |
                                            Paket: <?= e($b['service_name']) ?>
                                        </p>

                                        <?php if ($b['notes']): ?>

                                            <div class="p-3 bg-light rounded mb-3">
                                                <?= nl2br(e($b['notes'])) ?>
                                            </div>

                                        <?php endif; ?>

                                        <label class="form-label">
                                            Status Pesanan
                                        </label>

                                        <select name="status" class="form-select">

                                            <?php foreach (['Menunggu', 'Dikonfirmasi', 'Selesai', 'Dibatalkan'] as $s): ?>

                                                <option
                                                    value="<?= $s ?>"
                                                    <?= $b['status'] === $s ? 'selected' : '' ?>
                                                >
                                                    <?= $s ?>
                                                </option>

                                            <?php endforeach; ?>

                                        </select>

                                    </div>

                                    <div class="modal-footer">

                                        <button
                                            type="button"
                                            class="btn btn-light rounded-pill"
                                            data-bs-dismiss="modal"
                                        >
                                            Batal
                                        </button>

                                        <button class="btn btn-dark rounded-pill px-4">
                                            Simpan Perubahan
                                        </button>

                                    </div>

                                </form>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

                <?php if (!$bookings): ?>

                    <tr>

                        <td colspan="6" class="text-center text-muted py-5">
                            Belum ada data pesanan.
                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php admin_footer(); ?>
