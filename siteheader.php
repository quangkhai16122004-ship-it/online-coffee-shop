<?php
      if (isset($_GET['delcart']) && $_GET['delcart'] == 1)
      {
        unset($_SESSION['role']);
        unset($_SESSION['username']);
        unset($_SESSION['iduser']);
        unset($_SESSION['giohang']);
        header('Location: home.php');
        exit();
    }
      ?>
<div class="tm-left">
        <div class="tm-left-inner">
          <div class="tm-site-header">
            <i class="fas fa-coffee fa-3x tm-site-logo"></i>
            <h1 class="tm-site-name">Chippie's Cafe</h1>
          </div>
          <nav class="tm-site-nav">
            <ul class="tm-site-nav-ul">
              <li class="tm-page-nav-item">
                <a href="#drink" class="tm-page-link active">
                  <i class="fas fa-mug-hot tm-page-link-icon"></i>
                  <span>Menu Đồ Uống</span>
                </a>
              </li>
              <li class="tm-page-nav-item">
                <a href="#about" class="tm-page-link">
                  <i class="fas fa-users tm-page-link-icon"></i>
                  <span>Thông tin</span>
                </a>
              </li>
              <li class="tm-page-nav-item">
                <a href="#special" class="tm-page-link">
                  <i class="fas fa-glass-martini tm-page-link-icon"></i>
                  <span>Sản phẩm mới</span>
                </a>
              </li>
              <li class="tm-page-nav-item">
                <a href="#contact" class="tm-page-link">
                  <i class="fas fa-comments tm-page-link-icon"></i>
                  <span>Liên hệ</span>
                </a>
              </li>
              <?php
                if(isset ($_SESSION['username'])&&($_SESSION['username']!=""))
                {
                    echo '
                          <li class="tm-page-nav-item">
                            <button onclick="window.location.href=\'inf.php?id='.$_SESSION['iduser'].'\'" class="tm-page-link">
                              <i class="fas fa-comments tm-page-link-icon"></i>
                             <span>Xin chào '.$_SESSION['username'].'</span>
                            </button>
                          </li>
                          <li class="tm-page-nav-item">
                            <a href="#cart" class="tm-page-link">
                              <i class="fas fa-comments tm-page-link-icon"></i>
                              <span>Giỏ hàng</span>
                            </a>
                          </li>
                          <li class="tm-page-nav-item">
                            <a href="#order_details" class="tm-page-link">
                              <i class="fas fa-comments tm-page-link-icon"></i>
                              <span>Chi tiết hóa đơn</span>
                            </a>
                          </li>
                          <li class="tm-page-nav-item">
                            <button onclick="window.location.href=\'home.php?delcart=1\'" class="tm-page-link">
                              <i class="fas fa-comments tm-page-link-icon"></i>
                              <span>Đăng xuất</span>
                            </button>
                          </li>
                          ';
                }
                else
                {

                
              ?>
              <li class="tm-page-nav-item">
                <a href="#signup" class="tm-page-link">
                  <i class="fas fa-comments tm-page-link-icon"></i>
                  <span>Đăng kí</span>
                </a>
              </li>
              <li class="tm-page-nav-item">
                <button onclick="window.location.href='login.php'" class="tm-page-link">
                  <i class="fas fa-comments tm-page-link-icon"></i>
                  <span>Đăng nhập</span>
                </button>
              </li>

              <?php } ?>
            </ul>
          </nav>
        </div>        
      </div>
      