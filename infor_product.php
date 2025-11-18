<?php 
  session_start();
  ob_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Chi tiết sản phẩm</title>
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

    .product-container {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: rgba(0, 0, 0, 0.6);
    padding: 40px 60px;
    border-radius: 16px;
    box-shadow: 0 0 25px rgba(0, 0, 0, 0.85);
    width: 600px; /* tăng chiều rộng */
    max-width: 90vw; /* đảm bảo hiển thị tốt trên thiết bị nhỏ */
    text-align: center; /* chuyển từ center sang left để dễ đọc */
    }



    .product-container img {
      max-width: 100%;
      height: auto;
      border-radius: 8px;
      margin-bottom: 15px;
    }

    .product-container h2 {
    font-size: 28px;
    margin-bottom: 15px;
    }

    .product-container p {
    font-size: 18px;
    line-height: 1.5;
    }

    .product-container input[type="number"] {
    padding: 8px;
    font-size: 16px;
    width: 80px;
    }


    .product-container input[type="submit"] {
      margin-top: 10px;
      padding: 10px 20px;
      border: none;
      background-color: #00cccc;
      color: #fff;
      border-radius: 8px;
      cursor: pointer;
    }

    .product-container input[type="submit"]:hover {
      background-color: #009999;
    }
  </style>
</head>
<body>

<video autoplay muted loop id="tm-video">
  <source src="video/wave-cafe-video-bg.mp4" type="video/mp4">
</video>

<?php
  include('C:\xampp\htdocs\admin_cafe\model_cafe.php'); 
  $get_data = new data();
  $select_contact = $get_data->select_id($_GET['inf']);
  foreach($select_contact as $se_con):
?>

<div class="product-container">
  <img src="../admin_cafe/<?php echo $se_con['anh'] ?>" alt="Product Image">
  <h2><?php echo $se_con['ten'] ?></h2>
  <p>Thể loại: <?php echo $se_con['theloai'] ?></p>
  <p>Số lượng còn lại: <?php echo $se_con['soluong'] ?></p>
  <p>Giá bán: <?php echo $se_con['gia'] ?> VND</p>
  <p>Mô tả: <?php echo $se_con['mota'] ?></p>
  
  <form action="home.php" method="post">
    <p><input type="number" name="soluong" min="1" max="100" value="1"></p>
    <p><input type="submit" name="addcart" value="THÊM VÀO GIỎ HÀNG"></p>
    <input type="hidden" name="ten" value="<?php echo $se_con['ten'] ?>">
    <input type="hidden" name="gia" value="<?php echo $se_con['gia'] ?>">
    <input type="hidden" name="hinh" value="<?php echo $se_con['anh'] ?>">
  </form>
</div>

<?php endforeach; ?>
</body>
</html>
