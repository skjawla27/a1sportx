<?php
require "a1sportx_admin/db.php";
?>

<!DOCTYPE html>
<html lang="en">
  
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>A1 sportx | Product Page</title>
    
    <!-- Slick Slider -->
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css"/>

<!-- Lightbox -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css">

    <!-- Css Files -->
    <link href="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
    <script src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/js/bootstrap.min.js"></script>
    <script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="css/font-awesome.css" rel="stylesheet">
    <link href="css/themetypo.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
    <link href="css/widget.css" rel="stylesheet">
    <link href="css/color.css" rel="stylesheet">
    <link href="css/flexslider.css" rel="stylesheet">
    <link href="css/owl.carousel.css" rel="stylesheet">
	<link href="css/jquery.bxslider.css" rel="stylesheet">    
	<link href="css/prettyphoto.css" rel="stylesheet">
    <link href="css/responsive.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <style>
      
.header {
  position: sticky;
  top: 0;
  width: 100%;
  box-shadow: 0 4px 20px hsla(207, 24%, 35%, 0.1);
  background-color: rgba(0, 0, 0, 0.6);
  /* background-color: #151418; */
  z-index: 1;
}

nav {
  text-transform: uppercase;
  font-weight: bold;
  /* padding: 15px 16px; */
  text-decoration: none;
  font-family: poppins;
  /* display: flex;
  justify-content: space-between;
  align-items: center; */
  /* padding: 15px 30px; */
  /* margin-left: 585px; */
}

.logo a {
  font-size: 24px;
  font-weight: bold;
  color: #fff;
}

.logo a span {
  color: #8739fa;
}

.menu {
  display: flex;
  justify-content: center;
  align-items: center;
}

.menu a {
  display: block;
  padding: 7px 15px;
  font-size: 17px;
  font-weight: 500;
  transition: 0.2s all ease-in-out;
  color: #fff;
}

.menu:hover a {
  opacity: 0.4;
}

.menu a:hover {
  opacity: 1;
  color: #fff;
}

.menu-icon {
  display: none;
}

#menu-toggle {
  display: none;
}

#menu-toggle:checked ~ .menu {
  transform: scale(1, 1);
}

@media only screen and (max-width: 950px) {
  .menu {
    flex-direction: column;
    background-color: #008000;
    align-items: start;
    position: absolute;
    top: 70px;
    left: 0;
    width: 100%;
    z-index: 1;
    transform: scale(1, 0);
    transform-origin: top;
    transition: transform 0.3s ease-in-out;
    box-shadow: rgba(0, 0, 0, 0.15) 1.95px 1.95px 2.6px;
  }

  .menu a {
    margin-left: 12px;
  }

  .menu li {
    margin-bottom: 10px;
  }

  .menu-icon {
    display: flex;
    color: #fff;
    font-size: 28px;
    cursor: pointer;
    text-align: right;
    margin: 16px;
    float: right;
  }
  /* .logo{
    margin-bottom: 20px;
  } */
  .logo{ 
    display: none;
    float: left;
  }
}

    </style>
  </head>
  <body>
    
    <!--// Wrapper //-->
    <div class="kode-wrapper">
      <header id="mainheader" class="kode-header-absolute">

        <!--// TopBaar //-->
          <!-- <div class="kode-topbar">
		  <div class="container">
              <div class="row">
                <div class="col-md-6 kode_bg_white">
					<ul class="top_slider_bxslider">
						<li><span class="kode-barinfo"><strong>Latest News : </strong> Lorem ipsum dolor sit amet, cons ecte tuer adipiscing elit,</span></li>
						<li><span class="kode-barinfo"><strong>Latest News : </strong> Lorem ipsum dolor sit amet, cons ecte tuer adipiscing elit,</span></li>
						<li><span class="kode-barinfo"><strong>Latest News : </strong> Welcome visitor you can Login or Create an Account</span></li>
					</ul>
				</div>
                <div class="col-md-6">
                  <ul class="kode-userinfo">
                    <li><a href="#"><i class="fa fa-shopping-cart"></i> Cart</a>
                    </li>
                    <li><a href="#"><i class="fa fa-user"></i> My Account</a></li>
                    <li><a href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-sign-in"></i> Login</a></li>
                    <li><a href="#" data-toggle="modal" data-target="#myModalTwo"><i class="fa fa-user-plus"></i> Register</a></li>
                  </ul>
                </div>
              </div>
            </div>
          </div> -->
        <!--// TopBaar //-->
         <style>
          .logo1{
              display: none;
          }
              @media screen and (max-width: 768px) {
    .menu {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 10px;
        background: green; 
    }

    .menu li {
        width: 100%;
        text-align: center;
        border: 2px solid white; /* Add white border */
        margin: 5px 0; /* Space between menu items */
        padding: 10px;
    }

    .menu li a {
        color: white;
        text-decoration: none;
        display: block;
        width: 100%;
    }

    .menu-icon {
        cursor: pointer;
        font-size: 24px;
        color: white;
        padding: 10px;
        display: block;
    }

    #menu-toggle {
        display: none;
    }

    #menu-toggle:checked + .menu-icon + .menu {
        display: flex;
    }
    
    .logo1{ 
    display: block;
    float: left;
    margin-left: 15px;
    margin-top: 6px;
  }
}
          </style>

        
        <header class="header">
          <nav>
          
            <input type="checkbox" id="menu-toggle">
            
            <div class="logo1">
                  <a href="index.php">
                    <img src="images/img/a1sportx.jpeg" alt="" style="width:70px;height:70px;">
                  </a>
                </div>
            <label for="menu-toggle" class="menu-icon"> 
                 
              &#9776; </label>
            <ul class="menu" style="margin-top: 20px;">
              <li><a href="index.php" >Home</a></li>
              <li><a href="about.php">About Us</a></li>
              <li><a href="product.php">Products</a></li>
              <div class="logo">
                  <a href="index.php">
                    <img src="images/img/a1sportx.jpeg" alt="" style="width:70px;height:70px;">
                  </a>
                </div>
              <li><a href="gallery.php">Gallery</a></li>
              <li><a href="blog.php">Blogs</a></li>
              <li><a href="contact.php">contact Us</a></li>
            </ul>
          </nav>
        </header>
        
        </header></div>
  
        <script>
          function toggleMenu() {
              document.querySelector('.navbar').classList.toggle('active');
          }
      </script>
      <!-- header end -->

      <!--// Sub Header //-->
      <!-- <div class="kode-subheader subheader-height">
        <div class="container">
          <div class="row">
            <div class="col-md-6">
              <h1>Gallery</h1>
            </div>
            <div class="col-md-6">
              <ul class="kode-breadcrumb">
                <li><a href="index.html">Home</a></li>
                <li><a href="product-list.html">Products</a></li>
                <li><a href="contact-us.html">Contact Us</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div> -->
      <!--// Sub Header //-->

      <!--// Main Content //-->
      <div class="kode-content">

        <!--// Page Content //-->
        <section class="kode-pagesection padding-bottom-18-flat" style="padding-top: 100px;">
          <div class="container">
            <div class="row">

              <div class="col-md-12">
    <div class="kode-shop-list">
        <ul class="row slider">
            <?php 
                $sel = "SELECT * FROM product WHERE IsDelete = 0 ORDER BY Id DESC";
                $res = $pdo->prepare($sel);
                $res->execute();
                $rows = $res->fetchAll();
                foreach ($rows as $row) {
            ?>
            <li class="col-md-3 col-sm-6">
                <div class="kode-pro-inner">
                    <figure>
                        <a href="a1sportx_admin/uploads/<?php echo $row['image'];?>" data-lightbox="product-gallery">
                            <img src="a1sportx_admin/uploads/<?php echo $row['image'];?>" alt="">
                        </a>
                    </figure>
                    <div class="kode-pro-info">
                        <a href="#" class="add_to_cart"><?php echo $row['title'];?></a>
                        <span><?php echo $row['description'];?></span>
                    </div>
                </div>
            </li>
            <?php } ?>

            <!-- Video Items -->
            <li class="col-md-3 col-sm-6">
                <div class="kode-pro-inner">
                    <figure>
                        <a href="images/vd/vd4.mp4" data-lightbox="product-gallery">
                            <video width="320" height="240" poster="images/thumbnail/1.png" controls>
                                <source src="images/vd/vd4.mp4" type="video/mp4">
                            </video>
                        </a>
                    </figure>
                    <div class="kode-pro-info">
                        <a href="#" class="add_to_cart">Leather Cricket Ball (White)</a>
                        <span>₹ 350/-</span>
                    </div>
                </div>
            </li>

            <li class="col-md-3 col-sm-6">
                <div class="kode-pro-inner">
                    <figure>
                        <a href="images/vd/vd1.mp4" data-lightbox="product-gallery">
                            <video width="320" height="240" poster="images/thumbnail/2.png" controls>
                                <source src="images/vd/vd1.mp4" type="video/mp4">
                            </video>
                        </a>
                    </figure>
                    <div class="kode-pro-info">
                        <a href="#" class="add_to_cart">Leather Red White Ball</a>
                        <span>₹ 350/-</span>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</div>
              
            </div>
          </div>
        </section>
        <!--// Page Content //-->

      </div>
      <!--// Main Content //-->
  
     

              <!-- whatsapp start -->
              <style>
                .pulse i {
          position: relative;
          z-index: 20;
          top: 16px;
          font-size: 30px;
        }
        .pulse {
          position: fixed;
          cursor: pointer;
          display: block;
          width: 60px !important;
          height: 60px;
          bottom: 40px;
          right: 40px;
          background-color: rgba(0, 200, 0, 1);
          color: white;
          border-radius: 50px;
          text-align: center;
          transition-duration: 0.5s;
          animation: pulse-btn 3s infinite;
          z-index: 9000;
        }
        
        .pulse:hover {
          background-color: rgba(0, 150, 0, 1);
          color: white;
        }
        
        .my-float {
          margin-top: 15px;
        }
        
        @-webkit-keyframes pulse-btn {
          0% {
            -webkit-box-shadow: 0 0 0 0 rgba(0, 200, 0, 1);
          }
          70% {
            -webkit-box-shadow: 0 0 0 20px rgba(0, 200, 0, 0);
          }
          100% {
            -webkit-box-shadow: 0 0 0 0 rgba(0, 200, 0, 0);
          }
        }
        
        .pulse a {
          color: #fff;
        }
        
               </style>
              <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
              <div>
                <a class="btn-whats pulse" href="https://api.whatsapp.com/send?phone=9410276373" target="_blank" rel="noopener noreferrer">
                    <i class="fa fa-whatsapp"></i>
                </a>
            </div>
               <!-- whatsapp end -->
                <!-- CALLING BUTTON -->
                <section class="call-buton"><a class="cc-calto-action-ripple" href="tel:9410276373"><i class="fa fa-phone"></i>
                  
                 </a>
                 </section>
            <!--END  -->
      
      <!-- Footer Start -->
      <footer id="footer1" class="kode-parallax kode-dark-overlay kode-bg-pattern">
        <!--Footer Medium-->
        <div class="footer-medium">
          <div class="container">
            <div class="row">
              <div class="col-md-4">
                <div class="about-widget">
                  <h3>About A1 sportx</h3>
                  <ul class="kode-form-list" style="font-size: 12px;font-family: poppins;">
                    <li style="font-family: poppins;"><i class="fa fa-home" style="color: #000000;"></i> <p><strong>Address:</strong> A1 sportx 174 Ram bag, <br> suraj kund Meerut, UP, Pin - 250001</p></li>
                    <li><i class="fa fa-phone" style="color: #000000;"></i> <p><strong>Phone:</strong> +91-9410276373</p></li>
                    <li><i class="fa fa-envelope-o" style="color: #000000;"></i> <p><strong>Email:</strong> info@a1sportx.com
                    </p></li>
                  </ul>
                </div>
              </div>
              
              <div class="col-md-4">
                <div class="widget widget-flickr kode-gallery-pretty">
                  <h3>Gallery</h3>
                  <ul style="margin-top: 10px;">
                    <li><a data-gal="prettyphoto" href="images/footer/1.png"><img alt="" src="images/footer/1.png"></a></li>
                    <li><a data-gal="prettyphoto" href="images/footer/2.png"><img alt="" src="images/footer/2.png"></a></li>
                    <li><a data-gal="prettyphoto" href="images/footer/3.png"><img alt="" src="images/footer/3.png"></a></li>
                    <li><a data-gal="prettyphoto" href="images/footer/4.png"><img alt="" src="images/footer/4.png"></a></li>
                    <li><a data-gal="prettyphoto" href="images/footer/5.png"><img alt="" src="images/footer/5.png"></a></li>
                    <li><a data-gal="prettyphoto" href="images/footer/7.png"><img alt="" src="images/footer/7.png"></a></li>
                    <li><a data-gal="prettyphoto" href="images/footer/8.png"><img alt="" src="images/footer/8.png"></a></li>
                    <li><a data-gal="prettyphoto" href="images/footer/9.png"><img alt="" src="images/footer/9.png"></a></li>
                    <li><a data-gal="prettyphoto" href="images/footer/10.png"><img alt="" src="images/footer/10.png"></a></li>
                    <li><a data-gal="prettyphoto" href="images/footer/11.png"><img alt="" src="images/footer/11.png"></a></li>
                  </ul>
                </div>
              </div>
              <div class="col-md-4">
                <div class="contact-us-widget">
                  <h3>Connect with us</h3>
                  <p style="margin-top: 10px; font-size: 13px; font-family: poppins;">"Connect with us to turn ideas into reality! Whether you have questions, need support, or want to collaborate, we’re here to help. Let’s create something amazing together. Reach out today!"</p>
                  <ul class="social-links1">
                                        <li>
                      <a href="https://www.facebook.com/people/A1-sportx/61574831474103/" class="fb-bg1"><i class="fa fa-facebook"></i></a>
                    </li>
                    <li>
                      <a href="https://www.youtube.com/" class="youtube-bg1"><i class="fa fa-youtube"></i></a>
                    </li>
                    
                    <li>
                      <a href="https://www.instagram.com/a1sportx/" class="fb-bg1"><i class="fa fa-instagram"></i></a>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!--Footer Medium End-->
      
        
          </footer>
          <!--// Contact Footer //-->
    
          <div class="kode-bottom-footer">
            <div class="container">
              <div class="row">
                <div class="col-md-6">
                  <p>© Copyright 2025 A1 sportx. All Right Reserved</p>
                </div>
                <div class="col-md-6">
                  <a href="#" id="kode-topbtn" class="thbg-colortwo"><i class="fa fa-angle-up"></i></a>
                </div>
              </div>
            </div>      </div>
    <div class="clearfix clear"></div>
        <!--</div>-->
        <!--// Wrapper //-->
        
        
        
          <script>
        const menuToggle = document.getElementById('menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
    
        menuToggle.addEventListener('click', () => {
          mobileMenu.classList.toggle('hidden');
        });
      </script>
    
    
        <!-- jQuery (necessary for JavaScript plugins) -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script src="js/jquery.js"></script>
        <script src="js/bootstrap.min.js"></script>
        <script src="js/jquery.flexslider.js"></script>
        <script src="js/owl.carousel.min.js"></script>
        <script src="js/jquery.countdown.js"></script>  
        <script src="js/waypoints-min.js"></script>
      <script src="js/jquery.bxslider.min.js"></script>
      <script src="js/bootstrap-progressbar.js"></script>
      <script src="js/jquery.accordion.js"></script>
      <script src="js/jquery.circlechart.js"></script>
      <script src="js/jquery.prettyphoto.js"></script>
      <script src="js/kode_pp.js"></script>
        <script src="js/functions.js"></script>
    
      </body>
      
      <!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Slick Slider -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>

<!-- Lightbox -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>

    

    
    </html>