<?php
$currentUserName = (string) session('userName');
$nameParts = preg_split('/\s+/', trim($currentUserName));
$currentUserInitials = '';
foreach (array_slice($nameParts, 0, 2) as $namePart) {
    $currentUserInitials .= mb_strtoupper(mb_substr($namePart, 0, 1));
}
$currentRoleLabel = session('userRole') === 'admin' ? 'Administrator' : 'Teknisi Lapangan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle) ?> — RuangKerja</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style {csp-style-nonce}>
        :root { --ink:#172b4d; --muted:#74839b; --line:#e8edf3; --canvas:#f6f8fb; --blue:#3867e8; --blue-soft:#edf2ff; --green:#159570; --green-soft:#e7f7f1; --amber:#c98218; --amber-soft:#fff4df; --red:#d45858; --red-soft:#fff0ef; }
        * { box-sizing:border-box; }
        body { margin:0; background:var(--canvas); color:var(--ink); font:14px "DM Sans",sans-serif; -webkit-font-smoothing:antialiased; }
        button,input,select { font:inherit; }
        .sidebar { background:#172b4d; bottom:0; color:#b7c3d6; display:flex; flex-direction:column; left:0; padding:27px 17px 19px; position:fixed; top:0; width:244px; z-index:5; }
        .brand { align-items:center; display:flex; gap:11px; margin:0 9px 36px; }
        .brand-mark { align-items:center; background:#4a73ec; border-radius:11px; color:#fff; display:flex; height:36px; justify-content:center; width:36px; }
        .brand-name { color:#fff; font:800 17px "Manrope",sans-serif; letter-spacing:-.5px; }
        .brand-name span { color:#85a0ff; }
        .nav-label { color:#7789a7; font-size:10px; font-weight:700; letter-spacing:1.15px; margin:0 12px 10px; text-transform:uppercase; }
        .nav-group { display:grid; gap:5px; }
        .nav-link { align-items:center; background:transparent; border:0; border-radius:8px; color:#aab8cd; display:flex; gap:13px; min-height:43px; padding:0 12px; text-align:left; text-decoration:none; transition:background .2s,color .2s; width:100%; }
        .nav-link:hover { background:rgba(255,255,255,.07); color:#fff; }
        .nav-link.active { background:#2b4165; color:#fff; font-weight:600; }
        .nav-link.active .nav-icon { color:#89a3ff; }
        .nav-icon { align-items:center; color:#899bb7; display:inline-flex; height:19px; justify-content:center; width:19px; }
        .nav-count { background:#e8a23d; border-radius:20px; color:#263c5e; font-size:10px; font-weight:700; margin-left:auto; padding:3px 7px; }
        .nav-divider { border-top:1px solid rgba(255,255,255,.09); margin:25px 9px 22px; }
        .sidebar-spacer { flex:1; }
        .help-card { background:#20375b; border:1px solid rgba(255,255,255,.06); border-radius:11px; margin:0 3px 19px; padding:14px; }
        .help-card strong { color:#fff; display:block; font-size:12px; margin-bottom:5px; }
        .help-card p { color:#9eafc9; font-size:11px; line-height:1.55; margin:0 0 11px; }
        .profile { align-items:center; border-top:1px solid rgba(255,255,255,.09); display:flex; gap:10px; padding:17px 5px 0; }
        .avatar { align-items:center; background:#ffe3c8; border-radius:50%; color:#7a4c26; display:flex; flex:0 0 auto; font-size:11px; font-weight:700; height:34px; justify-content:center; width:34px; }
        .profile-copy { min-width:0; }
        .profile-copy strong { color:#fff; display:block; font-size:12px; }
        .profile-copy span { color:#92a4bf; display:block; font-size:10px; margin-top:3px; }
        .logout-form { margin-left:auto; }
        .logout-button { background:transparent; border:0; color:#90a2bd; font-size:17px; padding:5px; }
        .logout-button:hover { color:#fff; }
        .alert { background:#fff0ef; border:1px solid #f6d6d3; border-radius:7px; color:#b44848; font-size:10px; line-height:1.6; margin-bottom:15px; padding:10px 12px; }
        .main { margin-left:244px; min-height:100vh; }
        .topbar { align-items:center; background:#fff; border-bottom:1px solid var(--line); display:flex; height:70px; justify-content:space-between; padding:0 39px; }
        .breadcrumbs { color:#9aa6b8; font-size:12px; }
        .breadcrumbs b { color:#4b5c77; font-weight:600; }
        .date-label { color:#75839a; font-size:12px; }
        .top-avatar { align-items:center; background:#ffe3c8; border-radius:50%; color:#7a4c26; display:flex; font-size:11px; font-weight:700; height:34px; justify-content:center; width:34px; }
        .mobile-menu { display:none; }
        .content { margin:0 auto; max-width:1510px; padding:31px 39px 45px; }
        .page-heading { align-items:flex-end; display:flex; justify-content:space-between; margin-bottom:23px; }
        .eyebrow { color:var(--blue); font-size:11px; font-weight:700; letter-spacing:.75px; margin:0 0 8px; text-transform:uppercase; }
        h1 { font:800 25px "Manrope",sans-serif; letter-spacing:-.75px; margin:0; }
        .page-subtitle { color:var(--muted); font-size:12px; margin:7px 0 0; }
        .page-body { display:grid; gap:17px; }
        .panel,.summary-card { background:#fff; border:1px solid var(--line); border-radius:10px; min-width:0; }
        .panel { overflow:hidden; }
        .panel-heading { align-items:center; display:flex; justify-content:space-between; padding:18px 19px 15px; }
        .panel-title { font:700 14px "Manrope",sans-serif; margin:0; }
        .panel-caption { color:#94a0b2; font-size:10px; margin:5px 0 0; }
        .summary-grid { display:grid; gap:14px; grid-template-columns:repeat(4,minmax(0,1fr)); }
        .summary-card { padding:17px 18px; }
        .summary-card span { color:var(--muted); display:block; font-size:11px; }
        .summary-card strong { display:block; font:800 25px "Manrope",sans-serif; margin-top:9px; }
        .button { align-items:center; background:var(--blue); border:0; border-radius:8px; color:#fff; display:inline-flex; font-size:11px; font-weight:700; gap:7px; justify-content:center; min-height:38px; padding:0 13px; text-decoration:none; }
        .button:hover { background:#2857d5; color:#fff; }
        .button.secondary { background:#fff; border:1px solid var(--line); color:#62718a; }
        .table-tools { align-items:center; border-bottom:1px solid var(--line); display:flex; gap:9px; padding:0 19px 14px; }
        .searchbox { border:1px solid #e6ebf2; border-radius:7px; height:34px; padding:0 10px; width:240px; }
        .filter-select,.field-input { background:#fff; border:1px solid #e6ebf2; border-radius:7px; color:#62718a; font-size:11px; height:36px; outline:0; padding:0 10px; }
        .table-scroll { overflow-x:auto; }
        table { border-collapse:collapse; min-width:680px; text-align:left; width:100%; }
        th { background:#fbfcfe; border-bottom:1px solid var(--line); color:#93a0b2; font-size:9px; letter-spacing:.55px; padding:11px 12px; text-transform:uppercase; white-space:nowrap; }
        th:first-child,td:first-child { padding-left:19px; }
        td { border-bottom:1px solid #f0f2f6; color:#5e6d84; font-size:10px; padding:13px 12px; white-space:nowrap; }
        tbody tr:last-child td { border-bottom:0; }
        .wo-id { color:var(--blue); font-size:10px; font-weight:700; }
        .job-name { color:#293b58; display:block; font-size:10px; font-weight:700; margin:4px 0; }
        .job-client { color:#9aa6b8; display:block; font-size:9px; }
        .status { border-radius:20px; display:inline-flex; font-size:9px; font-weight:700; padding:5px 8px; }
        .status.progress { background:var(--blue-soft); color:#4163c6; }
        .status.review { background:var(--amber-soft); color:#ad741b; }
        .status.done { background:var(--green-soft); color:#168361; }
        .status.delayed { background:var(--red-soft); color:#c04c4c; }
        .progress-wrap { min-width:105px; }
        .progress-label { color:#64738a; font-size:9px; margin-bottom:6px; }
        .progress-track { background:#edf0f5; border-radius:5px; height:5px; overflow:hidden; width:78px; }
        .progress-fill { background:#5377e7; border-radius:inherit; height:100%; }
        .progress-fill.green { background:#2ba37c; }
        .progress-fill.amber { background:#e7a540; }
        .progress-fill.red { background:#df6961; }
        .empty-state { color:#8b98aa; font-size:11px; padding:26px; text-align:center; }
        .timeline { display:grid; gap:0; padding:0 20px 10px; }
        .timeline-row { align-items:center; border-top:1px solid #f0f2f6; display:grid; gap:18px; grid-template-columns:90px 1fr auto; padding:16px 0; }
        .timeline-date { color:var(--blue); font-size:11px; font-weight:700; }
        .timeline-date small { color:#96a2b3; display:block; font-size:9px; font-weight:500; margin-top:4px; }
        .card-grid { display:grid; gap:14px; grid-template-columns:repeat(2,minmax(0,1fr)); }
        .info-card { background:#fff; border:1px solid var(--line); border-radius:10px; padding:18px; }
        .info-card h3 { font:700 13px "Manrope",sans-serif; margin:0 0 8px; }
        .info-card p { color:var(--muted); font-size:11px; line-height:1.6; margin:0; }
        .bar-row { align-items:center; display:grid; gap:12px; grid-template-columns:120px 1fr 40px; margin:16px 0; }
        .bar-row span { color:#5e6d84; font-size:11px; }
        .bar-row strong { color:#52617a; font-size:10px; text-align:right; }
        .bar-row .progress-track { width:100%; }
        .customer-mark { align-items:center; background:var(--blue-soft); border-radius:9px; color:#4568cb; display:flex; font-weight:700; height:36px; justify-content:center; width:36px; }
        .customer-cell { align-items:center; display:flex; gap:11px; }
        .form-grid { display:grid; gap:13px; grid-template-columns:1fr 1fr; }
        .field { display:grid; gap:6px; }
        .field label { color:#53637b; font-size:10px; font-weight:700; }
        .field-input { color:#4d5d75; height:38px; width:100%; }
        .form-actions { display:flex; gap:9px; justify-content:flex-end; margin-top:18px; }
        .toast { background:#20375b; border-radius:8px; bottom:23px; box-shadow:0 12px 30px rgba(17,34,60,.2); color:#fff; font-size:12px; opacity:0; padding:12px 17px; pointer-events:none; position:fixed; right:24px; transform:translateY(9px); transition:.2s; z-index:20; }
        .toast.show { opacity:1; transform:translateY(0); }
        @media(max-width:1180px) { .content{padding-left:25px;padding-right:25px}.topbar{padding:0 25px}.sidebar{width:218px}.main{margin-left:218px}.summary-grid{gap:10px} }
        @media(max-width:850px) { .summary-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.card-grid{grid-template-columns:1fr} }
        @media(max-width:680px) {
            .sidebar{box-shadow:14px 0 35px rgba(20,40,70,.15);transform:translateX(-105%);transition:transform .22s;width:244px}
            .sidebar.open{transform:translateX(0)}.main{margin-left:0}.topbar{height:60px;padding:0 16px}
            .mobile-menu{align-items:center;background:transparent;border:0;color:#53637b;display:flex;margin-right:9px;padding:5px}
            .breadcrumbs{margin-right:auto}.date-label{display:none}.content{padding:25px 16px 35px}
            h1{font-size:21px}.summary-grid{gap:9px}.summary-card{padding:13px}.summary-card strong{font-size:22px}
            .page-heading{align-items:flex-start;gap:12px}.timeline-row{gap:9px;grid-template-columns:65px 1fr auto}
            .table-tools{flex-wrap:wrap;padding-left:14px;padding-right:14px}.searchbox{width:100%}
        }
    </style>
</head>
<body>
<aside class="sidebar" id="sidebar">
    <div class="brand"><div class="brand-mark" aria-hidden="true">RK</div><div class="brand-name">ruang<span>kerja</span></div></div>
    <p class="nav-label">Menu utama</p>
    <nav class="nav-group" aria-label="Menu utama">
        <a class="nav-link" href="<?= site_url('/') ?>"><span class="nav-icon">▦</span>Dashboard</a>
        <a class="nav-link <?= $activePage === 'work-orders' ? 'active' : '' ?>" href="<?= site_url('work-orders') ?>"><span class="nav-icon">▤</span>Work Order</a>
        <a class="nav-link <?= $activePage === 'progress' ? 'active' : '' ?>" href="<?= site_url('progress') ?>"><span class="nav-icon">↗</span>Progres Lapangan</a>
        <a class="nav-link <?= $activePage === 'calendar' ? 'active' : '' ?>" href="<?= site_url('calendar') ?>"><span class="nav-icon">▦</span>Kalender Tim</a>
        <a class="nav-link <?= $activePage === 'customers' ? 'active' : '' ?>" href="<?= site_url('customers') ?>"><span class="nav-icon">♙</span>Pelanggan</a>
    </nav>
    <div class="nav-divider"></div>
    <p class="nav-label">Pengelolaan</p>
    <nav class="nav-group" aria-label="Pengelolaan">
        <a class="nav-link <?= $activePage === 'reports' ? 'active' : '' ?>" href="<?= site_url('reports') ?>"><span class="nav-icon">▥</span>Laporan</a>
        <a class="nav-link <?= $activePage === 'settings' ? 'active' : '' ?>" href="<?= site_url('settings') ?>"><span class="nav-icon">⚙</span>Pengaturan</a>
        <?php if (session('userRole') === 'admin'): ?>
            <a class="nav-link <?= $activePage === 'accounts' ? 'active' : '' ?>" href="<?= site_url('accounts') ?>"><span class="nav-icon">♙</span>Akun</a>
        <?php endif; ?>
    </nav>
    <div class="sidebar-spacer"></div>
    <div class="help-card"><strong>Butuh bantuan?</strong><p>Tim support siap membantu operasional Anda.</p></div>
    <div class="profile"><div class="avatar"><?= esc($currentUserInitials) ?></div><div class="profile-copy"><strong><?= esc($currentUserName) ?></strong><span><?= esc($currentRoleLabel) ?></span></div><form class="logout-form" action="<?= site_url('logout') ?>" method="post"><?= csrf_field() ?><button class="logout-button" type="submit" aria-label="Keluar">↪</button></form></div>
</aside>
<main class="main">
    <header class="topbar">
        <button class="mobile-menu" id="menuToggle" aria-label="Buka menu" type="button">☰</button>
        <div class="breadcrumbs">Workspace&nbsp; / &nbsp;<b><?= esc($pageTitle) ?></b></div>
        <div class="date-label" id="currentDate"></div>
    </header>
    <div class="content">
        <section class="page-heading">
            <div><p class="eyebrow">Ruang kerja</p><h1><?= esc($pageTitle) ?></h1><p class="page-subtitle"><?= esc($pageDescription) ?></p></div>
            <?= $this->renderSection('page_action') ?>
        </section>
        <div class="page-body"><?= $this->renderSection('content') ?></div>
    </div>
</main>
<div class="toast" id="toast" role="status" aria-live="polite"></div>
<script {csp-script-nonce}>
    document.getElementById('currentDate').textContent = new Intl.DateTimeFormat('id-ID', {
        weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
    }).format(new Date());
    document.getElementById('menuToggle').addEventListener('click', function () {
        document.getElementById('sidebar').classList.toggle('open');
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') document.getElementById('sidebar').classList.remove('open');
    });
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
