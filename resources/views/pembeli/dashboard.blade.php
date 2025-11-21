<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belanja Yuk!</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f3f4f6;
            font-family: 'Poppins', sans-serif;
        }

        .navbar {
            background: white;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
        }

        .hero-section {
            background: #20c997;
            border-radius: 20px;
            padding: 60px 40px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .product-card {
            border: none;
            border-radius: 15px;
            transition: 0.3s;
            overflow: hidden;
            background: white;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .btn-cart {
            background-color: #e2e8f0;
            color: #1a202c;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.3s;
        }

        .btn-cart:hover {
            background-color: #20c997;
            color: white;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light sticky-top py-3">
        <div class="container">
            <a class="navbar-brand fw-bold text-success fs-4" href="#"><i class="bi bi-bag-heart-fill me-2"></i>TokoKita</a>

            <div class="d-flex align-items-center gap-3">
                <a href="#" class="btn btn-light position-relative rounded-circle p-2">
                    <i class="bi bi-cart fs-5"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">2</span>
                </a>
                <div class="dropdown">
                    <a class="btn btn-light dropdown-toggle rounded-pill px-3" href="#" role="button" data-bs-toggle="dropdown">
                        {{ Auth::guard('pembeli')->user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="hero-section mb-5">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="fw-bold mb-3">Promo Spesial Hari Ini! 🎉</h1>
                    <p class="fs-5 mb-4 opacity-75">Dapatkan diskon hingga 50% untuk produk pilihan. Jangan sampai kehabisan stok!</p>
                    <button class="btn btn-light text-success fw-bold px-4 py-2 rounded-pill">Cek Promo</button>
                </div>
                <div class="col-md-4 text-end d-none d-md-block">
                    <i class="bi bi-basket2-fill" style="font-size: 8rem; opacity: 0.3;"></i>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-end mb-4">
            <h4 class="fw-bold mb-0">Rekomendasi Untukmu</h4>
            <a href="#" class="text-decoration-none text-success fw-bold">Lihat Semua <i class="bi bi-arrow-right"></i></a>
        </div>

        <div class="row g-4">
            <div class="col-6 col-md-3">
                <div class="product-card h-100 shadow-sm">
                    <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="bi bi-laptop fs-1 text-secondary opacity-25"></i>
                    </div>
                    <div class="card-body p-3">
                        <small class="text-muted">Elektronik</small>
                        <h6 class="fw-bold text-truncate my-1">Laptop Gaming Super</h6>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="fw-bold text-success">Rp 15.000.000</span>
                            <button class="btn-cart"><i class="bi bi-plus-lg"></i></button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="product-card h-100 shadow-sm">
                    <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="bi bi-phone fs-1 text-secondary opacity-25"></i>
                    </div>
                    <div class="card-body p-3">
                        <small class="text-muted">Gadget</small>
                        <h6 class="fw-bold text-truncate my-1">Smartphone 5G Terbaru</h6>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="fw-bold text-success">Rp 4.500.000</span>
                            <button class="btn-cart"><i class="bi bi-plus-lg"></i></button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="product-card h-100 shadow-sm">
                    <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="bi bi-headphones fs-1 text-secondary opacity-25"></i>
                    </div>
                    <div class="card-body p-3">
                        <small class="text-muted">Aksesoris</small>
                        <h6 class="fw-bold text-truncate my-1">Headphone Bluetooth</h6>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="fw-bold text-success">Rp 350.000</span>
                            <button class="btn-cart"><i class="bi bi-plus-lg"></i></button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="product-card h-100 shadow-sm">
                    <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="bi bi-watch fs-1 text-secondary opacity-25"></i>
                    </div>
                    <div class="card-body p-3">
                        <small class="text-muted">Fashion</small>
                        <h6 class="fw-bold text-truncate my-1">Smartwatch Keren</h6>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="fw-bold text-success">Rp 750.000</span>
                            <button class="btn-cart"><i class="bi bi-plus-lg"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>