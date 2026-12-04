
<?php

require_once __DIR__ . '/config/koneksi.php';

$services = $pdo->query("SELECT * FROM services WHERE is_active = 1 ORDER BY id DESC LIMIT 3")->fetchAll();

site_header('Beranda', 'home');

?>

<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <span class="eyebrow">
                    <span class="eyebrow-line"></span>
                    STUDIO FOTO PROFESIONAL
                </span>

                <h1 class="hero-title mt-4">
                    Setiap cerita<br><em>layak dikenang.</em>
                </h1>

                <p class="hero-copy mt-4">
                    Kami mengabadikan momen berharga melalui potret yang hangat, personal, dan penuh cerita. Jadikan setiap momen lebih berarti bersama Lumora Studio.
                </p>

                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="pemesanan.php" class="btn btn-dark btn-lg rounded-pill px-4">
                        Pesan Sekarang <i class="bi bi-arrow-up-right ms-2"></i>
                    </a>

                    <a href="layanan.php" class="btn btn-outline-dark btn-lg rounded-pill px-4">
                        Lihat Layanan
                    </a>
                </div>

                <div class="hero-proof mt-5">
                    <div class="proof-avatars">
                        <span>LS</span>
                        <span>+</span>
                    </div>

                    <div>
                        <strong>Momen indah sepanjang masa</strong>
                        <small>Pengalaman foto yang berkesan</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="hero-photo-wrap">
                    <img
                        class="hero-photo"
                        src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=1200"
                        alt="Portrait photography"
                    >

                    <div class="photo-note">
                        <span class="note-number">01</span>

                        <div>
                            <strong>Koleksi Potret</strong>
                            <small>Abadikan sisi terbaik Anda</small>
                        </div>

                        <i class="bi bi-arrow-up-right"></i>
                    </div>

                    <div class="hero-stamp">
                        <span>EST.</span>
                        <strong>2026</strong>
                        <small>CREATE<br>MEMORIES</small>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="intro-strip">
    <div class="container">
        <div class="row g-3 text-center">
            <div class="col-4">
                <strong>01</strong>
                <span>Personal</span>
            </div>

            <div class="col-4">
                <strong>02</strong>
                <span>Professional</span>
            </div>

            <div class="col-4">
                <strong>03</strong>
                <span>Memorable</span>
            </div>
        </div>
    </div>
</section>

<section class="section-padding" id="tentang">
    <div class="container">
        <div class="section-heading d-flex flex-wrap justify-content-between align-items-end gap-3">
            <div>
                <span class="eyebrow">TENTANG NILAM</span>
                <h2 class="section-title mt-3">
                    Lebih dari sekadar<br><em>sebuah foto.</em>
                </h2>
            </div>

            <p class="section-description">
                Kami percaya setiap orang memiliki cerita yang istimewa. Tugas kami adalah menangkapnya dalam sebuah karya yang bisa dikenang sepanjang waktu.
            </p>
        </div>

        <div class="about-image mt-5">
            <img
                src="https://images.unsplash.com/photo-1542038784456-1ea8e935640e?w=1600"
                alt="Studio photography"
            >

            <div class="about-caption">
                <span>SENI</span>
                <strong>MENGABADIKAN MOMEN</strong>
            </div>
        </div>
    </div>
</section>

<section class="section-padding bg-soft">
    <div class="container">
        <div class="section-heading text-center">
            <span class="eyebrow">PILIHAN TERBAIK</span>
            <h2 class="section-title mt-3">
                Layanan <em>favorit.</em>
            </h2>
            <p class="section-description mx-auto">
                Temukan sesi foto yang sesuai dengan momen spesial Anda.
            </p>
        </div>

        <div class="row g-4 mt-3">

            <?php foreach ($services as $service): ?>
                <div class="col-md-4">
                    <article class="service-card">

                        <div class="service-image">
                            <img
                                src="<?= e($service['image'] ?: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=900') ?>"
                                alt="<?= e($service['name']) ?>"
                            >
                        </div>

                        <div class="service-card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="service-duration">
                                    <i class="bi bi-clock me-1"></i><?= e($service['duration']) ?>
                                </span>

                                <span class="service-index">
                                    NILAM / <?= str_pad((string)$service['id'], 2, '0', STR_PAD_LEFT) ?>
                                </span>
                            </div>

                            <h5><?= e($service['name']) ?></h5>

                            <p><?= e($service['description']) ?></p>

                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <strong class="service-price">
                                    <?= rupiah($service['price']) ?>
                                </strong>

                                <a
                                    class="circle-link"
                                    href="pemesanan.php?layanan=<?= (int)$service['id'] ?>"
                                >
                                    <i class="bi bi-arrow-up-right"></i>
                                </a>
                            </div>
                        </div>

                    </article>
                </div>
            <?php endforeach; ?>

            <?php if (!$services): ?>
                <div class="col-12 text-center text-muted">
                    Layanan belum tersedia.
                </div>
            <?php endif; ?>

        </div>

        <div class="text-center mt-5">
            <a href="layanan.php" class="btn btn-outline-dark rounded-pill px-4">
                Lihat Semua Layanan <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<section class="booking-banner">
    <div class="container">
        <div class="row align-items-center g-4">

            <div class="col-lg-8">
                <span class="eyebrow text-white-50">
                    CERITA ANDA DIMULAI DI SINI
                </span>

                <h2 class="banner-title mt-3">
                    Momen indah tidak<br>datang dua kali.
                </h2>

                <p class="text-white-50 mt-3 mb-0">
                    Amankan jadwal sesi foto Anda sekarang.
                </p>
            </div>

            <div class="col-lg-4 text-lg-end">
                <a href="pemesanan.php" class="btn btn-light btn-lg rounded-pill px-4">
                    Mulai Pemesanan <i class="bi bi-arrow-up-right ms-2"></i>
                </a>
            </div>

        </div>
    </div>
</section>

<?php site_footer(); ?>