<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pandi Motor</title>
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
            background-color:var(--paper);
            background-image:
                radial-gradient(rgba(27,30,36,.05) 2px, transparent 0),
                radial-gradient(rgba(27,30,36,.05) 2px, transparent 0);
            background-size:30px 30px;
            background-position:0 0, 15px 15px;
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:20px;
            color:var(--ink);
        }

        .login-container{ width:100%; max-width:440px; }

        .login-card{
            background:var(--white);
            border:1px solid var(--line);
            border-radius:20px;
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
            text-align:center;
            padding:38px 24px 10px;
        }

        .brand-dial{
            width:64px;
            height:64px;
            border-radius:50%;
            background:var(--red);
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
            background:repeating-conic-gradient(var(--ink) 0deg 3deg, transparent 3deg 20deg);
            z-index:-1;
        }

        .card-header h4{
            font-family:'Oswald',sans-serif;
            font-weight:700;
            color:var(--ink);
            text-transform:uppercase;
            letter-spacing:.03em;
            font-size:1.5rem;
            margin:0;
        }
        .card-header h4 span{ color:var(--red); }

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

        /* Input Box */
        .input-group{ border:1px solid var(--line); border-radius:10px; background:var(--paper); transition:all .2s; }
        .input-group:focus-within{ border-color:var(--red); background:var(--white); box-shadow:0 0 0 4px rgba(214,41,28,.1); }
        .input-group-text{ background:transparent; border:none; color:var(--steel); padding-left:16px; }

        .form-control{ background:transparent; border:none; padding:13px 14px 13px 4px; font-size:.95rem; color:var(--ink); }
        .form-control:focus{ box-shadow:none; background:transparent; color:var(--ink); }
        .btn-toggle-password{ background:transparent; border:none; color:var(--steel); padding-right:16px; }
        .btn-toggle-password:hover{ color:var(--red); }

        /* SOLUSI WARNA AUTOFILL CHROME */
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus,
        input:-webkit-autofill:active {
            -webkit-text-fill-color: var(--ink) !important;
            -webkit-box-shadow: 0 0 0px 1000px var(--paper) inset !important;
            box-shadow: 0 0 0px 1000px var(--paper) inset !important;
            transition: background-color 5000s ease-in-out 0s;
        }

        .btn-login{
            background:var(--red);
            border:none;
            color:var(--white);
            border-radius:10px;
            padding:14px;
            font-family:'Oswald',sans-serif;
            font-weight:600;
            letter-spacing:.05em;
            text-transform:uppercase;
            font-size:.9rem;
            transition:all .2s;
            box-shadow:0 10px 22px rgba(214,41,28,.22);
        }
        .btn-login:hover{ background:var(--red-dark); color:var(--white); transform:translateY(-2px); }

        .register-link a{ color:var(--red); text-decoration:none; font-weight:700; }
        .register-link a:hover{ text-decoration:underline; }
        .register-link span{ color:var(--steel); font-size:.9rem; }
    </style>
</head>
<body>
<div class="login-container">
    <div class="card login-card">
        <div class="card-top-banner"></div>
        <div class="card-header">
            <div class="brand-dial"><i class="fa-solid fa-motorcycle"></i></div>
            <h4>Pandi <span>Motor</span></h4>
            <small>Online Booking System</small>
        </div>
        <div class="card-body p-4 pt-2">
            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger mb-3"><i class="fa-solid fa-circle-exclamation me-2"></i><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <form action="<?= base_url('loginPost') ?>" method="POST" autocomplete="on">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Nomor HP</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-phone"></i></span>
                        <input type="text" name="no_hp" class="form-control" placeholder="Contoh: 08123456789" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-group d-flex align-items-center">
                        <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
                        <button type="button" id="togglePassword" class="btn-toggle-password"><i class="fa-solid fa-eye" id="eyeIcon"></i></button>
                    </div>
                </div>
                <button type="submit" class="btn btn-login w-100 mb-2">Masuk ke Akun</button>
            </form>
            <div class="text-center register-link mt-4">
                <span>Belum punya akun?</span><br>
                <a href="<?= base_url('register') ?>">DAFTAR SEKARANG <i class="fa-solid fa-chevron-right ms-1" style="font-size:.8rem;"></i></a>
            </div>
        </div>
    </div>
</div>
<script>
    const passwordInput = document.getElementById('password');
    const togglePasswordButton = document.getElementById('togglePassword');
    const eyeIcon = document.getElementById('eyeIcon');
    togglePasswordButton.addEventListener('click', function () {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        eyeIcon.classList.toggle('fa-eye');
        eyeIcon.classList.toggle('fa-eye-slash');
    });
</script>
</body>
</html>