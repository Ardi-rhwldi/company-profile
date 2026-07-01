<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Paragon') ?> - <?= esc($company['name'] ?? 'PT Paragon Technology and Innovation') ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <style>
        :root {
            --primary:     #1565C0;
            --primary-light: #1976D2;
            --primary-soft:  #42A5F5;
            --primary-pale:  #E3F2FD;
            --secondary:   #0D47A1;
            --accent:      #29B6F6;
            --dark-navy:   #0a2342;
            --text-dark:   #1a2a4a;
        }
        * { box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; color: var(--text-dark); }

        /* Navbar */
        .navbar { background: var(--dark-navy) !important; box-shadow: 0 2px 20px rgba(13,71,161,.3); }
        .navbar-brand { color: #fff !important; font-weight: 700; font-size: 1.2rem; letter-spacing: .5px; }
        .navbar-brand img { filter: drop-shadow(0 0 4px rgba(255,255,255,.4)); }
        .nav-link { color: rgba(255,255,255,.85) !important; font-weight: 500; transition: color .3s; padding: 0.5rem 1rem !important; }
        .nav-link:hover, .nav-link.active { color: var(--accent) !important; }

        /* Buttons */
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--secondary); border-color: var(--secondary); }
        .btn-outline-primary { color: var(--primary); border-color: var(--primary); }
        .btn-outline-primary:hover { background: var(--primary); border-color: var(--primary); }

        /* Section titles */
        .section-title { font-weight: 700; color: var(--text-dark); position: relative; margin-bottom: 1rem; }
        .section-title::after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            margin: 10px auto 0;
            border-radius: 2px;
        }
        .section-title.text-start::after { margin-left: 0; }

        /* Cards */
        .card { border: none; box-shadow: 0 4px 20px rgba(21,101,192,.08); transition: transform .3s, box-shadow .3s; border-radius: 12px; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 12px 30px rgba(21,101,192,.15); }

        /* Icon circles */
        .icon-circle {
            width: 56px; height: 56px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }

        /* Footer */
        footer { background: var(--dark-navy); color: #b0c4de; }
        footer h5 { color: #fff; }
        footer a { color: var(--accent); text-decoration: none; transition: color .2s; }
        footer a:hover { color: #fff; }
        footer .footer-divider { border-color: rgba(255,255,255,.1); }

        /* Misc */
        .bg-soft-blue { background: var(--primary-pale); }
        .text-primary-custom { color: var(--primary) !important; }
        .badge-blue { background: var(--primary-pale); color: var(--primary); padding: 4px 12px; border-radius: 20px; font-size: .8rem; font-weight: 600; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="/">
            <?php if (!empty($company['logo'])): ?>
                <img src="<?= base_url('uploads/' . $company['logo']) ?>" height="38" alt="Paragon Logo">
            <?php else: ?>
                <div style="width:38px;height:38px;background:linear-gradient(135deg,#1976D2,#42A5F5);border-radius:6px;display:flex;align-items:center;justify-content:center;">
                    <i class="fas fa-gem text-white" style="font-size:18px;"></i>
                </div>
            <?php endif; ?>
            <span>Paragon</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link <?= uri_string() === '' ? 'active' : '' ?>" href="/">Home</a></li>
                <li class="nav-item"><a class="nav-link <?= str_contains(uri_string(), 'shop') ? 'active' : '' ?>" href="/shop">Shop</a></li>
                <li class="nav-item"><a class="nav-link <?= str_contains(uri_string(), 'about') ? 'active' : '' ?>" href="/about">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link <?= str_contains(uri_string(), 'contact') ? 'active' : '' ?>" href="/contact">Kontak</a></li>
                
                <li class="nav-item d-flex align-items-center ms-3">
                    <a href="/cart" class="btn btn-outline-light btn-sm position-relative me-2">
                        <i class="fas fa-shopping-cart"></i>
                        <?php $cart_count = session()->get('cart') ? count(session()->get('cart')) : 0; ?>
                        <?php if($cart_count > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:0.6rem;">
                                <?= $cart_count ?>
                            </span>
                        <?php endif; ?>
                    </a>
                    <?php if(session()->get('customer_id')): ?>
                        <div class="dropdown">
                            <button class="btn btn-primary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle"></i> <?= esc(session()->get('customer_name')) ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="/customer/orders">Pesanan Saya</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="/auth/logout">Logout</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="/auth/google" class="btn btn-primary btn-sm"><i class="fab fa-google me-1"></i> Login</a>
                    <?php endif; ?>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-3">
    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i> <?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
</div>
