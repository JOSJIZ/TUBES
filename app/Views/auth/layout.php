<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle) ?> — RuangKerja</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style {csp-style-nonce}>
        * { box-sizing:border-box; }
        body { align-items:center; background:#f4f7fb; color:#172b4d; display:flex; font:14px "DM Sans",sans-serif; justify-content:center; margin:0; min-height:100vh; padding:24px; }
        .auth-shell { display:grid; grid-template-columns:1fr 1fr; max-width:860px; min-height:520px; overflow:hidden; width:100%; }
        .auth-visual { background:#172b4d; border-radius:14px 0 0 14px; color:#fff; display:flex; flex-direction:column; justify-content:space-between; padding:39px; position:relative; }
        .auth-visual::after { background:radial-gradient(circle at center,rgba(86,122,230,.32),transparent 68%); content:""; height:320px; position:absolute; right:-130px; top:110px; width:320px; }
        .brand { align-items:center; display:flex; gap:11px; position:relative; z-index:1; }
        .brand-mark { align-items:center; background:#4a73ec; border-radius:10px; display:flex; height:37px; justify-content:center; width:37px; }
        .brand-name { font:800 17px "Manrope",sans-serif; letter-spacing:-.5px; }
        .brand-name span { color:#85a0ff; }
        .visual-copy { max-width:330px; position:relative; z-index:1; }
        .visual-copy .eyebrow { color:#9bb0ff; font-size:10px; font-weight:700; letter-spacing:1px; text-transform:uppercase; }
        .visual-copy h1 { font:800 28px "Manrope",sans-serif; letter-spacing:-.8px; line-height:1.28; margin:12px 0; }
        .visual-copy p { color:#aab8cd; font-size:12px; line-height:1.7; margin:0; }
        .auth-foot { color:#8295b4; font-size:10px; position:relative; z-index:1; }
        .auth-card { background:#fff; border:1px solid #e8edf3; border-left:0; border-radius:0 14px 14px 0; padding:42px 38px; }
        .auth-card h2 { font:800 21px "Manrope",sans-serif; letter-spacing:-.4px; margin:0; }
        .auth-subtitle { color:#7e8ba0; font-size:11px; line-height:1.6; margin:7px 0 25px; }
        .field { display:grid; gap:7px; margin-bottom:15px; }
        .field label { color:#53637b; font-size:10px; font-weight:700; }
        .field input { border:1px solid #e1e7ef; border-radius:7px; color:#334560; height:41px; outline:0; padding:0 11px; width:100%; }
        .field input:focus { border-color:#6d8cef; box-shadow:0 0 0 3px rgba(56,103,232,.1); }
        .submit-button { background:#3867e8; border:0; border-radius:7px; color:#fff; font-size:11px; font-weight:700; height:41px; margin-top:5px; width:100%; }
        .submit-button:hover { background:#2857d5; }
        .alert { background:#fff0ef; border:1px solid #f6d6d3; border-radius:7px; color:#b44848; font-size:10px; line-height:1.6; margin-bottom:16px; padding:10px 12px; }
        .field-error { color:#be4c4c; font-size:10px; margin:0; }
        .auth-link { color:#3867e8; display:block; font-size:10px; margin-top:18px; text-align:center; text-decoration:none; }
        .auth-link:hover { text-decoration:underline; }
        @media(max-width:680px) { .auth-shell{grid-template-columns:1fr;max-width:430px}.auth-visual{border-radius:14px 14px 0 0;min-height:180px;padding:24px}.visual-copy{margin-top:24px}.visual-copy h1{font-size:21px}.visual-copy p,.auth-foot{display:none}.auth-card{border:1px solid #e8edf3;border-radius:0 0 14px 14px;padding:28px 24px} }
    </style>
</head>
<body>
<main class="auth-shell">
    <section class="auth-visual">
        <div class="brand"><div class="brand-mark" aria-hidden="true">RK</div><div class="brand-name">ruang<span>kerja</span></div></div>
        <div class="visual-copy"><span class="eyebrow">Operasional lebih tertata</span><h1>Kerja lapangan, terpantau dalam satu ruang.</h1><p>Catat work order dan ikuti progres tim dengan mudah.</p></div>
        <span class="auth-foot">RuangKerja · Work Order & Progres Lapangan</span>
    </section>
    <section class="auth-card">
        <?= $this->renderSection('auth_content') ?>
    </section>
</main>
</body>
</html>
