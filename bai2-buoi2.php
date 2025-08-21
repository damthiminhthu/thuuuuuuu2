<?php
session_start();
function h($s){ return htmlspecialchars($s ?? "", ENT_QUOTES, "UTF-8"); }

// Reset handler
if (isset($_GET['action']) && $_GET['action']==='reset') {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    setcookie('invoice_id','', time()-3600, '/');
    setcookie('full_name','', time()-3600, '/');
    header("Location: bai1.php");
    exit;
}

// Read data
$fullName  = $_COOKIE['full_name'] ?? (($_SESSION['first_name'] ?? '').' '.($_SESSION['last_name'] ?? ''));
$invoiceId = $_COOKIE['invoice_id'] ?? '';
$email     = $_SESSION['email'] ?? '';
$payFor    = $_SESSION['pay_for'] ?? [];
$additional= $_SESSION['additional'] ?? '';
$receipt   = $_SESSION['receipt_path'] ?? '';

$isImage = false;
if ($receipt) {
    $ext = strtolower(pathinfo($receipt, PATHINFO_EXTENSION));
    $isImage = in_array($ext, ['jpg','jpeg','png','gif']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bài 2 - Review (Session & Cookies)</title>
<style>
    :root{
        --primary:#4f46e5;
        --accent:#06b6d4;
        --bg:#f6f7fb;
        --card:#ffffff;
        --muted:#64748b;
    }
    *{box-sizing:border-box}
    body{ margin:0; font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
        background: linear-gradient(135deg, rgba(79,70,229,.08), rgba(6,182,212,.08)) fixed, var(--bg); }
    .container{ max-width: 900px; margin: 48px auto; padding: 0 16px;}
    .card{
        background: var(--card); border-radius: 18px; overflow:hidden;
        box-shadow: 0 10px 30px rgba(2,8,20,.06); border: 1px solid rgba(2,8,20,.06);
    }
    .header{ padding:28px 32px; background: linear-gradient(90deg, var(--primary), var(--accent)); color:#fff }
    .header h1{ margin:0; font-size:26px; font-weight:800 }
    .content{ padding: 28px 32px }
    .grid{ display:grid; grid-template-columns: 1fr 1fr; gap:18px }
    .label{ color: var(--muted); font-size:12px; text-transform: uppercase; letter-spacing:.08em }
    .value{ font-weight:700; font-size:18px }
    .chips{ display:flex; flex-wrap:wrap; gap:8px; margin-top:6px }
    .chip{ padding:6px 10px; border-radius:999px; background: rgba(79,70,229,.08); border:1px solid rgba(79,70,229,.25); font-size:13px }
    .imgwrap{ margin-top:12px; display:flex; justify-content:center; align-items:center; background:#f8fafc; border:1px dashed #cbd5e1; border-radius:12px; min-height: 220px; overflow:hidden }
    img{ max-width:100%; height:auto; display:block }
    .actions{ display:flex; gap:12px; margin-top:18px }
    .btn{ border:0; border-radius:14px; padding:12px 20px; font-weight:700; cursor:pointer; color:#fff;
        background: linear-gradient(90deg, var(--primary), var(--accent));
        box-shadow: 0 8px 18px rgba(79,70,229,.25); text-decoration:none; display:inline-block }
    .btn.secondary{ background:#0ea5e9 }
    .note{ color: var(--muted); font-size:13px; margin-top:8px }
    @media (max-width: 720px){ .grid{ grid-template-columns: 1fr } }
</style>
</head>
<a href="trangchu.php" 
   style="position: fixed; bottom: 20px; left: 20px; 
          background: #4f46e5; color: white; 
          padding: 10px 16px; border-radius: 8px; 
          text-decoration: none; font-weight: bold; 
          box-shadow: 0 4px 10px rgba(0,0,0,0.2);">
    ⬅ Về Trang chủ
</a>

<body>
<div class="container">
    <div class="card">
        <div class="header">
            <h1>Payment Summary (Bài 2)</h1>
        </div>
        <div class="content">
            <?php if(!$fullName && !$email && !$invoiceId): ?>
                <p>Please go back to <a href="bai1-buoi2.php">Bài 1</a> to fill the form.</p>
            <?php else: ?>
                <div class="grid">
                    <div>
                        <div class="label">Full Name</div>
                        <div class="value"><?=h($fullName)?></div>
                    </div>
                    <div>
                        <div class="label">Email</div>
                        <div class="value"><?=h($email)?></div>
                    </div>
                    <div>
                        <div class="label">Invoice ID (from Cookie)</div>
                        <div class="value"><?=h($invoiceId)?></div>
                    </div>
                    <div>
                        <div class="label">Pay For</div>
                        <div class="chips">
                            <?php foreach((array)$payFor as $p): ?>
                                <div class="chip"><?=h($p)?></div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <?php if($additional): ?>
                    <div style="margin-top:16px">
                        <div class="label">Additional Information</div>
                        <div><?=nl2br(h($additional))?></div>
                    </div>
                <?php endif; ?>

                <?php if($receipt): ?>
                    <div style="margin-top:16px">
                        <div class="label">Receipt</div>
                        <div class="imgwrap">
                            <?php if($isImage): ?>
                                <img src="<?=h($receipt)?>" alt="Receipt image">
                            <?php else: ?>
                                <a href="<?=h($receipt)?>" class="btn secondary">Download uploaded file</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="actions">
                    <a href="bai1-buoi2.php" class="btn">Edit Information</a>
                </div>
                <div class="note">This page reads data from <b>Session</b> (most fields) and <b>Cookies</b> (Invoice ID & Full Name).</div>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
