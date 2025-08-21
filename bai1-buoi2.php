<?php
session_start();

// Helper
function h($s){ return htmlspecialchars($s ?? "", ENT_QUOTES, "UTF-8"); }

// Prefill from Session/Cookie on first load
$firstName   = $_SESSION['first_name'] ?? "";
$lastName    = $_SESSION['last_name'] ?? "";
$email       = $_SESSION['email'] ?? "";
$invoiceId   = $_COOKIE['invoice_id'] ?? "";
$payFor      = $_SESSION['pay_for'] ?? [];
$additional  = $_SESSION['additional'] ?? "";

$errors = [];
$allowedTypes = ['image/jpeg','image/png','image/gif'];
$maxSize = 1024 * 1024; // 1MB

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get values
    $firstName  = trim($_POST['first_name'] ?? '');
    $lastName   = trim($_POST['last_name'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $invoiceId  = trim($_POST['invoice_id'] ?? '');
    $payFor     = $_POST['pay_for'] ?? [];
    $additional = trim($_POST['additional'] ?? '');

    // Validate
    if ($firstName === '') $errors['first_name'] = "First name is required.";
    if ($lastName === '')  $errors['last_name']  = "Last name is required.";
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = "Valid email is required.";
    if ($invoiceId === '') $errors['invoice_id'] = "Invoice ID is required.";
    if (empty($payFor))    $errors['pay_for'] = "Please select at least one item.";

    // File validation
    if (!isset($_FILES['receipt']) || $_FILES['receipt']['error'] === UPLOAD_ERR_NO_FILE) {
        $errors['receipt'] = "Please upload your payment receipt (jpg, jpeg, png, gif; max 1MB).";
    } else {
        $f = $_FILES['receipt'];
        if ($f['error'] !== UPLOAD_ERR_OK) {
            $errors['receipt'] = "Upload error. Please try again.";
        } else {
            if ($f['size'] > $maxSize) {
                $errors['receipt'] = "File too large. Max 1MB.";
            } else {
                // MIME type check (basic)
                $mime = mime_content_type($f['tmp_name']);
                if (!in_array($mime, $allowedTypes)) {
                    $errors['receipt'] = "Only JPG, PNG, GIF are allowed.";
                }
            }
        }
    }

    if (empty($errors)) {
        // Save file
        $uploadDirAbs = __DIR__ . "/uploads/";
        if (!is_dir($uploadDirAbs)) {
            mkdir($uploadDirAbs, 0777, true);
        }
        $ext = pathinfo($_FILES['receipt']['name'], PATHINFO_EXTENSION);
        $safeBase = preg_replace('/[^A-Za-z0-9_\-]/','_', pathinfo($_FILES['receipt']['name'], PATHINFO_FILENAME));
        $newName = $safeBase . "_" . date("Ymd_His") . "_" . bin2hex(random_bytes(3)) . "." . strtolower($ext);
        $destAbs = $uploadDirAbs . $newName;
        $destRel = "uploads/" . $newName;

        if (!move_uploaded_file($_FILES['receipt']['tmp_name'], $destAbs)) {
            $errors['receipt'] = "Could not save the uploaded file.";
        } else {
            // Save to session
            $_SESSION['first_name'] = $firstName;
            $_SESSION['last_name']  = $lastName;
            $_SESSION['email']      = $email;
            $_SESSION['pay_for']    = $payFor;
            $_SESSION['additional'] = $additional;
            $_SESSION['receipt_path'] = $destRel;

            // Save to cookies (example: invoice_id and full name)
            setcookie('invoice_id', $invoiceId, time()+3600, '/');
            setcookie('full_name', $firstName . ' ' . $lastName, time()+3600, '/');

            // Redirect to Bài 2
            header("Location: bai2-buoi2.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bài 1 - Payment Receipt Upload Form</title>
<style>
    :root{
        --primary:#4f46e5; /* indigo */
        --accent:#06b6d4;  /* cyan */
        --bg:#f6f7fb;
        --card:#ffffff;
        --danger:#e11d48;
        --muted:#64748b;
    }
    *{box-sizing:border-box}
    body{
        margin:0; font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
        background: linear-gradient(135deg, rgba(79,70,229,.08), rgba(6,182,212,.08)) fixed, var(--bg);
        color:#0f172a;
    }
    .container{ max-width: 900px; margin: 48px auto; padding: 0 16px;}
    .card{
        background: var(--card);
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(2,8,20,.06);
        overflow:hidden;
        border: 1px solid rgba(2,8,20,.06);
    }
    .header{
        padding:28px 32px;
        background: linear-gradient(90deg, var(--primary), var(--accent));
        color:white;
    }
    .header h1{
        margin:0; font-size: 28px; font-weight: 800; letter-spacing:.3px;
    }
    .sub{opacity:.9; font-weight:500; font-size:14px}
    form{ padding: 28px 32px; }
    .row{ display:flex; gap:16px; flex-wrap:wrap }
    .col{ flex:1 1 280px }
    label{ display:block; font-weight:600; margin: 12px 0 6px; }
    input[type="text"], input[type="email"], textarea, .filebox{
        width:100%; padding:12px 14px; border-radius:12px; border:1px solid #cbd5e1;
        outline:none; transition: all .2s ease;
        background:#f8fafc;
    }
    input:focus, textarea:focus{ border-color: var(--primary); box-shadow: 0 0 0 3px rgba(79,70,229,.15); background:white;}
    textarea{ min-height:110px; resize:vertical }
    .hint{ color: var(--muted); font-size:12px; margin-top:6px }
    .checkbox-grid{
        display:grid; grid-template-columns: repeat(auto-fit, minmax(240px,1fr)); gap:8px 16px; margin-top:8px
    }
    .checkbox{ display:flex; align-items:center; gap:10px; font-size:14px; }
    .filebox{
        padding:24px; text-align:center; border:2px dashed #cbd5e1; background:#f8fafc
    }
    .btn{
        border:0; border-radius:14px; padding:12px 20px; font-weight:700; cursor:pointer;
        background: linear-gradient(90deg, var(--primary), var(--accent)); color:white;
        box-shadow: 0 8px 18px rgba(79,70,229,.25);
    }
    .btn:active{ transform: translateY(1px) }
    .actions{ display:flex; gap:12px; margin-top:18px; align-items:center }
    .error{ color: var(--danger); font-size: 13px; margin-top:6px }
    .footer-note{ padding:0 32px 28px; color: var(--muted); font-size:13px }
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
            <h1>Payment Receipt Upload Form</h1>
            <div class="sub">Please fill in your details and upload a receipt. Fields marked * are required.</div>
        </div>
        <form action="" method="post" enctype="multipart/form-data" novalidate>
            <div class="row">
                <div class="col">
                    <label for="first_name">Name *</label>
                    <input type="text" id="first_name" name="first_name" placeholder="First Name" value="<?=h($firstName)?>">
                    <?php if(isset($errors['first_name'])): ?><div class="error"><?=$errors['first_name']?></div><?php endif; ?>
                </div>
                <div class="col">
                    <label for="last_name">&nbsp;</label>
                    <input type="text" id="last_name" name="last_name" placeholder="Last Name" value="<?=h($lastName)?>">
                    <?php if(isset($errors['last_name'])): ?><div class="error"><?=$errors['last_name']?></div><?php endif; ?>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" placeholder="example@example.com" value="<?=h($email)?>">
                    <?php if(isset($errors['email'])): ?><div class="error"><?=$errors['email']?></div><?php endif; ?>
                </div>
                <div class="col">
                    <label for="invoice_id">Invoice ID *</label>
                    <input type="text" id="invoice_id" name="invoice_id" placeholder="e.g. INV-2025-00123" value="<?=h($invoiceId)?>">
                    <?php if(isset($errors['invoice_id'])): ?><div class="error"><?=$errors['invoice_id']?></div><?php endif; ?>
                </div>
            </div>

            <label>Pay For *</label>
            <?php if(isset($errors['pay_for'])): ?><div class="error"><?=$errors['pay_for']?></div><?php endif; ?>
            <div class="checkbox-grid">
                <?php
                $options = [
                    "15K Category","35K Category","55K Category","75K Category",
                    "116K Category","Shuttle One Way","Shuttle Two Ways",
                    "Training Cap Merchandise","Buff Merchandise","Compressport T-Shirt Merchandise","Other"
                ];
                foreach ($options as $opt):
                    $checked = in_array($opt, (array)$payFor) ? "checked" : "";
                ?>
                <label class="checkbox">
                    <input type="checkbox" name="pay_for[]" value="<?=h($opt)?>" <?=$checked?>> <?=h($opt)?>
                </label>
                <?php endforeach; ?>
            </div>

            <label for="receipt">Please upload your payment receipt *</label>
            <div class="filebox">
                <input type="hidden" name="MAX_FILE_SIZE" value="<?=$maxSize?>">
                <input type="file" id="receipt" name="receipt" accept=".jpg,.jpeg,.png,.gif">
                <div class="hint">jpg, jpeg, png, gif (1mb max.)</div>
            </div>
            <?php if(isset($errors['receipt'])): ?><div class="error"><?=$errors['receipt']?></div><?php endif; ?>

            <label for="additional">Additional Information</label>
            <textarea id="additional" name="additional" placeholder="Type here..."><?=h($additional)?></textarea>

            <div class="actions">
                <button class="btn" type="submit">Submit</button>
                <span class="hint">After submit, you will be redirected to Bài 2 to review your information.</span>
            </div>
        </form>
        <div class="footer-note">
            Tip: Your data will be stored in <b>Session</b>, while <b>Invoice ID</b> and your <b>Full Name</b> are saved in Cookies for 1 hour.
        </div>
    </div>
</div>
</body>
</html>
