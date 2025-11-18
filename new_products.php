<?php
           $select_new_products = $get_data->select_new_products(); 
           ?>
          <div id="special" class="tm-page-content" style="margin-top: 50px;">
            <div class="tm-special-items"  style="padding-right: 200px !important;">
            <nav class="tm-black-bg tm-drinks-nav">
              <ul>
                <li>
                  <a href="#" class="tm-tab-link active" data-id="cold">Top 3 sản phẩm mới</a>
                </li>
            </ul>
            <?php if (!empty($select_new_products)) { 
                foreach ($select_new_products as $se_food) { ?>
                    <div class="tm-list-item" style="width: 700px !important;"> 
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