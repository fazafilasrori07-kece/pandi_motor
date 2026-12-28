<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Pandi Motor</title>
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

        *{ box-sizing:border-box; }

        body{
            font-family:'Inter',sans-serif;
            color:var(--ink);
            background-color:var(--paper);
            background-image:
                radial-gradient(rgba(27,30,36,.05) 2px, transparent 0),
                radial-gradient(rgba(27,30,36,.05) 2px, transparent 0);
            background-size:30px 30px;
            background-position:0 0, 15px 15px;
            min-height:100vh;
        }

        .login-card{
            max-width:400px;
            margin:80px auto;
            border-radius:20px;
            border:1px solid var(--line);
            background:var(--white);
            box-shadow:0 20px 44px rgba(27,30,36,.08);
            overflow:hidden;
        }

        .card-top-banner{
            height:6px;
            width:100%;
            background:repeating-linear-gradient(90deg, var(--amber) 0 20px, var(--ink) 20px 30px);
        }

        .card-header{
            background:transparent;
            border:none;
            border-bottom:1px solid var(--line);
            text-align:center;
            padding:32px 24px 26px;
        }

        .brand-dial{
            width:64px;
            height:64px;
            border-radius:50%;
            background:var(--ink);
            color:var(--white);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:24px;
            margin:0 auto 16px;
            position:relative;
        }
        .brand-dial::before{
            content:"";
            position:absolute;
            inset:-8px;
            border-radius:50%;
            background:repeating-conic-gradient(var(--red) 0deg 3deg, transparent 3deg 20deg);
            z-index:-1;
        }
        .brand-dial i{ animation:wrench-spin 4s linear infinite; }
        @keyframes wrench-spin{ 0%{ transform:rotate(0deg); } 100%{ transform:rotate(360deg); } }
        @media (prefers-reduced-motion: reduce){ .brand-dial i{ animation:none; } }

        .card-header h4{
            font-family:'Oswald',sans-serif;
            font-weight:700;
            color:var(--ink);
            text-transform:uppercase;
            letter-spacing:.03em;
            font-size:1.4rem;
            margin:0;
        }

        .card-header small{
            display:block;
            margin-top:6px;
            color:var(--steel);
            font-weight:600;
            text-transform:uppercase;
            letter-spacing:.14em;
            font-size:.7rem;
        }

        .form-label{
            font-family:'Oswald',sans-serif;
            font-weight:500;
            color:var(--ink);
            font-size:.78rem;
            letter-spacing:.08em;
            text-transform:uppercase;
        }

        .form-control{
            border:1px solid var(--line) !important;
            border-radius:10px;
            padding:12px;
            background-color:var(--paper);
        }
        .form-control:focus{
            border-color:var(--red) !important;
            box-shadow:0 0 0 .2rem rgba(214,41,28,.12);
            background-color:var(--white);
        }

        .btn-masuk{
            background:var(--red);
            color:var(--white);
            border:none;
            border-radius:10px;
            height:50px;
            font-family:'Oswald',sans-serif;
            font-weight:600;
            text-transform:uppercase;
            letter-spacing:.05em;
            font-size:.9rem;
            box-shadow:0 10px 22px rgba(214,41,28,.22);
            transition:.25s ease;
        }
        .btn-masuk:hover{ background:var(--red-dark); color:var(--white); transform:translateY(-2px); }

        hr{ border-color:var(--line); opacity:1; }
        .footnote{ color:var(--steel); font-size:.82rem; }
    </style>
</head>
<body>
<div class="container">
    <div class="card login-card">
        <div class="card-top-banner"></div>
        <div class="card-header">
            <div class="brand-dial"><i class="fa-solid fa-screwdriver-wrench"></i></div>
            <h4>Pandi Motor</h4>
            <small>Panel Admin Bengkel</small>
        </div>
        <div class="card-body p-4">
            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger bg-danger text-white border-0 mb-4"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <form action="<?= base_url('index.php/admin/loginPost') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Username Admin</label>
                    <input type="text" name="username" class="form-control" placeholder="admin_pandi" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn btn-masuk w-100">Masuk sebagai Admin</button>
            </form>
            <hr>
            <div class="text-center">
                <small class="footnote">Khusus petugas bengkel Pandi Motor</small>
            </div>
        </div>
    </div>
</div>
</body>
</html>