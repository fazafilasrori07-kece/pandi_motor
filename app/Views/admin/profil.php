<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Bengkel - Pandi Motor</title>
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

        /* CARD */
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
        textarea.form-control{
            border:1px solid var(--line);
            border-radius:10px;
            padding:10px 14px;
            font-size:.9rem;
            font-weight:500;
            color:var(--ink);
        }
        .form-control:focus{
            border-color:var(--red);
            box-shadow:0 0 0 .2rem rgba(214,41,28,.12);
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

        /* FOTO PROFIL BESAR + UPLOAD */
        .foto-wrapper{
            width:160px; height:160px;
            margin:0 auto 20px;
            position:relative;
        }
        .foto-bengkel{
            width:160px; height:160px;
            border-radius:50%;
            object-fit:cover;
            border:4px solid var(--paper);
            box-shadow:0 8px 20px rgba(27,30,36,.12);
            background:var(--ink);
            display:flex;
            align-items:center;
            justify-content:center;
            color:#9aa0aa;
            font-size:3.2rem;
        }
        .foto-upload-btn{
            position:absolute;
            bottom:2px; right:2px;
            width:40px; height:40px;
            border-radius:50%;
            background:var(--red);
            color:var(--white);
            display:flex;
            align-items:center;
            justify-content:center;
            border:3px solid var(--white);
            cursor:pointer;
            transition:.2s ease;
        }
        .foto-upload-btn:hover{ background:var(--red-dark); }
        .foto-upload-btn input[type="file"]{
            position:absolute;
            inset:0;
            opacity:0;
            cursor:pointer;
        }
        #foto-filename{
            display:block;
            text-align:center;
            font-size:.75rem;
            color:var(--steel);
            margin-bottom:20px;
        }

        .info-row{
            display:flex;
            align-items:flex-start;
            gap:12px;
            padding:14px 0;
            border-bottom:1px solid var(--line);
        }
        .info-row:last-child{ border-bottom:none; }
        .info-row i{
            width:34px; height:34px;
            border-radius:9px;
            background:var(--paper);
            color:var(--red);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:.9rem;
            flex-shrink:0;
        }
        .info-row .label{
            font-size:.68rem;
            font-weight:700;
            letter-spacing:.05em;
            text-transform:uppercase;
            color:var(--steel);
            display:block;
        }
        .info-row .value{
            font-weight:600;
            color:var(--ink);
            font-size:.92rem;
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
            <a href="<?= base_url('index.php/admin/profil') ?>" class="btn-profil-bengkel active">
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

        <div class="row g-4">

            <!-- KARTU FOTO + RINGKASAN IDENTITAS -->
            <div class="col-md-4">
                <div class="card table-card">
                    <div class="table-card-header">
                        <h6><i class="fa-solid fa-id-card me-2" style="color: var(--red);"></i>Identitas Pemilik / Manager</h6>
                    </div>
                    <div class="card-body p-4">

                        <form id="form-foto" action="<?= base_url('index.php/admin/profil/update') ?>" method="POST" enctype="multipart/form-data">
                            <?= csrf_field() ?>
                            <input type="hidden" name="nama_pemilik" value="<?= esc($profil['nama_pemilik'] ?? '') ?>">
                            <input type="hidden" name="jabatan" value="<?= esc($profil['jabatan'] ?? '') ?>">
                            <input type="hidden" name="no_hp" value="<?= esc($profil['no_hp'] ?? '') ?>">
                            <input type="hidden" name="instagram" value="<?= esc($profil['instagram'] ?? '') ?>">
                            <input type="hidden" name="tiktok" value="<?= esc($profil['tiktok'] ?? '') ?>">
                            <input type="hidden" name="alamat" value="<?= esc($profil['alamat'] ?? '') ?>">
                            <input type="hidden" name="jam_operasional" value="<?= esc($profil['jam_operasional'] ?? '') ?>">
                            <input type="hidden" name="deskripsi" value="<?= esc($profil['deskripsi'] ?? '') ?>">

                            <div class="foto-wrapper">
                                <?php if (!empty($profil['foto'])): ?>
                                    <img src="<?= base_url('uploads/profil/' . esc($profil['foto'])) ?>" alt="Foto Pemilik" class="foto-bengkel">
                                <?php else: ?>
                                    <div class="foto-bengkel"><i class="fa-solid fa-user-tie"></i></div>
                                <?php endif; ?>

                                <label class="foto-upload-btn" title="Ganti Foto">
                                    <i class="fa-solid fa-camera"></i>
                                    <input type="file" name="foto" accept="image/*" onchange="document.getElementById('form-foto').submit()">
                                </label>
                            </div>
                        </form>
                        <span id="foto-filename">Klik ikon kamera untuk mengganti foto</span>

                        <h5 class="text-center fw-bold mb-0" style="color: var(--ink);"><?= esc($profil['nama_pemilik'] ?? 'Belum diisi') ?></h5>
                        <p class="text-center small mb-4" style="color: var(--steel);"><?= esc($profil['jabatan'] ?? '-') ?></p>

                        <div class="info-row">
                            <i class="fa-solid fa-phone"></i>
                            <div>
                                <span class="label">No. HP / WhatsApp</span>
                                <span class="value"><?= esc($profil['no_hp'] ?? '-') ?></span>
                            </div>
                        </div>
                        <div class="info-row">
                            <i class="fa-brands fa-instagram"></i>
                            <div>
                                <span class="label">Instagram</span>
                                <?php if (!empty($profil['instagram'])): ?>
                                    <a href="<?= esc($profil['instagram']) ?>" target="_blank" class="value" style="color: var(--red); text-decoration: none;">Buka Profil →</a>
                                <?php else: ?>
                                    <span class="value">-</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="info-row">
                            <i class="fa-brands fa-tiktok"></i>
                            <div>
                                <span class="label">TikTok</span>
                                <?php if (!empty($profil['tiktok'])): ?>
                                    <a href="<?= esc($profil['tiktok']) ?>" target="_blank" class="value" style="color: var(--red); text-decoration: none;">Buka Profil →</a>
                                <?php else: ?>
                                    <span class="value">-</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="info-row">
                            <i class="fa-solid fa-location-dot"></i>
                            <div>
                                <span class="label">Alamat Bengkel</span>
                                <span class="value"><?= esc($profil['alamat'] ?? '-') ?></span>
                            </div>
                        </div>
                        <div class="info-row">
                            <i class="fa-regular fa-clock"></i>
                            <div>
                                <span class="label">Jam Operasional</span>
                                <span class="value"><?= esc($profil['jam_operasional'] ?? '-') ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FORM EDIT DATA -->
            <div class="col-md-8">
                <div class="card table-card">
                    <div class="table-card-header">
                        <h6><i class="fa-solid fa-pen-to-square me-2" style="color: var(--red);"></i>Edit Data Profil Bengkel</h6>
                    </div>
                    <div class="card-body p-4">
                        <form action="<?= base_url('index.php/admin/profil/update') ?>" method="POST" enctype="multipart/form-data">
                            <?= csrf_field() ?>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nama Pemilik / Manager</label>
                                    <input type="text" name="nama_pemilik" class="form-control"
                                        value="<?= esc($profil['nama_pemilik'] ?? '') ?>" placeholder="Contoh: Pandi Suryanto" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Jabatan</label>
                                    <input type="text" name="jabatan" class="form-control"
                                        value="<?= esc($profil['jabatan'] ?? '') ?>" placeholder="Contoh: Pemilik & Manager Operasional" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">No. HP / WhatsApp</label>
                                    <input type="text" name="no_hp" class="form-control"
                                        value="<?= esc($profil['no_hp'] ?? '') ?>" placeholder="08xxxxxxxxxx">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Jam Operasional</label>
                                    <input type="text" name="jam_operasional" class="form-control"
                                        value="<?= esc($profil['jam_operasional'] ?? '') ?>" placeholder="Senin – Sabtu, 08.00 – 17.00 WIB">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Link Instagram</label>
                                    <input type="text" name="instagram" class="form-control"
                                        value="<?= esc($profil['instagram'] ?? '') ?>" placeholder="https://instagram.com/username_kamu">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Link TikTok</label>
                                    <input type="text" name="tiktok" class="form-control"
                                        value="<?= esc($profil['tiktok'] ?? '') ?>" placeholder="https://tiktok.com/@username_kamu">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Alamat Bengkel</label>
                                    <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat lengkap bengkel"><?= esc($profil['alamat'] ?? '') ?></textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Deskripsi / Visi Bengkel</label>
                                    <textarea name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi singkat tentang bengkel"><?= esc($profil['deskripsi'] ?? '') ?></textarea>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-submit mt-4 px-4">
                                <i class="fa-solid fa-floppy-disk me-2"></i>Simpan Perubahan
                            </button>
                        </form>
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