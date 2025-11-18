<div class="tm-right">
        <main class="tm-main">
          <div id="drink" class="tm-page-content">
            <nav class="tm-black-bg tm-drinks-nav">
              <ul>
                <li>
                  <a href="#" class="tm-tab-link active" data-id="cold">Iced Coffee</a>
                </li>
                <li>
                  <a href="#" class="tm-tab-link" data-id="hot">Hot Coffee</a>
                </li>
                <li>
                  <a href="#" class="tm-tab-link" data-id="juice">Fruit Juice</a>
                </li>
              </ul>
            </nav>

            <div id="cold" class="tm-tab-content">
              <div class="tm-list">
              <?php
        include('C:\xampp\htdocs\admin_cafe\model_cafe.php');
        $get_data = new data(); 
        $select_ice = $get_data->select_ice();
        $select_hot = $get_data->select_hot();
        $select_fruit = $get_data->select_fruit();  ?>
              <?php if (!empty($select_ice)) { 
                foreach ($select_ice as $se_food) { ?>
                    <div class="tm-list-item"> 
                        <img src="../admin_cafe/<?php echo $se_food['anh']?>" alt="Image" class="tm-list-item-img">
                        <div class="tm-black-bg tm-list-item-text">
                        <h3 class="tm-list-item-name"><?php echo htmlspecialchars($se_food['ten']); ?><span class="tm-list-item-price"><?php echo htmlspecialchars($se_food['gia']); ?></span></h5>
                        <p class="tm-list-item-description"><?php echo htmlspecialchars($se_food['mota']); ?></p>
                        <?php if(isset ($_SESSION['username'])&&($_SESSION['username']!=""))
                                { echo '<a href="infor_product.php?inf='.$se_food['id_sanpham'].'">Xem chi tiết</a>';} 
                              else
                              {?>
                                <p><u> Đăng nhập để xem chi tiết và mua hàng</u> </p>            
                              <?php } ?>  
                        </div>
                    </div>
            <?php } } else { ?>
                <p>Không có sản phẩm nào.</p>
            <?php } ?>
                                       
              </div>
            </div> 

            <div id="hot" class="tm-tab-content">
              <div class="tm-list">
              
              <?php if (!empty($select_hot)) { 
                foreach ($select_hot as $se_food) { ?>
                    <div class="tm-list-item"> 
                        <img src="../admin_cafe/<?php echo $se_food['anh']?>" alt="Image" class="tm-list-item-img">
                        <div class="tm-black-bg tm-list-item-text">
                        <h3 class="tm-list-item-name"><?php echo htmlspecialchars($se_food['ten']); ?><span class="tm-list-item-price"><?php echo htmlspecialchars($se_food['gia']); ?></span></h5>
                        <p class="tm-list-item-description"><?php echo htmlspecialchars($se_food['mota']); ?></p>
                        <?php if(isset ($_SESSION['username'])&&($_SESSION['username']!=""))
                                { echo '<a href="infor_product.php?inf='.$se_food['id_sanpham'].'">Xem chi tiết</a>';} 
                              else
                              {?>
                                <p><u> Đăng nhập để xem chi tiết và mua hàng</u> </p>           
                              <?php } ?>
                        </div>
                    </div>
            <?php } } else { ?>
                <p>Không có sản phẩm nào.</p>
            <?php } ?>
                         
              </div>
            </div>

            <div id="juice" class="tm-tab-content">
              <div class="tm-list">
              <?php if (!empty($select_fruit)) { 
                foreach ($select_fruit as $se_food) { ?>
                    <div class="tm-list-item"> 
                        <img src="../admin_cafe/<?php echo $se_food['anh']?>" alt="Image" class="tm-list-item-img">
                        <div class="tm-black-bg tm-list-item-text">
                        <h3 class="tm-list-item-name"><?php echo htmlspecialchars($se_food['ten']); ?><span class="tm-list-item-price"><?php echo htmlspecialchars($se_food['gia']); ?></span></h5>
                        <p class="tm-list-item-description"><?php echo htmlspecialchars($se_food['mota']); ?></p>
                        <?php if(isset ($_SESSION['username'])&&($_SESSION['username']!=""))
                                { echo '<a href="infor_product.php?inf='.$se_food['id_sanpham'].'">Xem chi tiết</a>';} 
                              else
                              {?>
                                <p><u> Đăng nhập để xem chi tiết và mua hàng</u> </p>
                              <?php } ?>
                        </div>
                    </div>
            <?php } } else { ?>
                <p>Không có sản phẩm nào.</p>
            <?php } ?>
                
                
                </div>              
              </div>
            </div>
          </div>