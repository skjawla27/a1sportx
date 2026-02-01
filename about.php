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
    <title>A1 sportx | Homepage</title>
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
    font-size: 35px;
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


	  
    <!-- <div class="kode-subheader subheader-height">
      <div class="container">
        <div class="row">
          <div class="col-md-6">
            <h1>About A1 sportx</h1>
          </div>
          <div class="col-md-6">
            <ul class="kode-breadcrumb">
              <li><a href="index.html">Home</a></li>
              <li><a href="about.html">About</a></li>
              <li><a href="contact-us.html">Contact Us</a></li>
            </ul>
          </div>
        </div>
      </div>
    </div> -->
    <!--// Sub Header //-->
<style>
  h1,
        h2,
        h3,
        h4,
        h5,
        h6 {}
        a,
        a:hover,
        a:focus,
        a:active {
            text-decoration: none;
            outline: none;
        }
        
        a,
        a:active,
        a:focus {
            color: #6f6f6f;
            text-decoration: none;
            transition-timing-function: ease-in-out;
            -ms-transition-timing-function: ease-in-out;
            -moz-transition-timing-function: ease-in-out;
            -webkit-transition-timing-function: ease-in-out;
            -o-transition-timing-function: ease-in-out;
            transition-duration: .2s;
            -ms-transition-duration: .2s;
            -moz-transition-duration: .2s;
            -webkit-transition-duration: .2s;
            -o-transition-duration: .2s;
        }
        
        ul {
            margin: 0;
            padding: 0;
            list-style: none;
        }
        img {
    max-width: 100%;
    height: auto;
}
        section {
            padding: 60px 0;
           /* min-height: 100vh;*/
        }

.sec-title{
  position:relative;
  z-index: 1;
  margin-bottom:60px;
}

.sec-title .title{
  position: relative;
  display: block;
  font-size: 18px;
  line-height: 24px;
  color: #008000 ;
  font-weight: 500;
  margin-bottom: 15px;
}

.sec-title h2{
  position: relative;
  display: block;
  font-size:40px;
  line-height: 1.28em;
  color: #222222;
  font-weight: 600;
  padding-bottom:18px;
}

.sec-title h2:before{
  position:absolute;
  content:'';
  left:0px;
  bottom:0px;
  width:50px;
  height:3px;
  background-color:#d1d2d6;
}

.sec-title .text{
  position: relative;
  font-size: 16px;
  line-height: 26px;
  color: #848484;
  font-weight: 400;
  margin-top: 35px;
}

.sec-title.light h2{
  color: #ffffff;
}

.sec-title.text-center h2:before{
  left:50%;
  margin-left: -25px;
}

.list-style-one{
  position:relative;
}

.list-style-one li{
  position:relative;
  font-size:16px;
  line-height:26px;
  color: #222222;
  font-weight:400;
  padding-left:35px;
  margin-bottom: 12px;
}

.list-style-one li:before {
    content: "\f058";
    position: absolute;
    left: 0;
    top: 0px;
    display: block;
    font-size: 18px;
    padding: 0px;
    color: #ff2222;
    font-weight: 600;
    -moz-font-smoothing: grayscale;
    -webkit-font-smoothing: antialiased;
    font-style: normal;
    font-variant: normal;
    text-rendering: auto;
    line-height: 1.6;
    font-family: "Font Awesome 5 Free";
}

.list-style-one li a:hover{
  color: #44bce2;
}

.btn-style-one{
  position: relative;
  display: inline-block;
  font-size: 17px;
  line-height: 30px;
  color: #ffffff;
  padding: 10px 30px;
  font-weight: 600;
  overflow: hidden;
  letter-spacing: 0.02em;
  background-color: #00aeef;
}

.btn-style-one:hover{
  background-color: #0794c9;
  color: #ffffff;
}
.about-section{
  position: relative;
  padding: 240px 0 70px;
}

.about-section .sec-title{
  margin-bottom: 45px;
}

.about-section .content-column{
  position: relative;
  margin-bottom: 50px;
}

.about-section .content-column .inner-column{
  position: relative;
  padding-left: 30px;
}

.about-section .text{
  margin-bottom: 20px;
  font-size: 16px;
  line-height: 26px;
  color: #848484;
  font-weight: 400;
}

.about-section .list-style-one{
  margin-bottom: 45px;
}

.about-section .btn-box{
  position: relative;
}

.about-section .btn-box a{
  padding: 15px 50px;
}

.about-section .image-column{
  position: relative;
}

.about-section .image-column .text-layer{
    position: absolute;
    right: -110px;
    top: 50%;
    font-size: 325px;
    line-height: 1em;
    color: #ffffff;
    margin-top: -175px;
    font-weight: 500;
}

.about-section .image-column .inner-column{
  position: relative;
  padding-left: 80px;
  padding-bottom: 0px;
}
.about-section .image-column .inner-column .author-desc{
    position: absolute;
    bottom: 16px;
    z-index: 1;
    background: orange;
    padding: 10px 15px;
    left: 96px;
    width: calc(100% - 152px);
    border-radius: 50px;
}
.about-section .image-column .inner-column .author-desc h2{
    font-size: 21px;
    letter-spacing: 1px;
    text-align: center;
    color: #fff;
  margin: 0;
}
.about-section .image-column .inner-column .author-desc span{
    font-size: 16px;
    letter-spacing: 6px;
    text-align: center;
    color: #fff;
  display: block;
  font-weight: 400;
}
.about-section .image-column .inner-column:before{
    content: '';
    position: absolute;
    width: calc(50% + 80px);
    height: calc(100% + 160px);
    top: -80px;
    left: -3px;
    background: transparent;
    z-index: 0;
    border: 44px solid #008000;
}

.about-section .image-column .image-1{
  position: relative;
}
.about-section .image-column .image-2{
  position: absolute;
  left: 0;
  bottom: 0;
}

.about-section .image-column .image-2 img,
.about-section .image-column .image-1 img{
  box-shadow: 0 30px 50px rgba(8,13,62,.15);
      border-radius: 46px;
}

.about-section .image-column .video-link{
  position: absolute;
  left: 70px;
  top: 170px;
}

.about-section .image-column .video-link .link{
  position: relative;
  display: block;
  font-size: 22px;
  color: #191e34;
  font-weight: 400;
  text-align: center;
  height: 100px;
  width: 100px;
  line-height: 100px;
  background-color: #ffffff;
  border-radius: 50%;
  box-shadow: 0 30px 50px rgba(8,13,62,.15);
  -webkit-transition: all 300ms ease;
  -moz-transition: all 300ms ease;
  -ms-transition: all 300ms ease;
  -o-transition: all 300ms ease;
  transition: all 300ms ease;
}

.about-section .image-column .video-link .link:hover{
  background-color: #191e34;
  color: #fffff;
}

</style>
    <!--// Content //-->
    <section class="about-section">
      <div class="container">
          <div class="row">                
              <div class="content-column col-lg-6 col-md-12 col-sm-12 order-2">
                  <div class="inner-column">
                      
                      <div class="sec-title">
                          <span class="title">About Us</span>
                          <?php 
                          $sel = "SELECT * FROM abouts where IsDelete = 0 AND Id=1";
                          $res = $pdo->prepare($sel);
                          $res->execute();
                          $rows = $res->FetchAll();
                          foreach ($rows as $row){
                          ?>
                          <h2>
                          <?php echo $row['title'];?></h2>
                      </div>
                      <div class="text">
                       <?php echo $row['description'];?>
                      </div>
                      
                      <?php 
                          }
                      ?>
                      <div class="text">Discover high-quality sports products designed to boost your performance. We are providing top-tier equipment for athletes of all levels — from training essentials to professional gear. Step up your game with innovation, comfort, and durability. Your journey to greatness starts with the right sports gear!</div>
                        
                      
                    
                      
                  </div>
              </div>

              <!-- Image Column -->
              <div class="image-column col-lg-6 col-md-12 col-sm-12">
                  <div class="inner-column wow fadeInLeft">
                    <!-- <div class="author-desc">
                      <h2>Rahul Kumar Yadav</h2>
                      <span>Web Developer</span>
                    </div> -->
                      <figure class="image-1"><a href="#" class="lightbox-image" data-fancybox="images"><img title="Rahul Kumar Yadav" src="images/about/ab1.png" alt=""></a></figure>
                   
                  </div>
              </div>
            
          </div>
         <div class="sec-title">
                          <span class="title">Our Products, Your Power </span>
                          <h2>Redefining Sports Performance Through <br>Innovation and Smart Geary</h2>
                      </div>
        <div class="text">
          Explore a wide range of high-performance sports gear designed to boost your game. From training essentials to advanced equipment, we power every athlete’s journey.
            </div>
             <div class="text">
              Step into the future of sports with our latest collection. We combine innovation, style, and durability to help you train smarter and play harder.
            </div>
             <div class="text">                
              Gear up with premium sports equipment tailored for athletes of all levels. Experience quality, innovation, and unbeatable support with every product we offer.
            </div>
             <div class="text">
              Elevate your game with our expertly designed sports gear. Whether you're a pro or just starting, we provide the tools to fuel your success. Discover sports products engineered with precision and technology. We empower athletes with innovative solutions for peak performance and unstoppable confidence.Train like a champion with sports gear built for winners. Our technology-driven products offer strength, speed, and durability for your ultimate performance.
            </div>
             <div class="text">
              
              Experience the perfect blend of sports innovation and design. Our cutting-edge equipment inspires athletes to push boundaries and achieve their goals.
            </div>
      </div>
  </section>
    <!--// Content //-->

 
   
      <!--// NewsLatter //-->
      <!-- <div class="kode-newslatter kode-bg-color" >
        <span class="kode-halfbg thbg-color"></span>
        <div class="container">
          <div class="row">
            <div class="col-md-6">
              <h3>Subscribe Our  Newsletter</h3>
            </div>
            <div class="col-md-6">
              <form>
                <input type="text" placeholder="Your E-mail Adress" name="s" required>
                <label><input type="submit" value=""></label>
              </form>
            </div>
          </div>
        </div>
      </div> -->
      <!--// NewsLatter //-->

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
          <a class="btn-whats pulse" href="https://api.whatsapp.com/send?phone=9410276373&text=" target="_blank">
            <i class="fa fa-whatsapp"></i></a>
        </div>
         <!-- whatsapp end -->
          <!-- CALLING BUTTON -->
          <section class="call-buton"><a class="cc-calto-action-ripple" href="tel:9410276373"><i class="fa fa-phone"></i>
            <!-- <span class="num">0909.999.999</span> -->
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
                    <li style="font-family: poppins;"><i class="fa fa-home" style="color: #000000;"></i> <p><strong>Address:</strong> A1 sportx 174 Ram bag, <br> suraj kund Meerut, UP, Pin- 250001</p></li>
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
                  <p>© 2025 A1 sportx. All Right Reserved</p>
                </div>
                <div class="col-md-6">
                  <a href="#" id="kode-topbtn" class="thbg-colortwo"><i class="fa fa-angle-up"></i></a>
                </div>
              </div>
            </div>      </div>
    <div class="clearfix clear"></div>
        
        <!--// Wrapper //-->
        <!-- Modal -->
        <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header thbg-color">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Login To Your Account</h4>
              </div>
              <div class="modal-body">
                <form class="kode-loginform">
                  <p><span>User Name</span> <input type="text" placeholder="User Name"></p>
                  <p><span>Password</span> <input type="password" placeholder="Password"></p>
                  <p><label><input type="checkbox"><span>Remember Me</span></label></p>
                  <p class="kode-submit"><a href="#">Lost Your Password</a> <input class="thbg-colortwo" type="submit" value="Sign in"></p>
                </form>
              </div>
            </div>
          </div>
        </div>
        <!-- Modal -->
        <div class="modal fade" id="myModalTwo" tabindex="-1" role="dialog" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header thbg-color">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Register</h4>
              </div>
              <div class="modal-body">
                <form class="kode-loginform">
                  <p><span>Email</span> <input type="text" placeholder="Email"></p>
                  <p><span>Password</span> <input type="password" placeholder="Password"></p>
                  <p><span>Retype Password</span> <input type="password" placeholder="Retype Password"></p>
                  <p><label><input type="checkbox"><span>Remember Me</span></label></p>
                  <p class="kode-submit"><a href="#">Lost Your Password</a> <input class="thbg-colortwo" type="submit" value="Sign Up"></p>
                </form>
              </div>
            </div>
          </div>
        </div>
        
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
    
    
    </html>