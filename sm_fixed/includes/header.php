<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Smart Meeting System</title>
<link rel="stylesheet" href="/assets/css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
<nav class="navbar">
  <div class="nav-brand">🏢 Smart<em>Meeting</em></div>
  <ul class="nav-links">
    <li><a href="/modules/booking/index.php"  <?=(strpos($_SERVER['REQUEST_URI'],'booking') !==false)?'class="active"':''?>>📅 Booking</a></li>
    <li><a href="/modules/ruangan/index.php"  <?=(strpos($_SERVER['REQUEST_URI'],'ruangan') !==false)?'class="active"':''?>>🏛️ Ruangan</a></li>
    <li><a href="/modules/karyawan/index.php" <?=(strpos($_SERVER['REQUEST_URI'],'karyawan')!==false)?'class="active"':''?>>👤 Karyawan</a></li>
    <li><a href="/logs.php"                   <?=(basename($_SERVER['PHP_SELF'])=='logs.php')       ?'class="active"':''?>>📋 Log</a></li>
  </ul>
</nav>
<div class="wrap">
