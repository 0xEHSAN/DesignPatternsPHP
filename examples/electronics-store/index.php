<?php
session_start();

$nonce = bin2hex(random_bytes(16));
header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'nonce-$nonce'; script-src 'nonce-$nonce'; base-uri 'none'; form-action 'self'; frame-ancestors 'none'");
header('Referrer-Policy: no-referrer');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

$products = array(
    array('id' => 'arduino-nano', 'name' => 'Arduino Nano V3', 'category' => 'بردها', 'price' => 320000, 'stock' => 48, 'badge' => 'پرفروش', 'icon' => '🔌', 'description' => 'برد توسعه جمع‌وجور برای نمونه‌سازی سریع.'),
    array('id' => 'esp32-wifi', 'name' => 'ماژول ESP32 WiFi', 'category' => 'بردها', 'price' => 485000, 'stock' => 35, 'badge' => 'جدید', 'icon' => '📡', 'description' => 'اتصال WiFi و Bluetooth برای پروژه‌های IoT.'),
    array('id' => 'bme280', 'name' => 'سنسور BME280', 'category' => 'سنسورها', 'price' => 270000, 'stock' => 61, 'badge' => 'دقیق', 'icon' => '🌡️', 'description' => 'اندازه‌گیری دما، رطوبت و فشار با دقت بالا.'),
    array('id' => 'soldering-station', 'name' => 'هویه دیجیتال ۹۰ وات', 'category' => 'ابزار', 'price' => 2150000, 'stock' => 14, 'badge' => 'حرفه‌ای', 'icon' => '🛠️', 'description' => 'کنترل دمای پایدار برای تعمیرات و مونتاژ.'),
    array('id' => 'resistor-kit', 'name' => 'کیت مقاومت ۶۰۰ عددی', 'category' => 'مصرفی', 'price' => 180000, 'stock' => 120, 'badge' => 'اقتصادی', 'icon' => '〰️', 'description' => 'مقادیر پرکاربرد برای آزمایشگاه و کارگاه.'),
    array('id' => 'logic-analyzer', 'name' => 'لاجیک آنالایزر ۸ کانال', 'category' => 'ابزار', 'price' => 890000, 'stock' => 22, 'badge' => 'تخصصی', 'icon' => '📈', 'description' => 'عیب‌یابی پروتکل‌های دیجیتال با نرم‌افزارهای رایج.'),
);

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function toman($amount)
{
    return number_format($amount) . ' تومان';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedToken = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    if (hash_equals($_SESSION['csrf_token'], $postedToken)) {
        $productId = isset($_POST['product_id']) ? $_POST['product_id'] : '';
        foreach ($products as $product) {
            if ($product['id'] === $productId) {
                $_SESSION['cart'][$productId] = isset($_SESSION['cart'][$productId]) ? $_SESSION['cart'][$productId] + 1 : 1;
                break;
            }
        }
    }
    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
}

$query = trim(isset($_GET['q']) ? $_GET['q'] : '');
$category = trim(isset($_GET['category']) ? $_GET['category'] : 'همه');
$categories = array('همه', 'بردها', 'سنسورها', 'ابزار', 'مصرفی');
$visibleProducts = array_filter($products, function ($product) use ($query, $category) {
    $matchesCategory = $category === 'همه' || $product['category'] === $category;
    $haystack = mb_strtolower($product['name'] . ' ' . $product['category'] . ' ' . $product['description'], 'UTF-8');
    $matchesQuery = $query === '' || mb_strpos($haystack, mb_strtolower($query, 'UTF-8'), 0, 'UTF-8') !== false;
    return $matchesCategory && $matchesQuery;
});
$cartCount = array_sum($_SESSION['cart']);
$cartTotal = 0;
foreach ($products as $product) {
    $quantity = isset($_SESSION['cart'][$product['id']]) ? $_SESSION['cart'][$product['id']] : 0;
    $cartTotal += $quantity * $product['price'];
}
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="referrer" content="no-referrer">
  <title>ElectroPart | فروشگاه قطعات الکترونیکی</title>
  <style nonce="<?php echo e($nonce); ?>">
    :root{--bg:#07111f;--panel:#0d1b2f;--text:#eef6ff;--muted:#9fb3c8;--brand:#3df2c2;--brand2:#60a5fa;--warn:#fbbf24;--radius:24px;--shadow:0 24px 70px rgba(0,0,0,.35)}*{box-sizing:border-box}body{margin:0;font-family:Tahoma,"Segoe UI",Arial,sans-serif;background:radial-gradient(circle at 10% 8%,rgba(96,165,250,.28),transparent 34%),radial-gradient(circle at 86% 0%,rgba(61,242,194,.18),transparent 28%),linear-gradient(145deg,#06101c,#09182a 48%,#07111f);color:var(--text);line-height:1.75}a{color:inherit;text-decoration:none}button,input,select{font:inherit}.shell{width:min(1180px,calc(100% - 32px));margin:auto}.nav{position:sticky;top:0;z-index:5;backdrop-filter:blur(18px);background:rgba(7,17,31,.82);border-bottom:1px solid rgba(255,255,255,.08)}.nav-inner{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:14px 0}.brand{display:flex;gap:10px;align-items:center;font-weight:900}.logo{width:42px;height:42px;display:grid;place-items:center;border-radius:14px;background:linear-gradient(135deg,var(--brand),var(--brand2));color:#06101c}.nav-links{display:flex;gap:18px;color:var(--muted);font-size:14px}.pill,.primary{border-radius:999px;padding:10px 14px;border:1px solid rgba(255,255,255,.12);background:rgba(255,255,255,.06);color:var(--text)}.primary{border:0;background:linear-gradient(135deg,var(--brand),var(--brand2));color:#06101c;font-weight:800;cursor:pointer}.hero{display:grid;grid-template-columns:1.08fr .92fr;gap:34px;align-items:center;padding:70px 0 42px}.eyebrow{display:inline-flex;padding:8px 12px;border-radius:999px;background:rgba(61,242,194,.1);color:var(--brand);border:1px solid rgba(61,242,194,.25);font-size:13px}.hero h1{font-size:clamp(38px,7vw,72px);line-height:1.12;margin:20px 0 16px}.muted,.hero p,.section p{color:var(--muted)}.search-card,.filterbar,.metric,.product,.trust,.summary{border:1px solid rgba(255,255,255,.1);background:rgba(255,255,255,.06);border-radius:var(--radius);padding:18px}.search-card{display:grid;grid-template-columns:1fr 170px auto;gap:10px;margin-top:28px}.search-card input,.search-card select{border:0;outline:0;border-radius:16px;background:rgba(6,16,28,.72);color:var(--text);padding:12px}.hero-card{min-height:430px;border:1px solid rgba(255,255,255,.12);border-radius:34px;background:linear-gradient(160deg,rgba(16,36,62,.98),rgba(13,27,47,.78));box-shadow:var(--shadow);overflow:hidden;position:relative}.circuit{position:absolute;inset:0;opacity:.22;background-image:linear-gradient(90deg,rgba(61,242,194,.5) 1px,transparent 1px),linear-gradient(rgba(96,165,250,.5) 1px,transparent 1px);background-size:42px 42px}.chip{position:relative;margin:76px auto 20px;width:220px;height:220px;border-radius:34px;background:linear-gradient(135deg,#0b1323,#183759);border:2px solid rgba(61,242,194,.55);display:grid;place-items:center;box-shadow:inset 0 0 45px rgba(61,242,194,.12),0 25px 60px rgba(0,0,0,.35)}.chip:before,.chip:after{content:"";position:absolute;inset:-18px;border:3px dashed rgba(96,165,250,.35);border-radius:46px}.chip:after{inset:32px;border-color:rgba(61,242,194,.5);border-style:solid}.chip strong{font-size:28px;z-index:1}.metric-grid,.products,.trust-grid{display:grid;gap:18px}.metric-grid{grid-template-columns:repeat(3,1fr);margin-top:25px}.metric strong{display:block;font-size:25px}.section{padding:36px 0}.section-head{display:flex;align-items:end;justify-content:space-between;gap:20px;margin-bottom:18px}.section h2{font-size:clamp(28px,4vw,42px);margin:0}.products{grid-template-columns:repeat(3,1fr)}.product{position:relative;transition:.2s transform,.2s border-color}.product:hover{transform:translateY(-6px);border-color:rgba(61,242,194,.45)}.badge{position:absolute;top:14px;right:14px;font-size:12px;border-radius:999px;padding:5px 10px;background:rgba(251,191,36,.13);color:var(--warn)}.part-art{height:150px;border-radius:20px;background:linear-gradient(135deg,rgba(61,242,194,.18),rgba(96,165,250,.22));display:grid;place-items:center;margin-bottom:16px;font-size:54px}.product h3{margin:0 0 8px}.meta,.price{display:flex;justify-content:space-between;gap:10px}.meta{color:var(--muted);font-size:13px}.price{align-items:center;margin-top:16px}.price strong{font-size:20px;color:var(--brand)}.add{border:0;border-radius:14px;padding:9px 12px;background:rgba(61,242,194,.14);color:var(--brand);cursor:pointer}.checkout{display:grid;grid-template-columns:1.1fr .9fr;gap:18px}.trust-grid{grid-template-columns:repeat(3,1fr)}.trust b,.summary b{color:var(--brand)}.summary ul{margin:0;padding-right:20px;color:var(--muted)}footer{padding:30px 0 44px;color:var(--muted);border-top:1px solid rgba(255,255,255,.08);margin-top:40px}@media(max-width:900px){.hero,.checkout{grid-template-columns:1fr}.products{grid-template-columns:repeat(2,1fr)}.search-card{grid-template-columns:1fr}.nav-links{display:none}}@media(max-width:560px){.products,.metric-grid,.trust-grid{grid-template-columns:1fr}.hero-card{min-height:330px}.chip{width:170px;height:170px}}
  </style>
</head>
<body>
  <header class="nav"><div class="shell nav-inner"><a class="brand" href="#top"><span class="logo">⚡</span><span>ElectroPart</span></a><nav class="nav-links"><a href="#products">قطعات</a><a href="#security">امنیت خرید</a><a href="#cart">سبد</a></nav><a class="pill" href="#cart">سبد خرید <?php echo e($cartCount); ?></a></div></header>
  <main id="top" class="shell">
    <section class="hero"><div><span class="eyebrow">ارسال سریع، اصالت کالا و قیمت شفاف</span><h1>فروشگاه کامل قطعات الکترونیکی برای سازندگان حرفه‌ای</h1><p>یک نمونه PHP امن، سریع و واکنش‌گرا با جستجو، فیلتر دسته، افزودن به سبد خرید و آماده اتصال به پرداخت.</p><form class="search-card" action="#products" method="get"><input aria-label="جستجوی قطعات" name="q" value="<?php echo e($query); ?>" placeholder="مثلاً Arduino Nano، سنسور دما، مقاومت 10K"><select name="category" aria-label="دسته‌بندی"><?php foreach ($categories as $item) : ?><option value="<?php echo e($item); ?>" <?php echo $item === $category ? 'selected' : ''; ?>><?php echo e($item); ?></option><?php endforeach; ?></select><button class="primary" type="submit">جستجو</button></form><div class="metric-grid"><div class="metric"><strong>۱۲k+</strong><span>قطعه موجود</span></div><div class="metric"><strong>۹۹٪</strong><span>تحویل به‌موقع</span></div><div class="metric"><strong>۲۴/۷</strong><span>مشاوره فنی</span></div></div></div><div class="hero-card" aria-hidden="true"><div class="circuit"></div><div class="chip"><strong>IoT Ready</strong></div></div></section>
    <section class="section" id="products"><div class="section-head"><div><h2>کاتالوگ قطعات</h2><p><?php echo count($visibleProducts); ?> محصول مطابق فیلتر فعلی نمایش داده می‌شود.</p></div></div><div class="products"><?php foreach ($visibleProducts as $product) : ?><article class="product"><span class="badge"><?php echo e($product['badge']); ?></span><div class="part-art"><?php echo e($product['icon']); ?></div><h3><?php echo e($product['name']); ?></h3><p class="muted"><?php echo e($product['description']); ?></p><div class="meta"><span><?php echo e($product['category']); ?></span><span><?php echo e($product['stock']); ?> عدد موجود</span></div><div class="price"><strong><?php echo e(toman($product['price'])); ?></strong><form method="post"><input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>"><input type="hidden" name="product_id" value="<?php echo e($product['id']); ?>"><button class="add" type="submit">افزودن</button></form></div></article><?php endforeach; ?></div></section>
    <section class="section checkout" id="security"><div class="summary"><h2>امنیت و بهینه‌سازی</h2><ul><li>توکن CSRF برای عملیات سبد خرید و escaping خروجی‌ها.</li><li>CSP nonce-based بدون `unsafe-inline` برای اسکریپت و استایل پویا.</li><li>بدون CDN خارجی، مناسب بارگذاری سریع و کاهش ریسک زنجیره تأمین.</li></ul></div><aside class="summary" id="cart"><h2>خلاصه سبد خرید</h2><p>تعداد آیتم‌ها: <b><?php echo e($cartCount); ?></b></p><p>مبلغ تقریبی: <b><?php echo e(toman($cartTotal)); ?></b></p><p class="muted">مرحله بعدی می‌تواند اتصال به درگاه پرداخت، پنل مدیریت موجودی و ثبت سفارش باشد.</p></aside></section>
    <section class="section trust-grid"><div class="trust"><b>اصالت کالا</b><p>ثبت سریال و امکان مرجوعی کنترل‌شده.</p></div><div class="trust"><b>مشاوره فنی</b><p>پیشنهاد قطعات سازگار با پروژه.</p></div><div class="trust"><b>ارسال سریع</b><p>اولویت‌بندی سفارش‌های کارگاهی و صنعتی.</p></div></section>
  </main>
  <footer><div class="shell">© 2026 ElectroPart — نمونه کامل فروشگاه قطعات الکترونیکی.</div></footer>
</body>
</html>
