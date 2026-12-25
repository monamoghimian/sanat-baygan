<?php
// send.php — پیام فرم تماس (فارسی و عربی) را به ایمیل می‌فرستد
$to   = 'vahidgholbeik@gmail.com';    // ← ایمیلی که پیام‌ها به آن برسد
$from = 'no-reply@etsobaygan.ir'; // ← باید از دامنه خود سایت باشد تا اسپم نشود

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
if (!empty($_POST['website'])) { exit; }          // فیلد تله پر شده: ربات است

// خواندن هر فیلد و حذف فاصله‌های اضافه
function field($key) { return trim((string)($_POST[$key] ?? '')); }
$name = field('fullname'); $phone = field('phone');
$subject = field('subject'); $message = field('message');
$ar = field('lang') === 'ar';

$subjects = ['sales' => 'خرید و استعلام قیمت', 'support' => 'پشتیبانی محصولات', 'other' => 'سایر موارد'];

// اعتبارسنجی سمت سرور؛ چون required در مرورگر قابل دور زدن است
$ok = $name !== '' && $phone !== '' && $message !== '' && isset($subjects[$subject]) && strlen($message) < 10000;

if ($ok) {
    $title = '=?UTF-8?B?' . base64_encode('پیام سایت: ' . $subjects[$subject]) . '?='; // عنوان فارسی
    $body  = "نام: $name\nتلفن: $phone\nزبان: " . ($ar ? 'عربی' : 'فارسی') . "\n\n$message";
    // ورودی کاربر را در هدرها نمی‌گذاریم تا کسی نتواند ایمیل جعلی تزریق کند
    $headers = "From: $from\r\nContent-Type: text/plain; charset=UTF-8";
    $ok = mail($to, $title, $body, $headers);
}

$text = $ok ? ($ar ? 'تم إرسال رسالتك بنجاح.' : 'پیام شما ارسال شد.')
            : ($ar ? 'تعذر الإرسال، يرجى المحاولة مرة أخرى.' : 'ارسال انجام نشد، دوباره تلاش کنید.');
$back = ($ar ? 'ar/' : '') . 'contact.html';
?>
<!DOCTYPE html>
<html lang="<?= $ar ? 'ar' : 'fa' ?>" dir="rtl">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"></head>
<body style="font-family: sans-serif; text-align: center; padding: 3rem">
  <p><?= $text ?></p>
  <a href="<?= $back ?>"><?= $ar ? 'العودة' : 'بازگشت' ?></a>
</body>
</html>
