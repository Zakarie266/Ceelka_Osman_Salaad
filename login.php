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
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <link rel="stylesheet" href="dist/css/custom.css">
  <link rel="icon" href="dist/img/OsmanSalad.png">
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-card">
    <img src="dist/img/OsmanSalad.png" class="logo" alt="Logo">
    <h1><span>CEELKA BIYAHA</span> OSMAN SALAD</h1>
    <p class="sub">Water Billing System &mdash; sign in to continue</p>

    <form action="check_login.php" method="post" autocomplete="on">
      <div class="input-group mb-3">
        <input type="text" name="username" class="form-control" placeholder="Username" required autofocus autocomplete="username">
        <div class="input-group-append"><div class="input-group-text"><span class="fas fa-user"></span></div></div>
      </div>
      <div class="input-group mb-2">
        <input type="password" name="password" id="pw" class="form-control" placeholder="Password" required autocomplete="current-password">
        <div class="input-group-append"><div class="input-group-text toggle-pass" id="tp" title="Show / hide"><span class="fas fa-eye"></span></div></div>
      </div>
      <button type="submit" class="btn btn-primary btn-block btn-login"><i class="fas fa-sign-in-alt mr-1"></i> Login</button>
      <?php if ($error !== '') { ?><div class="login-error"><i class="fas fa-exclamation-circle mr-1"></i><?php echo $error; ?></div><?php } ?>
    </form>
    <div class="login-foot">&copy; <?php echo date('Y'); ?> Ceelka Biyaha Osman Salad</div>
  </div>
</div>
<script src="plugins/jquery/jquery.min.js"></script>
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
  $('#tp').on('click', function () {
    var i = $('#pw'), show = i.attr('type') === 'password';
    i.attr('type', show ? 'text' : 'password');
    $(this).find('span').toggleClass('fa-eye fa-eye-slash');
  });
</script>
</body>
</html>
