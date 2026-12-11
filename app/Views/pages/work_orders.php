<?= $this->extend('layouts/section') ?>

<?= $this->section('page_action') ?>
<?php if (session('userRole') === 'admin'): ?>
    <a class="button" href="<?= site_url('/') ?>?new=1">＋ Buat Work Order</a>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="summary-grid">
    <article class="summary-card"><span>Total work order</span><strong><?= count($workOrders) ?></strong></article>
    <article class="summary-card"><span>Berjalan</span><strong><?= count(array_filter($workOrders, static fn ($row) => $row['status'] === 'progress')) ?></strong></article>
    <article class="summary-card"><span>Menunggu review</span><strong><?= count(array_filter($workOrders, static fn ($row) => $row['status'] === 'review')) ?></strong></article>
    <article class="summary-card"><span>Selesai</span><strong><?= count(array_filter($workOrders, static fn ($row) => $row['status'] === 'done')) ?></strong></article>
</section>

<section class="panel">
    <div class="panel-heading">
        <div><h2 class="panel-title">Daftar Work Order</h2><p class="panel-caption">Data pekerjaan tersimpan di database.</p></div>
    </div>
    <div class="table-tools">
        <input class="searchbox" id="workSearch" type="search" placeholder="Cari work order atau pelanggan..." aria-label="Cari work order">
        <select class="filter-select" id="workStatus" aria-label="Filter status">
            <option value="all">Semua status</option>
            <option value="progress">Berjalan</option>
            <option value="review">Review</option>
            <option value="done">Selesai</option>
            <option value="delayed">Terlambat</option>
        </select>
    </div>
    <div class="table-scroll">
        <table>
            <thead><tr><th>Work order</th><th>Pelanggan</th><th>Penanggung jawab</th><th>Deadline</th><th>Prioritas</th><th>Status</th></tr></thead>
            <tbody id="workRows">
                <?php foreach ($workOrders as $workOrder): ?>
                    <?php
                    $statusLabels = ['progress' => 'Berjalan', 'review' => 'Review', 'done' => 'Selesai', 'delayed' => 'Terlambat'];
                    $searchText = strtolower(implode(' ', [$workOrder['order_code'], $workOrder['title'], $workOrder['client'], $workOrder['assignee']]));
                    ?>
                    <tr data-status="<?= esc($workOrder['status'], 'attr') ?>" data-search="<?= esc($searchText, 'attr') ?>">
                        <td><span class="wo-id"><?= esc($workOrder['order_code']) ?></span><span class="job-name"><?= esc($workOrder['title']) ?></span></td>
                        <td><?= esc($workOrder['client']) ?></td>
                        <td><?= esc($workOrder['assignee']) ?></td>
                        <td><?= esc(date('d M Y', strtotime($workOrder['deadline']))) ?></td>
                        <td><?= esc($workOrder['priority']) ?></td>
                        <td><span class="status <?= esc($workOrder['status'], 'attr') ?>"><?= esc($statusLabels[$workOrder['status']] ?? $workOrder['status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="empty-state" id="workEmpty"<?= $workOrders ? ' style="display:none"' : '' ?>>Belum ada work order. Buat work order pertama dari dashboard.</div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script {csp-script-nonce}>
    (function () {
        var rows = document.querySelectorAll('#workRows tr');
        function filterRows() {
            var search = document.getElementById('workSearch').value.toLowerCase().trim();
            var status = document.getElementById('workStatus').value;
            var visible = 0;
            rows.forEach(function (row) {
                var match = row.dataset.search.indexOf(search) !== -1 && (status === 'all' || row.dataset.status === status);
                row.style.display = match ? '' : 'none';
                if (match) visible += 1;
            });
            document.getElementById('workEmpty').style.display = visible ? 'none' : 'block';
        }
        document.getElementById('workSearch').addEventListener('input', filterRows);
        document.getElementById('workStatus').addEventListener('change', filterRows);
    }());
</script>
<?= $this->endSection() ?>
