<div id="signup" class="tm-page-content" style="padding-right: 200px !important;">
            <div class="tm-black-bg tm-contact-text-container">
              <h2 class="tm-text-primary">Đăng ký</h2>
              <p>Điền vào form đăng ký phía dưới để có thể mua hàng và nhận được nhiều ưu đãi từ chúng tôi!</p>
            </div>
            <div class="tm-black-bg tm-contact-form-container tm-align-right" >
              <form action="" method="POST" id="contact-form" enctype="multipart/form-data">
                        <tr>
                        <td><label for="username">Tên tài khoản:</label></td>
                        <td>
                            <div class="tm-form-group">
                            <input type="text" name="txtuser" class="tm-form-control" placeholder="Name" id="username" />
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="password">Mật khẩu:</label></td>
                        <td>
                            <div class="tm-form-group">
                            <input type="password" name="txtpass" class="tm-form-control" placeholder="Password" id="password" />
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="repassword">Viết lại mật khẩu:</label></td>
                        <td>
                            <div class="tm-form-group">
                            <input type="password" name="txtrepass" class="tm-form-control" placeholder="Re_password" id="repassword" />
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="address">Chi nhánh gần nhất:</label></td>
                        <td>
                            <select id="address" name="txtaddress">
                                <option>-Chọn một địa điểm</Address>-</option>
                                <option value="Hà Nội">Hà Nội</option>
                                <option value="Hải Dương">Hải Dương</option>
                                <option value="Thanh Hóa">Thanh Hóa</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <br>
                        <td><label for="avatar">Ảnh đại diện:</label></td>
                        <td><input type="file" id="avatar" name="file_anh"></td>
                        <br>
                    </tr>
                    <tr>
                        <td>Giới tính:</td>
                        <td>
                            <input type="radio" id="male" name="txtgen" value="Male"><label for="male">Nam</label>
                            <input type="radio" id="female" name="txtgen" value="Female"><label for="female">Nữ</label><br>
                        </td>
                    </tr>
                    <tr>
                        <td>Đồ uống ưa thích:</td>
                        <td>
                            <table style="padding-left: 70px !important;">
                                <tr>
                                    <td>
                                        <input type="checkbox" id="game" name="txtcheck[]" value="Ice Coffee">
                                        <label for="game">Ice Coffee</label>
                                    </td>
                                    <td>
                                        <input type="checkbox" id="football" name="txtcheck[]" value="Hot Coffee">
                                        <label for="football">Hot Coffee</label>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <input type="checkbox" id="travel" name="txtcheck[]" value="Fruit Juice">
                                        <label for="travel">Fruit Juice</label>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td>
                        <div  style="padding-right: 100px !important;">
                            <button type="submit" class="tm-btn-primary tm-align-right" id="submit-btn" name="txtsub_register" value="Submit" >
                                Đăng kí
                            </button>
                        </div>
                        </td>
                    </tr>
              </form>
            </div>
          </div>
          <?php //Chèn trang Model.php vào
    $data=new data();//Gọi đến lớp data_user trong trang Model.php
    $anh = ""; 
    if (isset($_FILES['file_anh']) && $_FILES['file_anh']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "upload1/";
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $fileName = basename($_FILES['file_anh']['name']);
        $targetFilePath = $targetDir . $fileName;
        
        if (move_uploaded_file($_FILES['file_anh']['tmp_name'], $targetFilePath)) {
            $anh = $targetFilePath; // Lưu đường dẫn ảnh
        } else {
            echo "<script>alert('Lỗi khi tải lên ảnh');</script>";
        }
    }
    if(isset($_POST['txtsub_register']))//Hàm kiểm tra nhấn nút submit hay chưa
   {
       //1.Hàm thực hiện upload file từ Client -> Server
       move_uploaded_file($_FILES['file_anh']['tmp_name'],
                                   'upload1/'.$_FILES['file_anh']['name']);
       //2. Thực hiện lấy dữ liệu sở thích
       $check_sothich="";
       foreach($_POST['txtcheck'] as $i_check) //Duyệt mảng bằng biến duyệt
           {
               $check_sothich.=$i_check." "; // Duyệt đến đâu nối vào chuỗi rỗng ban đầu
           }
       //3. Kiểm tra mật khẩu trùng nhau
       if ($_POST['txtpass']!=$_POST['txtrepass'])
       {
           echo "<script>alert('Mật khẩu và nhập lại mật khẩu chưa đúng')
                   window.location='signup.php'
                </script>";
       }
       //4. Sử dụng hàm empty để kiểm tra trống
       elseif(empty($_POST['txtuser'])||empty($_POST['txtpass']))
           {
               echo "<script>alert('Bạn chưa nhập đủ thông tin')
                       window.location='signup.php'
                    </script>";
           }
       else
           {   // 5. Kiểm tra User đã có người dùng chưa bằng hàm select_user
               $select_user=$data->select_user($_POST['txtuser']);
               //Nếu user chưa có người thì thực hiện thêm mới người dùng
               if(mysqli_num_rows($select_user)==0)
               {  //6. Thêm mới người dụng bằng hàm register
                   $insert=$data->register($_POST['txtuser'],$_POST['txtpass'],
                                        $_POST['txtaddress'],$anh,
                                        $_POST['txtgen'],$check_sothich);
                   if($insert)
                   {
                    echo "<script>alert('đăng kí thành công')
                    window.location='login.php' 
                    </script>"; 
                   }
                   else
                   {
                       echo "<script>alert('Bạn không thực hiện được')
                       
                       </script>";
                   }
               }
               else
               {
                   echo "<script>alert('User đã có người dùng hãy chọn User khác')
                       window.location='signup.php' 
                       </script>";
               }
           }
}
?>