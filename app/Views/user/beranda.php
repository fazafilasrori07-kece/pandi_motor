<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Pandi Motor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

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

    *{ box-sizing:border-box; }

    body{
        font-family:'Inter',sans-serif;
        background-color:var(--paper);
        color:var(--ink);
        min-height:100vh;
        display:flex;
        flex-direction:column;
    }

    h1,h2,h4,h6,.eyebrow{ font-family:'Oswald',sans-serif; letter-spacing:.02em; }

    /* Scrollbar */
    ::-webkit-scrollbar{ width:8px; }
    ::-webkit-scrollbar-track{ background:var(--paper); }
    ::-webkit-scrollbar-thumb{ background:#d8d2c2; border-radius:4px; }
    ::-webkit-scrollbar-thumb:hover{ background:var(--red); }

    /* =========================
       NAVBAR
    ========================== */
    .navbar{
        background:var(--paper) !important;
        border-bottom:1px solid var(--line);
        padding:16px 0;
        z-index:100;
    }

    .navbar-brand{
        font-family:'Oswald',sans-serif;
        font-weight:700;
        color:var(--ink) !important;
        text-transform:uppercase;
        letter-spacing:.03em;
        font-size:22px;
    }
    .navbar-brand span{ color:var(--red) !important; }

    .bengkel-icon{
        display:inline-flex;
        color:var(--red);
        animation:wrench-spin 4s linear infinite;
    }
    @keyframes wrench-spin{ 0%{ transform:rotate(0deg); } 100%{ transform:rotate(360deg); } }
    @media (prefers-reduced-motion: reduce){ .bengkel-icon{ animation:none; } }

    .nav-link{
        font-family:'Oswald',sans-serif;
        font-weight:500;
        text-transform:uppercase;
        letter-spacing:.06em;
        font-size:13px;
        padding:8px 16px !important;
        color:var(--ink) !important;
        transition:.2s ease;
    }
    .nav-link:hover, .nav-link.active{ color:var(--red) !important; }
    .nav-link.logout-link{ color:var(--steel) !important; }
    .nav-link.logout-link:hover{ color:var(--red) !important; }

    /* =========================
       HERO
    ========================== */
    .hero{
        background:var(--ink);
        background-image:repeating-linear-gradient(135deg, rgba(255,255,255,.025) 0px, rgba(255,255,255,.025) 1px, transparent 1px, transparent 14px);
        padding:70px 0 78px;
        position:relative;
        color:var(--white);
    }
    .hero::after{
        content:"";
        position:absolute;
        left:0; bottom:0;
        width:100%;
        height:6px;
        background:repeating-linear-gradient(90deg, var(--amber) 0 22px, var(--ink) 22px 34px);
    }

    .hero-text-side{ position:relative; z-index:2; }

    .eyebrow{
        text-transform:uppercase;
        font-size:13px;
        font-weight:600;
        letter-spacing:.18em;
        color:var(--amber);
    }

    .hero h1{
        font-weight:700;
        font-size:2.3rem;
        text-transform:none;
        margin-top:8px;
        margin-bottom:6px;
    }

    .hero-subtitle{ color:#d7d9dd; font-size:16px; }

    .hero-info-pills{
        display:flex;
        flex-wrap:wrap;
        gap:12px;
        margin-top:6px;
    }
    .hero-info-pills span{
        background:rgba(255,255,255,.08);
        border:1px solid rgba(255,255,255,.14);
        border-radius:30px;
        padding:8px 16px;
        font-size:13.5px;
        color:#e7e8ea;
        display:inline-flex;
        align-items:center;
        gap:8px;
    }
    .hero-info-pills i{ color:var(--amber); }

    .btn-booking-hero{
        background:var(--red);
        border:none;
        color:var(--white);
        border-radius:10px;
        padding:14px 30px;
        font-family:'Oswald',sans-serif;
        font-weight:600;
        text-transform:uppercase;
        letter-spacing:.04em;
        font-size:14px;
        box-shadow:0 10px 24px rgba(214,41,28,.28);
        transition:.25s ease;
        display:inline-flex;
        align-items:center;
    }
    .btn-booking-hero:hover{ background:var(--red-dark); color:var(--white); transform:translateY(-3px); }

    /* GAUGE — elemen khas, sama dengan halaman lain */
    .hero-icon-side{ position:relative; z-index:2; display:flex; align-items:center; justify-content:center; }

    .gauge{
        position:relative;
        width:250px;
        height:250px;
        border-radius:50%;
        background:repeating-conic-gradient(rgba(255,255,255,.5) 0deg 3deg, transparent 3deg 18deg);
        display:flex;
        align-items:center;
        justify-content:center;
        animation:tick-fade 6s ease-in-out infinite;
    }
    .gauge-inner{
        width:194px;
        height:194px;
        border-radius:50%;
        background:var(--red);
        display:flex;
        flex-direction:column;
        align-items:center;
        justify-content:center;
        color:var(--white);
        box-shadow:inset 0 0 0 8px rgba(255,255,255,.08), 0 20px 40px rgba(0,0,0,.25);
    }
    .gauge-inner i{ font-size:64px; }
    .gauge-inner .gauge-label{
        margin-top:8px;
        font-family:'Oswald',sans-serif;
        font-size:11px;
        letter-spacing:.22em;
        text-transform:uppercase;
        color:rgba(255,255,255,.85);
    }
    .gauge-needle{
        position:absolute;
        top:50%; left:50%;
        width:4px;
        height:112px;
        background:var(--amber);
        border-radius:4px;
        transform-origin:top center;
        transform:translate(-50%,0) rotate(-40deg);
        box-shadow:0 0 8px rgba(242,169,0,.6);
        animation:rev-up 4.5s ease-in-out infinite;
    }
    .gauge-needle::after{
        content:"";
        position:absolute;
        top:-9px; left:50%;
        width:14px; height:14px;
        background:var(--amber);
        border-radius:50%;
        transform:translateX(-50%);
    }
    @keyframes tick-fade{ 0%,100%{ filter:brightness(1); } 50%{ filter:brightness(1.1); } }
    @keyframes rev-up{
        0%{   transform:translate(-50%,0) rotate(-40deg); }
        55%{  transform:translate(-50%,0) rotate(65deg); }
        75%{  transform:translate(-50%,0) rotate(45deg); }
        100%{ transform:translate(-50%,0) rotate(-40deg); }
    }
    @media (prefers-reduced-motion: reduce){
        .gauge{ animation:none; }
        .gauge-needle{ animation:none; transform:translate(-50%,0) rotate(20deg); }
    }

    /* =========================
       SECTION TITLE
    ========================== */
    .section-title{
        font-weight:700;
        text-transform:uppercase;
        font-size:20px;
        letter-spacing:.03em;
        color:var(--ink);
        border-left:4px solid var(--red);
        padding-left:14px;
    }

    /* =========================
       SERVICE CARDS
    ========================== */
    .card-servis{
        background:var(--white);
        border:1px solid var(--line);
        border-radius:14px;
        transition:.25s ease;
    }
    .card-servis:hover{
        transform:translateY(-6px);
        border-color:var(--red);
        box-shadow:0 18px 34px rgba(27,30,36,.08);
    }
    .card-servis h6{ font-weight:600; font-size:17px; text-transform:uppercase; letter-spacing:.01em; color:var(--ink); }
    .card-servis .text-muted{ color:var(--steel) !important; }

    .price-tag{ font-size:1.15rem; font-weight:700; color:var(--red); font-family:'Oswald',sans-serif; }

    .btn-card-booking{
        background:var(--paper);
        border:1px solid var(--line);
        color:var(--ink);
        border-radius:8px;
        font-weight:600;
        font-size:.78rem;
        text-transform:uppercase;
        letter-spacing:.04em;
        transition:.2s ease;
    }
    .btn-card-booking:hover{
        background:var(--red);
        border-color:var(--red);
        color:var(--white);
    }

    /* =========================
       FOOTER
    ========================== */
    footer{
        background:var(--ink);
        color:#aeb2ba;
        border-top:1px solid rgba(255,255,255,.08);
    }

    @media (max-width:991.98px){
        .hero h1{ font-size:1.9rem; }
        .gauge{ width:200px; height:200px; }
        .gauge-inner{ width:154px; height:154px; }
        .gauge-inner i{ font-size:50px; }
    }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light sticky-top py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="<?= base_url('index.php/beranda') ?>">
            <span class="bengkel-icon me-2"><i class="fa-solid fa-screwdriver-wrench"></i></span>Pandi <span>Motor</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="navbar-nav ms-auto gap-1">
                <a class="nav-link active" href="<?= base_url('index.php/beranda') ?>"><i class="fa-solid fa-house me-1"></i> Beranda</a>
                <a class="nav-link" href="<?= base_url('index.php/booking') ?>"><i class="fa-solid fa-calendar-check me-1"></i> Booking</a>
                <a class="nav-link" href="<?= base_url('index.php/riwayat') ?>"><i class="fa-solid fa-clock-rotate-left me-1"></i> Riwayat</a>
                <a class="nav-link logout-link ms-lg-2" href="<?= base_url('index.php/logout') ?>"><i class="fa-solid fa-right-from-bracket me-1"></i> Logout</a>
            </div>
        </div>
    </div>
</nav>

<div class="hero">
    <div class="container">
        <div class="row align-items-center g-4">

            <div class="col-lg-7 text-center text-lg-start hero-text-side">
                <div class="eyebrow">Dashboard Pengguna</div>
                <h1>Halo, <?= esc($nama) ?>! 👋</h1>
                <p class="hero-subtitle mb-3">Selamat datang di Pandi Motor — Batang</p>

                <div class="hero-info-pills justify-content-center justify-content-lg-start mb-4">
                    <span><i class="fa-solid fa-location-dot"></i>Jl. Rajawali No.12, Batang, Jawa Tengah</span>
                    <span><i class="fa-regular fa-clock"></i>Senin–Sabtu 09.00–16.00 WIB</span>
                </div>

                <a href="<?= base_url('index.php/booking') ?>" class="btn-booking-hero">
                    <i class="fa-solid fa-square-plus me-2"></i>Booking Sekarang
                </a>
            </div>

            <div class="col-lg-5 d-none d-lg-block hero-icon-side">
                <div class="gauge">
                    <div class="gauge-needle"></div>
                    <div class="gauge-inner">
                        <i class="fa-solid fa-motorcycle"></i>
                        <div class="gauge-label">Pandi Motor</div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="container mt-5 flex-grow-1">
    <h4 class="section-title mb-4">Layanan Tersedia</h4>
    <div class="row g-4">
        <?php if(!empty($services)): ?>
            <?php foreach($services as $s): ?>
            <div class="col-lg-4 col-md-6">
                <div class="card card-servis h-100">
                    <div class="card-body d-flex flex-column justify-content-between p-4">
                        <div>
                            <h6 class="mb-2"><?= esc($s['nama_servis']) ?></h6>
                            <p class="small mb-3" style="font-weight:500;">
                                <i class="fa-regular fa-hourglass-half me-1" style="color:var(--red);"></i> <?= esc($s['durasi']) ?> Menit
                            </p>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-3">
                            <span class="fw-bold price-tag">Rp <?= number_format($s['tarif'], 0, ',', '.') ?></span>
                            <a href="<?= base_url('index.php/booking') ?>" class="btn btn-sm btn-card-booking px-3 py-2">
                                Booking <i class="fa-solid fa-chevron-right ms-1" style="font-size:.75rem;"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted">Tidak ada layanan yang tersedia saat ini.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<footer class="text-center py-4 mt-5">
    <small>© 2026 Pandi Motor Batang. All Systems Operational.</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>