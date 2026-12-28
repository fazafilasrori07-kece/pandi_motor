<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pandi Motor | Panel Admin</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>

/* =========================
   TOKENS
========================== */
:root{
    --ink:#1b1e24;         /* asphalt */
    --paper:#f7f4ee;       /* workshop paper */
    --red:#d6291c;         /* shop red */
    --red-dark:#a81f15;
    --amber:#f2a900;       /* gauge amber */
    --steel:#5b6472;       /* muted steel text */
    --line:#e6e0d3;        /* hairline */
    --white:#ffffff;
}

*{ box-sizing:border-box; }

body{
    font-family:'Inter',sans-serif;
    background:var(--paper);
    color:var(--ink);
    overflow-x:hidden;
}

h1,h2,h3,h5,.brand-word,.eyebrow{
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
.navbar{
    background:var(--paper);
    border-bottom:1px solid var(--line);
    padding:16px 0;
}

.navbar-brand{
    font-family:'Oswald',sans-serif;
    font-weight:700;
    color:var(--ink)!important;
    font-size:26px;
    display:flex;
    align-items:center;
    gap:10px;
    text-transform:uppercase;
    letter-spacing:.03em;
}

.navbar-brand i{
    color:var(--red);
    font-size:22px;
    display:inline-flex;
    animation:wrench-spin 4s linear infinite;
}

@keyframes wrench-spin{
    0%{ transform:rotate(0deg); }
    100%{ transform:rotate(360deg); }
}

@media (prefers-reduced-motion: reduce){
    .navbar-brand i{ animation:none; }
}

.navbar-brand span{
    color:var(--red);
}

.btn-login{
    background:var(--ink);
    color:var(--white)!important;
    border-radius:8px;
    padding:10px 22px;
    font-weight:600;
    font-size:14px;
    border:2px solid var(--ink);
    transition:.25s ease;
}

.btn-login:hover{
    background:var(--red);
    border-color:var(--red);
    transform:translateY(-2px);
}

/* =========================
   HERO
========================== */
.hero{
    min-height:88vh;
    display:flex;
    align-items:stretch;
    background:var(--paper);
}

.hero .row{
    width:100%;
    margin:0;
}

.left{
    background:var(--ink);
    background-image:
        repeating-linear-gradient(135deg, rgba(255,255,255,.025) 0px, rgba(255,255,255,.025) 1px, transparent 1px, transparent 14px);
    color:var(--white);
    min-height:88vh;
    display:flex;
    align-items:center;
    padding:60px 70px;
    position:relative;
}

.left::after{
    content:"";
    position:absolute;
    left:0; bottom:0;
    width:100%;
    height:6px;
    background:repeating-linear-gradient(90deg, var(--amber) 0 22px, var(--ink) 22px 34px);
}

.left h1{
    font-size:50px;
    font-weight:700;
    line-height:1.12;
    text-transform:uppercase;
}

.left h1 em{
    font-style:normal;
    color:var(--amber);
}

.left p{
    margin-top:22px;
    font-size:16.5px;
    line-height:1.7;
    color:#d7d9dd;
    max-width:440px;
}

.btn-admin{
    margin-top:34px;
    background:var(--red);
    color:var(--white);
    padding:15px 32px;
    border-radius:8px;
    text-decoration:none;
    display:inline-flex;
    align-items:center;
    gap:10px;
    font-weight:600;
    letter-spacing:.02em;
    transition:.25s ease;
    box-shadow:0 10px 24px rgba(214,41,28,.25);
}

.btn-admin:hover{
    background:var(--red-dark);
    color:var(--white);
    transform:translateY(-3px);
}

/* =========================
   RIGHT — GAUGE PANEL (signature element)
========================== */
.right{
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:88vh;
    position:relative;
    background:
        radial-gradient(circle at 50% 50%, rgba(214,41,28,.05), transparent 60%);
}

.gauge{
    position:relative;
    width:340px;
    height:340px;
    border-radius:50%;
    background:repeating-conic-gradient(var(--ink) 0deg 3deg, transparent 3deg 18deg);
    display:flex;
    align-items:center;
    justify-content:center;
    animation:tick-fade 6s ease-in-out infinite;
}

.gauge-inner{
    width:270px;
    height:270px;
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
    font-size:88px;
}

.gauge-inner .gauge-label{
    margin-top:10px;
    font-family:'Oswald',sans-serif;
    font-size:13px;
    letter-spacing:.25em;
    text-transform:uppercase;
    color:rgba(255,255,255,.85);
}

.gauge-needle{
    position:absolute;
    top:50%; left:50%;
    width:4px;
    height:150px;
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
   FEATURE
========================== */
.feature{
    padding:100px 0 90px;
}

.feature-head{
    text-align:center;
    margin-bottom:60px;
}

.feature-head h2{
    font-weight:700;
    font-size:34px;
    text-transform:uppercase;
    color:var(--ink);
}

.feature-head p{
    color:var(--steel);
    margin-top:8px;
}

.card-feature{
    border:1px solid var(--line);
    border-radius:14px;
    background:var(--white);
    padding:38px 26px;
    text-align:center;
    transition:.25s ease;
    height:100%;
}

.card-feature:hover{
    transform:translateY(-8px);
    border-color:var(--red);
    box-shadow:0 18px 34px rgba(27,30,36,.08);
}

.icon-dial{
    position:relative;
    width:78px;
    height:78px;
    border-radius:50%;
    background:var(--red);
    color:var(--white);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:28px;
    margin:0 auto;
}

.icon-dial::before{
    content:"";
    position:absolute;
    inset:-9px;
    border-radius:50%;
    background:repeating-conic-gradient(var(--ink) 0deg 3deg, transparent 3deg 20deg);
    z-index:-1;
}

.card-feature h5{
    margin-top:22px;
    font-weight:600;
    font-size:18px;
    text-transform:uppercase;
    letter-spacing:.02em;
}

.card-feature p{
    color:var(--steel);
    font-size:14.5px;
    margin-top:8px;
    margin-bottom:0;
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

footer strong{
    color:var(--white);
}

/* =========================
   RESPONSIVE
========================== */
@media (max-width:991px){
    .left, .right{ min-height:auto; }
    .left{ padding:56px 34px; }
    .left h1{ font-size:38px; }
    .right{ padding:60px 0; }
    .gauge{ width:260px; height:260px; }
    .gauge-inner{ width:200px; height:200px; }
    .gauge-inner i{ font-size:64px; }
}

</style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
<div class="container">
<a class="navbar-brand" href="#">
<i class="fa-solid fa-screwdriver-wrench"></i>
PANDI<span>MOTOR</span>
</a>
<div class="ms-auto">
<a href="<?= base_url('admin/login') ?>" class="btn-login">
<i class="fa-solid fa-user-shield"></i>
Login Admin
</a>
</div>
</div>
</nav>

<!-- HERO -->
<section class="hero">
<div class="container-fluid">
<div class="row">

<div class="col-lg-6 left">
<div>
<div class="eyebrow">Panel Administrasi</div>
<h1>Kendalikan <em>Bengkel</em> Anda Dari Satu Dashboard</h1>
<p>
Kelola booking service, jadwal mekanik, data pelanggan,
serta laporan servis dalam satu panel yang cepat dan rapi.
</p>
<a href="<?= base_url('admin/login') ?>" class="btn-admin">
<i class="fa-solid fa-right-to-bracket"></i>
Masuk Sebagai Admin
</a>
</div>
</div>

<div class="col-lg-6 right">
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
</section>

<!-- STRIP -->
<section class="strip">
<div class="container">
<div class="marquee">
<span>Booking Cepat</span>
<span>Mekanik Terjadwal</span>
<span>Laporan Transparan</span>
<span>Servis Terpantau</span>
</div>
</div>
</section>

<!-- FITUR -->
<section class="feature">
<div class="container">

<div class="feature-head">
<h2>Fitur Administrator</h2>
<p>Kelola seluruh aktivitas bengkel dengan mudah.</p>
</div>

<div class="row g-4">

<div class="col-md-3">
<div class="card-feature">
<div class="icon-dial">
<i class="fa-solid fa-calendar-check"></i>
</div>
<h5>Booking</h5>
<p>Konfirmasi booking pelanggan.</p>
</div>
</div>

<div class="col-md-3">
<div class="card-feature">
<div class="icon-dial">
<i class="fa-solid fa-user-gear"></i>
</div>
<h5>Mekanik</h5>
<p>Mengatur jadwal mekanik.</p>
</div>
</div>

<div class="col-md-3">
<div class="card-feature">
<div class="icon-dial">
<i class="fa-solid fa-screwdriver-wrench"></i>
</div>
<h5>Servis</h5>
<p>Kelola layanan servis.</p>
</div>
</div>

<div class="col-md-3">
<div class="card-feature">
<div class="icon-dial">
<i class="fa-solid fa-chart-column"></i>
</div>
<h5>Laporan</h5>
<p>Melihat laporan booking.</p>
</div>
</div>

</div>
</div>
</section>

<footer>
&copy; <?= date('Y') ?> <strong>Pandi Motor</strong>
<br>
Sistem Booking Service Motor Berbasis Web
</footer>

</body>
</html>