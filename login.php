<?php 
  session_start();
  ob_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Đăng nhập</title>
  <link rel="stylesheet" href="fontawesome/css/all.min.css">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400" rel="stylesheet" />
  <style>
    body, html {
      margin: 0;
      padding: 0;
      height: 100%;
      font-family: 'Open Sans', sans-serif;
      color: #fff;
    }

    #tm-video {
      position: fixed;
      right: 0;
      bottom: 0;
      min-width: 100%;
      min-height: 100%;
      z-index: -1;
    }

    .login-container {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background: rgba(0,0,0,0.6);
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0,0,0,0.7);
      width: 300px;
      text-align: center;
    }

    .login-container h2 {
      margin-bottom: 20px;
      color: #00cccc;
    }

    .login-container input[type="text"],
    .login-container input[type="password"] {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border: none;
      border-radius: 8px;
    }

    .login-container input[type="submit"] {
      background-color: #00cccc;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 8px;
      cursor: pointer;
      margin-top: 10px;
      width: 100%;
    }

    .login-container input[type="submit"]:hover {
      background-color: #008b8b;
    }
  </style>
</head>
<body>

  <video autoplay muted loop id="tm-video">
    <source src="video/wave-cafe-video-bg.mp4" type="video/mp4">
  </video>

  <div class="login-container">
    <h2>Đăng nhập</h2>
    <form method="POST">
      <input type="text" name="txtuser" placeholder="Tên đăng nhập" required>
      <input type="password" name="txtpass" placeholder="Mật khẩu" required>
      <input type="submit" name="txtsub_login" value="Đăng nhập">
    </form>
    <h4> <a href="quenmk.php">Quên mật khẩu</a></h4>
  </div>

</body>
</html>

<?php
if (isset($_POST['txtsub_login']) && $_POST['txtsub_login']) {
    $user = $_POST['txtuser'];
    $pass = $_POST['txtpass'];
    include ('C:\xampp\htdocs\admin_cafe\model_cafe.php');
    $get_data = new data();
    $kq = $get_data-> getuserinfo($user, $pass);

    if ($kq && count($kq) > 0) {
        $role = $kq[0]['role'];
        $_SESSION['role'] = $role;

        if ($role == 1) {
            header('Location: /admin_cafe/product_select.php');
            exit();
        } else {
            $_SESSION['iduser'] = $kq[0]['id_user'];
            $_SESSION['username'] = $kq[0]['username'];
            $_SESSION['address'] = $kq[0]['address'];
            $_SESSION['avatar'] = $kq[0]['avatar'];
            header('Location: home.php');
            exit();
        }
    } else {
        echo "<script>alert('Tên đăng nhập hoặc mật khẩu không đúng!');</script>";
    }
}
?>
