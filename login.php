<?php
$error = isset($_GET['error']) ? htmlspecialchars((string) $_GET['error'], ENT_QUOTES, 'UTF-8') : '';
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login | Ceelka Biyaha Osman Salad</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <?php include __DIR__ . "/libirary/tailwind.php"; ?>
  <link rel="stylesheet" href="dist/css/app.css">
  <link rel="icon" href="dist/img/OsmanSalad.png">
</head>
<body class="login-bg min-h-screen flex items-center justify-center">
<div class="w-full max-w-[410px] mx-4">
  <div class="px-8 pt-[2.2rem] pb-[1.6rem] text-center bg-white/[.97] rounded-[20px] shadow-[0_25px_60px_rgba(0,0,0,.35)]">
    <img src="dist/img/OsmanSalad.png" alt="Logo" class="w-[84px] h-[84px] mx-auto mb-4 rounded-full object-cover shadow-[0_0_0_5px_#e0f2fe,0_8px_20px_rgba(14,116,144,.35)]">
    <h1 class="m-0 text-[1.45rem] font-extrabold leading-[1.2] text-brand-900"><span class="text-brand-600">CEELKA BIYAHA</span> OSMAN SALAD</h1>
    <p class="mt-[.35rem] mb-6 text-[.92rem] text-muted">Water Billing System &mdash; sign in to continue</p>

    <form action="check_login.php" method="post" autocomplete="on">
      <div class="flex mb-4">
        <input type="text" name="username" class="ui-input h-[46px] flex-1 min-w-0 rounded-r-none border-r-0" placeholder="Username" required autofocus autocomplete="username">
        <div class="flex items-center px-3 text-muted bg-slate-50 border border-slate-300 rounded-r-[10px]"><span class="fas fa-user"></span></div>
      </div>
      <div class="flex mb-2">
        <input type="password" name="password" id="pw" class="ui-input h-[46px] flex-1 min-w-0 rounded-r-none border-r-0" placeholder="Password" required autocomplete="current-password">
        <div class="flex items-center px-3 text-muted bg-slate-50 border border-slate-300 rounded-r-[10px] cursor-pointer" id="tp" title="Show / hide"><span class="fas fa-eye"></span></div>
      </div>
      <button type="submit" class="ui-btn ui-btn-primary w-full h-[46px] mt-[.4rem] text-base"><i class="fas fa-sign-in-alt mr-1"></i> Login</button>
      <?php if ($error !== '') { ?><div class="mt-4 px-[.8rem] py-[.6rem] rounded-[10px] text-[.88rem] text-red-800 bg-red-100"><i class="fas fa-exclamation-circle mr-1"></i><?php echo $error; ?></div><?php } ?>
    </form>
    <div class="mt-[1.3rem] text-[.8rem] text-muted">&copy; <?php echo date('Y'); ?> Ceelka Biyaha Osman Salad</div>
  </div>
</div>
<script>
  (function () {
    var tp = document.getElementById('tp'), pw = document.getElementById('pw');
    tp.addEventListener('click', function () {
      var show = pw.type === 'password';
      pw.type = show ? 'text' : 'password';
      tp.firstElementChild.classList.toggle('fa-eye', !show);
      tp.firstElementChild.classList.toggle('fa-eye-slash', show);
    });
    window.addEventListener('load', function () { setTimeout(function () { document.documentElement.classList.remove('tw-wait'); }, 60); });
    if (!window.tailwind) { document.documentElement.classList.remove('tw-wait'); }
  })();
</script>
</body>
</html>
