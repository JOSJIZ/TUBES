<?= $this->extend('layouts/section') ?>

<?= $this->section('content') ?>
<section class="summary-grid">
    <article class="summary-card"><span>Total work order</span><strong><?= esc($stats['total']) ?></strong></article>
    <article class="summary-card"><span>Aktif</span><strong><?= esc($stats['active']) ?></strong></article>
    <article class="summary-card"><span>Selesai bulan ini</span><strong><?= esc($stats['completed']) ?></strong></article>
    <article class="summary-card"><span>Terlambat</span><strong><?= esc($stats['overdue']) ?></strong></article>
</section>
<section class="panel">
    <div class="panel-heading"><div><h2 class="panel-title">Ringkasan status pekerjaan</h2><p class="panel-caption">Distribusi work order dan rata-rata progres per status.</p></div></div>
    <div style="padding:0 20px 10px">
        <?php
        $statusLabels = ['progress' => 'Berjalan', 'review' => 'Menunggu review', 'done' => 'Selesai', 'delayed' => 'Terlambat'];
        $statusColors = ['progress' => '', 'review' => 'amber', 'done' => 'green', 'delayed' => 'red'];
        ?>
        <?php if ($statusReports): ?>
            <?php foreach ($statusReports as $report): ?>
                <?php $width = $stats['total'] > 0 ? (int) round($report['total'] / $stats['total'] * 100) : 0; ?>
                <div class="bar-row">
                    <span><?= esc($statusLabels[$report['status']] ?? $report['status']) ?></span>
                    <div class="progress-track"><div class="progress-fill <?= esc($statusColors[$report['status']] ?? '', 'attr') ?>" style="width:<?= $width ?>%"></div></div>
                    <strong><?= esc($report['total']) ?></strong>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state">Belum ada data untuk dilaporkan.</div>
        <?php endif; ?>
    </div>
</section>
<section class="card-grid">
    <article class="info-card"><h3>Sumber laporan</h3><p>Angka di halaman ini dihitung langsung dari work order yang tersimpan di database MySQL.</p></article>
    <article class="info-card"><h3>Rata-rata progres</h3>
        <?php if ($statusReports): ?>
            <?php foreach ($statusReports as $report): ?>
                <p style="margin-top:7px"><?= esc($statusLabels[$report['status']] ?? $report['status']) ?>: <strong><?= esc($report['average_progress']) ?>%</strong></p>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Data progres belum tersedia.</p>
        <?php endif; ?>
    </article>
</section>
<?= $this->endSection() ?>
