<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Pandi Motor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --ink: #1b1e24;
            --ink-soft: #252a32;
            --paper: #f7f4ee;
            --red: #d6291c;
            --red-dark: #a81f15;
            --amber: #f2a900;
            --steel: #5b6472;
            --line: #e6e0d3;
            --white: #ffffff;

            --ok-bg: #e5f3ec;
            --ok-text: #1f7a4d;
            --danger-bg: #fbe4e1;
            --danger-text: #a81f15;
            --pending-bg: #fdf1d6;
            --pending-text: #8a6400;
            --info-bg: #e3edfa;
            --info-text: #1d4ed8;
            --teal-bg: #e0f2f0;
            --teal-text: #0f766e;
            --neutral-bg: #ece7db;
            --neutral-text: #5b6472;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--paper);
            color: var(--ink);
            overflow-x: hidden;
        }

        h2,
        h4,
        h5,
        .form-label {
            font-family: 'Oswald', sans-serif;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            height: 100vh;
            background: var(--ink);
            background-image: repeating-linear-gradient(135deg, rgba(255, 255, 255, .02) 0px, rgba(255, 255, 255, .02) 1px, transparent 1px, transparent 14px);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 4px 0 20px rgba(0, 0, 0, .15);
            border-right: 4px solid transparent;
            border-image: repeating-linear-gradient(180deg, var(--amber) 0 20px, var(--ink) 20px 30px) 1;
        }

        .main-content {
            margin-left: 260px;
            padding: 40px;
            min-height: 100vh;
        }

        .brand-row {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-dial {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--red);
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            position: relative;
        }

        .brand-dial::before {
            content: "";
            position: absolute;
            inset: -6px;
            border-radius: 50%;
            background: repeating-conic-gradient(rgba(255, 255, 255, .35) 0deg 3deg, transparent 3deg 22deg);
            z-index: -1;
        }

        .brand-dial i {
            animation: wrench-spin 4s linear infinite;
        }

        @keyframes wrench-spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .brand-dial i {
                animation: none;
            }
        }

        .brand-word {
            font-family: 'Oswald', sans-serif;
            font-weight: 700;
            color: var(--white);
            text-transform: uppercase;
            letter-spacing: .03em;
            font-size: 16.5px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            color: #9aa0aa;
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 14.5px;
            border-left: 3px solid transparent;
            transition: .2s ease;
        }

        .menu-link i {
            width: 24px;
            font-size: 1rem;
        }

        .menu-link:hover {
            background: var(--ink-soft);
            color: var(--white);
            border-left-color: var(--amber);
        }

        .menu-link.active {
            background: var(--red);
            color: var(--white);
            border-left-color: var(--amber);
        }

        .menu-link.logout-link {
            color: #c7cbd2;
        }

        .menu-link.logout-link:hover {
            background: rgba(214, 41, 28, .15);
            color: var(--white);
            border-left-color: var(--amber);
        }

        /* TOP PROFILE */
        .top-profile {
            background: var(--white);
            padding: 16px 32px;
            border-radius: 14px;
            border: 1px solid var(--line);
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 14px rgba(27, 30, 36, .03);
            margin-bottom: 40px;
        }

        .btn-profil-bengkel {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 16px;
            border-radius: 10px;
            background: rgba(242, 169, 0, .1);
            border: 1px solid rgba(242, 169, 0, .4);
            color: var(--red-dark);
            font-weight: 700;
            font-size: .82rem;
            text-decoration: none;
            transition: .2s ease;
        }

        .btn-profil-bengkel i {
            color: var(--amber);
            font-size: .95rem;
        }

        .btn-profil-bengkel:hover {
            background: var(--amber);
            border-color: var(--amber);
            color: var(--ink);
        }

        .btn-profil-bengkel.active {
            background: var(--amber);
            border-color: var(--amber);
            color: var(--ink);
        }

        .profile-avatar {
            width: 44px;
            height: 44px;
            background: var(--ink);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            color: var(--white);
            font-size: 16px;
            position: relative;
        }

        .profile-avatar::before {
            content: "";
            position: absolute;
            inset: -5px;
            border-radius: 50%;
            background: repeating-conic-gradient(var(--amber) 0deg 3deg, transparent 3deg 22deg);
            z-index: -1;
        }

        .profile-status-dot {
            position: absolute;
            bottom: -1px;
            right: -1px;
            width: 12px;
            height: 12px;
            background: var(--ok-text);
            border: 2px solid var(--white);
            border-radius: 50%;
        }

        .role-chip {
            background: var(--paper);
            border: 1px solid var(--line);
            color: var(--red);
            font-family: 'Oswald', sans-serif;
            font-size: .66rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            padding: 2px 9px;
            border-radius: 20px;
            margin-left: 8px;
        }

        /* STAT CARDS */
        .stat-card {
            border-radius: 16px;
            border: 1px solid var(--line);
            background: var(--white);
            padding: 20px;
            box-shadow: 0 6px 18px rgba(27, 30, 36, .03);
            position: relative;
            overflow: hidden;
            transition: .25s ease;
            cursor: pointer;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 32px rgba(27, 30, 36, .08);
        }

        .stat-card.active-filter {
            border: 2px solid var(--red) !important;
            background: #fdf5f4;
        }

        .stat-icon-box {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            margin-bottom: 12px;
        }

        .stat-label {
            color: var(--steel);
            font-size: .76rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .05em;
            display: block;
            margin-bottom: 4px;
        }

        .stat-number {
            font-weight: 700;
            margin: 0;
        }

        /* TABLE CARD */
        .table-card {
            background: var(--white);
            border-radius: 18px;
            border: 1px solid var(--line);
            box-shadow: 0 8px 24px rgba(27, 30, 36, .03);
            overflow: hidden;
        }

        .table-card-header {
            padding: 22px 32px;
            background: var(--white);
            border-bottom: 1px solid var(--line);
        }

        .table-card-header h5 {
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .02em;
            font-size: 1rem;
            color: var(--ink);
        }

        .table-card-header i.fa-bolt {
            color: var(--amber) !important;
        }

        #filter-indicator {
            background: var(--ink) !important;
            color: var(--white) !important;
            border-radius: 20px !important;
            font-family: 'Oswald', sans-serif;
            font-size: .72rem;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .table th {
            font-family: 'Oswald', sans-serif;
            font-weight: 600;
            text-transform: uppercase;
            font-size: .72rem;
            letter-spacing: .06em;
            color: var(--steel);
            padding: 16px 24px;
            border-color: var(--line);
        }

        .table td {
            padding: 18px 24px;
            border-color: var(--line);
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background: var(--paper);
        }

        .service-chip {
            background: var(--paper) !important;
            color: var(--ink) !important;
            border: 1px solid var(--line) !important;
            border-radius: 8px;
            font-weight: 500;
            padding: 5px 12px;
        }

        /* BADGES STATUS */
        .badge-pill-custom {
            padding: 6px 14px;
            border-radius: 100px;
            font-weight: 700;
            font-size: .72rem;
            letter-spacing: .03em;
            text-transform: uppercase;
            display: inline-block;
        }

        .badge-menunggu {
            background: var(--pending-bg);
            color: var(--pending-text);
        }

        .badge-dikonfirmasi {
            background: var(--info-bg);
            color: var(--info-text);
        }

        .badge-dikerjakan {
            background: var(--teal-bg);
            color: var(--teal-text);
        }

        .badge-selesai {
            background: var(--ok-bg);
            color: var(--ok-text);
        }

        .badge-ditolak {
            background: var(--danger-bg);
            color: var(--danger-text);
        }

        .badge-dibatalkan {
            background: var(--neutral-bg);
            color: var(--neutral-text);
        }

        .reject-note {
            border-radius: 8px;
            border-left: 3px solid var(--red) !important;
            background: var(--danger-bg);
            max-width: 190px;
        }

        .reject-note .label {
            font-size: .65rem;
            letter-spacing: .03em;
            color: var(--red-dark);
            text-transform: uppercase;
            font-weight: 700;
            display: block;
        }

        .reject-note p {
            font-size: .75rem;
            line-height: 1.25;
            font-style: italic;
            color: var(--ink);
            margin: 0;
        }

        /* ACTION BUTTONS */
        .action-btn-circle {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: .2s ease;
            border: none;
        }

        .btn-action-ok {
            background: var(--ok-text);
            color: var(--white);
        }

        .btn-action-ok:hover {
            background: #175c3a;
            color: var(--white);
        }

        .btn-action-danger {
            background: var(--red);
            color: var(--white);
        }

        .btn-action-danger:hover {
            background: var(--red-dark);
            color: var(--white);
        }

        .btn-action-ink {
            background: var(--ink);
            color: var(--white);
        }

        .btn-action-ink:hover {
            background: var(--ink-soft);
            color: var(--white);
        }

        .form-select:focus {
            border-color: var(--red) !important;
            box-shadow: 0 0 0 .2rem rgba(214, 41, 28, .12);
        }

        footer {
            color: var(--steel);
        }

        /* MODAL TOLAK */
        .modal-content{
            border-radius: 16px;
            border: 1px solid var(--line);
            overflow: hidden;
        }
        .modal-header{
            background: var(--white);
            border-bottom: 1px solid var(--line);
            border-top: 4px solid var(--red);
            padding: 20px 24px;
        }
        .modal-header .modal-title{
            font-family: 'Oswald', sans-serif;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .02em;
            font-size: 1rem;
            color: var(--ink);
        }
        .modal-header i{ color: var(--red); }
        .modal-body{ padding: 22px 24px; }
        .modal-body .form-label{
            font-weight: 500;
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: var(--ink);
        }
        .modal-body textarea.form-control{
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 12px 14px;
            font-family: 'Inter', sans-serif;
        }
        .modal-body textarea.form-control:focus{
            border-color: var(--red);
            box-shadow: 0 0 0 .2rem rgba(214,41,28,.1);
        }
        .modal-footer{ border-top: 1px solid var(--line); padding: 16px 24px; }
        .btn-modal-batal{
            border: 1px solid var(--line);
            color: var(--steel);
            background: var(--white);
            border-radius: 8px;
            font-weight: 600;
            padding: 8px 18px;
        }
        .btn-modal-batal:hover{ background: var(--paper); color: var(--ink); }
        .btn-modal-tolak{
            background: var(--red);
            color: var(--white);
            border: none;
            border-radius: 8px;
            font-family: 'Oswald', sans-serif;
            font-weight: 600;
            letter-spacing: .03em;
            text-transform: uppercase;
            padding: 8px 20px;
        }
        .btn-modal-tolak:hover{ background: var(--red-dark); color: var(--white); }
    </style>
</head>

<body>

    <div class="sidebar">
        <div>
            <div class="brand-row mb-4 px-2">
                <div class="brand-dial"><i class="fa-solid fa-screwdriver-wrench"></i></div>
                <span class="brand-word">Pandi Motor</span>
            </div>
            <hr style="border-color: rgba(255,255,255,0.1)">

            <nav class="mt-4">
                <a href="<?= base_url('index.php/admin/dashboard') ?>" class="menu-link active">
                    <i class="fa-solid fa-chart-pie me-2"></i> Dashboard
                </a>
                <a href="<?= base_url('index.php/admin/servis') ?>" class="menu-link">
                    <i class="fa-solid fa-gears me-2"></i> Data Servis
                </a>
                <a href="<?= base_url('index.php/admin/jadwal') ?>" class="menu-link">
                    <i class="fa-solid fa-calendar-days me-2"></i> Atur Jadwal
                </a>
                <a href="<?= base_url('index.php/admin/laporan') ?>" class="menu-link">
                    <i class="fa-solid fa-file-invoice-dollar me-2"></i> Laporan
                </a>

            </nav>
        </div>

        <div>
            <a href="<?= base_url('index.php/admin/logout') ?>" class="menu-link logout-link w-100 mb-0">
                <i class="fa-solid fa-right-from-bracket me-2"></i> Keluar Panel
            </a>
        </div>
    </div>

    <div class="main-content">

        <div class="top-profile">
            <a href="<?= base_url('index.php/admin/profil') ?>" class="btn-profil-bengkel">
                <i class="fa-solid fa-id-card"></i> Profil Bengkel
            </a>
            <div class="d-flex align-items-center gap-2">
                <div class="profile-avatar">
                    <i class="fa-solid fa-user-gear"></i>
                    <span class="profile-status-dot"></span>
                </div>
                <div>
                    <small class="d-block" style="font-size: 0.7rem; font-weight: 600; color: var(--steel);">LOGGED IN
                        AS</small>
                    <span class="fw-bold" style="font-size: 0.9rem; color: var(--ink);"><?= esc($username) ?><span
                            class="role-chip">Admin</span></span>
                </div>
            </div>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div
                class="alert alert-success bg-success text-white border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-center">
                <i class="fa-solid fa-circle-check me-2 fs-5"></i> <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <div class="row g-3 mb-5 row-cols-1 row-cols-sm-2 row-cols-md-5">
            <div class="col">
                <div class="card stat-card active-filter" id="card-Semua" onclick="filterStatus('Semua')">
                    <div class="stat-icon-box" style="background: rgba(27, 30, 36, 0.06); color: var(--ink);">
                        <i class="fa-solid fa-folder-open"></i>
                    </div>
                    <span class="stat-label">Total Booking</span>
                    <h2 class="stat-number" style="color: var(--ink);"><?= $total_booking ?></h2>
                </div>
            </div>
            <div class="col">
                <div class="card stat-card" id="card-Menunggu" onclick="filterStatus('Menunggu')">
                    <div class="stat-icon-box" style="background: var(--pending-bg); color: var(--pending-text);">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                    <span class="stat-label">Menunggu</span>
                    <h2 class="stat-number" style="color: var(--pending-text);"><?= $menunggu ?></h2>
                </div>
            </div>
            <div class="col">
                <div class="card stat-card" id="card-Dikonfirmasi" onclick="filterStatus('Dikonfirmasi')">
                    <div class="stat-icon-box" style="background: var(--info-bg); color: var(--info-text);">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <span class="stat-label">Dikonfirmasi</span>
                    <h2 class="stat-number" style="color: var(--info-text);"><?= $dikonfirmasi ?></h2>
                </div>
            </div>
            <div class="col">
                <div class="card stat-card" id="card-Selesai" onclick="filterStatus('Selesai')">
                    <div class="stat-icon-box" style="background: var(--ok-bg); color: var(--ok-text);">
                        <i class="fa-solid fa-flag-checkered"></i>
                    </div>
                    <span class="stat-label">Selesai</span>
                    <h2 class="stat-number" style="color: var(--ok-text);"><?= $selesai ?></h2>
                </div>
            </div>
            <div class="col">
                <div class="card stat-card" id="card-Ditolak" onclick="filterStatus('Ditolak')">
                    <div class="stat-icon-box" style="background: var(--danger-bg); color: var(--red);">
                        <i class="fa-solid fa-circle-xmark"></i>
                    </div>
                    <span class="stat-label">Ditolak</span>
                    <h2 class="stat-number" style="color: var(--red);"><?= $ditolak ?></h2>
                </div>
            </div>
        </div>

        <div class="card table-card">
            <div class="table-card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0 d-flex align-items-center">
                    <i class="fa-solid fa-bolt me-2"></i> Antrean Booking Masuk
                </h5>
                <span class="badge px-3 py-2" id="filter-indicator">Tampilan: Semua Data</span>
            </div>
            <div class="card-body p-0">
                <?php
                $svcMap = [];
                foreach ($services as $s)
                    $svcMap[$s['id']] = $s;
                $schMap = [];
                foreach ($schedules as $sc)
                    $schMap[$sc['id']] = $sc;
                $usrMap = [];
                foreach ($users as $u)
                    $usrMap[$u['id']] = $u;
                ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4 text-center" style="width: 70px;">No</th>
                                <th>Pelanggan</th>
                                <th>Layanan Servis</th>
                                <th>Waktu Pelaksanaan</th>
                                <th>Identitas Motor</th>
                                <th>Status Penanganan</th>
                                <th class="pe-4 text-end" style="width: 180px;">Aksi Cepat</th>
                            </tr>
                        </thead>
                        <tbody id="main-table-body">
                            <?php if (empty($bookings)): ?>
                                <tr id="row-empty-original">
                                    <td colspan="7" class="text-center py-5 fw-medium" style="color: var(--steel);">Belum
                                        ada data antrean
                                        booking baru saat ini.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($bookings as $i => $b): ?>
                                    <?php
                                    $svc = $svcMap[$b['service_id']] ?? null;
                                    $sch = $schMap[$b['schedule_id']] ?? null;
                                    $usr = $usrMap[$b['user_id']] ?? null;
                                    $badgeClass = match ($b['status']) {
                                        'Menunggu' => 'badge-menunggu',
                                        'Dikonfirmasi' => 'badge-dikonfirmasi',
                                        'Sedang Dikerjakan' => 'badge-dikerjakan',
                                        'Selesai' => 'badge-selesai',
                                        'Ditolak' => 'badge-ditolak',
                                        'Dibatalkan' => 'badge-dibatalkan',
                                        default => 'bg-secondary text-white'
                                    };
                                    ?>
                                    <tr class="item-baris-booking" data-status="<?= esc($b['status']) ?>">
                                        <td class="ps-4 text-center"><span class="fw-bold"
                                                style="color: var(--steel);"><?= $i + 1 ?></span></td>
                                        <td>
                                            <div class="fw-bold" style="color: var(--ink);">
                                                <?= esc($usr['nama'] ?? '-') ?>
                                            </div>
                                            <div class="small" style="color: var(--steel);"><i
                                                    class="fa-solid fa-phone fa-xs me-1"></i><?= esc($usr['no_hp'] ?? '-') ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span
                                                class="badge service-chip fw-semibold"><?= esc($svc['nama_servis'] ?? '-') ?></span>
                                        </td>
                                        <td>
                                            <div class="fw-bold" style="color: var(--ink);">
                                                <?= $sch ? date('d M Y', strtotime($sch['tanggal'])) : '-' ?>
                                            </div>
                                            <div class="small" style="color: var(--steel);"><i
                                                    class="fa-regular fa-clock fa-xs me-1"></i><?= esc($sch['slot_jam'] ?? '-') ?>
                                                WIB</div>
                                        </td>
                                        <td>
                                            <div class="fw-bold" style="color: var(--ink);"><?= esc($b['merek_motor']) ?></div>
                                            <div class="small fw-bold"
                                                style="color: var(--red); font-size: 0.8rem; letter-spacing: 0.5px;"><i
                                                    class="fa-solid fa-id-card me-1"></i><?= esc($b['plat_nomor']) ?></div>
                                        </td>
                                        <td>
                                            <span
                                                class="badge badge-pill-custom <?= $badgeClass ?>"><?= esc($b['status']) ?></span>
                                            <?php if ($b['status'] == 'Ditolak'): ?>
                                                <div class="card reject-note mt-2 shadow-sm">
                                                    <div class="p-2">
                                                        <span class="label">
                                                            <i class="fa-solid fa-comment-dots me-1"></i>Alasan Tolak:
                                                        </span>
                                                        <p>
                                                            "<?= !empty($b['catatan']) ? esc($b['catatan']) : 'Alasan tidak ditentukan.' ?>"
                                                        </p>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="pe-4 text-end">

                                            <?php if ($b['status'] == 'Menunggu'): ?>
                                                <div class="d-flex gap-1 justify-content-end">
                                                    <a href="<?= base_url('index.php/admin/konfirmasi/' . $b['id']) ?>"
                                                        class="action-btn-circle btn-action-ok" title="Konfirmasi Booking"
                                                        onclick="return confirm('Konfirmasi booking ini?')">
                                                        <i class="fa-solid fa-check"></i>
                                                    </a>

                                                    <button type="button" class="action-btn-circle btn-action-danger"
                                                        title="Tolak Booking" data-bs-toggle="modal"
                                                        data-bs-target="#modalTolak<?= $b['id'] ?>">
                                                        <i class="fa-solid fa-xmark"></i>
                                                    </button>
                                                </div>

                                            <?php elseif ($b['status'] == 'Dikonfirmasi'): ?>

                                                <form action="<?= base_url('index.php/admin/update-status/' . $b['id']) ?>"
                                                    method="POST" class="d-flex gap-1 justify-content-end">
                                                    <?= csrf_field() ?>
                                                    <select name="status" class="form-select form-select-sm shadow-sm"
                                                        style="border-radius: 8px; width: 110px;">
                                                        <option value="Sedang Dikerjakan">Kerjakan</option>
                                                        <option value="Selesai">Selesai</option>
                                                    </select>
                                                    <button type="submit" class="action-btn-circle btn-action-ink">
                                                        <i class="fa-solid fa-arrow-right"></i>
                                                    </button>
                                                </form>

                                            <?php elseif ($b['status'] == 'Sedang Dikerjakan'): ?>

                                                <form action="<?= base_url('index.php/admin/update-status/' . $b['id']) ?>"
                                                    method="POST" class="d-flex justify-content-end">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="status" value="Selesai">
                                                    <button type="submit" class="btn btn-action-ok btn-sm px-3 fw-bold"
                                                        style="border-radius: 10px;">
                                                        <i class="fa-solid fa-check-double me-1"></i> Selesai
                                                    </button>
                                                </form>

                                            <?php elseif (
                                                $b['status'] == 'Selesai' ||
                                                $b['status'] == 'Ditolak' ||
                                                $b['status'] == 'Dibatalkan'
                                            ): ?>

                                                <a href="<?= base_url('index.php/admin/hapus-booking/' . $b['id']) ?>"
                                                    class="action-btn-circle btn-action-danger" title="Hapus Booking"
                                                    onclick="return confirm('Yakin ingin menghapus data booking ini?')">
                                                    <i class="fa-solid fa-trash"></i>
                                                </a>

                                            <?php else: ?>

                                                <span class="small pe-3" style="color: var(--steel);">—</span>

                                            <?php endif; ?>

                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <footer class="py-4 mt-5">
            <small>© 2026 Pandi Motor Batang — Panel Admin Premium</small>
        </footer>
    </div>

    <!-- MODAL TOLAK (satu per booking, wajib ada di DOM agar Bootstrap bisa membukanya) -->
    <?php if (!empty($bookings)): ?>
        <?php foreach ($bookings as $b): ?>
            <?php if ($b['status'] == 'Menunggu'): ?>
                <div class="modal fade" id="modalTolak<?= $b['id'] ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <form action="<?= base_url('index.php/admin/tolak/' . $b['id']) ?>" method="POST">
                                <?= csrf_field() ?>
                                <div class="modal-header">
                                    <h5 class="modal-title"><i class="fa-solid fa-triangle-exclamation me-2"></i>Tolak Booking</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <label class="form-label">Alasan Penolakan</label>
                                    <textarea name="alasan" class="form-control" rows="4"
                                        placeholder="Contoh: Slot jadwal bentrok, sparepart belum tersedia, dll."
                                        required></textarea>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn-modal-batal" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn-modal-tolak">Tolak Booking</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function filterStatus(statusTarget) {
            document.querySelectorAll('.stat-card').forEach(card => {
                card.classList.remove('active-filter');
            });

            let activeCard = document.getElementById('card-' + statusTarget);
            if (activeCard) {
                activeCard.classList.add('active-filter');
            }

            let indicator = document.getElementById('filter-indicator');
            indicator.textContent = "Tampilan: " + (statusTarget === 'Semua' ? 'Semua Data' : statusTarget);

            let rows = document.querySelectorAll('.item-baris-booking');
            let dataDitemukan = false;

            rows.forEach(row => {
                let statusBaris = row.getAttribute('data-status');

                if (statusTarget === 'Semua') {
                    row.style.display = '';
                    dataDitemukan = true;
                } else if (statusBaris === statusTarget) {
                    row.style.display = '';
                    dataDitemukan = true;
                } else {
                    row.style.display = 'none';
                }
            });

            let existingAlert = document.getElementById('row-filter-empty');
            if (existingAlert) existingAlert.remove();

            if (!dataDitemukan) {
                let tbody = document.getElementById('main-table-body');
                let emptyRow = document.createElement('tr');
                emptyRow.id = 'row-filter-empty';
                emptyRow.innerHTML = `<td colspan="7" class="text-center py-5 fw-medium" style="color: var(--steel);">Tidak ada riwayat antrean dengan status "${statusTarget}" saat ini.</td>`;
                tbody.appendChild(emptyRow);
            }
        }
    </script>
</body>

</html>