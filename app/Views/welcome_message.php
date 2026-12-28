<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pandi Motor - Online Booking System</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>

    /* =========================
       TOKENS (sama seperti panel admin)
    ========================== */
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
        background:var(--paper);
        color:var(--ink);
        min-height:100vh;
        display:flex;
        flex-direction:column;
        overflow-x:hidden;
    }

    h1,h2,h3,h5,.eyebrow{
        font-family:'Oswald',sans-serif;
        letter-spacing:.02em;
    }

    .eyebrow{
        text-transform:uppercase;
        font-size:13px;
        font-weight:600;
        letter-spacing:.18em;
        color:var(--amber);
    }

    /* =========================
       NAVBAR
    ========================== */
    .wanda-navbar{
        background:var(--paper) !important;
        border-bottom:1px solid var(--line);
        padding:16px 0;
        z-index:100;
    }

    .navbar-brand{
        font-family:'Oswald',sans-serif;
        font-weight:700;
        color:var(--ink) !important;
        font-size:26px;
        text-transform:uppercase;
        letter-spacing:.03em;
        text-decoration:none;
        display:flex;
        align-items:center;
        gap:10px;
    }

    .nav-wrench-icon{
        display:inline-flex;
        color:var(--red);
        font-size:22px;
        animation:wrench-spin 4s linear infinite;
    }

    @keyframes wrench-spin{
        0%{ transform:rotate(0deg); }
        100%{ transform:rotate(360deg); }
    }

    @media (prefers-reduced-motion: reduce){
        .nav-wrench-icon{ animation:none; }
    }

    .navbar-brand span{
        color:var(--red) !important;
    }

    .wanda-navbar .nav-link{
        color:var(--ink) !important;
        font-weight:600;
        font-size:13px;
        text-transform:uppercase;
        letter-spacing:.1em;
        padding:8px 16px !important;
        text-decoration:none;
        background:transparent !important;
    }

    .wanda-navbar .nav-link:hover{
        color:var(--red) !important;
    }

    .nav-btn-login{
        color:var(--ink) !important;
        font-weight:600;
        font-size:13px;
        text-transform:uppercase;
        letter-spacing:.08em;
        padding:9px 18px !important;
        text-decoration:none;
        transition:color .2s;
        background:transparent !important;
    }
    .nav-btn-login:hover{
        color:var(--red) !important;
    }

    .nav-btn-register{
        background:var(--ink) !important;
        color:var(--white) !important;
        font-weight:600;
        font-size:13px;
        text-transform:uppercase;
        letter-spacing:.05em;
        padding:10px 22px !important;
        border-radius:8px !important;
        text-decoration:none;
        border:2px solid var(--ink) !important;
        transition:.25s ease;
        display:inline-block;
    }
    .nav-btn-register:hover{
        background:var(--red) !important;
        border-color:var(--red) !important;
        color:var(--white) !important;
        transform:translateY(-2px);
    }

    /* =========================
       HERO
    ========================== */
    .hero-section{
        flex:1;
        display:flex;
        min-height:calc(100vh - 78px);
    }

    .hero-left-curve{
        width:55%;
        background:var(--ink);
        background-image:
            repeating-linear-gradient(135deg, rgba(255,255,255,.025) 0px, rgba(255,255,255,.025) 1px, transparent 1px, transparent 14px);
        display:flex;
        align-items:center;
        padding:60px 70px;
        position:relative;
    }

    .hero-left-curve::after{
        content:"";
        position:absolute;
        left:0; bottom:0;
        width:100%;
        height:6px;
        background:repeating-linear-gradient(90deg, var(--amber) 0 22px, var(--ink) 22px 34px);
    }

    .hero-text-container{
        color:var(--white);
        max-width:480px;
    }

    .hero-text-container h1{
        font-weight:700;
        font-size:2.6rem;
        line-height:1.18;
        text-transform:uppercase;
        margin-bottom:20px;
    }

    .hero-text-container h1 em{
        font-style:normal;
        color:var(--amber);
    }

    .hero-text-container p{
        font-size:16.5px;
        line-height:1.7;
        color:#d7d9dd;
        margin-bottom:30px;
    }

    .cta-buttons .btn-cta{
        background:var(--red);
        color:var(--white);
        padding:15px 28px;
        border-radius:8px;
        text-decoration:none;
        display:inline-flex;
        align-items:center;
        font-weight:600;
        letter-spacing:.02em;
        transition:.25s ease;
        box-shadow:0 10px 24px rgba(214,41,28,.25);
    }
    .cta-buttons .btn-cta:hover{
        background:var(--red-dark);
        color:var(--white);
        transform:translateY(-3px);
    }
    .cta-buttons .btn-cta i{
        font-size:1.5rem;
        margin-right:12px;
    }

    /* =========================
       RIGHT — GAUGE PANEL (elemen khas, sama dengan panel admin)
    ========================== */
    .hero-right-content{
        width:45%;
        display:flex;
        align-items:center;
        justify-content:center;
        position:relative;
        background:radial-gradient(circle at 50% 50%, rgba(214,41,28,.05), transparent 60%);
    }

    .gauge{
        position:relative;
        width:300px;
        height:300px;
        border-radius:50%;
        background:repeating-conic-gradient(var(--ink) 0deg 3deg, transparent 3deg 18deg);
        display:flex;
        align-items:center;
        justify-content:center;
        animation:tick-fade 6s ease-in-out infinite;
    }

    .gauge-inner{
        width:236px;
        height:236px;
        border-radius:50%;
        background:var(--red);
        display:flex;
        flex-direction:column;
        align-items:center;
        justify-content:center;
        color:var(--white);
        box-shadow:inset 0 0 0 10px rgba(255,255,255,.08), 0 20px 40px rgba(0,0,0,.18);
    }

    .gauge-inner i{
        font-size:78px;
        filter:drop-shadow(4px 10px 14px rgba(0,0,0,.2));
    }

    .gauge-inner .gauge-label{
        margin-top:10px;
        font-family:'Oswald',sans-serif;
        font-size:12px;
        letter-spacing:.25em;
        text-transform:uppercase;
        color:rgba(255,255,255,.85);
    }

    .gauge-needle{
        position:absolute;
        top:50%; left:50%;
        width:4px;
        height:132px;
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
        top:-10px; left:50%;
        width:16px; height:16px;
        background:var(--amber);
        border-radius:50%;
        transform:translateX(-50%);
    }

    @keyframes tick-fade{
        0%,100%{ filter:brightness(1); }
        50%{ filter:brightness(1.08); }
    }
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
       STRIP
    ========================== */
    .strip{
        background:var(--ink);
        padding:22px 0;
    }
    .strip .marquee{
        display:flex;
        flex-wrap:wrap;
        justify-content:center;
        gap:14px;
        color:#cfd2d8;
        font-family:'Oswald',sans-serif;
        text-transform:uppercase;
        font-size:13px;
        letter-spacing:.16em;
    }
    .strip .marquee span:not(:last-child)::after{
        content:"•";
        color:var(--amber);
        margin-left:14px;
    }

    /* =========================
       FOOTER
    ========================== */
    footer{
        background:var(--ink);
        color:#aeb2ba;
        padding:30px 20px;
        text-align:center;
        font-size:14px;
        border-top:1px solid rgba(255,255,255,.08);
    }
    footer strong{ color:var(--white); }

    /* =========================
       RESPONSIVE
    ========================== */
    @media (max-width: 991.98px) {
        .hero-section{ flex-direction:column; }
        .hero-left-curve{
            width:100%;
            padding:56px 34px;
            justify-content:center;
            text-align:center;
        }
        .hero-text-container{ max-width:100%; }
        .hero-text-container h1{ font-size:2rem; }
        .cta-buttons{ justify-content:center; }
        .hero-right-content{ width:100%; padding:56px 0; }
        .gauge{ width:230px; height:230px; }
        .gauge-inner{ width:176px; height:176px; }
        .gauge-inner i{ font-size:58px; }
    }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg wanda-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url('/') ?>">
            <span class="nav-wrench-icon"><i class="fa-solid fa-screwdriver-wrench"></i></span>
            PANDI<span>MOTOR</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#wandaNavbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="wandaNavbarContent">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="<?= base_url('tentang') ?>">Tentang</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('blog') ?>">Blog</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('kontak') ?>">Kontak</a></li>
            </ul>
            <div class="d-flex align-items-center flex-column flex-lg-row gap-2">
                <a href="<?= base_url('login') ?>" class="nav-btn-login">Login</a>
                <a href="<?= base_url('register') ?>" class="nav-btn-register">Register</a>
            </div>
        </div>
    </div>
</nav>

<main class="hero-section">
    <div class="hero-left-curve">
        <div class="hero-text-container">
            <div class="eyebrow">Booking Online</div>
            <h1>Servis Motor <em>Tanpa Antre</em></h1>
            <p>Rawat motor kesayangan Anda tanpa antre panjang di bengkel Pandi Motor. Cepat, transparan, dan terpercaya.</p>
            <div class="cta-buttons d-flex gap-3 flex-wrap justify-content-center justify-content-lg-start">
                <a href="<?= base_url('login') ?>" class="btn-cta">
                    <i class="fa-solid fa-gauge-high"></i>
                    <div class="text-start">
                        <small class="d-block" style="font-size: 0.7rem; opacity: 0.75;">Gas Sekarang</small>
                        <span>BOOKING SERVIS</span>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <div class="hero-right-content">
        <div class="gauge">
            <div class="gauge-needle"></div>
            <div class="gauge-inner">
                <i class="fa-solid fa-motorcycle"></i>
                <div class="gauge-label">Booking Online</div>
            </div>
        </div>
    </div>
</main>

<section class="strip">
    <div class="container">
        <div class="marquee">
            <span>Booking Online</span>
            <span>Antre Real-time</span>
            <span>Notifikasi Status</span>
            <span>Riwayat Servis</span>
        </div>
    </div>
</section>

<footer>
    &copy; <?= date('Y') ?> <strong>Pandi Motor</strong>
    <br>
    Sistem Booking Service Motor Berbasis Web
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>