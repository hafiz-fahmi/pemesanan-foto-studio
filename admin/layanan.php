
<?php

require_once __DIR__ . '/../config/koneksi.php';

admin_only();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $action = $_POST['action'] ?? '';

    if ($action === 'save') {

        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $duration = trim($_POST['duration'] ?? '1 Jam');
        $image = trim($_POST['image'] ?? '');
        $active = isset($_POST['is_active']) ? 1 : 0;

        if ($name === '' || $price < 0) {

            set_flash('danger', 'Nama layanan wajib diisi dan harga tidak boleh negatif.');

        } elseif ($id > 0) {

            $stmt = $pdo->prepare("UPDATE services SET name=?, description=?, price=?, duration=?, image=?, is_active=? WHERE id=?");

            $stmt->execute([
                $name,
                $description,
                $price,
                $duration,
                $image ?: null,
                $active,
                $id
            ]);

            set_flash('success', 'Layanan berhasil diperbarui.');

        } else {

            $stmt = $pdo->prepare("INSERT INTO services (name,description,price,duration,image,is_active) VALUES (?,?,?,?,?,?)");

            $stmt->execute([
                $name,
                $description,
                $price,
                $duration,
                $image ?: null,
                $active
            ]);

            set_flash('success', 'Layanan baru berhasil ditambahkan.');
        }

    } elseif ($action === 'delete') {

        $id = (int)($_POST['id'] ?? 0);

        try {

            $stmt = $pdo->prepare("DELETE FROM services WHERE id=?");
            $stmt->execute([$id]);

            set_flash('success', 'Layanan berhasil dihapus.');

        } catch (PDOException $e) {

            set_flash('danger', 'Layanan tidak dapat dihapus karena sudah digunakan pada data pemesanan. Nonaktifkan layanan tersebut.');
        }
    }

    redirect('layanan.php');
}

$services = $pdo->query("SELECT * FROM services ORDER BY id DESC")->fetchAll();

admin_header('Layanan Foto', 'layanan');

?>

<div class="admin-welcome">

    <div>
        <span class="eyebrow">PENGELOLAAN LAYANAN</span>

        <h2 class="mt-2">Layanan Foto</h2>

        <p class="text-muted mb-0">
            Atur paket, harga, dan informasi layanan studio.
        </p>
    </div>

    <button
        class="btn btn-dark rounded-pill px-4"
        data-bs-toggle="modal"
        data-bs-target="#serviceModal"
        data-mode="add"
    >
        <i class="bi bi-plus-lg me-2"></i>Tambah Layanan
    </button>

</div>

<div class="row g-3 mt-3">

    <?php foreach ($services as $s): ?>

        <div class="col-md-6 col-xl-4">

            <div class="service-admin-card">

                <img
                    src="<?= e($s['image'] ?: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=900') ?>"
                    alt="<?= e($s['name']) ?>"
                >

                <div class="p-3">

                    <div class="d-flex justify-content-between align-items-center">

                        <span class="service-duration">
                            <?= e($s['duration']) ?>
                        </span>

                        <span class="badge <?= $s['is_active'] ? 'text-bg-success' : 'text-bg-secondary' ?>">
                            <?= $s['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                        </span>

                    </div>

                    <h5 class="mt-3 mb-1">
                        <?= e($s['name']) ?>
                    </h5>

                    <p class="text-muted small mb-2">
                        <?= e($s['description']) ?>
                    </p>

                    <strong>
                        <?= rupiah($s['price']) ?>
                    </strong>

                    <div class="d-flex gap-2 mt-3">

                        <button
                            class="btn btn-sm btn-outline-dark rounded-pill flex-grow-1"
                            data-bs-toggle="modal"
                            data-bs-target="#serviceModal"
                            data-mode="edit"
                            data-id="<?= (int)$s['id'] ?>"
                            data-name="<?= e($s['name']) ?>"
                            data-description="<?= e($s['description']) ?>"
                            data-price="<?= e($s['price']) ?>"
                            data-duration="<?= e($s['duration']) ?>"
                            data-image="<?= e($s['image']) ?>"
                            data-active="<?= (int)$s['is_active'] ?>"
                        >
                            Edit
                        </button>

                        <form
                            method="post"
                            onsubmit="return confirm('Yakin ingin menghapus layanan ini?')"
                        >

                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= e(csrf_token()) ?>"
                            >

                            <input
                                type="hidden"
                                name="action"
                                value="delete"
                            >

                            <input
                                type="hidden"
                                name="id"
                                value="<?= (int)$s['id'] ?>"
                            >

                            <button class="btn btn-sm btn-outline-danger rounded-pill">
                                Hapus
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    <?php endforeach; ?>

    <?php if (!$services): ?>

        <div class="col-12">

            <div class="empty-state">
                Belum ada layanan. Tambahkan layanan pertama Anda.
            </div>

        </div>

    <?php endif; ?>

</div>

<div class="modal fade" id="serviceModal" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <form method="post">

                <div class="modal-header">

                    <h5 class="modal-title">Tambah Layanan</h5>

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
                        name="action"
                        value="save"
                    >

                    <input
                        type="hidden"
                        name="id"
                        id="service-id"
                        value="0"
                    >

                    <div class="mb-3">

                        <label class="form-label">Nama Layanan *</label>

                        <input
                            class="form-control"
                            name="name"
                            id="service-name"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Deskripsi</label>

                        <textarea
                            class="form-control"
                            name="description"
                            id="service-description"
                            rows="3"
                        ></textarea>

                    </div>

                    <div class="row g-3">

                        <div class="col-6">

                            <label class="form-label">Harga (Rp) *</label>

                            <input
                                type="number"
                                min="0"
                                class="form-control"
                                name="price"
                                id="service-price"
                                required
                            >

                        </div>

                        <div class="col-6">

                            <label class="form-label">Durasi</label>

                            <input
                                class="form-control"
                                name="duration"
                                id="service-duration"
                                value="1 Jam"
                            >

                        </div>

                    </div>

                    <div class="mt-3">

                        <label class="form-label">URL Gambar (opsional)</label>

                        <input
                            class="form-control"
                            name="image"
                            id="service-image"
                            placeholder="https://..."
                        >

                    </div>

                    <div class="form-check mt-3">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="is_active"
                            id="service-active"
                            checked
                        >

                        <label
                            class="form-check-label"
                            for="service-active"
                        >
                            Tampilkan di website
                        </label>

                    </div>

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
                        Simpan Layanan
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<?php admin_footer(); ?>