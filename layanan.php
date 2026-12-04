
<?php

require_once __DIR__ . '/config/koneksi.php';

$services = $pdo->query("SELECT * FROM services WHERE is_active = 1 ORDER BY id DESC")->fetchAll();

site_header('Layanan Foto', 'layanan');

?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow">LAYANAN KAMI</span>

        <h1 class="section-title mt-3">
            Temukan sesi<br><em>yang tepat.</em>
        </h1>

        <p class="section-description">
            Setiap paket dirancang untuk membantu Anda mengabadikan momen dengan cara terbaik.
        </p>
    </div>
</section>

<section class="section-padding pt-0">
    <div class="container">
        <div class="row g-4">

            <?php foreach ($services as $service): ?>
                <div class="col-md-6 col-lg-4">
                    <article class="service-card h-100">

                        <div class="service-image">
                            <img
                                src="<?= e($service['image'] ?: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=900') ?>"
                                alt="<?= e($service['name']) ?>"
                            >
                        </div>

                        <div class="service-card-body">
                            <span class="service-duration">
                                <i class="bi bi-clock me-1"></i><?= e($service['duration']) ?>
                            </span>

                            <h5 class="mt-3">
                                <?= e($service['name']) ?>
                            </h5>

                            <p>
                                <?= nl2br(e($service['description'])) ?>
                            </p>

                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <strong class="service-price">
                                    <?= rupiah($service['price']) ?>
                                </strong>

                                <a
                                    class="btn btn-dark rounded-pill px-3"
                                    href="pemesanan.php?layanan=<?= (int)$service['id'] ?>"
                                >
                                    Pilih Paket
                                </a>
                            </div>
                        </div>

                    </article>
                </div>
            <?php endforeach; ?>

            <?php if (!$services): ?>
                <div class="col-12">
                    <div class="empty-state">
                        Belum ada layanan yang tersedia.
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>

<?php site_footer(); ?>
