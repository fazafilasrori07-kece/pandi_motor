<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Servis - Pandi Motor</title>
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
            --ok-bg:#e5f3ec;
            --ok-text:#1f7a4d;
            --danger-bg:#fbe4e1;
            --danger-text:#a81f15;
            --pending-bg:#fdf1d6;
            --pending-text:#8a6400;
        }

        body{ font-family:'Inter',sans-serif; background-color:var(--paper); color:var(--ink); min-height:100vh; }

        h4,.form-section-title{ font-family:'Oswald',sans-serif; letter-spacing:.02em; }

        @keyframes fullRotate{ 0%{ transform:rotate(0deg); } 100%{ transform:rotate(360deg); } }
        .wrench-icon{
            display:inline-flex;
            animation:fullRotate 4s linear infinite;
            color:var(--red);
            margin-right:8px;
        }
        @media (prefers-reduced-motion: reduce){ .wrench-icon{ animation:none; } }

        /* Navbar */
        .navbar{ background:var(--paper) !important; border-bottom:1px solid var(--line); padding:16px 0; }
        .navbar-brand{
            font-family:'Oswald',sans-serif;
            font-weight:700;
            color:var(--ink) !important;
            text-transform:uppercase;
            letter-spacing:.03em;
            font-size:22px;
        }
        .navbar-brand span{ color:var(--red) !important; }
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
        .nav-link.text-danger{ color:var(--steel) !important; }
        .nav-link.text-danger:hover{ color:var(--red) !important; }

        /* Section Title */
        .section-title{
            font-weight:700;
            text-transform:uppercase;
            font-size:20px;
            color:var(--ink);
            border-left:4px solid var(--red);
            padding-left:14px;
            margin-bottom:2rem !important;
        }

        /* Table Card */
        .table-container{
            background:var(--white);
            border:1px solid var(--line);
            border-radius:16px;
            box-shadow:0 4px 14px rgba(27,30,36,.04);
            padding:20px;
        }
        .table thead{ background:var(--paper); }
        .table th{
            color:var(--red) !important;
            text-transform:uppercase;
            font-size:.76rem;
            font-weight:700;
            letter-spacing:.04em;
            font-family:'Oswald',sans-serif;
            padding:15px;
            border-bottom:2px solid var(--line);
        }
        .table td{ padding:15px; vertical-align:middle; color:var(--ink); border-color:var(--line); }
        .table tbody tr:hover{ background:var(--paper); }

        .price-tag{ color:var(--red); font-weight:700; font-family:'Oswald',sans-serif; }

        /* Badge Status */
        .status-badge{
            font-size:.7rem;
            font-weight:700;
            padding:6px 12px;
            border-radius:6px;
            text-transform:uppercase;
            letter-spacing:.03em;
            display:inline-block;
        }
        .status-selesai{ background:var(--ok-bg); color:var(--ok-text); }
        .status-ditolak{ background:var(--danger-bg); color:var(--danger-text); }
        .status-default{ background:var(--pending-bg); color:var(--pending-text); }

        /* Empty state */
        .empty-state{
            background:var(--white);
            border:1px solid var(--line);
            border-radius:14px;
            padding:40px;
            text-align:center;
            color:var(--steel);
        }
        .alert-link{ color:var(--red); font-weight:700; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light sticky-top">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url('index.php/beranda') ?>">
            <span class="wrench-icon"><i class="fa-solid fa-screwdriver-wrench"></i></span>
            Pandi <span>Motor</span>
        </a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="navbar-nav ms-auto gap-1">
                <a class="nav-link" href="<?= base_url('index.php/beranda') ?>"><i class="fa-solid fa-house me-1"></i> Beranda</a>
                <a class="nav-link" href="<?= base_url('index.php/booking') ?>"><i class="fa-solid fa-calendar-check me-1"></i> Booking</a>
                <a class="nav-link" href="<?= base_url('index.php/status-booking') ?>"><i class="fa-solid fa-bell me-1"></i> Status</a>
                <a class="nav-link active" href="<?= base_url('index.php/riwayat') ?>"><i class="fa-solid fa-clock-rotate-left me-1"></i> Riwayat</a>
                <a class="nav-link text-danger" href="<?= base_url('index.php/logout') ?>"><i class="fa-solid fa-right-from-bracket me-1"></i> Logout</a>
            </div>
        </div>
    </div>
</nav>

<div class="container mt-5 mb-5">
    <h4 class="section-title">Riwayat Servis Motor</h4>

    <?php
    $svcMap = [];
    foreach($services as $s) $svcMap[$s['id']] = $s;
    $schMap = [];
    foreach($schedules as $sc) $schMap[$sc['id']] = $sc;
    ?>

    <?php if(empty($bookings)): ?>
        <div class="empty-state">
            Belum ada riwayat servis. <a href="<?= base_url('index.php/booking') ?>" class="alert-link">Booking sekarang!</a>
        </div>
    <?php else: ?>
        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Jenis Servis</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Kendaraan</th>
                            <th>Plat Nomor</th>
                            <th>Total Biaya</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($bookings as $i => $b): ?>
                        <?php
                            $svc = $svcMap[$b['service_id']] ?? null;
                            $sch = $schMap[$b['schedule_id']] ?? null;

                            $statusLower = strtolower($b['status']);
                            if (strpos($statusLower, 'tolak') !== false || strpos($statusLower, 'batal') !== false) {
                                $badgeClass = 'status-ditolak';
                            } elseif (strpos($statusLower, 'selesai') !== false) {
                                $badgeClass = 'status-selesai';
                            } else {
                                $badgeClass = 'status-default';
                            }
                        ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td class="fw-bold"><?= esc($svc['nama_servis'] ?? '-') ?></td>
                            <td><?= $sch ? date('d M Y', strtotime($sch['tanggal'])) : '-' ?></td>
                            <td><?= esc($sch['slot_jam'] ?? '-') ?> WIB</td>
                            <td><?= esc($b['merek_motor']) ?></td>
                            <td><?= esc($b['plat_nomor']) ?></td>
                            <td><span class="price-tag">Rp <?= number_format($svc['tarif'] ?? 0, 0, ',', '.') ?></span></td>
                            <td class="text-center"><span class="status-badge <?= $badgeClass ?>"><?= esc($b['status']) ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>