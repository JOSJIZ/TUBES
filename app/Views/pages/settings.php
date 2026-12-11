<?= $this->extend('layouts/section') ?>

<?= $this->section('content') ?>
<section class="card-grid">
    <article class="info-card">
        <h3>Profil workspace</h3>
        <p>Nama workspace<br><strong>RuangKerja</strong></p>
        <p style="margin-top:14px">Pengelola<br><strong><?= esc(session('userName')) ?> · <?= session('userRole') === 'admin' ? 'Administrator' : 'Teknisi Lapangan' ?></strong></p>
    </article>
    <article class="info-card">
        <h3>Koneksi database</h3>
        <p>Aplikasi menggunakan database MySQL dari XAMPP.</p>
        <p style="margin-top:14px">Database<br><strong><?= esc(config('Database')->default['database']) ?></strong></p>
        <p style="margin-top:10px">Driver<br><strong><?= esc(config('Database')->default['DBDriver']) ?></strong></p>
    </article>
    <article class="info-card">
        <h3>Preferensi tampilan</h3>
        <p>Zona waktu tanggal mengikuti konfigurasi PHP lokal. Tampilan dashboard mendukung desktop dan perangkat mobile.</p>
    </article>
    <article class="info-card">
        <h3>Versi aplikasi</h3>
        <p>RuangKerja · Modul pencatatan work order dan progres lapangan.</p>
    </article>
</section>
<?= $this->endSection() ?>
