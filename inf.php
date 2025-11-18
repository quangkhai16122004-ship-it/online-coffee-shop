<?php
    include('C:\xampp\htdocs\admin_cafe\model_cafe.php');    
?>
<?php
    $get_data=new data();
    $select_contact=$get_data->select_user_id($_GET['id']);
    foreach($select_contact as $se_con)
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Thông Tin Tài Khoản</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
        font-family: Arial, sans-serif;
    }
    th, td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: center;
        vertical-align: middle;
    }
    th {
        background-color: #f2f2f2;
        font-weight: bold;
    }
    tr:nth-child(even) {
        background-color: #f9f9f9;
    }
    tr:hover {
        background-color: #f1f1f1;
    }
    img {
        max-width: 80px;
        height: auto;
        display: block;
        margin: 0 auto;
    }
    /* Style for video background */
    #tm-video {
        position: fixed;
        right: 0;
        bottom: 0;
        min-width: 100%;
        min-height: 100%;
        width: auto;
        height: auto;
        z-index: -1;
        object-fit: cover;
    }
    .content-overlay {
        position: relative;
        z-index: 1;
    }
  </style>
</head>

<body>
  <!-- Video Background -->
  <video autoplay muted loop id="tm-video">
    <source src="video/wave-cafe-video-bg.mp4" type="video/mp4">
  </video>
  
  <!-- Content Overlay -->
  <div class="content-overlay flex flex-col items-center justify-start pt-10 px-4">
    <!-- Card chính -->
    <div class="bg-white bg-opacity-90 p-6 rounded-2xl shadow-xl w-full max-w-sm text-center mb-6">
      <img src="../cafe_php/<?php echo $se_con['avatar'] ?>" alt="Avatar" class="w-24 h-24 rounded-full mx-auto mb-4 border-4 border-teal-500">
      <h2 class="text-xl font-semibold text-teal-700"><?php echo $se_con['username'] ?></h2>
      <p class="text-gray-600">📍<?php echo $se_con['address'] ?></p>
      <p class="mt-2 text-sm text-gray-700">🎖 <strong>Thành viên bạc</strong></p>
      <p class="text-sm text-yellow-600">⭐ Tổng điểm: <strong>250 điểm</strong></p>
    </div>
    <div class="mt-4 flex justify-center">
      <a href="home.php" class="px-4 py-2 bg-cyan-600 text-white rounded-lg hover:bg-cyan-700 transition">
        🏠 Về trang chủ
      </a>
    </div>

    <!-- Accordion Tabs -->
    <div class="w-full max-w-2xl space-y-4" style="padding-top: 10px;">

      <!-- Lịch sử đơn hàng -->
       <?php
        $id_user=$_GET['id'];
       ?>
      <details class="bg-white bg-opacity-90 p-4 rounded-xl shadow">
        <summary class="cursor-pointer font-semibold text-teal-700">📦 Lịch sử đơn hàng gần đây</summary>
        <ul class="mt-2 text-gray-700 text-sm space-y-1">
        <?php
            // Lấy tổng số đơn hàng để đánh số ngược
            $sql_count = "SELECT COUNT(*) AS total FROM orders1 WHERE id_user = $id_user";
            $result_count = $conn->query($sql_count);
            $row_count = $result_count->fetch_assoc();
            $tong_don_hang = $row_count['total'];

            // Truy vấn đơn hàng
            $sql_orders = "SELECT * FROM orders1 WHERE id_user = $id_user ORDER BY id DESC limit 3";
            $result_orders = $conn->query($sql_orders);

            // Bắt đầu đếm ngược từ tổng số đơn hàng
            $stt_donhang = $tong_don_hang;
            ?>

            <b><h2 style="text-align: center;">Danh sách 3 đơn hàng gần nhất của bạn</h2></b>

            <?php 
            while ($order = $result_orders->fetch_assoc()) { 
            $id_order = $order['id'];

            // Lấy danh sách sản phẩm trong đơn hàng
            $sql_details = "SELECT * FROM order_details WHERE id_order = $id_order";
            $result_details = $conn->query($sql_details);
            ?>

            <h3 style="text-align: center; margin-top: 20px;">Đơn hàng #<?php echo $stt_donhang--; ?></h3>
            <p style="text-align: center;">
            Họ tên: <b><?php echo $order['hoten']; ?></b> | 
            Địa chỉ: <b><?php echo $order['diachi']; ?></b> | 
            SĐT: <b><?php echo $order['sdt']; ?></b> | 
            Email: <b><?php echo $order['email']; ?></b> | 
            Tổng tiền: <b><?php echo number_format($order['thanhtien'], 0, ',', '.'); ?> VNĐ</b>
            </p>

            <table>
            <tr>
                <th>STT</th>
                <th>Hình ảnh</th>
                <th>Tên sản phẩm</th>
                <th>Đơn giá</th>
                <th>Số lượng</th>
                <th>Thành tiền</th>
            </tr>
            <?php 
            $j = 1;
            while ($row = $result_details->fetch_assoc()) { 
                $thanhtien = $row['dongia'] * $row['soluong'];
            ?>
            <tr>
                <td><?php echo $j++; ?></td>
                <td><img src="../admin_cafe/<?php echo $row['hinh']; ?>" width="80"></td>
                <td><?php echo $row['tensp']; ?></td>
                <td><?php echo number_format($row['dongia'], 0, ',', '.'); ?> VNĐ</td>
                <td><?php echo $row['soluong']; ?></td>
                <td><?php echo number_format($thanhtien, 0, ',', '.'); ?> VNĐ</td>
            </tr>
            <?php } ?>
            </table>

            <?php } ?>
        </ul>
      </details>

      <!-- Ưu đãi -->
      <details class="bg-white bg-opacity-90 p-4 rounded-xl shadow">
        <summary class="cursor-pointer font-semibold text-teal-700">🎁 Ưu đãi dành riêng</summary>
        <ul class="mt-2 text-gray-700 text-sm space-y-1">
          <li>🎉 Tặng 1 ly trà khi mua 2 ly Cafe trong tuần này</li>
          <li>🎂 Giảm 20% cho đơn từ 100.000đ vào sinh nhật bạn</li>
        </ul>
      </details>

      <!-- Tích điểm -->
      <details class="bg-white bg-opacity-90 p-4 rounded-xl shadow">
        <summary class="cursor-pointer font-semibold text-teal-700">🔄 Tích điểm & Xếp hạng</summary>
        <div class="mt-2 text-gray-700 text-sm">
          <p>Bạn đang là: <strong>Thành viên bạc</strong></p>
          <p>Tích thêm <strong>150 điểm</strong> để lên <strong>Thành viên vàng</strong></p>
          <a href="#" class="text-teal-600 underline">🔗 Xem chi tiết chương trình thành viên</a>
        </div>
      </details>

      <!-- Cài đặt tài khoản -->
      <details class="bg-white bg-opacity-90 p-4 rounded-xl shadow">
        <summary class="cursor-pointer font-semibold text-teal-700">⚙️ Cài đặt tài khoản</summary>
        <ul class="mt-2 text-gray-700 text-sm space-y-1">
          <u><a href="change_password.php?id=<?php echo $_GET['id']; ?>"><li>Thay đổi mật khẩu</li></a></u>
          <u><a href="update_inf.php?id=<?php echo $_GET['id']; ?>"><li>Thay đổi ảnh đại diện</li></a></u>
          <li>Quản lý địa chỉ nhận hàng</li>
          <li>Cài đặt thông báo đơn hàng</li>
        </ul>
      </details>
    </div>
  </div>
</body>
</html>