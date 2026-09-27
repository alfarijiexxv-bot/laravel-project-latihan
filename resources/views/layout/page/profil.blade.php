<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Unpam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .profile-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
        }
        .profile-header-bg {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            height: 100px;
        }
    </style>
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a href="{{ url('/') }}" class="navbar-brand fw-bold d-flex align-items-center gap-2">
                <i class="bi bi-mortarboard-fill fs-4"></i> Unpam - Profile Mahasiswa
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container flex-grow-1 d-flex align-items-center justify-content-center py-5">
        <div class="col-12 col-md-8 col-lg-5">
            <div class="card profile-card shadow-lg">
                <div class="profile-header-bg"></div>
                <div class="card-body text-center pt-4 px-4 pb-4">
                    <h4 class="fw-bold mb-2">Profil</h4>
                    <p class="text-muted mb-4">
                        Halaman ini menampilkan profil mahasiswa.
                    </p>
                    <a href="{{ url('/mahasiswa') }}" class="btn btn-primary btn-sm rounded-pill px-4">
                        <i class="bi bi-person-lines-fill me-1"></i> Lihat Profil Lengkap
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>