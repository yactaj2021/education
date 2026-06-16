<?php
//session_start();
require_once 'config.php';

if (isset($_POST['register'])) {
    $username = htmlspecialchars(trim($_POST['username']));
    $email = trim($_POST['email']);
    $password = htmlspecialchars($_POST['password']);
    $confirm = htmlspecialchars($_POST['confpassword']);
    $nomfr = htmlspecialchars(trim($_POST['nomfr']));
    $prenofr = htmlspecialchars(trim($_POST['prenofr']));
    $wilaya = htmlspecialchars(trim($_POST['wilc']));
    $commune = htmlspecialchars(trim($_POST['comc']));
    $grade = htmlspecialchars(trim($_POST['grade']));
    $matiere = htmlspecialchars(trim($_POST['matiere']));

    // Validation simple
    if ($password !== $confirm) {
        $_SESSION['error'] = "Les mots de passe ne correspondent pas.";
    } else {
        // Vérifie si l'utilisateur existe déjà
        $check = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $check->execute([$username, $email]);

        if ($check->rowCount() > 0) {
            $_SESSION['error'] = "Nom d'utilisateur ou email déjà utilisé.";
        } else {
            // Hash du mot de passe
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            // Insertion
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password,nomfr,prenofr,wilaya,commune,grade,matiere) VALUES (?,?,?,?, ?, ?, ?, ?, ?)");
            $stmt->execute([$username, $email, $hashed,$nomfr,$prenofr,$wilaya,$commune,$grade,$matiere]);

            $_SESSION['success'] = "Inscription réussie. Vous pouvez maintenant vous connecter.";
            header("Location: login.php");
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <title>Platforme -Yacine-</title>
</head>
<body onload="initialise()">
    <div class="content">
      <div class="title-info">

        <img src="images\logo-icon.png" alt="العلم الوطني" width="60" height="60"> <p class="typewriter">المنصة الرقمية للتوظيف وزارة التربية الوطنية </p><img src="images\logo-icon.png" alt="العلم الوطني" width="60" height="60">
      </div>

      
      <div class="tab">
  

         <div class="form-container">
    <h2>التسجيل في المنصة</h2>

    <?php
    if (isset($_SESSION['error'])) {
        echo "<p class='error'>{$_SESSION['error']}</p>";
        unset($_SESSION['error']);
    }
    ?>
    <form action="register.php" method="POST">
      <div class="step">
      <div class="demi1">
      
      <div class="form-group">
        <label for="email">الايمايل</label>
        <input type="email" id="email" name="email" placeholder="الايميل" required>
      </div>

      
      <div class="form-group">
        <label for="confpassword">تاكيد كلمة المرور</label>
        <input type="password" id="confpass" name="confpassword" placeholder="تاكيد كلمة المرور" required>
      </div>
      <div class="form-group">
        <label for="comc">بلدية الترشح </label>
        <input type="hidden" id="comc" name="comc" placeholder="بلدية الترشح"  required>
           <div class="sel" name="lic" id="lic"> </div>

      </div>
      
      <div class="form-group">
        <label for="prenofr">الاسم بالفرنسية</label>
        <input type="text" id="name" name="prenofr" placeholder="الاسم بالفرنسية" required>
      </div>
         <div class="form-group">
        <label for="matiere">مادة الترشح</label>
        <input type="text" id="matiere" name="matiere" placeholder="مادة الترشح" required>
      </div>
           </div>
           
      <div class="demi2">
        <div class="form-group">
        <label for="username">اسم المستخدم</label>
        <input type="text" id="name" name="username" placeholder="اسم المستخدم" required>
      </div>
      <div class="form-group">
        <label for="password">كلمة المرور</label>
        <input type="password" id="pass" name="password" placeholder="كلمة المرور" required>
      </div>

      <div class="form-group">
        <label for="wilc">ولاية الترشح </label>
        <input type="hidden" id="wilc" name="wilc" placeholder="ولاية الترشح"  required>
           <div class="sel" name="liw" id="liw"> </div>

      </div>
      <div class="form-group">
        <label for="nomfr">اللقب بالفرنسية</label>
        <input type="text" id="nomfr" name="nomfr" placeholder="اللقب بالفرنسية" required>
      </div>
      <div class="form-group">
        <label for="grade">رتبة الترشح</label>
        <select class="sel" id="selgra">
          <option value="اختر الرتبة">اختر الرتبة</option>
          <option value="استاذ تعليم ثانوي">استاذ تعليم ثانوي</option>
          <option value="استاذ تعليم متوسط">استاذ تعليم متوسط</option>
          <option value="استاذ تعليم ابتدائي">استاذ تعليم ابتدائي</option>
        </select>
        <input type="hidden" id="grade" name="grade" placeholder="رتبة الترشح" required>
      </div>
      
      
      
         </div>
         </div>
      <button type="submit"  class="submit-btn" name="register">تاكيد المعلومات</button>
      
    </form>
             <p class="reg">هل لديك حساب ؟ <a class="reg" href="login.php">تسجيل الدخول</a></p>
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
        <li><a href="#" a><p>التسجيل</p><i class="fa fa-user-plus"></i></a></li>
        <li><a href="login.php" a><p>حسابي</p><i class="fa fa-user"></i></a></li>
        
        <li class="log-out"><a href="#" a><p>تسجيل الخروج</p><i class="fa fa-sign-out"></i></a></i></li>
        </ul>
    </div>
    <script src="script.js"></script>
</body>
</html>
