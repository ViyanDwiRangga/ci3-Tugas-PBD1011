<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!doctype html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Login &middot; Student Management</title>
	<link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/bootstrap.min.css'); ?>">
	<link rel="stylesheet" href="<?= base_url('assets/bootstrap-icons/bootstrap-icons.min.css'); ?>">
	<link rel="stylesheet" href="<?= base_url('assets/css/custom.css'); ?>">
</head>
<body class="login-page">
	<main class="login-wrap">
		<div class="card login-card shadow-sm">
			<div class="card-body p-4 p-md-5">
				<div class="text-center mb-4">
					<span class="brand-mark mx-auto mb-3"><i class="bi bi-mortarboard-fill"></i></span>
					<h1 class="h4 fw-bold mb-1">Student Management</h1>
					<p class="text-secondary small mb-0">Masuk menggunakan NIM dan password.</p>
				</div>

				<?php if ($this->session->flashdata('error')): ?>
					<div class="alert alert-danger d-flex align-items-start gap-2 py-2" role="alert">
						<i class="bi bi-exclamation-triangle-fill mt-1"></i>
						<div class="small"><?= html_escape($this->session->flashdata('error')); ?></div>
					</div>
				<?php endif; ?>

				<?php if ($logged_out): ?>
					<div class="alert alert-success d-flex align-items-start gap-2 py-2" role="alert">
						<i class="bi bi-check-circle-fill mt-1"></i>
						<div class="small">Anda telah logout.</div>
					</div>
				<?php endif; ?>

				<form action="<?= site_url('login'); ?>" method="post" class="needs-validation" novalidate>
					<div class="mb-3">
						<label for="nim" class="form-label">NIM</label>
						<div class="input-group has-validation">
							<span class="input-group-text bg-white"><i class="bi bi-person"></i></span>
							<input type="text" class="form-control" id="nim" name="nim" inputmode="numeric"
								pattern="[0-9]{8,12}" autocomplete="username" placeholder="Contoh: 20230001"
								value="<?= html_escape($this->session->flashdata('old_nim')); ?>" required autofocus>
							<div class="invalid-feedback">Masukkan NIM (8-12 angka).</div>
						</div>
					</div>

					<div class="mb-4">
						<label for="password" class="form-label">Password</label>
						<div class="input-group has-validation">
							<span class="input-group-text bg-white"><i class="bi bi-lock"></i></span>
							<input type="password" class="form-control" id="password" name="password"
								autocomplete="current-password" required>
							<div class="invalid-feedback">Password wajib diisi.</div>
						</div>
					</div>

					<button type="submit" class="btn btn-primary w-100 d-inline-flex justify-content-center align-items-center gap-2">
						<i class="bi bi-box-arrow-in-right"></i> Login
					</button>
				</form>

				<div class="alert alert-light border small mt-4 mb-0">
					<strong>Akun demo:</strong> NIM <code>20230001</code>, password <code>mahasiswa123</code>
				</div>
			</div>
		</div>
	</main>
	<script src="<?= base_url('assets/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
	<script src="<?= base_url('assets/js/app.js'); ?>"></script>
</body>
</html>
