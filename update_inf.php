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
  <?php
    include('C:\xampp\htdocs\admin_cafe\model_cafe.php');
                $get_data=new data();
                $select_contact=$get_data->select_user_id($_GET['id']);
                foreach($select_contact as $se_con)
                ?>
  <div class="login-container">
    <h2>Đổi ảnh đại diện</h2>
    <form method="POST" enctype="multipart/form-data">
    <p> <b>Ảnh hiện tại:</b><br><img src="../cafe_php/<?php echo $se_con['avatar'] ?>" height="70%" width="70%"></p>
    <label>Chọn một ảnh đại diện mới</label>
    <input type="file" name="txtanh" placeholder="Ảnh" required>
    <input type="submit" name="txtsub_login" value="Đổi ảnh đại diện">
    </form>
  </div>

</body>
</html>

<?php
$id = $_GET['id'];
if (isset($_POST['txtsub_login']) && $_POST['txtsub_login']) {
    if (isset($_FILES['txtanh']) && $_FILES['txtanh']['error'] == 0) {
        $target_dir = "upload1/";
        $file_name = basename($_FILES["txtanh"]["name"]);
        $target_file = $target_dir . time() . "_" . $file_name; // để tránh trùng tên

        // Di chuyển file vào thư mục upload1
        if (move_uploaded_file($_FILES["txtanh"]["tmp_name"], "../cafe_php/" . $target_file)) {
            // Gọi hàm cập nhật avatar
            if ($get_data->update_ava($id, $target_file)) {
                echo "<script>
                    alert('Đổi ảnh đại diện thành công!');
                    window.location.href = 'inf.php?id=$id';
                </script>";
            } else {
                echo "<script>alert('Lỗi khi cập nhật ảnh đại diện trong CSDL!');</script>";
            }
        } else {
            echo "<script>alert('Lỗi khi upload ảnh!');</script>";
        }
    } else {
        echo "<script>alert('Vui lòng chọn một ảnh hợp lệ!');</script>";
    }
}
?>

