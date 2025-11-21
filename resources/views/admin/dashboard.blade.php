<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Poppins', sans-serif;
        }

        .sidebar {
            background: #1a202c;
            min-height: 100vh;
            color: white;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 10px;
        }

        .nav-link:hover,
        .nav-link.active {
            color: white;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }

        .stat-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>

<body>

    <div class="d-flex">
        <div class="sidebar p-4 d-none d-md-block" style="width: 280px;">
            <h4 class="mb-5 fw-bold"><i class="bi bi-shield-lock me-2"></i>AdminPanel</h4>
            <nav class="nav flex-column">
                <a class="nav-link active" href="#"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
                <a class="nav-link" href="#"><i class="bi bi-box-seam me-2"></i> Kelola Produk</a>
                <a class="nav-link" href="#"><i class="bi bi-people me-2"></i> Kelola User</a>
                <div class="mt-5">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger w-100"><i class="bi bi-box-arrow-right me-2"></i> Logout</button>
                    </form>
                </div>
            </nav>
        </div>

        <div class="flex-grow-1 p-4">
            <div class="container-fluid">
                <div class="d-md-none d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold">AdminPanel</h4>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf <button class="btn btn-sm btn-danger">Logout</button>
                    </form>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold text-dark">Dashboard Overview</h2>
                        <p class="text-muted">Selamat datang, <strong>{{ Auth::guard('admin')->user()->name }}</strong>!</p>
                    </div>
                    <span class="badge bg-dark p-2">Administrator</span>
                </div>

                <div class="row g-4 mb-5">
                    <div class="col-md-4">
                        <div class="card stat-card bg-primary text-white">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="text-uppercase mb-2">Total Produk</h6>
                                        <h2 class="fw-bold mb-0">124</h2>
                                    </div>
                                    <i class="bi bi-box-seam fs-1 opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card stat-card bg-success text-white">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="text-uppercase mb-2">Total Penjual</h6>
                                        <h2 class="fw-bold mb-0">45</h2>
                                    </div>
                                    <i class="bi bi-shop fs-1 opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card stat-card bg-warning text-dark">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="text-uppercase mb-2">Perlu Review</h6>
                                        <h2 class="fw-bold mb-0">12</h2>
                                    </div>
                                    <i class="bi bi-exclamation-circle fs-1 opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h5 class="fw-bold">Aktivitas Terbaru</h5>
                    </div>
                    <div class="card-body px-4 pb-4">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>User</th>
                                    <th>Aktivitas</th>
                                    <th>Waktu</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Udin Penjual</td>
                                    <td>Menambahkan Produk Baru</td>
                                    <td>Baru Saja</td>
                                    <td><span class="badge bg-success">Sukses</span></td>
                                </tr>
                                <tr>
                                    <td>Siti Pembeli</td>
                                    <td>Melakukan Checkout</td>
                                    <td>5 Menit lalu</td>
                                    <td><span class="badge bg-warning text-dark">Pending</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>