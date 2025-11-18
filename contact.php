<?php
include ("PHPMailer/PHPMailer/src/Exception.php");
include ("PHPMailer/PHPMailer/src/OAuth.php");
include ("PHPMailer/PHPMailer/src/POP3.php");
include ("PHPMailer/PHPMailer/src/PHPMailer.php");
include ("PHPMailer/PHPMailer/src/SMTP.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
?>
<div id="contact" class="tm-page-content">
    <div class="tm-black-bg tm-contact-text-container">
        <h2 class="tm-text-primary">Liên hệ với chúng tôi</h2>
        <p>Chúng tôi luôn lắng nghe và tiếp nhận ý kiến của khách hàng. Nếu bạn có bất kỳ khúc mắc gì, đừng ngần ngại gửi lời nhắn đến cho chúng tôi tại đây.</p>
    </div>
    <div class="tm-black-bg tm-contact-form-container tm-align-right">
        <form action="" method="POST" id="contact-form">
            <div class="tm-form-group">
                <input type="text" name="name" class="tm-form-control" placeholder="Name" required />
            </div>
            <div class="tm-form-group">
                <input type="email" name="email" class="tm-form-control" placeholder="Email" required />
            </div>
            <div class="tm-form-group tm-mb-30">
                <textarea rows="6" name="message" class="tm-form-control" placeholder="Message" required ></textarea>
            </div>
            <div>
            <input type="submit" name="send" value="Gửi">
            </div>  
        </form>
    </div>
</div>


<?php
if (isset($_POST['send']) && $_POST['send']) {
    // Lấy dữ liệu từ form
    $fullname = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';

    //Kiểm tra dữ liệu hợp lệ
    if (empty($fullname) || empty($email) || empty($message)) {
        echo "<script>alert('Vui lòng điền đầy đủ thông tin!'); window.history.back();</script>";
        exit();
    }

$mail = new PHPMailer(true);
try {
    $mail->SMTPDebug = 0; // Set Mailer để sử dụng SMTP
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com'; // Máy chủ gửi Mail
    $mail->SMTPAuth = true;
    $mail->Username = 'quangkhai16122004@gmail.com';
    $mail->Password = 'klnv mapg ozco egwt';
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;
    $mail->CharSet = 'UTF-8';
    $mail->setFrom($email,$fullname);
    $mail->addAddress('qnkhai1612@gmail.com', 'Quang Khai');
    $mail->isHTML(true);
    $mail->Subject = 'Liên hệ từ khách hàng: '.$fullname;
    $mail->Body = '
            <p><strong>Họ và tên:</strong> '.$fullname.'</p>
            <p><strong>Email:</strong> '.$email.'</p>
            <p><strong>Nội dung:</strong> '.$message.'</p>
        ';
    $mail->send();
    echo "<script>alert('Cảm ơn bạn đã liên hệ với chúng tôi!'); window.location.href='home.php';</script>";
    } catch (Exception $e) {
        echo "<script>alert('Gửi email thất bại: " . $mail->ErrorInfo . "'); window.history.back();</script>";
    }
  }
?>
