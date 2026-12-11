<?= $this->extend('layouts/section') ?>

<?= $this->section('content') ?>
<section class="summary-grid">
    <article class="summary-card"><span>Total pelanggan</span><strong><?= count($customers) ?></strong></article>
    <article class="summary-card"><span>Total work order</span><strong><?= array_sum(array_column($customers, 'order_count')) ?></strong></article>
    <article class="summary-card"><span>Rata-rata WO per pelanggan</span><strong><?= $customers ? number_format(array_sum(array_column($customers, 'order_count')) / count($customers), 1, ',', '.') : '0' ?></strong></article>
    <article class="summary-card"><span>Direkap dari</span><strong style="font-size:16px">Database</strong></article>
</section>
<section class="panel">
    <div class="panel-heading"><div><h2 class="panel-title">Daftar pelanggan</h2><p class="panel-caption">Pelanggan muncul setelah work order dibuat.</p></div></div>
    <?php if ($customers): ?>
        <div class="table-scroll">
            <table>
                <thead><tr><th>Pelanggan</th><th>Jumlah work order</th><th>Work order terakhir dibuat</th></tr></thead>
                <tbody>
                    <?php foreach ($customers as $customer): ?>
                        <?php $initials = mb_strtoupper(mb_substr($customer['client'], 0, 1)); ?>
                        <tr>
                            <td><div class="customer-cell"><span class="customer-mark"><?= esc($initials) ?></span><strong><?= esc($customer['client']) ?></strong></div></td>
                            <td><?= esc($customer['order_count']) ?> work order</td>
                            <td><?= $customer['latest_order'] ? esc(date('d M Y', strtotime($customer['latest_order']))) : '—' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state">Belum ada pelanggan. Tambahkan work order untuk mulai mencatat pelanggan.</div>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
