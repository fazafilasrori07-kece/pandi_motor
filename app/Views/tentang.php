<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<style>
    :root{
        --ink:#1b1e24;
        --paper:#f7f4ee;
        --red:#d6291c;
        --red-dark:#a81f15;
        --amber:#f2a900;
        --steel:#5b6472;
        --line:#e6e0d3;
        --white:#ffffff;
    }

    .tm-page{ font-family:'Inter',sans-serif; color:var(--ink); }
    .tm-page h1, .tm-page h2, .tm-page h3, .tm-page h4, .tm-page h5, .tm-page h6, .tm-eyebrow{
        font-family:'Oswald',sans-serif;
        letter-spacing:.02em;
    }
    .tm-eyebrow{
        text-transform:uppercase;
        font-size:13px;
        font-weight:600;
        letter-spacing:.18em;
        color:var(--amber);
    }

    /* HERO */
    .tm-hero{
        background:var(--ink);
        background-image:repeating-linear-gradient(135deg, rgba(255,255,255,.03) 0px, rgba(255,255,255,.03) 1px, transparent 1px, transparent 14px);
        color:var(--white);
        border-radius:16px;
        padding:56px 48px;
        position:relative;
        overflow:hidden;
        margin-bottom:48px;
    }
    .tm-hero::after{
        content:"";
        position:absolute;
        left:0; bottom:0;
        width:100%;
        height:6px;
        background:repeating-linear-gradient(90deg, var(--amber) 0 22px, var(--ink) 22px 34px);
    }
    .tm-hero h1{
        font-weight:700;
        font-size:2.4rem;
        text-transform:uppercase;
        line-height:1.15;
        margin-top:8px;
    }
    .tm-hero h1 em{
        font-style:normal;
        color:var(--amber);
    }
    .tm-hero p{
        color:#d7d9dd;
        font-size:16px;
        max-width:560px;
        margin-top:14px;
        margin-bottom:0;
    }
    .tm-hero-icon{
        width:140px;
        height:140px;
        border-radius:50%;
        background:var(--red);
        display:flex;
        align-items:center;
        justify-content:center;
        margin:0 auto;
        box-shadow:inset 0 0 0 8px rgba(255,255,255,.08), 0 16px 32px rgba(0,0,0,.25);
    }
    .tm-hero-icon i{ font-size:64px; color:var(--white); }

    /* STATS */
    .tm-stat{
        background:var(--white);
        border:1px solid var(--line);
        border-radius:14px;
        padding:26px 16px;
        text-align:center;
        height:100%;
    }
    .tm-stat .dial{
        width:52px; height:52px;
        border-radius:50%;
        background:var(--red);
        color:var(--white);
        display:flex; align-items:center; justify-content:center;
        font-size:18px;
        margin:0 auto 12px;
        position:relative;
    }
    .tm-stat .dial::before{
        content:"";
        position:absolute; inset:-7px;
        border-radius:50%;
        background:repeating-conic-gradient(var(--ink) 0deg 3deg, transparent 3deg 22deg);
        z-index:-1;
    }
    .tm-stat h3{
        font-size:1.9rem;
        font-weight:700;
        color:var(--ink);
        margin:0;
    }
    .tm-stat small{
        color:var(--steel);
        font-size:12.5px;
        text-transform:uppercase;
        letter-spacing:.06em;
    }

    /* INFO CARD */
    .tm-info-card{
        background:var(--white);
        border:1px solid var(--line);
        border-radius:16px;
        padding:36px 30px;
        text-align:center;
    }
    .tm-info-card .dial-lg{
        width:76px; height:76px;
        border-radius:50%;
        background:var(--red);
        color:var(--white);
        display:flex; align-items:center; justify-content:center;
        font-size:28px;
        margin:0 auto 18px;
        position:relative;
    }
    .tm-info-card .dial-lg::before{
        content:"";
        position:absolute; inset:-9px;
        border-radius:50%;
        background:repeating-conic-gradient(var(--ink) 0deg 3deg, transparent 3deg 20deg);
        z-index:-1;
    }
    .tm-info-card ul{ list-style:none; padding:0; margin:18px 0 0; text-align:left; display:inline-block; }
    .tm-info-card li{ color:var(--steel); margin-bottom:10px; font-size:14.5px; }
    .tm-info-card li i{ color:var(--red); width:20px; margin-right:8px; }

    .tm-checklist{ list-style:none; padding:0; margin-top:18px; }
    .tm-checklist li{ margin-bottom:10px; color:var(--ink); font-size:15px; }
    .tm-checklist li i{ color:var(--red); margin-right:10px; }

    /* NILAI CARDS */
    .tm-card-nilai{
        border:1px solid var(--line);
        border-radius:14px;
        background:var(--white);
        padding:36px 24px;
        text-align:center;
        transition:.25s ease;
        height:100%;
    }
    .tm-card-nilai:hover{
        transform:translateY(-8px);
        border-color:var(--red);
        box-shadow:0 18px 34px rgba(27,30,36,.08);
    }
    .tm-card-nilai h5{ margin-top:20px; font-weight:600; text-transform:uppercase; font-size:17px; }
    .tm-card-nilai p{ color:var(--steel); font-size:14px; margin-top:8px; margin-bottom:0; }

    /* RATING FORM */
    .tm-rating-card{
        background:var(--white);
        border:1px solid var(--line);
        border-radius:16px;
        padding:36px;
    }
    .tm-rating-card h4{ text-transform:uppercase; font-weight:700; }
    .tm-rating-card .form-label{ font-family:'Oswald',sans-serif; font-size:13px; text-transform:uppercase; letter-spacing:.06em; color:var(--ink); }
    .tm-rating-card .form-control,
    .tm-rating-card .form-select{
        border:1px solid var(--line);
        border-radius:8px;
        padding:10px 14px;
    }
    .tm-rating-card .form-control:focus,
    .tm-rating-card .form-select:focus{
        border-color:var(--red);
        box-shadow:0 0 0 3px rgba(214,41,28,.12);
    }
    .tm-btn-submit{
        background:var(--red);
        color:var(--white);
        border:none;
        border-radius:8px;
        padding:13px 20px;
        font-weight:600;
        letter-spacing:.03em;
        text-transform:uppercase;
        transition:.25s ease;
    }
    .tm-btn-submit:hover{ background:var(--red-dark); color:var(--white); transform:translateY(-2px); }

    /* TIMELINE */
    .tm-section-title{ font-weight:700; text-transform:uppercase; }
    .tm-timeline-item{
        border-left:3px solid var(--red);
        padding-left:22px;
        margin-bottom:26px;
        position:relative;
    }
    .tm-timeline-item::before{
        content:'';
        width:12px; height:12px;
        background:var(--amber);
        border-radius:50%;
        position:absolute;
        left:-7.5px; top:4px;
        box-shadow:0 0 0 3px var(--white);
    }
    .tm-timeline-item h6{
        font-family:'Oswald',sans-serif;
        font-weight:600;
        text-transform:uppercase;
        letter-spacing:.03em;
        color:var(--ink);
    }
    .tm-timeline-item p{ color:var(--steel); }
</style>

<div class="tm-page">

<!-- HERO -->
<div class="tm-hero">
    <div class="row align-items-center g-4">
        <div class="col-md-8">
            <div class="tm-eyebrow">Tentang Kami</div>
            <h1>Bengkel Motor <em>Modern</em> Sejak 2015</h1>
            <p>Hadir untuk memudahkan servis kendaraan Anda — cepat, transparan, dan terpercaya.</p>
        </div>
        <div class="col-md-4 text-center">
            <div class="tm-hero-icon">
                <i class="fa-solid fa-motorcycle"></i>
            </div>
        </div>
    </div>
</div>

<!-- STATS -->
<div class="row g-3 mb-5">
    <div class="col-6 col-md-3">
        <div class="tm-stat">
            <div class="dial"><i class="fa-solid fa-calendar-days"></i></div>
            <h3>10+</h3>
            <small>Tahun Berpengalaman</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="tm-stat">
            <div class="dial"><i class="fa-solid fa-users"></i></div>
            <h3>500+</h3>
            <small>Pelanggan Puas</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="tm-stat">
            <div class="dial"><i class="fa-solid fa-user-gear"></i></div>
            <h3>15+</h3>
            <small>Mekanik Bersertifikat</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="tm-stat">
            <div class="dial"><i class="fa-solid fa-face-smile"></i></div>
            <h3>98%</h3>
            <small>Tingkat Kepuasan</small>
        </div>
    </div>
</div>

<!-- SIAPA KAMI -->
<div class="row align-items-center g-4 mb-5">
    <div class="col-md-6">
        <h2 class="tm-section-title mb-3">Siapa Kami?</h2>
        <p class="text-muted">Pandi Motor adalah bengkel motor modern yang hadir untuk memudahkan pemilik motor melakukan servis tanpa harus antre panjang. Dengan sistem <strong>booking online</strong>, Anda bisa mengatur jadwal servis sesuai waktu yang paling nyaman.</p>
        <p class="text-muted">Didirikan sejak 2015, kami telah melayani ribuan pelanggan di Semarang dan sekitarnya dengan mekanik bersertifikat dan suku cadang berkualitas original.</p>
        <ul class="tm-checklist">
            <li><i class="fa-solid fa-circle-check"></i>Mekanik berpengalaman &amp; bersertifikat</li>
            <li><i class="fa-solid fa-circle-check"></i>Suku cadang original &amp; bergaransi</li>
            <li><i class="fa-solid fa-circle-check"></i>Estimasi biaya transparan sebelum servis</li>
            <li><i class="fa-solid fa-circle-check"></i>Booking mudah lewat website</li>
        </ul>
    </div>
    <div class="col-md-6">
        <div class="tm-info-card">
            <div class="dial-lg"><i class="fa-solid fa-shield-halved"></i></div>
            <h5 class="fw-bold mb-0" style="text-transform:uppercase;">Bengkel Resmi &amp; Terpercaya</h5>
            <ul>
                <li><i class="fa-solid fa-location-dot"></i>Jl. Raya Motor No. 1, Semarang</li>
                <li><i class="fa-solid fa-phone"></i>+62 812-3456-7890</li>
                <li><i class="fa-solid fa-clock"></i>Senin – Sabtu: 08.00 – 17.00 WIB</li>
                <li><i class="fa-solid fa-envelope"></i>info@pandimotor.com</li>
            </ul>
        </div>
    </div>
</div>

<!-- NILAI KAMI -->
<h2 class="tm-section-title text-center mb-4">Nilai Kami</h2>
<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="tm-card-nilai">
            <div class="dial" style="width:66px;height:66px;font-size:22px;margin:0 auto;"><i class="fa-solid fa-bolt"></i></div>
            <h5>Cepat</h5>
            <p>Proses booking mudah dan servis selesai tepat waktu sesuai jadwal yang Anda pilih.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="tm-card-nilai">
            <div class="dial" style="width:66px;height:66px;font-size:22px;margin:0 auto;"><i class="fa-solid fa-magnifying-glass"></i></div>
            <h5>Transparan</h5>
            <p>Estimasi biaya diberikan sebelum pengerjaan dimulai. Tidak ada biaya tersembunyi.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="tm-card-nilai">
            <div class="dial" style="width:66px;height:66px;font-size:22px;margin:0 auto;"><i class="fa-solid fa-shield-halved"></i></div>
            <h5>Terpercaya</h5>
            <p>Teknisi berpengalaman, spare part original, dan garansi servis untuk ketenangan Anda.</p>
        </div>
    </div>
</div>

<!-- RATING FORM -->
<div class="row justify-content-center my-5">
    <div class="col-md-8">
        <div class="tm-rating-card">
            <h4 class="mb-3 text-center">Beri Penilaian untuk Kami</h4>

            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>

            <form action="<?= base_url('home/simpanPenilaian') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Nama Anda</label>
                    <input type="text" name="nama" class="form-control" placeholder="Masukan Nama Anda" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Rating</label>
                    <select name="rating" class="form-select" required>
                        <option value="5">⭐⭐⭐⭐⭐ (Sangat Puas)</option>
                        <option value="4">⭐⭐⭐⭐ (Puas)</option>
                        <option value="3">⭐⭐⭐ (Cukup)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Komentar</label>
                    <textarea name="komentar" class="form-control" rows="3" placeholder="Apa pendapat Anda tentang layanan kami?" required></textarea>
                </div>
                <button type="submit" class="tm-btn-submit w-100">Kirim Penilaian</button>
            </form>
        </div>
    </div>
</div>

<!-- PERJALANAN -->
<h2 class="tm-section-title mb-4">Perjalanan Kami</h2>
<div class="row">
    <div class="col-md-6">
        <div class="tm-timeline-item">
            <h6>2015 — Berdiri</h6>
            <p class="small">Pandi Motor didirikan dengan 3 mekanik dan komitmen memberikan servis berkualitas.</p>
        </div>
        <div class="tm-timeline-item">
            <h6>2018 — Berkembang</h6>
            <p class="small">Memperluas bengkel dan menambah tim mekanik bersertifikat hingga 10 orang.</p>
        </div>
    </div>
    <div class="col-md-6">
        <div class="tm-timeline-item">
            <h6>2022 — Inovasi Digital</h6>
            <p class="small">Meluncurkan sistem booking online untuk memudahkan pelanggan mengatur jadwal servis.</p>
        </div>
        <div class="tm-timeline-item">
            <h6>2025 — Sekarang</h6>
            <p class="small">Melayani 500+ pelanggan aktif dengan tingkat kepuasan 98% dan terus berkembang.</p>
        </div>
    </div>
</div>

</div>

<?= $this->endSection() ?>