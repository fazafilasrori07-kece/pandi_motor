<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pandi Motor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --wanda-red: #e1251b;
        }

        .wanda-navbar {
            background: #fff !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .nav-link {
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.85rem;
            color: #1e1e1e !important;
        }

        .nav-link:hover {
            color: var(--wanda-red) !important;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg wanda-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= base_url('/') ?>" style="color: var(--wanda-red);">PANDI MOTOR</a>
            <div class="navbar-nav">
                <a class="nav-link" href="<?= base_url('tentang') ?>">Tentang</a>
                <a class="nav-link" href="<?= base_url('blog') ?>">Blog</a>
                <a class="nav-link" href="<?= base_url('kontak') ?>">Kontak</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <?= $this->renderSection('content') ?>
    </div>

    <footer class="text-center py-4 border-top mt-5">
        <p class="text-muted">&copy; 2026 Pandi Motor. All Rights Reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>