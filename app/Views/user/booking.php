<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking - Pandi Motor</title>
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

        body{
            font-family:'Inter',sans-serif;
            background:var(--paper);
            color:var(--ink);
        }

        h4,h6,.form-section-title{ font-family:'Oswald',sans-serif; letter-spacing:.02em; }

        /* Navbar */
        .navbar{
            background:var(--paper) !important;
            border-bottom:1px solid var(--line);
            box-shadow:none;
        }

        .navbar-brand{
            font-family:'Oswald',sans-serif;
            font-weight:700;
            color:var(--ink) !important;
            text-transform:uppercase;
            letter-spacing:.03em;
        }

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
            color:var(--ink) !important;
        }
        .nav-link.active{ color:var(--red) !important; }
        .nav-link:hover{ color:var(--red) !important; }
        .nav-link.text-danger{ color:var(--steel) !important; }
        .nav-link.text-danger:hover{ color:var(--red) !important; }

        /* Section */
        .section-title{
            font-weight:700;
            text-transform:uppercase;
            border-left:4px solid var(--red);
            padding-left:14px;
            color:var(--ink);
        }

        .form-section-title{
            font-weight:600;
            text-transform:uppercase;
            letter-spacing:.03em;
            font-size:15px;
            color:var(--red);
        }

        /* Card Servis */
        .card-servis{
            position:relative;
            background:var(--white);
            border:1px solid var(--line);
            border-radius:14px;
            transition:.25s ease;
            cursor:pointer;
        }
        .card-servis:hover{
            transform:translateY(-4px);
            box-shadow:0 12px 26px rgba(27,30,36,.06);
        }
        .card-servis.selected{
            border-color:var(--red);
            background:#fdf1ef;
        }
        .check-indicator{
            position:absolute;
            top:15px;
            right:15px;
            color:var(--red);
            display:none;
        }
        .card-servis.selected .check-indicator{ display:block; }
        .price-tag{ color:var(--red); font-weight:700; font-family:'Oswald',sans-serif; }

        /* Slot Jadwal */
        .slot-btn{
            background:var(--white);
            border:1px solid var(--line);
            border-radius:12px;
            padding:12px 20px;
            transition:.25s ease;
            cursor:pointer;
        }
        .slot-btn:hover:not(.penuh){ border-color:var(--red); }
        .slot-btn.selected{ background:#fdf1ef; border-color:var(--red); }
        .slot-btn.penuh{ opacity:.5; cursor:not-allowed; }

        /* Form */
        .form-control,
        .form-select{
            border:1px solid var(--line) !important;
            border-radius:10px;
            padding:12px;
        }
        .form-control:focus,
        .form-select:focus{
            border-color:var(--red) !important;
            box-shadow:0 0 0 .2rem rgba(214,41,28,.12);
        }
        .form-label{
            font-family:'Oswald',sans-serif;
            font-weight:500;
            font-size:13px;
            text-transform:uppercase;
            letter-spacing:.05em;
            color:var(--ink);
        }

        /* Buttons */
        .btn-kirim{
            background:var(--red);
            color:var(--white);
            border:none;
            border-radius:10px;
            height:54px;
            font-family:'Oswald',sans-serif;
            font-weight:600;
            text-transform:uppercase;
            letter-spacing:.04em;
            box-shadow:0 10px 22px rgba(214,41,28,.22);
            transition:.25s ease;
        }
        .btn-kirim:hover{ background:var(--red-dark); color:var(--white); transform:translateY(-2px); }

        .btn-batal{
            border:1px solid var(--line);
            border-radius:10px;
            height:54px;
            text-align:center;
            line-height:40px;
            color:var(--steel);
            text-decoration:none;
        }
        .btn-batal:hover{ background:var(--white); color:var(--ink); }

        /* Dropdown Oli */
        .box-oli-turun{
            display:none;
            opacity:0;
            transform:translateY(-10px);
            transition:opacity .3s ease, transform .3s ease;
        }
        .box-oli-turun.show{ display:block; opacity:1; transform:translateY(0); }
        .box-oli-panel{
            border-left:5px solid var(--red) !important;
            background:var(--white);
            box-shadow:0 6px 18px rgba(27,30,36,.05);
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="<?= base_url('index.php/beranda') ?>">
                <span class="bengkel-icon me-2"><i class="fa-solid fa-screwdriver-wrench"></i></span>Pandi Motor
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link px-3" href="<?= base_url('index.php/beranda') ?>"><i
                            class="fa-solid fa-house me-1"></i> Beranda</a>
                    <a class="nav-link px-3 active" href="<?= base_url('index.php/booking') ?>"><i
                            class="fa-solid fa-calendar-check me-1"></i> Booking</a>
                    <a class="nav-link px-3" href="<?= base_url('index.php/riwayat') ?>"><i
                            class="fa-solid fa-clock-rotate-left me-1"></i> Riwayat</a>
                    <a class="nav-link px-3 text-danger" href="<?= base_url('index.php/logout') ?>"><i
                            class="fa-solid fa-right-from-bracket me-1"></i> Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-5 mb-5" style="max-width: 960px;">
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger bg-danger text-white border-0 mb-4"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <h4 class="section-title mb-5">Form Booking Service</h4>

        <form action="<?= base_url('index.php/booking/store') ?>" method="POST" id="formBooking">
            <?= csrf_field() ?>

            <div class="mb-5">
                <h6 class="form-section-title mb-1"><i class="fa-solid fa-gears me-2"></i>1. Pilih Jenis Servis</h6>
                <p class="small text-muted mb-3">*Kamu bisa memilih lebih dari satu jenis layanan sekaligus.</p>

                <div class="row g-3 mb-4">
                    <?php foreach ($services as $s): ?>
                        <?php
                        // Menandai kartu apakah termasuk layanan oli berdasarkan namanya
                        $isOliService = (stripos($s['nama_servis'], 'oli') !== false) ? 'true' : 'false';
                        ?>
                        <div class="col-md-4">
                            <div class="card card-servis p-4 h-100 d-flex flex-column justify-content-between"
                                data-is-oli="<?= $isOliService ?>" onclick="toggleServis(this)">
                                <div class="check-indicator"><i class="fa-solid fa-check"></i></div>
                                <input type="checkbox" name="service_id[]" value="<?= $s['id'] ?>"
                                    class="d-none dynamic-service-checkbox">
                                <div class="pe-3">
                                    <div class="fw-bold mb-1" style="font-size: 1.1rem; color: var(--ink);">
                                        <?= esc($s['nama_servis']) ?></div>
                                    <div class="small mb-3" style="color: var(--steel); font-weight: 500;">
                                        <i class="fa-regular fa-hourglass-half me-1" style="color: var(--red);"></i>
                                        <?= $s['durasi'] ?> Menit
                                    </div>
                                </div>
                                <div class="fw-bold price-tag" style="font-size: 1.15rem;">Rp
                                    <?= number_format($s['tarif'], 0, ',', '.') ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div id="box-varian-oli" class="box-oli-turun mb-4">
                    <div class="p-4 box-oli-panel rounded-3">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <label class="form-label mb-md-0" style="color:var(--red);"><i
                                        class="fa-solid fa-bottle-droplet me-2"></i>Pilih Varian Oli Kendaraan:</label>
                            </div>
                            <div class="col-md-8">
                                <select name="varian_oli_pilihan" id="selectOliElement" class="form-select" disabled>
                                    <option value="AHM Oil MPX 1 (Bebek/Sport)">AHM Oil MPX 1 (Bebek/Sport)</option>
                                    <option value="AHM Oil MPX 2 (Matik)">AHM Oil MPX 2 (Matik)</option>
                                    <option value="AHM Oil SPX 2 (Synthetic Matik)">AHM Oil SPX 2 (Synthetic Matik)
                                    </option>
                                    <option value="Shell Advance AX7 Matic">Shell Advance AX7 Matic</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-5">
                <h6 class="form-section-title mb-3"><i class="fa-regular fa-calendar-days me-2"></i>2. Pilih Jadwal</h6>
                <?php if (empty($schedules)): ?>
                    <div class="alert alert-warning border-0 text-warning py-3"
                        style="background: rgba(242, 169, 0, 0.08);">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i>Tidak ada slot tersedia. Silakan hubungi admin
                        bengkel.
                    </div>
                <?php else: ?>
                    <div class="d-flex gap-3 flex-wrap">
                        <?php foreach ($schedules as $sc): ?>
                            <?php $sisaSlot = 3 - $sc['terisi']; ?>
                            <div class="slot-btn text-center d-flex flex-column justify-content-center <?= ($sisaSlot <= 0) ? 'penuh' : '' ?>"
                                onclick="<?= ($sisaSlot > 0) ? "pilihJadwal(" . $sc['id'] . ", this)" : "" ?>">

                                <input type="radio" name="schedule_id" value="<?= $sc['id'] ?>" class="d-none" <?= ($sisaSlot <= 0) ? 'disabled' : '' ?> required>
                                <div class="fw-bold" style="color: var(--ink); font-size: 1.05rem;">
                                    <?= date('D, d M Y', strtotime($sc['tanggal'])) ?></div>
                                <div class="small my-1" style="color: var(--red); font-weight: 600;"><i
                                        class="fa-regular fa-clock me-1"></i><?= $sc['slot_jam'] ?> WIB</div>

                                <?php if ($sisaSlot > 0): ?>
                                    <div class="small text-success fw-semibold"><?= $sisaSlot ?> slot tersisa</div>
                                <?php else: ?>
                                    <div class="small text-danger fw-semibold"><i class="fa-solid fa-circle-xmark me-1"></i>Penuh
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="mb-5">
                <h6 class="form-section-title mb-3"><i class="fa-solid fa-motorcycle me-2"></i>3. Identitas & Keluhan
                    Kendaraan</h6>
                <div class="p-4" style="background: var(--white); border-radius: 12px; border: 1px solid var(--line);">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label">Plat Nomor</label>
                            <input type="text" name="plat_nomor" class="form-control" placeholder="Contoh: G 1234 BC"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Merek / Seri Motor</label>
                            <input type="text" name="merek_motor" class="form-control"
                                placeholder="Contoh: Honda Vario 160" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Keluhan / Kendala Kendaraan</label>
                            <textarea name="keluhan" class="form-control" rows="3"
                                placeholder="Masukkan kendala atau keluhan motor Anda di sini (misal: rem seret, tarikan lemot, CVT bunyi nyit-nyit, dll.)"
                                required></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 pt-2">
                <button type="submit" class="btn btn-kirim px-5">
                    <i class="fa-solid fa-paper-plane me-2"></i>Kirim Booking
                </button>
                <a href="<?= base_url('index.php/beranda') ?>" class="btn btn-batal px-4">Batal</a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleServis(el) {
            const checkbox = el.querySelector('.dynamic-service-checkbox');
            checkbox.checked = !checkbox.checked;

            if (checkbox.checked) {
                el.classList.add('selected');
            } else {
                el.classList.remove('selected');
            }

            // Periksa status semua kartu untuk menentukan apakah ada kartu berjenis 'oli' yang sedang aktif/terpilih
            periksaKartuOliAktif();
        }

        function periksaKartuOliAktif() {
            const boxOli = document.getElementById('box-varian-oli');
            const dropdownOli = document.getElementById('selectOliElement');
            let adaOliTerpilih = false;

            // Lakukan looping pada seluruh kartu yang terpilih (mempunyai kelas .selected)
            document.querySelectorAll('.card-servis.selected').forEach(card => {
                if (card.getAttribute('data-is-oli') === 'true') {
                    adaOliTerpilih = true;
                }
            });

            // Jika ada minimal satu kartu oli dipilih, tampilkan box dropdown varian olinya
            if (adaOliTerpilih) {
                boxOli.classList.add('show');
                dropdownOli.disabled = false;
            } else {
                boxOli.classList.remove('show');
                dropdownOli.disabled = true;
            }
        }

        function pilihJadwal(id, el) {
            if (el.classList.contains('penuh')) return;

            document.querySelectorAll('.slot-btn').forEach(s => s.classList.remove('selected'));
            el.classList.add('selected');
            el.querySelector('input[type=radio]').checked = true;
        }

        document.getElementById('formBooking').addEventListener('submit', function (e) {
            const checkedServices = document.querySelectorAll('.dynamic-service-checkbox:checked');
            if (checkedServices.length === 0) {
                e.preventDefault();
                alert('Silakan pilih minimal satu jenis servis sebelum melanjutkan!');
            }
        });
    </script>
</body>

</html>