<?= $this->extend('layouts/section') ?>

<?= $this->section('content') ?>
<section class="panel">
    <div class="panel-heading">
        <div><h2 class="panel-title">Jadwal pekerjaan</h2><p class="panel-caption">Urut berdasarkan tanggal deadline terdekat.</p></div>
    </div>
    <?php if ($workOrders): ?>
        <div class="timeline">
            <?php foreach ($workOrders as $workOrder): ?>
                <?php
                $statusLabels = ['progress' => 'Berjalan', 'review' => 'Review', 'done' => 'Selesai', 'delayed' => 'Terlambat'];
                $date = strtotime($workOrder['deadline']);
                ?>
                <article class="timeline-row">
                    <div class="timeline-date"><?= esc(date('d M', $date)) ?><small><?= esc(date('Y', $date)) ?></small></div>
                    <div><span class="wo-id"><?= esc($workOrder['order_code']) ?></span><span class="job-name"><?= esc($workOrder['title']) ?></span><span class="job-client"><?= esc($workOrder['client']) ?> · <?= esc($workOrder['assignee']) ?></span></div>
                    <span class="status <?= esc($workOrder['status'], 'attr') ?>"><?= esc($statusLabels[$workOrder['status']] ?? $workOrder['status']) ?></span>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">Belum ada jadwal pekerjaan.</div>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
