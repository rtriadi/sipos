<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : 'SIPOS'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            border-radius: 8px;
            margin: 2px 0;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background: rgba(255, 255, 255, 0.1);
        }

        .profil-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
            margin: 0 auto;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .form-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .btn-update {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 8px;
            padding: 0.75rem 2rem;
            font-weight: 500;
        }

        .btn-update:hover {
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
            transform: translateY(-1px);
        }

        .info-item {
            padding: 1rem;
            border-radius: 8px;
            background: rgba(102, 126, 234, 0.05);
            border-left: 4px solid #667eea;
        }

        .password-strength {
            height: 4px;
            border-radius: 2px;
            background: #e9ecef;
            overflow: hidden;
        }

        .password-strength-bar {
            height: 100%;
            transition: width 0.3s ease;
        }

        .password-strength-weak {
            background: #dc3545;
            width: 33%;
        }

        .password-strength-medium {
            background: #ffc107;
            width: 66%;
        }

        .password-strength-strong {
            background: #28a745;
            width: 100%;
        }
    </style>
</head>

<body class="bg-light">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0">
                <div class="sidebar p-3">
                    <div class="text-center mb-4">
                        <h4 class="text-white">
                            <i class="bi bi-file-earmark-text me-2"></i>
                            SIPOS
                        </h4>
                        <small class="text-white-50">Pegawai Panel</small>
                    </div>

                    <div class="mb-3">
                        <small class="text-white-50 text-uppercase">Menu Utama</small>
                    </div>

                    <nav class="nav flex-column">
                        <a class="nav-link" href="<?php echo site_url('pegawai'); ?>">
                            <i class="bi bi-speedometer2 me-2"></i>
                            Dashboard
                        </a>
                        <a class="nav-link" href="<?php echo site_url('pegawai/berkas'); ?>">
                            <i class="bi bi-folder me-2"></i>
                            Berkas Saya
                        </a>
                        <a class="nav-link" href="<?php echo site_url('pegawai/cari_berkas'); ?>">
                            <i class="bi bi-search me-2"></i>
                            Cari Berkas
                        </a>
                        <a class="nav-link" href="<?php echo site_url('pegawai/riwayat'); ?>">
                            <i class="bi bi-clock-history me-2"></i>
                            Riwayat
                        </a>
                    </nav>

                    <hr class="text-white-50">

                    <div class="dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-2"></i>
                            <?php echo $this->session->userdata('nama_lengkap'); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item active" href="<?php echo site_url('pegawai/profil'); ?>">
                                    <i class="bi bi-person me-2"></i>Profil
                                </a></li>
                            <li><a class="dropdown-item" href="<?php echo site_url('auth/logout'); ?>">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="p-4">
                    <!-- Header -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h2 class="mb-1">
                                <i class="bi bi-person me-2 text-primary"></i>
                                Profil Saya
                            </h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="<?php echo site_url('pegawai'); ?>" class="text-decoration-none">Dashboard</a>
                                    </li>
                                    <li class="breadcrumb-item active">Profil</li>
                                </ol>
                            </nav>
                        </div>
                        <a href="<?php echo site_url('pegawai'); ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali
                        </a>
                    </div>

                    <!-- Flash Messages -->
                    <?php if ($this->session->flashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i>
                            <?php echo $this->session->flashdata('success'); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <?php echo $this->session->flashdata('error'); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <div class="row">
                        <!-- Profile Info -->
                        <div class="col-lg-4 mb-4">
                            <div class="card profil-card">
                                <div class="card-body text-center p-4">
                                    <div class="profile-avatar mb-3">
                                        <i class="bi bi-person"></i>
                                    </div>
                                    <h5 class="card-title mb-1"><?php echo $user->nama_lengkap; ?></h5>
                                    <p class="text-muted mb-3"><?php echo ucfirst($user->role); ?></p>

                                    <div class="row text-center">
                                        <div class="col-6">
                                            <div class="info-item">
                                                <div class="h6 mb-0"><?php echo $user->username; ?></div>
                                                <small class="text-muted">Username</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="info-item">
                                                <div class="h6 mb-0"><?php echo ucfirst($user->role); ?></div>
                                                <small class="text-muted">Role</small>
                                            </div>
                                        </div>
                                    </div>

                                    <hr>

                                    <div class="text-start">
                                        <h6 class="mb-3">
                                            <i class="bi bi-info-circle me-2"></i>
                                            Informasi Akun
                                        </h6>
                                        <div class="small text-muted mb-2">
                                            <i class="bi bi-calendar me-2"></i>
                                            Bergabung sejak: <?php echo date('d F Y'); ?>
                                        </div>
                                        <div class="small text-muted mb-2">
                                            <i class="bi bi-shield-check me-2"></i>
                                            Status: <span class="badge bg-success">Aktif</span>
                                        </div>
                                        <div class="small text-muted">
                                            <i class="bi bi-key me-2"></i>
                                            Password: <span class="badge bg-info">Terenkripsi</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Edit Profile Form -->
                        <div class="col-lg-8">
                            <div class="card form-card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="bi bi-pencil-square me-2"></i>
                                        Edit Profil
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <form method="post" action="<?php echo site_url('pegawai/profil'); ?>">
                                        <!-- Personal Information -->
                                        <div class="mb-4">
                                            <h6 class="mb-3">
                                                <i class="bi bi-person-lines-fill me-2"></i>
                                                Informasi Pribadi
                                            </h6>
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label for="nama_lengkap" class="form-label">
                                                        <i class="bi bi-person me-1"></i>
                                                        Nama Lengkap *
                                                    </label>
                                                    <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap"
                                                        value="<?php echo set_value('nama_lengkap', $user->nama_lengkap); ?>" required>
                                                    <?php echo form_error('nama_lengkap', '<div class="text-danger small mt-1">', '</div>'); ?>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label for="username" class="form-label">
                                                        <i class="bi bi-at me-1"></i>
                                                        Username
                                                    </label>
                                                    <input type="text" class="form-control" id="username" value="<?php echo $user->username; ?>" readonly>
                                                    <div class="form-text">Username tidak dapat diubah</div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Password Change -->
                                        <div class="mb-4">
                                            <h6 class="mb-3">
                                                <i class="bi bi-key me-2"></i>
                                                Ubah Password
                                            </h6>
                                            <div class="alert alert-info">
                                                <i class="bi bi-info-circle me-2"></i>
                                                Kosongkan field password jika tidak ingin mengubah password
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label for="current_password" class="form-label">
                                                        <i class="bi bi-lock me-1"></i>
                                                        Password Lama *
                                                    </label>
                                                    <input type="password" class="form-control" id="current_password" name="current_password" required>
                                                    <?php echo form_error('current_password', '<div class="text-danger small mt-1">', '</div>'); ?>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label for="new_password" class="form-label">
                                                        <i class="bi bi-lock-fill me-1"></i>
                                                        Password Baru
                                                    </label>
                                                    <input type="password" class="form-control" id="new_password" name="new_password">
                                                    <div class="password-strength mt-1">
                                                        <div id="password-strength-bar" class="password-strength-bar"></div>
                                                    </div>
                                                    <div id="password-feedback" class="form-text"></div>
                                                    <?php echo form_error('new_password', '<div class="text-danger small mt-1">', '</div>'); ?>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label for="confirm_password" class="form-label">
                                                    <i class="bi bi-lock-fill me-1"></i>
                                                    Konfirmasi Password Baru
                                                </label>
                                                <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                                                <div id="confirm-feedback" class="form-text"></div>
                                                <?php echo form_error('confirm_password', '<div class="text-danger small mt-1">', '</div>'); ?>
                                            </div>
                                        </div>

                                        <!-- Submit Button -->
                                        <div class="d-flex justify-content-end">
                                            <button type="submit" class="btn btn-update">
                                                <i class="bi bi-check-circle me-2"></i>
                                                Perbarui Profil
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- Account Security Tips -->
                            <div class="card form-card mt-4">
                                <div class="card-header">
                                    <h6 class="card-title mb-0">
                                        <i class="bi bi-shield-check me-2"></i>
                                        Tips Keamanan Akun
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6 class="text-success">
                                                <i class="bi bi-check-circle me-2"></i>
                                                Yang Perlu Dilakukan
                                            </h6>
                                            <ul class="small mb-0">
                                                <li>Gunakan password yang kuat (minimal 8 karakter)</li>
                                                <li>Kombinasikan huruf besar, kecil, angka, dan simbol</li>
                                                <li>Jangan gunakan informasi pribadi di password</li>
                                                <li>Ubah password secara berkala</li>
                                                <li>Jangan bagikan password ke orang lain</li>
                                            </ul>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="text-warning">
                                                <i class="bi bi-exclamation-triangle me-2"></i>
                                                Hindari
                                            </h6>
                                            <ul class="small mb-0">
                                                <li>Password yang mudah ditebak (123456, password)</li>
                                                <li>Menggunakan tanggal lahir atau nama sebagai password</li>
                                                <li>Menyimpan password di tempat yang mudah diakses</li>
                                                <li>Menggunakan password yang sama untuk akun berbeda</li>
                                                <li>Membagikan akun dengan orang lain</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password strength checker
        document.getElementById('new_password').addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('password-strength-bar');
            const feedback = document.getElementById('password-feedback');

            if (password.length === 0) {
                strengthBar.className = 'password-strength-bar';
                feedback.textContent = '';
                return;
            }

            let strength = 0;
            let feedbackText = '';

            // Length check
            if (password.length >= 8) strength += 1;
            if (password.length >= 12) strength += 1;

            // Character variety
            if (/[a-z]/.test(password)) strength += 1;
            if (/[A-Z]/.test(password)) strength += 1;
            if (/[0-9]/.test(password)) strength += 1;
            if (/[^A-Za-z0-9]/.test(password)) strength += 1;

            // Determine strength
            if (strength < 3) {
                strengthBar.className = 'password-strength-bar password-strength-weak';
                feedbackText = 'Lemah - Tambahkan variasi karakter';
            } else if (strength < 5) {
                strengthBar.className = 'password-strength-bar password-strength-medium';
                feedbackText = 'Sedang - Tambahkan lebih banyak variasi';
            } else {
                strengthBar.className = 'password-strength-bar password-strength-strong';
                feedbackText = 'Kuat - Password sudah baik';
            }

            feedback.textContent = feedbackText;
        });

        // Password confirmation checker
        document.getElementById('confirm_password').addEventListener('input', function() {
            const confirmPassword = this.value;
            const newPassword = document.getElementById('new_password').value;
            const feedback = document.getElementById('confirm-feedback');

            if (confirmPassword.length === 0) {
                feedback.textContent = '';
                return;
            }

            if (confirmPassword === newPassword) {
                feedback.innerHTML = '<span class="text-success">✓ Password cocok</span>';
            } else {
                feedback.innerHTML = '<span class="text-danger">✗ Password tidak cocok</span>';
            }
        });

        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = document.getElementById('confirm_password').value;

            if (newPassword && newPassword !== confirmPassword) {
                e.preventDefault();
                alert('Password baru dan konfirmasi password tidak cocok!');
                return false;
            }

            if (newPassword && newPassword.length < 6) {
                e.preventDefault();
                alert('Password baru minimal 6 karakter!');
                return false;
            }
        });
    </script>
</body>

</html>