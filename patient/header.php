<?php
if (session_status() == PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?php echo isset($page_title) ? htmlspecialchars($page_title) : 'Patient'; ?></title>
  <link rel="stylesheet" href="/blooddoner/vendor/bootstrap.min.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/blooddoner/assets/css/style.css">
  <style>
    body { padding-top: 70px; }
  </style>
</head>
<body>
<?php
// header content (navbar included separately)
?>
