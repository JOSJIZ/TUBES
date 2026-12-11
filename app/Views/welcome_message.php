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
    <meta name="description" content="Dashboard pencatatan work order dan pemantauan progres pekerjaan lapangan.">
    <title>RuangKerja — Work Order & Progres Lapangan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style {csp-style-nonce}>
        :root {
            --ink: #172b4d;
            --muted: #74839b;
            --line: #e8edf3;
            --canvas: #f6f8fb;
            --navy: #172b4d;
            --blue: #3867e8;
            --blue-soft: #edf2ff;
            --green: #159570;
            --green-soft: #e7f7f1;
            --amber: #c98218;
            --amber-soft: #fff4df;
            --red: #d45858;
            --red-soft: #fff0ef;
            --shadow: 0 8px 26px rgba(27, 46, 78, .045);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--canvas);
            color: var(--ink);
            font-family: "DM Sans", sans-serif;
            font-size: 14px;
            -webkit-font-smoothing: antialiased;
        }
        button, input, select { font: inherit; }
        button { cursor: pointer; }
        .app { min-height: 100vh; }
        .sidebar {
            background: #172b4d;
            color: #b7c3d6;
            bottom: 0;
            display: flex;
            flex-direction: column;
            left: 0;
            padding: 27px 17px 19px;
            position: fixed;
            top: 0;
            width: 244px;
            z-index: 5;
        }
        .brand { align-items: center; display: flex; gap: 11px; margin: 0 9px 36px; }
        .brand-mark {
            align-items: center;
            background: #4a73ec;
            border-radius: 11px;
            color: #fff;
            display: flex;
            height: 36px;
            justify-content: center;
            width: 36px;
        }
        .brand-name { color: #fff; font: 800 17px "Manrope", sans-serif; letter-spacing: -.5px; }
        .brand-name span { color: #85a0ff; }
        .nav-label { color: #7789a7; font-size: 10px; font-weight: 700; letter-spacing: 1.15px; margin: 0 12px 10px; text-transform: uppercase; }
        .nav-group { display: grid; gap: 5px; }
        .nav-link {
            align-items: center;
            border: 0;
            background: transparent;
            border-radius: 8px;
            color: #aab8cd;
            display: flex;
            gap: 13px;
            min-height: 43px;
            padding: 0 12px;
            text-align: left;
            text-decoration: none;
            transition: background .2s, color .2s;
            width: 100%;
        }
        .nav-link:hover { background: rgba(255,255,255,.07); color: #fff; }
        .nav-link.active { background: #2b4165; color: #fff; font-weight: 600; }
        .nav-link.active .nav-icon { color: #89a3ff; }
        .nav-icon { align-items: center; color: #899bb7; display: inline-flex; height: 19px; justify-content: center; width: 19px; }
        .nav-link .nav-count { background: #e8a23d; border-radius: 20px; color: #263c5e; font-size: 10px; font-weight: 700; margin-left: auto; padding: 3px 7px; }
        .nav-divider { border-top: 1px solid rgba(255,255,255,.09); margin: 25px 9px 22px; }
        .sidebar-spacer { flex: 1; }
        .help-card { background: #20375b; border: 1px solid rgba(255,255,255,.06); border-radius: 11px; margin: 0 3px 19px; padding: 14px; }
        .help-card strong { color: #fff; display: block; font-size: 12px; margin-bottom: 5px; }
        .help-card p { color: #9eafc9; font-size: 11px; line-height: 1.55; margin: 0 0 11px; }
        .help-card button { background: transparent; border: 0; color: #9eb4ff; font-size: 11px; font-weight: 700; padding: 0; }
        .profile { align-items: center; border-top: 1px solid rgba(255,255,255,.09); display: flex; gap: 10px; padding: 17px 5px 0; }
        .avatar { align-items: center; background: #ffe3c8; border-radius: 50%; color: #7a4c26; display: flex; flex: 0 0 auto; font-size: 11px; font-weight: 700; height: 34px; justify-content: center; width: 34px; }
        .profile-copy { min-width: 0; }
        .profile-copy strong { color: #fff; display: block; font-size: 12px; }
        .profile-copy span { color: #92a4bf; display: block; font-size: 10px; margin-top: 3px; }
        .profile-more { color: #90a2bd; margin-left: auto; }
        .logout-form { margin-left:auto; }
        .logout-button { background:transparent; border:0; color:#90a2bd; font-size:17px; padding:5px; }
        .logout-button:hover { color:#fff; }
        .main { margin-left: 244px; min-height: 100vh; }
        .topbar {
            align-items: center;
            background: #fff;
            border-bottom: 1px solid var(--line);
            display: flex;
            height: 70px;
            justify-content: space-between;
            padding: 0 39px;
        }
        .breadcrumbs { color: #9aa6b8; font-size: 12px; }
        .breadcrumbs b { color: #4b5c77; font-weight: 600; }
        .top-actions { align-items: center; display: flex; gap: 20px; }
        .date-label { color: #75839a; font-size: 12px; }
        .icon-button { align-items: center; background: transparent; border: 0; color: #6d7b91; display: flex; height: 34px; justify-content: center; position: relative; width: 34px; }
        .notification-dot { background: #e45c5c; border: 2px solid #fff; border-radius: 50%; height: 8px; position: absolute; right: 6px; top: 5px; width: 8px; }
        .top-avatar { align-items: center; background: #ffe3c8; border-radius: 50%; color: #7a4c26; display: flex; font-size: 11px; font-weight: 700; height: 34px; justify-content: center; width: 34px; }
        .content { margin: 0 auto; max-width: 1510px; padding: 31px 39px 45px; }
        .page-heading { align-items: flex-end; display: flex; justify-content: space-between; margin-bottom: 24px; }
        .eyebrow { color: var(--blue); font-size: 11px; font-weight: 700; letter-spacing: .75px; margin: 0 0 8px; text-transform: uppercase; }
        h1 { font: 800 25px "Manrope", sans-serif; letter-spacing: -.75px; margin: 0; }
        .page-subtitle { color: var(--muted); font-size: 12px; margin: 7px 0 0; }
        .primary-button {
            align-items: center;
            background: var(--blue);
            border: 0;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(56,103,232,.16);
            color: #fff;
            display: inline-flex;
            font-size: 12px;
            font-weight: 700;
            gap: 8px;
            justify-content: center;
            min-height: 40px;
            padding: 0 15px;
            transition: background .18s, transform .18s;
        }
        .primary-button:hover { background: #2857d5; transform: translateY(-1px); }
        .stats { display: grid; gap: 15px; grid-template-columns: repeat(4, minmax(0, 1fr)); margin-bottom: 20px; }
        .stat-card { background: #fff; border: 1px solid var(--line); border-radius: 10px; min-height: 124px; padding: 17px 18px; }
        .stat-top { align-items: center; color: #75839a; display: flex; font-size: 11px; justify-content: space-between; }
        .stat-icon { align-items: center; border-radius: 8px; display: flex; height: 31px; justify-content: center; width: 31px; }
        .stat-icon.blue { background: var(--blue-soft); color: var(--blue); }
        .stat-icon.green { background: var(--green-soft); color: var(--green); }
        .stat-icon.amber { background: var(--amber-soft); color: var(--amber); }
        .stat-icon.red { background: var(--red-soft); color: var(--red); }
        .stat-value { align-items: baseline; display: flex; gap: 9px; margin-top: 11px; }
        .stat-value strong { color: #1d2e4a; font: 800 25px "Manrope", sans-serif; letter-spacing: -.8px; }
        .stat-change { color: var(--green); font-size: 10px; font-weight: 700; }
        .stat-note { color: #9aa6b8; font-size: 10px; margin-top: 4px; }
        .dashboard-grid { align-items: start; display: grid; gap: 18px; grid-template-columns: minmax(0, 1.78fr) minmax(275px, .82fr); }
        .panel { background: #fff; border: 1px solid var(--line); border-radius: 10px; min-width: 0; }
        .panel-heading { align-items: center; display: flex; justify-content: space-between; padding: 18px 19px 15px; }
        .panel-title { font: 700 14px "Manrope", sans-serif; letter-spacing: -.2px; margin: 0; }
        .panel-caption { color: #94a0b2; font-size: 10px; margin: 5px 0 0; }
        .text-link { background: none; border: 0; color: var(--blue); font-size: 11px; font-weight: 700; padding: 5px 0; text-decoration: none; }
        .work-panel { overflow: hidden; }
        .table-tools { align-items: center; border-bottom: 1px solid var(--line); display: flex; gap: 9px; padding: 0 19px 14px; }
        .searchbox { align-items: center; border: 1px solid #e6ebf2; border-radius: 7px; color: #9aa6b8; display: flex; gap: 7px; height: 34px; padding: 0 10px; width: 204px; }
        .searchbox input { border: 0; color: var(--ink); font-size: 11px; min-width: 0; outline: 0; width: 100%; }
        .searchbox input::placeholder { color: #a5afbe; }
        .filter-select { appearance: none; background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 20 20'%3E%3Cpath fill='%2374839b' d='m5 7 5 5 5-5z'/%3E%3C/svg%3E") no-repeat right 10px center; border: 1px solid #e6ebf2; border-radius: 7px; color: #62718a; font-size: 11px; height: 34px; outline: 0; padding: 0 27px 0 10px; }
        .filter-spacer { flex: 1; }
        .filter-button { align-items: center; background: #fff; border: 1px solid #e6ebf2; border-radius: 7px; color: #62718a; display: flex; font-size: 11px; gap: 7px; height: 34px; padding: 0 10px; }
        .table-scroll { overflow-x: auto; }
        table { border-collapse: collapse; min-width: 660px; text-align: left; width: 100%; }
        th { background: #fbfcfe; border-bottom: 1px solid var(--line); color: #93a0b2; font-size: 9px; font-weight: 700; letter-spacing: .55px; padding: 11px 12px; text-transform: uppercase; white-space: nowrap; }
        th:first-child, td:first-child { padding-left: 19px; }
        th:last-child, td:last-child { padding-right: 19px; }
        td { border-bottom: 1px solid #f0f2f6; color: #5e6d84; font-size: 10px; padding: 13px 12px; white-space: nowrap; }
        tbody tr:last-child td { border-bottom: 0; }
        tbody tr:hover { background: #fbfcff; }
        .wo-id { color: var(--blue); font-size: 10px; font-weight: 700; }
        .job-name { color: #293b58; display: block; font-size: 10px; font-weight: 700; margin-bottom: 4px; }
        .job-client { color: #9aa6b8; display: block; font-size: 9px; }
        .assignee { align-items: center; display: flex; gap: 7px; }
        .mini-avatar { align-items: center; background: #e6edff; border-radius: 50%; color: #4968bd; display: flex; font-size: 8px; font-weight: 700; height: 23px; justify-content: center; width: 23px; }
        .mini-avatar.orange { background: #ffeadb; color: #a5612e; }
        .mini-avatar.green { background: #def4e9; color: #348362; }
        .mini-avatar.purple { background: #eee7ff; color: #7051b2; }
        .status { border-radius: 20px; display: inline-flex; font-size: 9px; font-weight: 700; padding: 5px 8px; }
        .status.progress { background: var(--blue-soft); color: #4163c6; }
        .status.review { background: var(--amber-soft); color: #ad741b; }
        .status.done { background: var(--green-soft); color: #168361; }
        .status.delayed { background: var(--red-soft); color: #c04c4c; }
        .progress-cell { min-width: 93px; }
        .progress-label { align-items: center; color: #64738a; display: flex; font-size: 9px; justify-content: space-between; margin-bottom: 6px; }
        .update-progress { background: transparent; border: 0; color: var(--blue); font-size: 8px; padding: 0; }
        .progress-track { background: #edf0f5; border-radius: 5px; height: 5px; overflow: hidden; width: 72px; }
        .progress-fill { background: #5377e7; border-radius: inherit; height: 100%; }
        .progress-fill.green { background: #2ba37c; }
        .progress-fill.amber { background: #e7a540; }
        .progress-fill.red { background: #df6961; }
        .table-footer { align-items: center; border-top: 1px solid var(--line); color: #96a2b3; display: flex; font-size: 10px; justify-content: space-between; padding: 12px 19px; }
        .pagination { align-items: center; display: flex; gap: 5px; }
        .page-number { align-items: center; background: #fff; border: 1px solid #e7ebf1; border-radius: 5px; color: #738198; display: flex; font-size: 10px; height: 26px; justify-content: center; width: 26px; }
        .page-number.current { background: var(--blue); border-color: var(--blue); color: #fff; }
        .side-column { display: grid; gap: 18px; }
        .progress-panel { padding-bottom: 7px; }
        .week-select { background: #fff; border: 1px solid #e8edf3; border-radius: 6px; color: #6c7b91; font-size: 10px; padding: 7px 9px; }
        .chart-wrap { padding: 3px 15px 0; }
        .chart { align-items: flex-end; display: flex; gap: 13px; height: 151px; justify-content: space-between; padding: 0 7px; position: relative; }
        .chart::before, .chart::after { border-top: 1px dashed #edf0f4; content: ""; left: 7px; position: absolute; right: 7px; top: 36px; }
        .chart::after { top: 78px; }
        .chart-column { align-items: center; display: flex; flex: 1; flex-direction: column; height: 100%; justify-content: flex-end; position: relative; z-index: 1; }
        .bar-pair { align-items: flex-end; display: flex; gap: 4px; height: 120px; }
        .bar { background: #dce5ff; border-radius: 4px 4px 0 0; width: 10px; }
        .bar.actual { background: #5578e8; }
        .bar-pair.highlight .bar.actual { background: #2ba37c; }
        .chart-day { color: #96a2b3; font-size: 9px; margin-top: 9px; }
        .legend { align-items: center; color: #8794a8; display: flex; font-size: 9px; gap: 15px; justify-content: center; padding: 14px 0 12px; }
        .legend span { align-items: center; display: flex; gap: 6px; }
        .legend i { background: #dce5ff; border-radius: 2px; display: inline-block; height: 7px; width: 7px; }
        .legend i.actual-key { background: #5578e8; }
        .team-panel .panel-heading { padding-bottom: 12px; }
        .team-list { padding: 0 17px 8px; }
        .team-member { align-items: center; border-top: 1px solid #f0f2f6; display: flex; gap: 9px; padding: 11px 1px; }
        .team-member:first-child { border-top: 0; }
        .team-info { flex: 1; min-width: 0; }
        .team-info strong { color: #354660; display: block; font-size: 10px; }
        .team-info span { color: #97a3b4; display: block; font-size: 9px; margin-top: 3px; }
        .team-load { color: #78869b; font-size: 9px; text-align: right; }
        .team-load strong { color: #40516d; display: block; font-size: 10px; margin-bottom: 4px; }
        .team-load i { background: #ebeff5; border-radius: 4px; display: block; height: 4px; overflow: hidden; width: 52px; }
        .team-load i::after { background: #6484ed; border-radius: inherit; content: ""; display: block; height: 100%; width: var(--load); }
        .activity-panel .panel-heading { padding-bottom: 10px; }
        .activity-list { padding: 0 18px 5px; }
        .activity-item { display: flex; gap: 11px; padding: 9px 0; }
        .activity-mark { background: #eaf0ff; border-radius: 50%; color: #5577df; flex: 0 0 auto; height: 25px; padding: 6px; width: 25px; }
        .activity-copy { color: #748198; font-size: 10px; line-height: 1.5; }
        .activity-copy strong { color: #42526b; font-weight: 700; }
        .activity-copy time { color: #a0aaba; display: block; font-size: 9px; margin-top: 3px; }
        .empty-state { color: #8b98aa; display: none; font-size: 11px; padding: 24px; text-align: center; }
        .toast { background: #20375b; border-radius: 8px; bottom: 23px; box-shadow: 0 12px 30px rgba(17,34,60,.2); color: #fff; font-size: 12px; opacity: 0; padding: 12px 17px; pointer-events: none; position: fixed; right: 24px; transform: translateY(9px); transition: .2s; z-index: 20; }
        .toast.show { opacity: 1; transform: translateY(0); }
        .modal-backdrop { align-items: center; background: rgba(19,34,58,.42); display: none; inset: 0; justify-content: center; padding: 20px; position: fixed; z-index: 15; }
        .modal-backdrop.open { display: flex; }
        .modal { background: #fff; border-radius: 12px; box-shadow: 0 20px 70px rgba(12,27,51,.2); max-width: 480px; padding: 23px; width: 100%; }
        .modal-heading { align-items: flex-start; display: flex; justify-content: space-between; margin-bottom: 19px; }
        .modal-heading h2 { font: 800 17px "Manrope", sans-serif; margin: 0; }
        .modal-heading p { color: var(--muted); font-size: 11px; margin: 5px 0 0; }
        .close-modal { background: transparent; border: 0; color: #8592a5; font-size: 22px; line-height: 1; padding: 0 2px; }
        .form-grid { display: grid; gap: 13px; grid-template-columns: 1fr 1fr; }
        .field { display: grid; gap: 6px; }
        .field.full { grid-column: 1 / -1; }
        .field label { color: #53637b; font-size: 10px; font-weight: 700; }
        .field input, .field select { background: #fff; border: 1px solid #e2e8f0; border-radius: 7px; color: #4d5d75; height: 38px; outline: 0; padding: 0 10px; width: 100%; }
        .field input:focus, .field select:focus { border-color: #6d8cef; box-shadow: 0 0 0 3px rgba(56,103,232,.1); }
        .form-actions { display: flex; gap: 9px; justify-content: flex-end; margin-top: 20px; }
        .secondary-button { background: #fff; border: 1px solid #e3e8f0; border-radius: 7px; color: #68778c; font-size: 11px; font-weight: 700; padding: 0 13px; }
        .mobile-menu { display: none; }
        @media (max-width: 1180px) {
            .sidebar { width: 218px; }
            .main { margin-left: 218px; }
            .content { padding-left: 25px; padding-right: 25px; }
            .topbar { padding: 0 25px; }
            .dashboard-grid { grid-template-columns: minmax(0, 1fr) 290px; }
            .stats { gap: 10px; }
            .stat-card { padding: 15px 13px; }
        }
        @media (max-width: 930px) {
            .dashboard-grid { grid-template-columns: 1fr; }
            .side-column { grid-template-columns: 1fr 1fr; }
            .activity-panel { grid-column: 1 / -1; }
            .stats { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 680px) {
            .sidebar { box-shadow: 14px 0 35px rgba(20,40,70,.15); transform: translateX(-105%); transition: transform .22s; width: 244px; }
            .sidebar.open { transform: translateX(0); }
            .main { margin-left: 0; }
            .topbar { height: 60px; padding: 0 17px; }
            .mobile-menu { align-items: center; background: transparent; border: 0; color: #53637b; display: flex; margin-right: 9px; padding: 5px; }
            .breadcrumbs { align-items: center; display: flex; margin-right: auto; }
            .top-actions { gap: 9px; }
            .date-label { display: none; }
            .content { padding: 25px 16px 35px; }
            .page-heading { align-items: flex-start; gap: 15px; }
            h1 { font-size: 21px; }
            .page-heading .primary-button { flex: 0 0 auto; font-size: 0; gap: 0; height: 39px; padding: 0; width: 40px; }
            .page-heading .primary-button svg { height: 17px; width: 17px; }
            .stats { gap: 9px; margin-bottom: 14px; }
            .stat-card { min-height: 111px; padding: 13px; }
            .stat-value strong { font-size: 22px; }
            .stat-top { font-size: 10px; }
            .side-column { grid-template-columns: 1fr; }
            .activity-panel { grid-column: auto; }
            .panel-heading { padding-left: 14px; padding-right: 14px; }
            .table-tools { flex-wrap: wrap; padding-left: 14px; padding-right: 14px; }
            .searchbox { flex: 1 1 100%; width: auto; }
            .filter-spacer { display: none; }
            .table-footer { padding-left: 14px; padding-right: 14px; }
            .table-footer > span { font-size: 9px; }
        }
        @media (max-width: 380px) {
            .content { padding-left: 12px; padding-right: 12px; }
            .stat-card { padding: 11px; }
            .stat-icon { height: 27px; width: 27px; }
            .stat-value { gap: 5px; }
            .stat-value strong { font-size: 20px; }
        }
    </style>
</head>
<body>
<div class="app">
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <div class="brand-mark" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M5 5.5A2.5 2.5 0 0 1 7.5 3H20v16H7.5A2.5 2.5 0 0 0 5 21.5v-16Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M5 6v15.5M9 8h7M9 12h7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            </div>
            <div class="brand-name">ruang<span>kerja</span></div>
        </div>

        <p class="nav-label">Menu utama</p>
        <nav class="nav-group" aria-label="Menu utama">
            <a class="nav-link active" href="<?= site_url('/') ?>">
                <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="8" height="8" rx="2" stroke="currentColor" stroke-width="1.7"/><rect x="14" y="3" width="7" height="5" rx="2" stroke="currentColor" stroke-width="1.7"/><rect x="14" y="11" width="7" height="10" rx="2" stroke="currentColor" stroke-width="1.7"/><rect x="3" y="14" width="8" height="7" rx="2" stroke="currentColor" stroke-width="1.7"/></svg></span>Dashboard
            </a>
            <a class="nav-link" href="<?= site_url('work-orders') ?>">
                <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M8 4h-3a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/><rect x="8" y="2" width="8" height="5" rx="1.5" stroke="currentColor" stroke-width="1.7"/><path d="M8 12h8M8 16h5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>Work Order<span class="nav-count"><?= esc($stats['total']) ?></span>
            </a>
            <a class="nav-link" href="<?= site_url('progress') ?>">
                <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M3 19V5M3 19h18M7 15l4-4 3 2 6-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M16 6h4v4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Progres Lapangan
            </a>
            <a class="nav-link" href="<?= site_url('calendar') ?>">
                <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><rect x="3" y="5" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="M16 3v4M8 3v4M3 10h18" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>Kalender Tim
            </a>
            <a class="nav-link" href="<?= site_url('customers') ?>">
                <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><circle cx="9" cy="8" r="3.5" stroke="currentColor" stroke-width="1.7"/><path d="M3 20v-1.2A5.8 5.8 0 0 1 8.8 13h.4a5.8 5.8 0 0 1 5.8 5.8V20H3ZM16 4.7a3.5 3.5 0 0 1 0 6.6M17 14a5 5 0 0 1 4 4.9V20h-3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Pelanggan
            </a>
        </nav>

        <div class="nav-divider"></div>
        <p class="nav-label">Pengelolaan</p>
        <nav class="nav-group" aria-label="Pengelolaan">
            <a class="nav-link" href="<?= site_url('reports') ?>">
                <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M4 19V5M4 19h17M8 16v-4M12 16V8M16 16v-6M20 16V4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>Laporan
            </a>
            <a class="nav-link" href="<?= site_url('settings') ?>">
                <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.7"/><path d="m19.4 15 .1.1a1.8 1.8 0 1 1-2.5 2.5l-.1-.1a1.8 1.8 0 0 0-3 .9v.3a1.8 1.8 0 1 1-3.6 0v-.2a1.8 1.8 0 0 0-3-.9l-.2.1a1.8 1.8 0 1 1-2.5-2.5l.2-.1a1.8 1.8 0 0 0-.9-3H3.7a1.8 1.8 0 1 1 0-3.6h.2a1.8 1.8 0 0 0 .9-3l-.1-.2a1.8 1.8 0 1 1 2.5-2.5l.1.2a1.8 1.8 0 0 0 3-.9v-.2a1.8 1.8 0 1 1 3.6 0v.2a1.8 1.8 0 0 0 3 .9l.1-.1a1.8 1.8 0 1 1 2.5 2.5l-.1.1a1.8 1.8 0 0 0 .9 3h.2a1.8 1.8 0 1 1 0 3.6h-.2a1.8 1.8 0 0 0-.9 3Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Pengaturan
            </a>
            <?php if (session('userRole') === 'admin'): ?>
                <a class="nav-link" href="<?= site_url('accounts') ?>"><span class="nav-icon">♙</span>Akun</a>
            <?php endif; ?>
        </nav>
        <div class="sidebar-spacer"></div>
        <div class="help-card">
            <strong>Butuh bantuan?</strong>
            <p>Tim support siap membantu operasional Anda.</p>
            <button type="button" data-toast="Pusat bantuan akan segera tersedia.">Hubungi support&nbsp; →</button>
        </div>
        <div class="profile">
            <div class="avatar"><?= esc($currentUserInitials) ?></div>
            <div class="profile-copy"><strong><?= esc($currentUserName) ?></strong><span><?= esc($currentRoleLabel) ?></span></div>
            <form class="logout-form" action="<?= site_url('logout') ?>" method="post"><?= csrf_field() ?><button class="logout-button" type="submit" aria-label="Keluar">↪</button></form>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <button class="mobile-menu" id="menuToggle" aria-label="Buka menu" type="button"><svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button>
            <div class="breadcrumbs">Workspace&nbsp; / &nbsp;<b id="breadcrumbCurrent">Dashboard</b></div>
            <div class="top-actions">
                <span class="date-label" id="currentDate"></span>
                <button class="icon-button" aria-label="Notifikasi" type="button" data-toast="Tidak ada notifikasi baru.">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg><i class="notification-dot"></i>
                </button>
                <div class="top-avatar"><?= esc($currentUserInitials) ?></div>
            </div>
        </header>

        <div class="content">
            <section class="page-heading">
                <div>
                    <p class="eyebrow">Ringkasan operasional</p>
                    <h1>Selamat pagi, <?= esc($currentUserName) ?> <span aria-hidden="true">👋</span></h1>
                    <p class="page-subtitle">Pantau pekerjaan dan aktivitas tim lapangan hari ini.</p>
                </div>
                <?php if (session('userRole') === 'admin'): ?>
                    <button class="primary-button" id="openModal" type="button">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                        Buat Work Order
                    </button>
                <?php endif; ?>
            </section>

            <section class="stats" aria-label="Ringkasan work order">
                <article class="stat-card">
                    <div class="stat-top"><span>Total work order</span><span class="stat-icon blue"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M8 4h-3a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-3" stroke="currentColor" stroke-width="1.7"/><rect x="8" y="2" width="8" height="5" rx="1.5" stroke="currentColor" stroke-width="1.7"/><path d="M8 12h8M8 16h5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span></div>
                    <div class="stat-value"><strong id="totalOrders"><?= esc($stats['total']) ?></strong><span class="stat-change">+12.5%</span></div><div class="stat-note">total tercatat</div>
                </article>
                <article class="stat-card">
                    <div class="stat-top"><span>Sedang dikerjakan</span><span class="stat-icon amber"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.7"/><path d="M12 7v5l3 2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span></div>
                    <div class="stat-value"><strong><?= esc($stats['active']) ?></strong><span class="stat-change">work order aktif</span></div><div class="stat-note">sedang dikerjakan atau review</div>
                </article>
                <article class="stat-card">
                    <div class="stat-top"><span>Selesai bulan ini</span><span class="stat-icon green"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.7"/></svg></span></div>
                    <div class="stat-value"><strong><?= esc($stats['completed']) ?></strong><span class="stat-change">bulan ini</span></div><div class="stat-note">pekerjaan selesai</div>
                </article>
                <article class="stat-card">
                    <div class="stat-top"><span>Perlu perhatian</span><span class="stat-icon red"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M12 9v4M12 17h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="m10.3 4.7-7 12.1A2 2 0 0 0 5 19.8h14a2 2 0 0 0 1.7-3L13.7 4.7a2 2 0 0 0-3.4 0Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg></span></div>
                    <div class="stat-value"><strong><?= esc($stats['overdue']) ?></strong><span style="color:#d45858;font-size:10px;font-weight:700">terlambat</span></div><div class="stat-note">butuh tindak lanjut</div>
                </article>
            </section>

            <div class="dashboard-grid">
                <section class="panel work-panel">
                    <div class="panel-heading">
                        <div><h2 class="panel-title">Work order terbaru</h2><p class="panel-caption">Pantau status pekerjaan tim Anda</p></div>
                        <a class="text-link" href="<?= site_url('work-orders') ?>">Lihat semua&nbsp; →</a>
                    </div>
                    <div class="table-tools">
                        <label class="searchbox">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.8"/><path d="m16 16 4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                            <input id="searchInput" type="search" placeholder="Cari work order..." aria-label="Cari work order">
                        </label>
                        <select class="filter-select" id="statusFilter" aria-label="Filter berdasarkan status">
                            <option value="all">Semua status</option>
                            <option value="progress">Berjalan</option>
                            <option value="review">Menunggu review</option>
                            <option value="done">Selesai</option>
                            <option value="delayed">Terlambat</option>
                        </select>
                        <span class="filter-spacer"></span>
                        <button class="filter-button" type="button" data-toast="Filter tanggal bulan ini.">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none"><rect x="3" y="5" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="M16 3v4M8 3v4M3 10h18" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>                            </svg>Desember 2026
                        </button>
                    </div>
                    <div class="table-scroll">
                        <table>
                            <thead><tr><th>Work order</th><th>Penanggung jawab</th><th>Deadline</th><th>Progres</th><th>Status</th></tr></thead>
                            <tbody id="workOrderRows">
                                <?php foreach ($workOrders as $workOrder): ?>
                                    <?php
                                    $statusLabels = [
                                        'progress' => 'Berjalan',
                                        'review'   => 'Review',
                                        'done'     => 'Selesai',
                                        'delayed'  => 'Terlambat',
                                    ];
                                    $progressClass = match ($workOrder['status']) {
                                        'done' => 'green',
                                        'review' => 'amber',
                                        'delayed' => 'red',
                                        default => '',
                                    };
                                    $nameParts = preg_split('/\s+/', trim($workOrder['assignee']));
                                    $initials = '';
                                    foreach (array_slice($nameParts, 0, 2) as $namePart) {
                                        $initials .= mb_strtoupper(mb_substr($namePart, 0, 1));
                                    }
                                    $searchText = strtolower(implode(' ', [
                                        $workOrder['order_code'],
                                        $workOrder['title'],
                                        $workOrder['client'],
                                        $workOrder['assignee'],
                                    ]));
                                    ?>
                                    <tr data-status="<?= esc($workOrder['status'], 'attr') ?>" data-search="<?= esc($searchText, 'attr') ?>">
                                        <td><span class="wo-id"><?= esc($workOrder['order_code']) ?></span><span class="job-name"><?= esc($workOrder['title']) ?></span><span class="job-client"><?= esc($workOrder['client']) ?></span></td>
                                        <td><div class="assignee"><span class="mini-avatar"><?= esc($initials) ?></span><span><?= esc($workOrder['assignee']) ?></span></div></td>
                                        <td<?= $workOrder['status'] === 'delayed' ? ' style="color:#d45858"' : '' ?>><?= esc(date('d M Y', strtotime($workOrder['deadline']))) ?></td>
                                        <td><div class="progress-cell"><div class="progress-label"><?= esc($workOrder['progress']) ?>%<button class="update-progress" type="button" data-url="<?= esc(site_url('work-orders/' . $workOrder['id'] . '/progress'), 'attr') ?>" data-progress="<?= esc($workOrder['progress'], 'attr') ?>" data-status="<?= esc($workOrder['status'], 'attr') ?>" data-order-code="<?= esc($workOrder['order_code'], 'attr') ?>" aria-label="Ubah progres <?= esc($workOrder['order_code'], 'attr') ?>">Ubah</button></div><div class="progress-track"><div class="progress-fill <?= esc($progressClass, 'attr') ?>" style="width:<?= esc($workOrder['progress'], 'attr') ?>%"></div></div></div></td>
                                        <td><span class="status <?= esc($workOrder['status'], 'attr') ?>"><?= esc($statusLabels[$workOrder['status']] ?? $workOrder['status']) ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="empty-state" id="emptyState"<?= $workOrders ? ' style="display:none"' : '' ?>><?= $workOrders ? 'Work order tidak ditemukan. Coba ubah kata kunci atau filter.' : 'Belum ada work order. Klik “Buat Work Order” untuk menambahkan pekerjaan pertama.' ?></div>
                    <div class="table-footer"><span id="orderCountLabel">Menampilkan <?= count($workOrders) ?> dari <?= esc($stats['total']) ?> work order</span><div class="pagination"><button class="page-number" type="button" aria-label="Halaman sebelumnya">‹</button><button class="page-number current" type="button">1</button><button class="page-number" type="button" data-toast="Halaman 2.">2</button><button class="page-number" type="button" data-toast="Halaman 3.">3</button><button class="page-number" type="button" aria-label="Halaman berikutnya">›</button></div></div>
                </section>

                <div class="side-column">
                    <section class="panel progress-panel">
                        <div class="panel-heading">
                            <div><h2 class="panel-title">Progres pekerjaan</h2><p class="panel-caption">Target vs realisasi minggu ini</p></div>
                            <select class="week-select" aria-label="Pilih periode"><option>Minggu ini</option><option>Bulan ini</option></select>
                        </div>
                        <div class="chart-wrap">
                            <div class="chart" aria-label="Grafik progres pekerjaan selama tujuh hari">
                                <div class="chart-column"><div class="bar-pair"><i class="bar" style="height:40px"></i><i class="bar actual" style="height:32px"></i></div><span class="chart-day">Sen</span></div>
                                <div class="chart-column"><div class="bar-pair"><i class="bar" style="height:57px"></i><i class="bar actual" style="height:48px"></i></div><span class="chart-day">Sel</span></div>
                                <div class="chart-column"><div class="bar-pair highlight"><i class="bar" style="height:69px"></i><i class="bar actual" style="height:57px"></i></div><span class="chart-day">Rab</span></div>
                                <div class="chart-column"><div class="bar-pair"><i class="bar" style="height:49px"></i><i class="bar actual" style="height:68px"></i></div><span class="chart-day">Kam</span></div>
                                <div class="chart-column"><div class="bar-pair"><i class="bar" style="height:79px"></i><i class="bar actual" style="height:58px"></i></div><span class="chart-day">Jum</span></div>
                                <div class="chart-column"><div class="bar-pair"><i class="bar" style="height:53px"></i><i class="bar actual" style="height:42px"></i></div><span class="chart-day">Sab</span></div>
                                <div class="chart-column"><div class="bar-pair"><i class="bar" style="height:34px"></i><i class="bar actual" style="height:26px"></i></div><span class="chart-day">Min</span></div>
                            </div>
                            <div class="legend"><span><i></i>Target</span><span><i class="actual-key"></i>Realisasi</span></div>
                        </div>
                    </section>

                    <section class="panel team-panel">
                        <div class="panel-heading"><div><h2 class="panel-title">Tim lapangan</h2><p class="panel-caption">Aktivitas tim hari ini</p></div><button class="text-link" type="button" data-toast="Menampilkan seluruh anggota tim.">Lihat tim&nbsp; →</button></div>
                        <div class="team-list">
                            <div class="team-member"><span class="mini-avatar">BS</span><div class="team-info"><strong>Bima Saputra</strong><span>Teknisi lapangan</span></div><div class="team-load"><strong>3 tugas</strong><i style="--load:72%"></i></div></div>
                            <div class="team-member"><span class="mini-avatar orange">RO</span><div class="team-info"><strong>Rina Oktavia</strong><span>Teknisi AC</span></div><div class="team-load"><strong>2 tugas</strong><i style="--load:54%"></i></div></div>
                            <div class="team-member"><span class="mini-avatar green">DI</span><div class="team-info"><strong>Dodi Irawan</strong><span>Supervisor proyek</span></div><div class="team-load"><strong>4 tugas</strong><i style="--load:88%"></i></div></div>
                        </div>
                    </section>

                    <section class="panel activity-panel">
                        <div class="panel-heading"><div><h2 class="panel-title">Aktivitas terbaru</h2><p class="panel-caption">Update dari lapangan</p></div><button class="text-link" type="button" data-toast="Menampilkan seluruh aktivitas.">Lihat semua&nbsp; →</button></div>
                        <div class="activity-list">
                                    <div class="activity-item"><span class="activity-mark"><svg width="13" height="13" viewBox="0 0 24 24" fill="none"><path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span><div class="activity-copy"><strong>Bima Saputra</strong> memperbarui progres <strong>WO-2026-024</strong> menjadi 72%.<time>12 menit yang lalu</time></div></div>
                            <div class="activity-item"><span class="activity-mark" style="background:#fff3df;color:#c98218"><svg width="13" height="13" viewBox="0 0 24 24" fill="none"><path d="M12 8v4l3 2" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.7"/></svg></span><div class="activity-copy"><strong>Rina Oktavia</strong> mengirim pekerjaan untuk review.<time>48 menit yang lalu</time></div></div>
                            <div class="activity-item"><span class="activity-mark" style="background:#e8f7ef;color:#219273"><svg width="13" height="13" viewBox="0 0 24 24" fill="none"><path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span><div class="activity-copy"><strong>WO-2026-020</strong> telah diselesaikan oleh Bima Saputra.<time>2 jam yang lalu</time></div></div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </main>
</div>

<div class="modal-backdrop" id="workOrderModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="modal">
        <div class="modal-heading"><div><h2 id="modalTitle">Buat work order baru</h2><p>Catat pekerjaan baru untuk tim lapangan.</p></div><button class="close-modal" id="closeModal" type="button" aria-label="Tutup">×</button></div>
        <form id="workOrderForm" action="<?= site_url('work-orders') ?>" method="post">
            <?= csrf_field() ?>
            <div class="form-grid">
                <div class="field full"><label for="jobTitle">Nama pekerjaan</label><input id="jobTitle" name="title" placeholder="Contoh: Instalasi perangkat jaringan" required></div>
                <div class="field"><label for="clientName">Nama pelanggan</label><input id="clientName" name="client" placeholder="Nama perusahaan" required></div>
                <div class="field"><label for="assigneeName">Penanggung jawab</label><select id="assigneeName" name="assignee" required><option value="">Pilih anggota tim</option><option>Bima Saputra</option><option>Rina Oktavia</option><option>Dodi Irawan</option><option>Fajar Ramadhan</option></select></div>
                <div class="field"><label for="deadline">Deadline</label><input id="deadline" name="deadline" type="date" required></div>
                <div class="field"><label for="priority">Prioritas</label><select id="priority" name="priority"><option>Normal</option><option>Tinggi</option><option>Urgent</option></select></div>
            </div>
            <div class="form-actions"><button class="secondary-button" id="cancelModal" type="button">Batal</button><button class="primary-button" type="submit">Simpan work order</button></div>
        </form>
    </div>
</div>
<div class="modal-backdrop" id="progressModal" role="dialog" aria-modal="true" aria-labelledby="progressModalTitle">
    <div class="modal">
        <div class="modal-heading"><div><h2 id="progressModalTitle">Perbarui progres</h2><p id="progressOrderCode">Catat perkembangan pekerjaan lapangan.</p></div><button class="close-modal" id="closeProgressModal" type="button" aria-label="Tutup">×</button></div>
        <form id="progressForm" method="post">
            <?= csrf_field() ?>
            <div class="form-grid">
                <div class="field"><label for="progressInput">Progres (%)</label><input id="progressInput" name="progress" type="number" min="0" max="100" required></div>
                <div class="field"><label for="progressStatus">Status</label><select id="progressStatus" name="status" required><option value="progress">Berjalan</option><option value="review">Menunggu review</option><option value="done">Selesai</option><option value="delayed">Terlambat</option></select></div>
            </div>
            <div class="form-actions"><button class="secondary-button" id="cancelProgressModal" type="button">Batal</button><button class="primary-button" type="submit">Simpan progres</button></div>
        </form>
    </div>
</div>
<div class="toast" id="toast" role="status" aria-live="polite"></div>

<script {csp-script-nonce}>
    (function () {
        var modal = document.getElementById('workOrderModal');
        var form = document.getElementById('workOrderForm');
        var progressModal = document.getElementById('progressModal');
        var progressForm = document.getElementById('progressForm');
        var toast = document.getElementById('toast');
        var toastTimer;
        document.getElementById('currentDate').textContent = new Intl.DateTimeFormat('id-ID', {
            weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
        }).format(new Date());
        var savedMessage = sessionStorage.getItem('workOrderSuccess');
        if (savedMessage) {
            sessionStorage.removeItem('workOrderSuccess');
            showToast(savedMessage);
        }

        function showToast(message) {
            toast.textContent = message;
            toast.classList.add('show');
            window.clearTimeout(toastTimer);
            toastTimer = window.setTimeout(function () { toast.classList.remove('show'); }, 2600);
        }

        function closeModal() {
            modal.classList.remove('open');
        }

        function closeProgressModal() {
            progressModal.classList.remove('open');
        }

        function updateCsrfTokens(result) {
            if (!result.csrfTokenName || !result.csrfHash) return;
            document.querySelectorAll('input[name="' + result.csrfTokenName + '"]').forEach(function (input) {
                input.value = result.csrfHash;
            });
        }

        function filterRows() {
            var query = document.getElementById('searchInput').value.toLowerCase().trim();
            var status = document.getElementById('statusFilter').value;
            var rows = document.querySelectorAll('#workOrderRows tr');
            var visible = 0;
            rows.forEach(function (row) {
                var matchesQuery = row.getAttribute('data-search').indexOf(query) !== -1;
                var matchesStatus = status === 'all' || row.getAttribute('data-status') === status;
                row.style.display = matchesQuery && matchesStatus ? '' : 'none';
                if (matchesQuery && matchesStatus) visible += 1;
            });
            document.getElementById('emptyState').style.display = visible ? 'none' : 'block';
            document.getElementById('orderCountLabel').textContent =
                'Menampilkan ' + visible + ' dari ' + document.getElementById('totalOrders').textContent + ' work order';
        }

        var openModalButton = document.getElementById('openModal');
        if (openModalButton) {
            openModalButton.addEventListener('click', function () {
                modal.classList.add('open');
                document.getElementById('jobTitle').focus();
            });
        }
        document.getElementById('closeModal').addEventListener('click', closeModal);
        document.getElementById('cancelModal').addEventListener('click', closeModal);
        document.getElementById('closeProgressModal').addEventListener('click', closeProgressModal);
        document.getElementById('cancelProgressModal').addEventListener('click', closeProgressModal);
        modal.addEventListener('click', function (event) {
            if (event.target === modal) closeModal();
        });
        progressModal.addEventListener('click', function (event) {
            if (event.target === progressModal) closeProgressModal();
        });
        document.getElementById('workOrderRows').addEventListener('click', function (event) {
            var button = event.target.closest('.update-progress');
            if (!button) return;
            progressForm.action = button.getAttribute('data-url');
            document.getElementById('progressOrderCode').textContent = button.getAttribute('data-order-code');
            document.getElementById('progressInput').value = button.getAttribute('data-progress');
            document.getElementById('progressStatus').value = button.getAttribute('data-status');
            progressModal.classList.add('open');
            document.getElementById('progressInput').focus();
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeModal();
                closeProgressModal();
                document.getElementById('sidebar').classList.remove('open');
            }
        });
        document.getElementById('searchInput').addEventListener('input', filterRows);
        document.getElementById('statusFilter').addEventListener('change', filterRows);
        document.getElementById('menuToggle').addEventListener('click', function () {
            document.getElementById('sidebar').classList.toggle('open');
        });
        document.querySelectorAll('[data-toast]').forEach(function (button) {
            button.addEventListener('click', function () { showToast(button.getAttribute('data-toast')); });
        });
        if (openModalButton && new URLSearchParams(window.location.search).get('new') === '1') {
            modal.classList.add('open');
            document.getElementById('jobTitle').focus();
        }
        form.addEventListener('submit', async function (event) {
            event.preventDefault();
            var submitButton = form.querySelector('button[type="submit"]');
            submitButton.disabled = true;

            try {
                var response = await fetch(form.action, {
                    method: 'POST',
                    headers: { Accept: 'application/json' },
                    body: new FormData(form)
                });
                var result = await response.json();

                updateCsrfTokens(result);

                if (!response.ok) {
                    var validationMessages = result.errors ? Object.values(result.errors).join(' ') : '';
                    showToast(validationMessages || result.message || 'Work order gagal disimpan.');
                    return;
                }

                sessionStorage.setItem('workOrderSuccess', result.message + ' ' + result.orderCode);
                window.history.replaceState(null, document.title, window.location.pathname);
                window.location.reload();
            } catch (error) {
                showToast('Tidak dapat terhubung ke server. Periksa koneksi lalu coba lagi.');
            } finally {
                submitButton.disabled = false;
            }
        });
        progressForm.addEventListener('submit', async function (event) {
            event.preventDefault();
            var submitButton = progressForm.querySelector('button[type="submit"]');
            submitButton.disabled = true;

            try {
                var response = await fetch(progressForm.action, {
                    method: 'POST',
                    headers: { Accept: 'application/json' },
                    body: new FormData(progressForm)
                });
                var result = await response.json();
                updateCsrfTokens(result);

                if (!response.ok) {
                    var validationMessages = result.errors ? Object.values(result.errors).join(' ') : '';
                    showToast(validationMessages || result.message || 'Progres gagal diperbarui.');
                    return;
                }

                sessionStorage.setItem('workOrderSuccess', result.message + ' ' + result.orderCode);
                window.location.reload();
            } catch (error) {
                showToast('Tidak dapat terhubung ke server. Periksa koneksi lalu coba lagi.');
            } finally {
                submitButton.disabled = false;
            }
        });
    }());
</script>
</body>
</html>
