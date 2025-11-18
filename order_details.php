<div id="order_details" class="tm-page-content">
<?php
    include ('C:\xampp\htdocs\admin_cafe\connect.php');

    if (!isset($_SESSION['iduser'])) {
        die("Vui lòng đăng nhập để xem đơn hàng.");
    }

    $id_user = $_SESSION['iduser'];

    // Lấy tổng số đơn hàng để đánh số ngược
    $sql_count = "SELECT COUNT(*) AS total FROM orders1 WHERE id_user = $id_user";
    $result_count = $conn->query($sql_count);
    $row_count = $result_count->fetch_assoc();
    $tong_don_hang = $row_count['total'];

    // Truy vấn đơn hàng
    $sql_orders = "SELECT * FROM orders1 WHERE id_user = $id_user ORDER BY id DESC";
    $result_orders = $conn->query($sql_orders);

    // Bắt đầu đếm ngược từ tổng số đơn hàng
    $stt_donhang = $tong_don_hang;
?>

<h2>Danh Sách Đơn Hàng Của Bạn</h2>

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
</div>
