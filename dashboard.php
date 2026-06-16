<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <title>Platforme -Yacine-</title>
</head>
<body>
    <div class="content">
      <div class="title-info">
        <div class="gauche">
        <img src="images\logo-icon.png" alt="العلم الوطني" width="60" height="60"><a href="logout.php" class="logout">تسجيل الخروج</a></div> <p class="typewriter">المنصة الرقمية للتوظيف وزارة التربية الوطنية </p><img src="images\logo-icon.png" alt="العلم الوطني" width="60" height="60">
     
    </div>

      

      <div class="tab">
         <div class="tab-container">
    <p class="bienvenue">!<?php echo($_SESSION['nomfr'].'  '.$_SESSION['prenofr']) ?> : مرحبا بك</p>
    <p class="bienvenue">انت الان متصل</p>
    <p class="bienvenue"><?php echo($_SESSION['email']) ?> </p>
        
<table>
  <tr>
    <th>الايمايل </th>
    <th>الاسم</th>
    <th>اللقب</th>
  </tr>
  <tr>
    <td><?php echo($_SESSION['email']) ?></td>
    <td><?php echo($_SESSION['prenofr']) ?></td>
    <td><?php echo($_SESSION['nomfr']) ?></td>
  </tr>
  <tr>
    <th>مديرية التربية </th>
    <th>الرتبة</th>
    <th>المادة</th>
  </tr>
  <tr>
    <td><?php echo($_SESSION['wilaya']) ?></td>
    <td><?php echo($_SESSION['grade']) ?></td>
    <td><?php echo($_SESSION['matiere']) ?></td>
  </tr>
</table>
</div>

     
      </div>


      <div class="footer-info">
         <p>كل الحقوق محفوظة - وزارة التربية الوطنية
      </div>

    </div>
    <div class="menu">
        <ul>
        <li class="profile"> <div class="img-box"> <img src="images\user.jpg" width="50" alt=""></div><h2><?php echo($_SESSION['username']) ?></h2></li>
        <li><a class="active" href="#" a><p>الرئيسية</p><i class="fa fa-home"></i></a></li>
        <li><a href="#" a><p>الرزنامة</p><i class="fa fa-calendar"></i></a></li>
        <li><a href="#" a><p>التسجيل</p><i class="fa fa-user-plus"></i></a></li>
        <li><a href="login.php" a><p>حسابي</p><i class="fa fa-user"></i></a></li>
        
        <li class="log-out"><a href="logout.php" a><p>تسجيل الخروج</p><i class="fa fa-sign-out"></i></a></i></li>
        </ul>
    </div>
</body>
</html>
