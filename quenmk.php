<?php
include ("PHPMailer/PHPMailer/src/Exception.php");
include ("PHPMailer/PHPMailer/src/OAuth.php");
include ("PHPMailer/PHPMailer/src/POP3.php");
include ("PHPMailer/PHPMailer/src/PHPMailer.php");
include ("PHPMailer/PHPMailer/src/SMTP.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

?>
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
    .login-container input[type="email"] {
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
    <h2>Điền thông tin</h2>
    <form method="POST">
     <input type="text" name="username" placeholder="Full Name" require />
      <input type="email" name="email" placeholder="Email" require />
      <input type="submit" name="txtsub_login" value="Lấy lại mật khẩu">
    </form>
  </div>

</body>
</html>

<?php
// session_start();
include ('C:\xampp\htdocs\admin_cafe\model_cafe.php'); // Chèn file kết nối database

if (isset($_POST['txtsub_login']) && $_POST['txtsub_login']) {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';

    if (empty($username) || empty($email)) {
        echo "<script>alert('Vui lòng nhập tên đăng nhập và email!'); window.history.back();</script>";
        exit();
    }

    // Truy vấn lấy mật khẩu từ username
    $stmt = $conn->prepare("SELECT password FROM user WHERE username = ?");
    if (!$stmt) {
        die("Lỗi truy vấn SQL: " . $conn->error);
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $password = $row['password']; // Lấy mật khẩu

        // Gửi email chứa mật khẩu
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'quangkhai16122004@gmail.com'; // Email gửi
            $mail->Password = 'klnv mapg ozco egwt'; // Mật khẩu App
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;
            $mail->CharSet = 'UTF-8';

            $mail->setFrom('quangkhai16122004@gmail.com', 'Hỗ trợ khách hàng');
            $mail->addAddress($email, $username);
            $mail->isHTML(true);
            $mail->Subject = 'Khôi phục mật khẩu';
            $mail->Body = "Xin chào <b>$username</b>,<br>Mật khẩu của bạn là: <b>$password</b>.<br>Vui lòng đổi mật khẩu ngay sau khi đăng nhập.";

            $mail->send();
            echo "<script>alert('Mật khẩu đã được gửi về email của bạn!'); window.location.href='login.php';</script>";
        } catch (Exception $e) {
            echo "<script>alert('Gửi email thất bại: " . $mail->ErrorInfo . "'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Tên đăng nhập không đúng! Vui lòng kiểm tra lại.'); window.history.back();</script>";
    }
}
?>
