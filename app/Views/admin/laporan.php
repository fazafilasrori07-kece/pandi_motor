<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Pandi Motor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

    <style>
        :root{
            --ink:#1b1e24;
            --ink-soft:#252a32;
            --paper:#f7f4ee;
            --red:#d6291c;
            --red-dark:#a81f15;
            --amber:#f2a900;
            --steel:#5b6472;
            --line:#e6e0d3;
            --white:#ffffff;

            --ok-bg:#e5f3ec;   --ok-text:#1f7a4d;
            --danger-bg:#fbe4e1; --danger-text:#a81f15;
            --pending-bg:#fdf1d6; --pending-text:#8a6400;
            --info-bg:#e3edfa;  --info-text:#1d4ed8;
            --teal-bg:#e0f2f0;  --teal-text:#0f766e;
            --neutral-bg:#ece7db; --neutral-text:#5b6472;
        }

        *{ box-sizing:border-box; }

        body{
            font-family:'Inter',sans-serif;
            background:var(--paper);
            color:var(--ink);
            overflow-x:hidden;
        }

        h2,h4,h5,h6,.form-label{ font-family:'Oswald',sans-serif; }

        /* SIDEBAR */
        .sidebar{
            width:260px;
            height:100vh;
            background:var(--ink);
            background-image:repeating-linear-gradient(135deg, rgba(255,255,255,.02) 0px, rgba(255,255,255,.02) 1px, transparent 1px, transparent 14px);
            position:fixed;
            top:0; left:0;
            z-index:100;
            padding:24px;
            display:flex;
            flex-direction:column;
            justify-content:space-between;
            box-shadow:4px 0 20px rgba(0,0,0,.15);
            border-right:4px solid transparent;
            border-image:repeating-linear-gradient(180deg, var(--amber) 0 20px, var(--ink) 20px 30px) 1;
        }

        .main-content{ margin-left:260px; padding:40px; min-height:100vh; }

        .brand-row{ display:flex; align-items:center; gap:10px; }
        .brand-dial{
            width:38px; height:38px;
            border-radius:50%;
            background:var(--red);
            color:var(--white);
            display:flex; align-items:center; justify-content:center;
            font-size:15px;
            position:relative;
        }
        .brand-dial::before{
            content:"";
            position:absolute; inset:-6px;
            border-radius:50%;
            background:repeating-conic-gradient(rgba(255,255,255,.35) 0deg 3deg, transparent 3deg 22deg);
            z-index:-1;
        }
        .brand-dial i{ animation:wrench-spin 4s linear infinite; }
        @keyframes wrench-spin{ 0%{ transform:rotate(0deg); } 100%{ transform:rotate(360deg); } }
        @media (prefers-reduced-motion: reduce){ .brand-dial i{ animation:none; } }

        .brand-word{
            font-family:'Oswald',sans-serif;
            font-weight:700;
            color:var(--white);
            text-transform:uppercase;
            letter-spacing:.03em;
            font-size:16.5px;
        }

        .menu-link{
            display:flex;
            align-items:center;
            padding:12px 16px;
            color:#9aa0aa;
            text-decoration:none;
            border-radius:10px;
            margin-bottom:8px;
            font-weight:500;
            font-size:14.5px;
            border-left:3px solid transparent;
            transition:.2s ease;
        }
        .menu-link i{ width:24px; font-size:1rem; }
        .menu-link:hover{ background:var(--ink-soft); color:var(--white); border-left-color:var(--amber); }
        .menu-link.active{ background:var(--red); color:var(--white); border-left-color:var(--amber); }
        .menu-link.logout-link{ color:#c7cbd2; }
        .menu-link.logout-link:hover{ background:rgba(214,41,28,.15); color:var(--white); border-left-color:var(--amber); }

        /* TOP PROFILE */
        .top-profile{
            background:var(--white);
            padding:16px 32px;
            border-radius:14px;
            border:1px solid var(--line);
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:0 4px 14px rgba(27,30,36,.03);
            margin-bottom:40px;
        }

        .btn-profil-bengkel{
            display:inline-flex;
            align-items:center;
            gap:8px;
            padding:9px 16px;
            border-radius:10px;
            background:rgba(242,169,0,.1);
            border:1px solid rgba(242,169,0,.4);
            color:var(--red-dark);
            font-weight:700;
            font-size:.82rem;
            text-decoration:none;
            transition:.2s ease;
        }
        .btn-profil-bengkel i{ color:var(--amber); font-size:.95rem; }
        .btn-profil-bengkel:hover{
            background:var(--amber);
            border-color:var(--amber);
            color:var(--ink);
        }
        .btn-profil-bengkel.active{
            background:var(--amber);
            border-color:var(--amber);
            color:var(--ink);
        }

        .profile-avatar{
            width:44px; height:44px;
            background:var(--ink);
            display:flex; align-items:center; justify-content:center;
            border-radius:50%;
            color:var(--white);
            font-size:16px;
            position:relative;
        }
        .profile-avatar::before{
            content:"";
            position:absolute; inset:-5px;
            border-radius:50%;
            background:repeating-conic-gradient(var(--amber) 0deg 3deg, transparent 3deg 22deg);
            z-index:-1;
        }
        .profile-status-dot{
            position:absolute;
            bottom:-1px; right:-1px;
            width:12px; height:12px;
            background:var(--ok-text);
            border:2px solid var(--white);
            border-radius:50%;
        }
        .role-chip{
            background:var(--paper);
            border:1px solid var(--line);
            color:var(--red);
            font-family:'Oswald',sans-serif;
            font-size:.66rem;
            font-weight:700;
            letter-spacing:.06em;
            text-transform:uppercase;
            padding:2px 9px;
            border-radius:20px;
            margin-left:8px;
        }

        /* STAT CARDS */
        .stat-card{
            border-radius:16px;
            border:1px solid var(--line);
            background:var(--white);
            padding:20px;
            box-shadow:0 6px 18px rgba(27,30,36,.03);
            position:relative;
            overflow:hidden;
        }

        .stat-icon-box{
            width:44px; height:44px;
            border-radius:12px;
            display:flex; align-items:center; justify-content:center;
            font-size:1.1rem;
            margin-bottom:12px;
        }

        .stat-label{
            color:var(--steel);
            font-size:.76rem;
            font-weight:700;
            text-transform:uppercase;
            letter-spacing:.05em;
            display:block;
            margin-bottom:4px;
        }
        .stat-number{ font-weight:700; margin:0; }

        .stat-card-dark{
            background:var(--ink) !important;
            background-image:repeating-linear-gradient(135deg, rgba(255,255,255,.03) 0px, rgba(255,255,255,.03) 1px, transparent 1px, transparent 14px) !important;
            border-color:var(--ink) !important;
        }
        .stat-card-dark .stat-label{ color:#9aa0aa; }

        /* CARD (tabel) */
        .table-card{
            background:var(--white);
            border-radius:18px;
            border:1px solid var(--line);
            box-shadow:0 8px 24px rgba(27,30,36,.03);
            overflow:hidden;
        }
        .table-card-header{
            padding:22px 32px;
            background:var(--white);
            border-bottom:1px solid var(--line);
            border-top:4px solid var(--red);
        }
        .table-card-header h6{
            font-weight:700;
            text-transform:uppercase;
            letter-spacing:.02em;
            font-size:.92rem;
            color:var(--ink);
            margin:0;
        }

        /* TABLE */
        .table th{
            font-family:'Oswald',sans-serif;
            font-weight:600;
            text-transform:uppercase;
            font-size:.72rem;
            letter-spacing:.06em;
            color:var(--steel);
            padding:16px 24px;
            border-color:var(--line);
        }
        .table td{ padding:18px 24px; border-color:var(--line); vertical-align:middle; }
        .table tbody tr:hover{ background:var(--paper); }

        .badge-pill-custom{
            padding:6px 14px;
            border-radius:100px;
            font-weight:700;
            font-size:.72rem;
            letter-spacing:.03em;
            text-transform:uppercase;
            display:inline-block;
        }
        .badge-menunggu{ background:var(--pending-bg); color:var(--pending-text); }
        .badge-dikonfirmasi{ background:var(--info-bg); color:var(--info-text); }
        .badge-dikerjakan{ background:var(--teal-bg); color:var(--teal-text); }
        .badge-selesai{ background:var(--ok-bg); color:var(--ok-text); }
        .badge-ditolak{ background:var(--danger-bg); color:var(--danger-text); }
        .badge-dibatalkan{ background:var(--neutral-bg); color:var(--neutral-text); }

        /* BUTTON EKSPOR */
        .btn-ekspor{
            background:var(--ink);
            color:var(--white);
            border:none;
            border-radius:10px;
            padding:10px 20px;
            font-weight:700;
            font-family:'Oswald',sans-serif;
            font-size:.85rem;
            letter-spacing:.02em;
            text-transform:uppercase;
            transition:.2s ease;
        }
        .btn-ekspor:hover{ background:var(--ink-soft); color:var(--white); }

        .dropdown-menu{
            border-radius:12px;
            box-shadow:0 10px 30px rgba(27,30,36,.1);
            border:1px solid var(--line);
            padding:8px;
        }
        .dropdown-item{
            border-radius:8px;
            padding:10px 16px;
            font-weight:600;
            font-size:.9rem;
            color:var(--ink);
            display:flex;
            align-items:center;
            gap:10px;
            transition:.2s ease;
        }
        .dropdown-item:hover{ background-color:var(--paper); }

        footer{ color:var(--steel); }

        /* ATURAN CETAK KERTAS */
        @media print{
            .no-print{ display:none !important; }
            .main-content{ margin-left:0 !important; padding:0 !important; }
            body{ background:#fff !important; }
            .table-card{ border:none !important; box-shadow:none !important; }
            .table-card-header{ border-top:none !important; padding-left:0 !important; }
        }
    </style>
</head>

<body>

    <div class="sidebar no-print">
        <div>
            <div class="brand-row mb-4 px-2">
                <div class="brand-dial"><i class="fa-solid fa-screwdriver-wrench"></i></div>
                <span class="brand-word">Pandi Motor</span>
            </div>
            <hr style="border-color: rgba(255,255,255,0.1)">

            <nav class="mt-4">
                <a href="<?= base_url('index.php/admin/dashboard') ?>" class="menu-link">
                    <i class="fa-solid fa-chart-pie me-2"></i> Dashboard
                </a>
                <a href="<?= base_url('index.php/admin/servis') ?>" class="menu-link">
                    <i class="fa-solid fa-gears me-2"></i> Data Servis
                </a>
                <a href="<?= base_url('index.php/admin/jadwal') ?>" class="menu-link">
                    <i class="fa-solid fa-calendar-days me-2"></i> Atur Jadwal
                </a>
                <a href="<?= base_url('index.php/admin/laporan') ?>" class="menu-link active">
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

    <div class="main-content" id="printable-area">

        <div class="top-profile no-print">
            <a href="<?= base_url('index.php/admin/profil') ?>" class="btn-profil-bengkel">
                <i class="fa-solid fa-id-card"></i> Profil Bengkel
            </a>
            <div class="d-flex align-items-center gap-2">
                <div class="profile-avatar">
                    <i class="fa-solid fa-user-gear"></i>
                    <span class="profile-status-dot"></span>
                </div>
                <div>
                    <small class="d-block" style="font-size: 0.7rem; font-weight: 600; color: var(--steel);">LOGGED IN AS</small>
                    <span class="fw-bold" style="font-size: 0.9rem; color: var(--ink);"><?= esc($username) ?><span class="role-chip">Admin</span></span>
                </div>
            </div>
        </div>

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
            <div>
                <h4 class="fw-bold mb-1" style="color: var(--ink); letter-spacing: -0.5px;">Laporan Ringkasan Booking</h4>
                <p class="small mb-0 no-print" style="color: var(--steel);">Rekapitulasi berkas transaksi operasional bengkel Pandi Motor.</p>
            </div>

            <div class="dropdown no-print">
                <button class="btn btn-ekspor d-flex align-items-center gap-2"
                        type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fa-solid fa-print"></i> Cetak / Ekspor Laporan
                </button>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                    <li>
                        <a class="dropdown-item" href="#" onclick="exportToPDF()">
                            <i class="fa-solid fa-file-pdf fs-5" style="color: var(--red);"></i> Simpan Dokumen PDF
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#" onclick="exportToExcel()">
                            <i class="fa-solid fa-file-excel fs-5" style="color: var(--ok-text);"></i> Ekspor ke MS Excel
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item" href="#" onclick="exportToImage('png')">
                            <i class="fa-regular fa-image fs-5" style="color: var(--info-text);"></i> Unduh Gambar (PNG)
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#" onclick="exportToImage('jpeg')">
                            <i class="fa-solid fa-image fs-5" style="color: var(--amber);"></i> Unduh Gambar (JPG)
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="stat-icon-box" style="background: rgba(27, 30, 36, 0.06); color: var(--ink);">
                        <i class="fa-solid fa-folder-open"></i>
                    </div>
                    <span class="stat-label">Total Booking</span>
                    <h2 class="stat-number" style="color: var(--ink);"><?= $total ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="stat-icon-box" style="background: var(--ok-bg); color: var(--ok-text);">
                        <i class="fa-solid fa-flag-checkered"></i>
                    </div>
                    <span class="stat-label">Layanan Selesai</span>
                    <h2 class="stat-number" style="color: var(--ok-text);"><?= $selesai ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="stat-icon-box" style="background: var(--danger-bg); color: var(--red);">
                        <i class="fa-solid fa-circle-xmark"></i>
                    </div>
                    <span class="stat-label">Batal / Ditolak</span>
                    <h2 class="stat-number" style="color: var(--red);"><?= $dibatalkan + $ditolak ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card stat-card-dark">
                    <div class="stat-icon-box" style="background: rgba(242, 169, 0, 0.15); color: var(--amber);">
                        <i class="fa-solid fa-coins"></i>
                    </div>
                    <span class="stat-label">Omset Pendapatan</span>
                    <h2 class="stat-number" style="color: var(--white); font-size: 1.6rem;">Rp <?= number_format($pendapatan, 0, ',', '.') ?></h2>
                </div>
            </div>
        </div>

        <div class="card table-card">
            <div class="table-card-header">
                <h6><i class="fa-solid fa-folder-open me-2" style="color: var(--red);"></i>Rincian Transaksi Konsumen Keseluruhan</h6>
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
                    <table class="table table-hover align-middle mb-0" id="report-table">
                        <thead>
                            <tr>
                                <th class="ps-4 text-center" style="width: 60px;">No</th>
                                <th>Pelanggan</th>
                                <th>Layanan Servis</th>
                                <th>Jadwal Kerja</th>
                                <th>Identitas Kendaraan</th>
                                <th>Biaya Jasa</th>
                                <th class="pe-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($bookings)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 fw-medium" style="color: var(--steel);">Belum ada riwayat aktivitas booking terkumpul.</td>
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
                                    <tr>
                                        <td class="ps-4 text-center"><span class="fw-bold" style="color: var(--steel);"><?= $i + 1 ?></span></td>
                                        <td>
                                            <div class="fw-bold" style="color: var(--ink);"><?= esc($usr['nama'] ?? '-') ?></div>
                                            <div class="small" style="color: var(--steel);"><?= esc($usr['no_hp'] ?? '-') ?></div>
                                        </td>
                                        <td>
                                            <span class="fw-semibold" style="color: var(--ink);"><?= esc($svc['nama_servis'] ?? '-') ?></span>
                                        </td>
                                        <td>
                                            <div class="fw-bold" style="color: var(--ink); font-size: 0.85rem;"><?= $sch ? date('d M Y', strtotime($sch['tanggal'])) : '-' ?></div>
                                            <div class="small" style="color: var(--steel);">Jam <?= esc($sch['slot_jam'] ?? '-') ?> WIB</div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold" style="color: var(--ink);"><?= esc($b['merek_motor']) ?></div>
                                            <div class="small fw-bold" style="color: var(--red); font-size: 0.75rem;"><?= esc($b['plat_nomor']) ?></div>
                                        </td>
                                        <td>
                                            <span class="fw-bold" style="color: var(--ink); font-size: 0.95rem;">Rp <?= number_format($svc['tarif'] ?? 0, 0, ',', '.') ?></span>
                                        </td>
                                        <td class="pe-4">
                                            <span class="badge-pill-custom <?= $badgeClass ?>"><?= esc($b['status']) ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <footer class="text-center py-4 mt-5 no-print">
        <small>© 2026 Pandi Motor Batang — Panel Admin</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // 1. Opsi Ekspor ke PDF (Membuka jendela cetak sistem / Save as PDF bawaan device)
        function exportToPDF() {
            window.print();
        }

        // 2. Opsi Ekspor ke File Excel
        function exportToExcel() {
            let table = document.getElementById("report-table");
            let html = table.outerHTML;
            let url = 'data:application/vnd.ms-excel;charset=utf-8,' + encodeURIComponent(html);
            let downloadLink = document.createElement("a");

            downloadLink.href = url;
            downloadLink.download = "Laporan_Booking_PandiMotor.xls";
            document.body.appendChild(downloadLink);
            downloadLink.click();
            document.body.removeChild(downloadLink);
        }

        // 3. Opsi Ekspor ke Gambar (PNG / JPG)
        function exportToImage(format) {
            const noPrintElements = document.querySelectorAll('.no-print');
            // Sembunyikan elemen topbar/tombol agar hasil gambar bersih
            noPrintElements.forEach(el => el.style.setProperty('display', 'none', 'important'));

            const target = document.getElementById('printable-area');

            html2canvas(target, {
                scale: 2, // Resolusi HD
                useCORS: true,
                backgroundColor: "#f7f4ee"
            }).then(canvas => {
                let downloadLink = document.createElement("a");

                if (format === 'jpeg') {
                    downloadLink.href = canvas.toDataURL("image/jpeg", 0.9); // Kualitas 90%
                    downloadLink.download = "Laporan_Pandi_Motor.jpg";
                } else {
                    downloadLink.href = canvas.toDataURL("image/png");
                    downloadLink.download = "Laporan_Pandi_Motor.png";
                }

                document.body.appendChild(downloadLink);
                downloadLink.click();
                document.body.removeChild(downloadLink);

                // Kembalikan layout web ke semula
                noPrintElements.forEach(el => el.style.removeProperty('display'));
            }).catch(err => {
                noPrintElements.forEach(el => el.style.removeProperty('display'));
                alert("Gagal memproses gambar.");
            });
        }
    </script>
</body>

</html>