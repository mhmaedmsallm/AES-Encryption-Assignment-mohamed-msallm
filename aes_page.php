<?php
// aes_page.php
// صفحة بسيطة لتشفير وفك تشفير باستخدام AES-256-CBC وعرض النص المشفّر بصيغة Base64.

// ---- إعداد المفتاح و IV (غيّر هذه القيم قبل الرفع) ----
$passphrase = 'change_this_passphrase_before_submit_!'; // غيّر هذه القيمة
$iv_phrase  = 'change_this_iv_phrase_before_submit_!';  // غيّر هذه القيمة

$key = hash('sha256', $passphrase, true); // 32 bytes
$iv  = substr(hash('sha256', $iv_phrase, true), 0, 16); // 16 bytes

// ---- متغيرات للعرض ----
$input_text = '';
$result_text = '';
$error = '';

// ---- معالجة النموذج ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input_text = isset($_POST['text_input']) ? trim($_POST['text_input']) : '';
    $action = isset($_POST['action']) ? $_POST['action'] : '';

    if ($action === 'encrypt') {
        if ($input_text === '') {
            $error = 'الرجاء إدخال نص لتشفيره.';
        } else {
            $raw_encrypted = openssl_encrypt($input_text, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
            if ($raw_encrypted === false) {
                $error = 'فشل التشفير. تأكد من إعدادات المفتاح والـ IV.';
            } else {
                $result_text = base64_encode($raw_encrypted);
            }
        }
    } elseif ($action === 'decrypt') {
        if ($input_text === '') {
            $error = 'الرجاء إدخال نص مشفّر (Base64) لفك تشفيره.';
        } else {
            $decoded = base64_decode($input_text, true);
            if ($decoded === false) {
                $error = 'النص المدخل ليس Base64 صالحاً.';
            } else {
                $decrypted = openssl_decrypt($decoded, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
                if ($decrypted === false) {
                    $error = 'فشل فك التشفير — تأكد أن النص مشفّر بنفس المفتاح والـ IV.';
                } else {
                    $result_text = $decrypted;
                }
            }
        }
    } else {
        $error = 'حدث خطأ: لم يتم اختيار عملية صحيحة.';
    }
}
?>

<!doctype html>
<html lang="ar">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>تشفير AES-256-CBC - واجب PHP</title>
  <style>
    body { font-family: Tahoma, Arial, sans-serif; direction: rtl; padding: 20px; background:#f7f7f8; color:#222; }
    .container { max-width:800px; margin:0 auto; background:white; padding:20px; border-radius:8px; box-shadow:0 6px 18px rgba(0,0,0,0.06); }
    textarea { width:100%; min-height:140px; padding:10px; font-size:14px; border:1px solid #ddd; border-radius:6px; resize:vertical; }
    .btn { padding:10px 16px; border:none; border-radius:6px; cursor:pointer; font-size:14px; margin-right:8px; }
    .encrypt { background:#2b8a3e; color:white; }
    .decrypt { background:#0b5ed7; color:white; }
    .note { font-size:13px; color:#666; margin-top:10px; }
    .result { white-space:pre-wrap; background:#f0f2f5; padding:12px; border-radius:6px; border:1px solid #e1e4e8; margin-top:12px; }
    .error { color:#a00; margin-top:10px; font-weight:600; }
    label.small { font-size:13px; color:#444; display:block; margin-bottom:6px; }
    .meta { margin-top:12px; font-size:13px; color:#555; }
  </style>
</head>
<body>
  <div class="container">
    <h2>تشفير وفك تشفير باستخدام AES-256-CBC (PHP)</h2>
    <p class="note">أدخل النص في الحقل أدناه ثم اختر "تشفير" لعرض النص المشفّر بصيغة Base64، أو أدخل نص Base64 واختر "فك تشفير" لاستعادة النص الأصلي.</p>

    <?php if ($error !== ''): ?>
      <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post" novalidate>
      <label class="small" for="text_input">النص (أدخل هنا النص أو النص المشفّر بصيغة Base64):</label>
      <textarea id="text_input" name="text_input" placeholder="أدخل نصاً..."><?php echo htmlspecialchars($input_text); ?></textarea>

      <div style="margin-top:12px;">
        <button type="submit" name="action" value="encrypt" class="btn encrypt">تشفير</button>
        <button type="submit" name="action" value="decrypt" class="btn decrypt">فك تشفير</button>
      </div>
    </form>

    <?php if ($result_text !== ''): ?>
      <div class="meta"><strong>النتيجة:</strong></div>
      <div class="result"><?php echo htmlspecialchars($result_text); ?></div>
    <?php endif; ?>

    <div class="meta">
      <p><strong>ملاحظات تنفيذية:</strong></p>
      <ul>
        <li>الخوارزمية: <code>AES-256-CBC</code></li>
        <li>الناتج المشفّر معروض بصيغة <code>Base64</code>.</li>
        <li>تأكد قبل التسليم من تغيير <code>$passphrase</code> و <code>$iv_phrase</code> لقيمك الخاصة (أو استخدام متغيّرات بيئة).</li>
      </ul>
    </div>
  </div>
</body>
</html>
