<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$sks = array_sum(array_column($rows, "sks")); $mutu = 0; foreach ($rows as $x) { $mutu += $x["sks"] * $x["bobot"]; } $footer = "IPS: ".number_format($sks ? $mutu / $sks : 0, 2);
?>
<main class="app-main">
	<div class="container-fluid px-3 px-lg-4 py-4">
		<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
			<div>
				<h1 class="h3 fw-bold mb-1">Nilai</h1>
				<p class="text-secondary mb-0">Hasil studi &mdash; <?= html_escape($this->session->userdata('nama')); ?> (<?= html_escape($this->session->userdata('nim')); ?>)</p>
			</div>
			<a href="<?= site_url('dashboard'); ?>" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
				<i class="bi bi-arrow-left"></i> Kembali ke Dashboard
			</a>
		</div>

		<div class="card mt-3">
			<div class="table-responsive">
				<table class="table table-hover align-middle mb-0">
					<thead class="table-light"><tr><th>Kode</th><th>Mata Kuliah</th><th class="text-end">SKS</th><th class="text-center">Nilai</th><th class="text-end">Bobot</th></tr></thead>
					<tbody>
					<?php foreach ($rows as $i => $r): ?>
						<tr><td><?= html_escape($r["kode"]); ?></td><td><?= html_escape($r["nama"]); ?></td><td class="text-end"><?= (int) $r["sks"]; ?></td><td class="text-center"><span class="badge text-bg-primary"><?= html_escape($r["nilai"]); ?></span></td><td class="text-end"><?= number_format($r["bobot"], 1); ?></td></tr>
					<?php endforeach; ?>
					</tbody>
				</table>
			</div>
			<?php if (isset($footer)): ?><div class="card-footer small fw-semibold"><?= $footer; ?></div><?php endif; ?>
		</div>
	</div>
</main>
