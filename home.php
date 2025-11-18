<?php 
  session_start();
  ob_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wave Cafe HTML Template by Tooplate</title>
    <link rel="stylesheet" href="fontawesome/css/all.min.css"> <!-- https://fontawesome.com/ -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400" rel="stylesheet" /> <!-- https://fonts.google.com/ -->
    <link rel="stylesheet" href="css/tooplate-wave-cafe.css">
<!--
Tooplate 2121 Wave Cafe
https://www.tooplate.com/view/2121-wave-cafe
-->
<style>
.cart-container {
  max-width: 1800px;
  margin: 50px auto;
  background-color: rgba(0, 0, 0, 0.6);
  padding: 30px;
  border-radius: 15px;
  color: #fff;
  box-shadow: 0 0 20px rgba(0,0,0,0.4);
}

.form-title {
  text-align: center;
  font-size: 24px;
  color: #00ffff;
  margin-bottom: 20px;
}

.info-table {
  width: 100%;
  margin-bottom: 30px;
}

.info-table td {
  padding: 10px;
}

.info-table input[type="text"],
.info-table input[type="email"] {
  width: 100%;
  padding: 8px;
  border: none;
  border-radius: 5px;
}

#cart-table {
  width: 100%;
  border-collapse: collapse;
  background-color: rgba(255, 255, 255, 0.1);
}

#cart-table th,
#cart-table td {
  border: 1px solid #00ffff;
  padding: 10px;
  text-align: center;
  color: #fff;
}

#cart-table th {
  background-color: rgba(0, 0, 0, 0.5);
  color: #00ffff;
}
.cart-button {
  background-color: #00bcd4;
  color: white;
  padding: 10px 20px;
  margin: 5px;
  border: none;
  border-radius: 8px;
  text-decoration: none;
  font-size: 16px;
  cursor: pointer;
  transition: background-color 0.3s ease;
  display: inline-block;
}

.cart-button:hover {
  background-color: #0097a7;
}

#order_details {
    max-width: 1000px;
    /* margin: 50px auto; */
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f9f9f9;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

/* Tiêu đề */
#order_details h2 {
    text-align: center;
    margin-bottom: 40px;
    color: #2c3e50;
}

/* Tiêu đề đơn hàng */
#order_details h3 {
    font-size: 20px;
    color: #34495e;
    margin-top: 40px;
}

/* Thông tin đơn hàng */
#order_details p {
    font-size: 16px;
    color: #555;
    margin-bottom: 20px;
}

/* Bảng đơn hàng */
#order_details table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
    background-color: white;
    border-radius: 8px;
    overflow: hidden;
}

/* Header bảng */
#order_details th {
    background-color: #2c3e50;
    color: white;
    padding: 12px;
    text-align: center;
}

/* Dòng dữ liệu */
#order_details td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

/* Hình ảnh */
#order_details img {
    border-radius: 6px;
    max-width: 70px;
    max-height: 70px;
    object-fit: cover;
}

/* Dòng cuối không có border */
#order_details tr:last-child td {
    border-bottom: none;
}

/* Responsive (mobile) */
@media (max-width: 768px) {
    #order_details {
        padding: 15px;
    }

    #order_details table, 
    #order_details thead, 
    #order_details tbody, 
    #order_details th, 
    #order_details td, 
    #order_details tr {
        display: block;
    }

    #order_details td {
        text-align: left;
        padding-left: 50%;
        position: relative;
    }

    #order_details td::before {
        content: attr(data-label);
        position: absolute;
        left: 15px;
        font-weight: bold;
    }

    #order_details th {
        display: none;
    }
    .container-user {
    max-width: 1400px;
    margin: 40px auto;
    background-color: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 0 10px #aaa;
}

}

</style>

</head>
<body>
  <div class="tm-container">
    <div class="tm-row">
      <!-- Site Header -->
       <?php include ('siteheader.php'); ?>
      <!-- End Site Header -->

      <!-- Drink Menu Page -->
       <?php include ('drinkmenu.php'); ?>
      <!-- end Drink Menu Page -->

      <!-- About Us Page -->
      <?php include ('about_us.php'); ?>   
      <!-- end About Us Page -->

      <!-- New Products Page -->
      <?php include ('new_products.php'); ?>     
      <!-- end New Products Page -->

      <!-- Contact Page -->
      <?php include ('contact.php'); ?>    
      <!-- end Contact Page -->
      <?php include ('signup.php'); ?> 

      <?php if(isset ($_SESSION['username'])&&($_SESSION['username']!=""))
                { include ('cart.php'); 
                  include ('order_details.php');
                  } ?>
        </main>
      </div>    
    </div>
    <footer class="tm-site-footer" style="padding-top: 600px !important;">
      <p class="tm-black-bg tm-footer-text">Copyright 2025 Wave Cafe
      | Design: <a href="https://www.tooplate.com" class="tm-footer-link" rel="sponsored" target="_parent">Quang Khải</a></p>
    </footer>
  </div>
    
  <!-- Background video -->
  <div class="tm-video-wrapper">
      <i id="tm-video-control-button" class="fas fa-pause"></i>
      <video autoplay muted loop id="tm-video">
          <source src="video/wave-cafe-video-bg.mp4" type="video/mp4">
      </video>
  </div>

  <script src="js/jquery-3.4.1.min.js"></script>    
  <script>

    function setVideoSize() {
      const vidWidth = 1920;
      const vidHeight = 1080;
      const windowWidth = window.innerWidth;
      const windowHeight = window.innerHeight;
      const tempVidWidth = windowHeight * vidWidth / vidHeight;
      const tempVidHeight = windowWidth * vidHeight / vidWidth;
      const newVidWidth = tempVidWidth > windowWidth ? tempVidWidth : windowWidth;
      const newVidHeight = tempVidHeight > windowHeight ? tempVidHeight : windowHeight;
      const tmVideo = $('#tm-video');

      tmVideo.css('width', newVidWidth);
      tmVideo.css('height', newVidHeight);
    }

    function openTab(evt, id) {
      $('.tm-tab-content').hide();
      $('#' + id).show();
      $('.tm-tab-link').removeClass('active');
      $(evt.currentTarget).addClass('active');
    }    

    function initPage() {
      let pageId = location.hash;

      if(pageId) {
        highlightMenu($(`.tm-page-link[href^="${pageId}"]`)); 
        showPage($(pageId));
      }
      else {
        pageId = $('.tm-page-link.active').attr('href');
        showPage($(pageId));
      }
    }

    function highlightMenu(menuItem) {
      $('.tm-page-link').removeClass('active');
      menuItem.addClass('active');
    }

    function showPage(page) {
      $('.tm-page-content').hide();
      page.show();
    }

    $(document).ready(function(){

      /***************** Pages *****************/

      initPage();

      $('.tm-page-link').click(function(event) {
        
        if(window.innerWidth > 991) {
          event.preventDefault();
        }

        highlightMenu($(event.currentTarget));
        showPage($(event.currentTarget.hash));
      });

      
      /***************** Tabs *******************/

      $('.tm-tab-link').on('click', e => {
        e.preventDefault(); 
        openTab(e, $(e.target).data('id'));
      });

      $('.tm-tab-link.active').click(); // Open default tab


      /************** Video background *********/

      setVideoSize();

      // Set video background size based on window size
      let timeout;
      window.onresize = function(){
        clearTimeout(timeout);
        timeout = setTimeout(setVideoSize, 100);
      };

      // Play/Pause button for video background      
      const btn = $("#tm-video-control-button");

      btn.on("click", function(e) {
        const video = document.getElementById("tm-video");
        $(this).removeClass();

        if (video.paused) {
          video.play();
          $(this).addClass("fas fa-pause");
        } else {
          video.pause();
          $(this).addClass("fas fa-play");
        }
      });
    });
      
  </script>
</body>
</html>