<?php
    if(!isset($_SESSION['giohang'])) $_SESSION['giohang']=[];

    if (isset($_GET['delcart']) && $_GET['delcart'] == 1) 
    {
        unset($_SESSION['giohang']);
    }

    if (isset($_GET['delsp']) && $_GET['delsp'] >= 0)
    {
        array_splice($_SESSION['giohang'],$_GET['delsp'],1);
    }
    
    // lay dl tu form
    if(isset($_POST['addcart'])&&($_POST['addcart']))
    {
        $hinh=$_POST['hinh'];
        $tensp=$_POST['ten'];
        $gia=$_POST['gia'];
        $soluong=$_POST['soluong'];

        $flag=0; //ktra sanpham co trung trong gio hang k

        //ktra sp co trong gio hang hay k
        for ($i=0; $i <sizeof($_SESSION['giohang']) ; $i++) { 
            if($_SESSION['giohang'][$i][1]==$tensp)
            {
                $flag=1;//trung thi k can them moi
                $soluongnew=$soluong+$_SESSION['giohang'][$i][3];
                $_SESSION['giohang'][$i][3]=$soluongnew;
                break;
            }
        }

        //them sp voa gio hang nếu k trùng
        if($flag==0){
            $sp=[$hinh,$tensp,$gia,$soluong];
            $_SESSION['giohang'][]=$sp;
        }
    }

    function showgiohang(){
        if(isset($_SESSION['giohang'])&& is_array($_SESSION['giohang']))
        {
            $tong=0;
            for ($i=0; $i < sizeof($_SESSION['giohang']) ; $i++) 
            { 
                $tt=$_SESSION['giohang'][$i][2]*$_SESSION['giohang'][$i][3];
                $tong+=$tt;
                echo '<tr>
                        <td>'.($i+1).'</td>
                        <td><img src="../admin_cafe/'.$_SESSION['giohang'][$i][0].'" alt=""></td>
                        <td>'.$_SESSION['giohang'][$i][1].'</td>
                        <td>'.$_SESSION['giohang'][$i][2].'</td>
                        <td>'.$_SESSION['giohang'][$i][3].'</td>
                        <td><div>'.$tt.' </div></td>
                        <td>
                            <a href="home.php?delsp='.$i.'">Xóa</a>
                        </td>
                    </tr>';
            }
            echo '<tr>
                    <th colspan="5">Tổng giá trị đơn hàng</th>
                    <th id="cart-total">'.$tong.'</th>
                </tr>
                <tr>
                    <td colspan="6" style="text-align: center;">
                        <a href="home.php?delcart=1" class="cart-button">Xóa giỏ hàng</a>
                        <button type="submit" name="thanhtoan" class="cart-button">Thanh toán</button>
                    </td>
                </tr>
                ';
        }
    }
?>
<div id="cart" class="tm-page-content" style="padding-right: 10px;">
  <div class="cart-container" style="width: 1200px; margin: 0 auto;">
    <form method="POST">
      <h2 class="form-title">THÔNG TIN NHẬN HÀNG</h2>
      <table class="info-table">
        <tr>
          <td><label>Họ tên</label></td>
          <td><input type="text" name="txthoten"></td>
        </tr>
        <tr>
          <td><label>Địa chỉ</label></td>
          <td><input type="text" name="txtdiachi"></td>
        </tr>
        <tr>
          <td><label>SĐT</label></td>
          <td><input type="text" name="txtsdt"></td>
        </tr>
        <tr>
          <td><label>Email</label></td>
          <td><input type="email" name="txtmail"></td>
        </tr>
      </table>

      <h2 class="form-title">GIỎ HÀNG</h2>
      <table id="cart-table">
        <tr>
          <th>STT</th>
          <th>Hình</th>
          <th>Tên sản phẩm</th>
          <th>Đơn giá</th>
          <th>Số lượng</th>
          <th>Thành tiền</th>
          <th>Xóa</th>
        </tr>
        <?php
           showgiohang();
        ?>
      </table>
    </form>
  </div>
</div>
<?php
if(isset($_POST['thanhtoan'])) {
    include ('C:\xampp\htdocs\admin_cafe\connect.php'); // Kết nối CSDL

    // Lấy thông tin người mua
    $hoten = $_POST['txthoten'];
    $diachi = $_POST['txtdiachi'];
    $sdt = $_POST['txtsdt'];
    $email = $_POST['txtmail'];

    foreach ($_SESSION['giohang'] as $sp) {
        $tensp = mysqli_real_escape_string($conn, $sp[1]);
        $soluong = $sp[3];

        $sql_check = "SELECT soluong FROM products WHERE ten = '$tensp'";
        $result = $conn->query($sql_check);
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if ($row['soluong'] < $soluong) {
                echo "<script>alert('Số lượng sản phẩm \"$tensp\" không đủ trong kho! Vui lòng chọn lại.'); window.location.href='cart.php';</script>";
                exit();
            }
        } else {
            echo "<script>alert('Sản phẩm \"$tensp\" không tồn tại!'); window.location.href='cart.php';</script>";
            exit();
        }
    }

    // Tính tổng tiền đơn hàng
    $tongtien = 0;
    foreach ($_SESSION['giohang'] as $sp) {
        $tongtien += $sp[2] * $sp[3];
    }

    $id_user = $_SESSION['iduser'];
    // Lưu thông tin đơn hàng vào bảng "orders"
    $sql = "INSERT INTO orders1 (id_user,hoten, diachi, sdt, email, thanhtien) 
            VALUES ('$id_user','$hoten', '$diachi', '$sdt', '$email', '$tongtien')";
    $conn->query($sql);

    // Lấy id của đơn hàng vừa tạo
    $id_order = $conn->insert_id;

    // Lưu từng sản phẩm vào bảng "order_details"
    foreach ($_SESSION['giohang'] as $sp) {
        $hinh = $sp[0];
        $tensp = $sp[1];
        $dongia = $sp[2];
        $soluong = $sp[3];

        $sql = "INSERT INTO order_details (id_order, hinh, tensp, dongia, soluong) 
                VALUES ('$id_order', '$hinh', '$tensp', '$dongia', '$soluong')";
        $conn->query($sql);

        $sql_update = "UPDATE products SET soluong = soluong - $soluong WHERE ten = '$tensp'";
            $conn->query($sql_update);
    }

    // Xóa giỏ hàng sau khi đặt hàng thành công
    unset($_SESSION['giohang']);
    $_SESSION['last_order_id'] = $id_order;
    // Thông báo và chuyển hướng
    echo "<script>alert('Đặt hàng thành công!'); window.location.href='home.php';</script>";
}
?>