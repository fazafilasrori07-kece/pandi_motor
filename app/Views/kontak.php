<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<?php
// Format nomor WA: buang spasi/strip, ganti awalan 0 jadi 62, buang tanda +
$waNomor = '628594236980';
if (!empty($profil['no_hp'])) {
    $waNomor = preg_replace('/[^0-9]/', '', $profil['no_hp']);
    if (substr($waNomor, 0, 1) === '0') {
        $waNomor = '62' . substr($waNomor, 1);
    }
}

// Bersihkan spasi di depan/belakang link IG & TikTok
$igLink = !empty($profil['instagram']) ? trim($profil['instagram']) : '';
$ttLink = !empty($profil['tiktok']) ? trim($profil['tiktok']) : '';
?>

<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Kontak Kami</h2>
        <p class="text-muted">Butuh bantuan atau mau tanya-tanya dulu? Hubungi kami lewat kanal di bawah ini.</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm border-0 rounded-4 text-center p-4 mb-4">

                <?php if (!empty($profil['foto'])): ?>
                    <img src="<?= base_url('uploads/profil/' . esc($profil['foto'])) ?>" alt="Foto Pemilik"
                        class="rounded-circle mx-auto mb-3"
                        style="width: 120px; height: 120px; object-fit: cover; border: 4px solid #f7f4ee;">
                <?php else: ?>
                    <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center"
                        style="width: 120px; height: 120px; background: #1b1e24; color: #9aa0aa; font-size: 2.5rem;">
                        <i class="fa-solid fa-user-tie"></i>
                    </div>
                <?php endif; ?>

                <h5 class="fw-bold mb-0"><?= esc($profil['nama_pemilik'] ?? 'Pandi Motor') ?></h5>
                <p class="text-muted small mb-3"><?= esc($profil['jabatan'] ?? 'Pemilik & Manager Operasional') ?></p>

                <?php if (!empty($profil['alamat'])): ?>
                    <p class="small mb-1"><i
                            class="fa-solid fa-location-dot me-2 text-danger"></i><?= esc($profil['alamat']) ?></p>
                <?php endif; ?>

                <?php if (!empty($profil['jam_operasional'])): ?>
                    <p class="small text-muted"><i
                            class="fa-regular fa-clock me-2"></i><?= esc($profil['jam_operasional']) ?></p>
                <?php endif; ?>
            </div>

            <div class="d-flex justify-content-center align-items-center gap-3 flex-wrap">
                <?php if (!empty($waNomor)): ?>
                    <a href="https://wa.me/<?= esc($waNomor) ?>" target="_blank" title="Chat via WhatsApp"
                        class="d-flex align-items-center justify-content-center rounded-circle text-white"
                        style="width: 52px; height: 52px; background: #25D366; font-size: 1.4rem; text-decoration: none; transition: transform .15s ease;"
                        onmouseover="this.style.transform='translateY(-3px)'"
                        onmouseout="this.style.transform='translateY(0)'">
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                <?php endif; ?>

                <?php if (!empty($igLink)): ?>
                    <a href="<?= esc($igLink) ?>" target="_blank" title="Instagram"
                        class="d-flex align-items-center justify-content-center rounded-circle text-white"
                        style="width: 52px; height: 52px; background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888); font-size: 1.4rem; text-decoration: none; transition: transform .15s ease;"
                        onmouseover="this.style.transform='translateY(-3px)'"
                        onmouseout="this.style.transform='translateY(0)'">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                <?php endif; ?>

                <?php if (!empty($ttLink)): ?>
                    <a href="<?= esc($ttLink) ?>" target="_blank" title="TikTok"
                        class="d-flex align-items-center justify-content-center rounded-circle text-white"
                        style="width: 52px; height: 52px; background: #1b1e24; font-size: 1.4rem; text-decoration: none; transition: transform .15s ease;"
                        onmouseover="this.style.transform='translateY(-3px)'"
                        onmouseout="this.style.transform='translateY(0)'">
                        <i class="fa-brands fa-tiktok"></i>
                    </a>
                <?php endif; ?>

                <?php if (empty($waNomor) && empty($igLink) && empty($ttLink)): ?>
                    <p class="text-center text-muted small mb-0">Informasi kontak belum tersedia saat ini.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>