<?= $this->extend('layouts/section') ?>

<?= $this->section('content') ?>
<section class="card-grid">
    <article class="info-card"><h3><?= count($users) ?> akun terdaftar</h3><p>Admin dapat mengelola akun administrator dan teknisi. Kata sandi disimpan dalam bentuk hash.</p></article>
    <article class="info-card"><h3>Akses berdasarkan peran</h3><p>Admin mengelola akun dan work order. Teknisi dapat melihat pekerjaan serta memperbarui progres lapangan.</p></article>
</section>

<section class="panel">
    <div class="panel-heading"><div><h2 class="panel-title">Tambah akun</h2><p class="panel-caption">Buat akun admin atau teknisi baru.</p></div></div>
    <div style="padding:0 19px 19px">
        <?php if ($message): ?><div class="alert" style="background:#e7f7f1;border-color:#cdeee1;color:#168361;margin-bottom:15px;padding:10px 12px"><?= esc($message) ?></div><?php endif; ?>
        <?php if ($errors): ?><div class="alert" role="alert"><?php foreach ($errors as $error): ?><div><?= esc($error) ?></div><?php endforeach; ?></div><?php endif; ?>
        <form action="<?= site_url('accounts') ?>" method="post">
            <?= csrf_field() ?>
            <div class="form-grid">
                <div class="field"><label for="accountName">Nama lengkap</label><input class="field-input" id="accountName" name="name" required></div>
                <div class="field"><label for="accountEmail">Email</label><input class="field-input" id="accountEmail" name="email" type="email" required></div>
                <div class="field"><label for="accountPassword">Kata sandi sementara</label><input class="field-input" id="accountPassword" name="password" type="password" minlength="8" required></div>
                <div class="field"><label for="accountRole">Peran akun</label><select class="field-input" id="accountRole" name="role"><option value="technician">Teknisi</option><option value="admin">Admin</option></select></div>
            </div>
            <div class="form-actions"><button class="button" type="submit">Buat akun</button></div>
        </form>
    </div>
</section>

<section class="panel">
    <div class="panel-heading"><div><h2 class="panel-title">Daftar akun</h2><p class="panel-caption">Akun aktif yang dapat masuk ke aplikasi.</p></div></div>
    <div class="table-scroll">
        <table>
            <thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Status</th><th>Dibuat</th></tr></thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= esc($user['name']) ?></td>
                        <td><?= esc($user['email']) ?></td>
                        <td><?= $user['role'] === 'admin' ? 'Administrator' : 'Teknisi' ?></td>
                        <td><span class="status <?= $user['is_active'] ? 'done' : 'delayed' ?>"><?= $user['is_active'] ? 'Aktif' : 'Nonaktif' ?></span></td>
                        <td><?= esc(date('d M Y', strtotime($user['created_at']))) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?= $this->endSection() ?>
