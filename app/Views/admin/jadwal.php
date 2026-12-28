<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Jadwal - Pandi Motor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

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

        /* CARD (form & tabel) */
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

        .form-label{
            font-weight:700;
            font-size:.72rem;
            color:var(--steel);
            text-transform:uppercase;
            letter-spacing:.05em;
        }

        .form-control,
        .form-select{
            border:1px solid var(--line);
            border-radius:10px;
            padding:10px 14px;
            font-size:.9rem;
            font-weight:500;
            color:var(--ink);
        }
        .form-control:focus,
        .form-select:focus{
            border-color:var(--red);
            box-shadow:0 0 0 .2rem rgba(214,41,28,.12);
        }

        .input-group-text{
            background:var(--paper) !important;
            color:var(--steel) !important;
            border-color:var(--line) !important;
            font-weight:700;
            font-size:.85rem;
        }

        .btn-submit{
            background:var(--red);
            color:var(--white);
            border:none;
            border-radius:10px;
            padding:12px;
            font-weight:700;
            transition:.2s ease;
        }
        .btn-submit:hover{
            background:var(--red-dark);
            color:var(--white);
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

        .badge-jam{
            background:var(--paper) !important;
            color:var(--ink) !important;
            border:1px solid var(--line) !important;
            border-radius:8px;
            font-weight:500;
            padding:6px 12px;
        }

        .badge-pill-custom{
            padding:6px 14px;
            border-radius:100px;
            font-weight:700;
            font-size:.72rem;
            letter-spacing:.03em;
            text-transform:uppercase;
            display:inline-block;
        }
        .badge-penuh{ background:var(--danger-bg); color:var(--danger-text); }
        .badge-terbatas{ background:var(--pending-bg); color:var(--pending-text); }
        .badge-tersedia{ background:var(--ok-bg); color:var(--ok-text); }

        .terisi-count{ color:var(--info-text); font-weight:700; }

        .btn-hapus-jadwal{
            border:1px solid var(--danger-text);
            color:var(--red);
            background:transparent;
            border-radius:8px;
            font-weight:600;
            font-size:.82rem;
            padding:6px 14px;
            transition:.2s ease;
        }
        .btn-hapus-jadwal:hover{
            background:var(--red);
            color:var(--white);
        }

        footer{ color:var(--steel); }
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
                <a href="<?= base_url('index.php/admin/dashboard') ?>" class="menu-link">
                    <i class="fa-solid fa-chart-pie me-2"></i> Dashboard
                </a>
                <a href="<?= base_url('index.php/admin/servis') ?>" class="menu-link">
                    <i class="fa-solid fa-gears me-2"></i> Data Servis
                </a>
                <a href="<?= base_url('index.php/admin/jadwal') ?>" class="menu-link active">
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
                    <small class="d-block" style="font-size: 0.7rem; font-weight: 600; color: var(--steel);">LOGGED IN AS</small>
                    <span class="fw-bold" style="font-size: 0.9rem; color: var(--ink);"><?= esc($username) ?><span class="role-chip">Admin</span></span>
                </div>
            </div>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success bg-success text-white border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-center">
                <i class="fa-solid fa-circle-check me-2 fs-5"></i> <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger bg-danger text-white border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-center">
                <i class="fa-solid fa-circle-xmark me-2 fs-5"></i> <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Form Tambah Jadwal -->
            <div class="col-md-4">
                <div class="card table-card">
                    <div class="table-card-header">
                        <h6><i class="fa-solid fa-calendar-plus me-2" style="color: var(--red);"></i>Tambah Jadwal Baru</h6>
                    </div>
                    <div class="card-body p-4">
                        <form action="<?= base_url('index.php/admin/jadwal/tambah') ?>" method="POST">
                            <?= csrf_field() ?>
                            <div class="mb-3">
                                <label class="form-label">Tanggal Operasional</label>
                                <input type="date" name="tanggal" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Slot Jam</label>
                                <select name="slot_jam" class="form-select" required>
                                    <option value="09.00">09.00 WIB</option>
                                    <option value="10.30">10.30 WIB</option>
                                    <option value="13.00">13.00 WIB</option>
                                    <option value="14.30">14.30 WIB</option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Maksimal Kapasitas (Motor)</label>
                                <div class="input-group">
                                    <input type="number" name="kapasitas" class="form-control" value="3" min="1" max="10" required>
                                    <span class="input-group-text">Unit</span>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-submit w-100">Buka Slot Jadwal</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Daftar Jadwal -->
            <div class="col-md-8">
                <div class="card table-card">
                    <div class="table-card-header d-flex justify-content-between align-items-center">
                        <h6><i class="fa-solid fa-calendar-days me-2" style="color: var(--red);"></i>Daftar Alokasi Slot Jadwal</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th class="ps-4 text-center" style="width: 60px;">No</th>
                                        <th>Tanggal</th>
                                        <th>Slot Jam</th>
                                        <th class="text-center">Kapasitas</th>
                                        <th class="text-center">Terisi</th>
                                        <th>Sisa Slot</th>
                                        <th class="pe-4 text-end" style="width: 120px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($schedules)): ?>
                                        <tr>
                                            <td colspan="7" class="text-center py-5 fw-medium" style="color: var(--steel);">Belum ada alokasi jadwal yang dikonfigurasi.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($schedules as $i => $sc): ?>
                                            <?php $sisa = $sc['kapasitas'] - $sc['terisi']; ?>
                                            <tr>
                                                <td class="ps-4 text-center"><span class="fw-bold" style="color: var(--steel);"><?= $i + 1 ?></span></td>
                                                <td><span class="fw-bold" style="color: var(--ink);"><?= date('d M Y', strtotime($sc['tanggal'])) ?></span></td>
                                                <td>
                                                    <span class="badge badge-jam fw-semibold">
                                                        <i class="fa-regular fa-clock me-1"></i><?= esc($sc['slot_jam']) ?> WIB
                                                    </span>
                                                </td>
                                                <td class="text-center fw-semibold" style="color: var(--ink);"><?= $sc['kapasitas'] ?> Unit</td>
                                                <td class="text-center terisi-count"><?= $sc['terisi'] ?> Unit</td>
                                                <td>
                                                    <?php if ($sisa <= 0): ?>
                                                        <span class="badge-pill-custom badge-penuh">Penuh</span>
                                                    <?php elseif ($sisa <= 1): ?>
                                                        <span class="badge-pill-custom badge-terbatas"><?= $sisa ?> Slot Sisa</span>
                                                    <?php else: ?>
                                                        <span class="badge-pill-custom badge-tersedia"><?= $sisa ?> Slot Tersedia</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="pe-4 text-end">
                                                    <a href="<?= base_url('index.php/admin/jadwal/hapus/' . $sc['id']) ?>"
                                                        class="btn-hapus-jadwal d-inline-flex align-items-center"
                                                        onclick="return confirm('PERINGATAN: Menghapus jadwal ini akan menghapus semua data booking terkait. Lanjutkan?')">
                                                        <i class="fa-regular fa-trash-can me-1"></i> Hapus
                                                    </a>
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
        </div>

        <footer class="py-4 mt-5">
            <small>© 2026 Pandi Motor Batang — Panel Admin Premium</small>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>