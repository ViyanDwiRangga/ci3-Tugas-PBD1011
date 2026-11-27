<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$total = array_sum(array_column($rows, "sks")); $footer = "Total SKS: ".$total;
?>
<main class="app-main">
	<div class="container-fluid px-3 px-lg-4 py-4">
		<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
			<div>
				<h1 class="h3 fw-bold mb-1">KRS</h1>
				<p class="text-secondary mb-0">Kartu Rencana Studi &mdash; <?= html_escape($this->session->userdata('nama')); ?> (<?= html_escape($this->session->userdata('nim')); ?>)</p>
			</div>
			<a href="<?= site_url('dashboard'); ?>" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
				<i class="bi bi-arrow-left"></i> Kembali ke Dashboard
			</a>
		</div>

		<div class="card mt-3">
			<div class="table-responsive">
				<table class="table table-hover align-middle mb-0">
					<thead class="table-light"><tr><th>No</th><th>Kode</th><th>Mata Kuliah</th><th class="text-end">SKS</th></tr></thead>
					<tbody>
					<?php foreach ($rows as $i => $r): ?>
						<tr><td><?= $i + 1; ?></td><td><?= html_escape($r["kode"]); ?></td><td><?= html_escape($r["nama"]); ?></td><td class="text-end"><?= (int) $r["sks"]; ?></td></tr>
					<?php endforeach; ?>
					</tbody>
				</table>
			</div>
			<?php if (isset($footer)): ?><div class="card-footer small fw-semibold"><?= $footer; ?></div><?php endif; ?>
		</div>
	</div>
</main>
