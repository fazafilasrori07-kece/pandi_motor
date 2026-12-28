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

    .bl-page{ font-family:'Inter',sans-serif; color:var(--ink); }
    .bl-page h1, .bl-page h2, .bl-page h4, .bl-page h5, .bl-page h6, .bl-eyebrow{
        font-family:'Oswald',sans-serif;
        letter-spacing:.02em;
    }
    .bl-eyebrow{
        text-transform:uppercase;
        font-size:13px;
        font-weight:600;
        letter-spacing:.18em;
        color:var(--amber);
    }

    /* HERO */
    .bl-hero{
        background:var(--ink);
        background-image:repeating-linear-gradient(135deg, rgba(255,255,255,.03) 0px, rgba(255,255,255,.03) 1px, transparent 1px, transparent 14px);
        color:var(--white);
        border-radius:16px;
        padding:56px 48px;
        position:relative;
        overflow:hidden;
        margin-bottom:36px;
    }
    .bl-hero::after{
        content:"";
        position:absolute;
        left:0; bottom:0;
        width:100%;
        height:6px;
        background:repeating-linear-gradient(90deg, var(--amber) 0 22px, var(--ink) 22px 34px);
    }
    .bl-hero h1{
        font-weight:700;
        font-size:2.3rem;
        text-transform:uppercase;
        line-height:1.15;
        margin-top:8px;
    }
    .bl-hero h1 em{ font-style:normal; color:var(--amber); }
    .bl-hero p{ color:#d7d9dd; font-size:16px; max-width:560px; margin-top:14px; margin-bottom:0; }
    .bl-hero-icon{
        width:130px; height:130px;
        border-radius:50%;
        background:var(--red);
        display:flex; align-items:center; justify-content:center;
        margin:0 auto;
        box-shadow:inset 0 0 0 8px rgba(255,255,255,.08), 0 16px 32px rgba(0,0,0,.25);
    }
    .bl-hero-icon i{ font-size:58px; color:var(--white); }

    /* FILTER */
    .bl-filter{ display:flex; gap:10px; flex-wrap:wrap; margin-bottom:32px; }
    .bl-chip{
        font-family:'Oswald',sans-serif;
        font-size:12.5px;
        text-transform:uppercase;
        letter-spacing:.06em;
        padding:8px 18px;
        border-radius:30px;
        cursor:pointer;
        border:1px solid var(--line);
        background:var(--white);
        color:var(--steel);
        transition:.2s ease;
    }
    .bl-chip:hover{ border-color:var(--red); color:var(--red); }
    .bl-chip.active{ background:var(--red); border-color:var(--red); color:var(--white); }

    /* BADGE */
    .bl-badge{
        display:inline-block;
        background:var(--red);
        color:var(--white);
        font-family:'Oswald',sans-serif;
        font-size:11.5px;
        text-transform:uppercase;
        letter-spacing:.06em;
        padding:5px 12px;
        border-radius:20px;
    }

    /* CARDS */
    .bl-card{
        border:1px solid var(--line);
        border-radius:14px;
        overflow:hidden;
        background:var(--white);
        transition:.25s ease;
    }
    .bl-card:hover{
        transform:translateY(-6px);
        border-color:var(--red);
        box-shadow:0 18px 34px rgba(27,30,36,.08);
    }

    .bl-icon-art{
        background:var(--paper);
        display:flex; align-items:center; justify-content:center;
        position:relative;
    }
    .bl-icon-art .dial{
        width:74px; height:74px;
        border-radius:50%;
        background:var(--red);
        color:var(--white);
        display:flex; align-items:center; justify-content:center;
        font-size:28px;
        position:relative;
    }
    .bl-icon-art .dial::before{
        content:"";
        position:absolute; inset:-9px;
        border-radius:50%;
        background:repeating-conic-gradient(var(--ink) 0deg 3deg, transparent 3deg 20deg);
        z-index:-1;
    }
    .bl-icon-art.featured{ height:100%; min-height:220px; }
    .bl-icon-art.featured .dial{ width:96px; height:96px; font-size:36px; }
    .bl-icon-art.grid{ height:150px; }

    .bl-card h4, .bl-card h6{ font-weight:600; text-transform:uppercase; letter-spacing:.01em; }
    .bl-card p{ color:var(--steel); }
    .bl-meta{ color:var(--steel); font-size:13px; display:flex; align-items:center; gap:6px; }
    .bl-meta i{ color:var(--red); }

    /* CTA */
    .bl-cta{
        text-align:center;
        margin-top:48px;
        padding:40px;
        border-radius:16px;
        background:var(--ink);
        background-image:repeating-linear-gradient(135deg, rgba(255,255,255,.03) 0px, rgba(255,255,255,.03) 1px, transparent 1px, transparent 14px);
        color:var(--white);
    }
    .bl-cta h5{ text-transform:uppercase; font-weight:700; }
    .bl-cta p{ color:#d7d9dd; }
    .bl-cta-btn{
        background:var(--red);
        color:var(--white);
        padding:13px 30px;
        border-radius:30px;
        text-decoration:none;
        display:inline-flex;
        align-items:center;
        gap:10px;
        font-weight:600;
        letter-spacing:.02em;
        transition:.25s ease;
        box-shadow:0 10px 24px rgba(214,41,28,.25);
    }
    .bl-cta-btn:hover{ background:var(--red-dark); color:var(--white); transform:translateY(-3px); }
</style>

<div class="bl-page">

<!-- HERO -->
<div class="bl-hero">
    <div class="row align-items-center g-4">
        <div class="col-md-8">
            <div class="bl-eyebrow">Blog Pandi Motor</div>
            <h1>Tips &amp; <em>Perawatan</em> Motor</h1>
            <p>Informasi seputar perawatan motor agar kendaraan Anda selalu prima di jalan.</p>
        </div>
        <div class="col-md-4 text-center">
            <div class="bl-hero-icon"><i class="fa-solid fa-newspaper"></i></div>
        </div>
    </div>
</div>

<!-- FILTER KATEGORI -->
<div class="bl-filter">
    <span class="bl-chip active">Semua</span>
    <span class="bl-chip">Tips Servis</span>
    <span class="bl-chip">Perawatan</span>
    <span class="bl-chip">Info Bengkel</span>
</div>

<!-- ARTIKEL UTAMA (FEATURED) -->
<div class="bl-card mb-4">
    <div class="row g-0">
        <div class="col-md-4">
            <div class="bl-icon-art featured">
                <div class="dial"><i class="fa-solid fa-screwdriver-wrench"></i></div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="p-4">
                <span class="bl-badge mb-2 d-inline-block">Tips Servis</span>
                <h4 class="mt-2">5 Tanda Motor Anda Perlu Segera Diservis</h4>
                <p>Banyak pemilik motor sering mengabaikan tanda-tanda kerusakan kecil hingga menjadi masalah besar. Kenali 5 tanda penting ini agar motor Anda tetap aman dan nyaman dikendarai setiap hari...</p>
                <div class="d-flex flex-wrap align-items-center gap-3 mt-3">
                    <span class="bl-meta"><i class="fa-solid fa-calendar-days"></i>1 Juni 2025</span>
                    <span class="bl-meta"><i class="fa-solid fa-user"></i>Tim Pandi Motor</span>
                    <span class="bl-meta"><i class="fa-solid fa-clock"></i>5 menit baca</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- GRID ARTIKEL -->
<div class="row g-4">

    <div class="col-md-4">
        <div class="bl-card h-100">
            <div class="bl-icon-art grid"><div class="dial"><i class="fa-solid fa-oil-can"></i></div></div>
            <div class="p-3">
                <span class="bl-badge mb-2 d-inline-block">Perawatan</span>
                <h6 class="mt-1">Kapan Waktu yang Tepat Ganti Oli Motor?</h6>
                <p class="small">Jangan tunggu suara mesin kasar. Ganti oli setiap 2.000–3.000 km untuk menjaga performa mesin tetap optimal...</p>
                <hr class="my-2">
                <span class="bl-meta"><i class="fa-solid fa-calendar-days"></i>15 Mei 2025&nbsp;·&nbsp;<i class="fa-solid fa-clock ms-1"></i>3 menit baca</span>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="bl-card h-100">
            <div class="bl-icon-art grid"><div class="dial"><i class="fa-solid fa-link"></i></div></div>
            <div class="p-3">
                <span class="bl-badge mb-2 d-inline-block">Perawatan</span>
                <h6 class="mt-1">Tips Merawat Rantai Motor Agar Awet</h6>
                <p class="small">Pastikan rantai selalu terlumasi dan ketegangannya pas. Rantai kendur bisa berbahaya saat berkendara di kecepatan tinggi...</p>
                <hr class="my-2">
                <span class="bl-meta"><i class="fa-solid fa-calendar-days"></i>10 Mei 2025&nbsp;·&nbsp;<i class="fa-solid fa-clock ms-1"></i>3 menit baca</span>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="bl-card h-100">
            <div class="bl-icon-art grid"><div class="dial"><i class="fa-solid fa-motorcycle"></i></div></div>
            <div class="p-3">
                <span class="bl-badge mb-2 d-inline-block">Info Bengkel</span>
                <h6 class="mt-1">Keuntungan Booking Servis Online vs Langsung</h6>
                <p class="small">Hemat waktu, hindari antrian panjang, dan tetap produktif. Ini alasan kenapa booking online jadi pilihan cerdas...</p>
                <hr class="my-2">
                <span class="bl-meta"><i class="fa-solid fa-calendar-days"></i>3 Mei 2025&nbsp;·&nbsp;<i class="fa-solid fa-clock ms-1"></i>4 menit baca</span>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="bl-card h-100">
            <div class="bl-icon-art grid"><div class="dial"><i class="fa-solid fa-car-battery"></i></div></div>
            <div class="p-3">
                <span class="bl-badge mb-2 d-inline-block">Tips Servis</span>
                <h6 class="mt-1">Cara Merawat Aki Motor Agar Tahan Lama</h6>
                <p class="small">Aki lemah bikin motor susah hidup di pagi hari. Ketahui cara mudah merawat aki agar tidak cepat soak...</p>
                <hr class="my-2">
                <span class="bl-meta"><i class="fa-solid fa-calendar-days"></i>25 Apr 2025&nbsp;·&nbsp;<i class="fa-solid fa-clock ms-1"></i>3 menit baca</span>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="bl-card h-100">
            <div class="bl-icon-art grid"><div class="dial"><i class="fa-solid fa-gauge-high"></i></div></div>
            <div class="p-3">
                <span class="bl-badge mb-2 d-inline-block">Perawatan</span>
                <h6 class="mt-1">Pentingnya Cek Tekanan Angin Ban Secara Rutin</h6>
                <p class="small">Ban kempis tidak hanya boros bahan bakar, tapi juga berisiko menyebabkan kecelakaan. Cek tekanan ban minimal seminggu sekali...</p>
                <hr class="my-2">
                <span class="bl-meta"><i class="fa-solid fa-calendar-days"></i>18 Apr 2025&nbsp;·&nbsp;<i class="fa-solid fa-clock ms-1"></i>2 menit baca</span>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="bl-card h-100">
            <div class="bl-icon-art grid"><div class="dial"><i class="fa-solid fa-wind"></i></div></div>
            <div class="p-3">
                <span class="bl-badge mb-2 d-inline-block">Perawatan</span>
                <h6 class="mt-1">Cara Membersihkan Filter Udara Motor Sendiri</h6>
                <p class="small">Filter udara kotor bikin tarikan motor berat dan boros BBM. Pelajari cara membersihkannya sendiri di rumah dengan mudah...</p>
                <hr class="my-2">
                <span class="bl-meta"><i class="fa-solid fa-calendar-days"></i>10 Apr 2025&nbsp;·&nbsp;<i class="fa-solid fa-clock ms-1"></i>4 menit baca</span>
            </div>
        </div>
    </div>

</div>

<!-- CTA -->
<div class="bl-cta">
    <h5>Motor Anda Butuh Servis?</h5>
    <p>Jangan tunda lagi! Booking servis sekarang dan dapatkan penanganan terbaik.</p>
    <a href="<?= base_url('booking') ?>" class="bl-cta-btn">
        <i class="fa-solid fa-screwdriver-wrench"></i>
        Booking Servis Sekarang
    </a>
</div>

</div>

<?= $this->endSection() ?>