<?= $this->extend('layouts/section') ?>

<?= $this->section('content') ?>
<?php
$statusLabels = ['progress' => 'Berjalan', 'review' => 'Review', 'done' => 'Selesai', 'delayed' => 'Terlambat'];
$statusColors = ['progress' => '', 'review' => 'amber', 'done' => 'green', 'delayed' => 'red'];
?>
<?php if ($workOrders): ?>
    <section class="card-grid">
        <?php foreach ($workOrders as $workOrder): ?>
            <article class="info-card">
                <div style="align-items:flex-start;display:flex;justify-content:space-between;gap:12px">
                    <div><span class="wo-id"><?= esc($workOrder['order_code']) ?></span><h3 style="margin-top:7px"><?= esc($workOrder['title']) ?></h3></div>
                    <span class="status <?= esc($workOrder['status'], 'attr') ?>"><?= esc($statusLabels[$workOrder['status']] ?? $workOrder['status']) ?></span>
                </div>
                <p><?= esc($workOrder['client']) ?> · <?= esc($workOrder['assignee']) ?></p>
                <div class="progress-wrap" style="margin:18px 0 14px">
                    <div style="align-items:center;display:flex;justify-content:space-between;margin-bottom:7px"><span class="progress-label" style="margin:0">Progres pekerjaan</span><strong style="font-size:11px"><?= esc($workOrder['progress']) ?>%</strong></div>
                    <div class="progress-track" style="width:100%"><div class="progress-fill <?= esc($statusColors[$workOrder['status']] ?? '', 'attr') ?>" style="width:<?= esc($workOrder['progress'], 'attr') ?>%"></div></div>
                </div>
                <div style="align-items:center;display:flex;justify-content:space-between">
                    <span class="panel-caption">Deadline <?= esc(date('d M Y', strtotime($workOrder['deadline']))) ?></span>
                    <button class="button secondary update-progress" type="button" data-url="<?= esc(site_url('work-orders/' . $workOrder['id'] . '/progress'), 'attr') ?>" data-progress="<?= esc($workOrder['progress'], 'attr') ?>" data-status="<?= esc($workOrder['status'], 'attr') ?>" data-order-code="<?= esc($workOrder['order_code'], 'attr') ?>">Ubah progres</button>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
<?php else: ?>
    <section class="panel empty-state">Belum ada progres pekerjaan untuk ditampilkan.</section>
<?php endif; ?>

<div class="modal-backdrop" id="progressModal" role="dialog" aria-modal="true" aria-labelledby="progressTitle" style="align-items:center;background:rgba(19,34,58,.42);display:none;inset:0;justify-content:center;padding:20px;position:fixed;z-index:15">
    <div class="panel" style="max-width:460px;padding:22px;width:100%">
        <div class="panel-heading" style="padding:0 0 18px">
            <div><h2 class="panel-title" id="progressTitle">Perbarui progres</h2><p class="panel-caption" id="progressOrderCode"></p></div>
            <button type="button" id="closeProgress" aria-label="Tutup" style="background:none;border:0;color:#8592a5;font-size:22px">×</button>
        </div>
        <form id="progressForm" method="post">
            <?= csrf_field() ?>
            <div class="form-grid">
                <div class="field"><label for="progressValue">Progres (%)</label><input class="field-input" id="progressValue" name="progress" type="number" min="0" max="100" required></div>
                <div class="field"><label for="progressStatus">Status</label><select class="field-input" id="progressStatus" name="status"><option value="progress">Berjalan</option><option value="review">Menunggu review</option><option value="done">Selesai</option><option value="delayed">Terlambat</option></select></div>
            </div>
            <div class="form-actions"><button class="button secondary" id="cancelProgress" type="button">Batal</button><button class="button" type="submit">Simpan progres</button></div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script {csp-script-nonce}>
    (function () {
        var modal = document.getElementById('progressModal');
        var form = document.getElementById('progressForm');
        var toast = document.getElementById('toast');
        var savedMessage = sessionStorage.getItem('workOrderSuccess');
        if (savedMessage) {
            sessionStorage.removeItem('workOrderSuccess');
            toast.textContent = savedMessage;
            toast.classList.add('show');
        }

        function closeModal() { modal.style.display = 'none'; }
        function updateTokens(result) {
            if (!result.csrfTokenName || !result.csrfHash) return;
            document.querySelectorAll('input[name="' + result.csrfTokenName + '"]').forEach(function (input) {
                input.value = result.csrfHash;
            });
        }

        document.querySelectorAll('.update-progress').forEach(function (button) {
            button.addEventListener('click', function () {
                form.action = button.dataset.url;
                document.getElementById('progressOrderCode').textContent = button.dataset.orderCode;
                document.getElementById('progressValue').value = button.dataset.progress;
                document.getElementById('progressStatus').value = button.dataset.status;
                modal.style.display = 'flex';
            });
        });
        document.getElementById('closeProgress').addEventListener('click', closeModal);
        document.getElementById('cancelProgress').addEventListener('click', closeModal);
        modal.addEventListener('click', function (event) { if (event.target === modal) closeModal(); });
        form.addEventListener('submit', async function (event) {
            event.preventDefault();
            var button = form.querySelector('button[type="submit"]');
            button.disabled = true;
            try {
                var response = await fetch(form.action, { method: 'POST', headers: { Accept: 'application/json' }, body: new FormData(form) });
                var result = await response.json();
                updateTokens(result);
                if (!response.ok) {
                    toast.textContent = result.message || Object.values(result.errors || {}).join(' ') || 'Progres gagal diperbarui.';
                    toast.classList.add('show');
                    return;
                }
                sessionStorage.setItem('workOrderSuccess', result.message + ' ' + result.orderCode);
                window.location.reload();
            } catch (error) {
                toast.textContent = 'Tidak dapat terhubung ke server. Coba lagi.';
                toast.classList.add('show');
            } finally {
                button.disabled = false;
            }
        });
    }());
</script>
<?= $this->endSection() ?>
