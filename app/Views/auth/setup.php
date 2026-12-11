<?= $this->extend('auth/layout') ?>

<?= $this->section('auth_content') ?>
<h2>Buat akun admin</h2>
<p class="auth-subtitle">Akun admin pertama akan menjadi pengelola RuangKerja. Buat kata sandi minimal 8 karakter.</p>
<?php if ($errors): ?>
    <div class="alert" role="alert">
        <?php foreach ($errors as $error): ?><div><?= esc($error) ?></div><?php endforeach; ?>
    </div>
<?php endif; ?>
<form action="<?= site_url('setup') ?>" method="post">
    <?= csrf_field() ?>
    <div class="field"><label for="name">Nama lengkap</label><input id="name" name="name" autocomplete="name" required></div>
    <div class="field"><label for="email">Email admin</label><input id="email" name="email" type="email" autocomplete="email" required></div>
    <div class="field"><label for="password">Kata sandi</label><input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required></div>
    <div class="field"><label for="password_confirmation">Ulangi kata sandi</label><input id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" required></div>
    <button class="submit-button" type="submit">Buat akun admin</button>
</form>
<?= $this->endSection() ?>
