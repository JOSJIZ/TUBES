<?= $this->extend('auth/layout') ?>

<?= $this->section('auth_content') ?>
<h2>Selamat datang kembali</h2>
<p class="auth-subtitle">Masuk untuk melanjutkan ke dashboard RuangKerja.</p>
<?php if ($error): ?><div class="alert" role="alert"><?= esc($error) ?></div><?php endif; ?>
<form action="<?= site_url('login') ?>" method="post">
    <?= csrf_field() ?>
    <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" autocomplete="username" required autofocus></div>
    <div class="field"><label for="password">Kata sandi</label><input id="password" name="password" type="password" autocomplete="current-password" required></div>
    <button class="submit-button" type="submit">Masuk ke akun</button>
</form>
<?= $this->endSection() ?>
