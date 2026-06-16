<?php
session_start();
require_once 'config.php';

if (isset($_POST['login'])) {
    $username = htmlspecialchars(trim($_POST['username']));
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Connexion réussie
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nomfr'] = $user['nomfr'];
        $_SESSION['prenofr'] = $user['prenofr'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['wilaya'] = $user['wilaya'];
        $_SESSION['grade'] = $user['grade'];
        $_SESSION['matiere'] = $user['matiere'];

        header("Location: dashboard.php");
        exit;
    } else {
        $_SESSION['error'] = "اسم المستخدم او كلمة السر خاطئة";
    }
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

        <img src="images\logo-icon.png" alt="العلم الوطني" width="60" height="60"> <p class="typewriter">المنصة الرقمية للتوظيف وزارة التربية الوطنية </p><img src="images\logo-icon.png" alt="العلم الوطني" width="60" height="60">
      </div>


      
      <div class="tab">
         
         <div class="form-container">
    <h2>الدخول الى حسابي</h2>

    <?php
        if (isset($_SESSION['error'])) {
            echo "<p class='error'>{$_SESSION['error']}</p>";
            unset($_SESSION['error']);
        }
        ?>
    <form action="login.php" method="POST">
      <div class="form-group">
        <label for="username">اسم المستخدم</label>
        <input type="text" id="name" name="username" placeholder="اسم المستخدم" required>
      </div>

      <div class="form-group">
        <label for="password">كلمة المرور</label>
        <input type="password" id="pass" name="password" placeholder="كلمة المرور" required>
      </div>

      <button type="submit"  class="submit-btn" name="login">الدخول الى حسابي</button>
      
    </form>
  </div>


      </div>


      <div class="footer-info">
         <p>كل الحقوق محفوظة - وزارة التربية الوطنية
      </div>

    </div>
    <div class="menu">
        <ul>
        <li class="profile"> <div class="img-box"> <img src="images\user.jpg" width="50" alt=""></div><h2></h2></li>
        <li><a class="active" href="index.html" a><p>الرئيسية</p><i class="fa fa-home"></i></a></li>
        <li><a href="#" a><p>الرزنامة</p><i class="fa fa-calendar"></i></a></li>
        <li><a href="register.php" a><p>التسجيل</p><i class="fa fa-user-plus"></i></a></li>
        <li><a href="login.php" a><p>حسابي</p><i class="fa fa-user"></i></a></li>
        
        <li class="log-out"><a href="#" a><p>تسجيل الخروج</p><i class="fa fa-sign-out"></i></a></i></li>
        </ul>
    </div>
</body>
</html>
