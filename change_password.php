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
    <h2>Đổi mật khẩu</h2>
    <form method="POST">
      <input type="password" name="txtpass" placeholder="Mật khẩu hiện tại" required>
      <input type="password" name="txtnewpass" placeholder="Mật khẩu mới" required>
      <input type="password" name="txtrenewpass" placeholder="Nhập lại mật khẩu mới" required>
      <input type="submit" name="txtsub_login" value="Đổi mật khẩu">
    </form>
  </div>

</body>
</html>

<?php
$id=$_GET['id'];
if (isset($_POST['txtsub_login']) && $_POST['txtsub_login']) {
    $pass = $_POST['txtpass'];
    $newpass = $_POST['txtnewpass'];
    $renewpass = $_POST['txtrenewpass'];
    
    include ('C:\xampp\htdocs\admin_cafe\model_cafe.php');
    $get_data = new data();
    $db_pass = $get_data->check_pass($id);
    
    // Kiểm tra mật khẩu hiện tại (dùng password_verify nếu đã hash)
    if ($db_pass == $pass) { // Nếu mật khẩu chưa hash
    // if (password_verify($pass, $db_pass)) { // Nếu mật khẩu đã hash
        
        // Kiểm tra mật khẩu mới
        if ($newpass != $renewpass) {
            echo "<script>alert('Mật khẩu mới không khớp!');</script>";
        } else {
            // Cập nhật mật khẩu mới
            // $hashed_password = password_hash($newpass, PASSWORD_DEFAULT);
            if ($get_data->update_password($id, $newpass)) { // hoặc $hashed_password nếu dùng hash
                echo "<script>
                alert('Đổi mật khẩu thành công!');
                window.location.href = 'inf.php?id=$id';
            </script>";
            } else {
                echo "<script>alert('Lỗi khi cập nhật mật khẩu!');</script>";
            }
        }
    } else {
        echo "<script>alert('Mật khẩu hiện tại không đúng!');</script>";
    }
}
?>
