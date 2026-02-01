<!DOCTYPE html>
<html lang="en">
  
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>A1 Sportx | Homepage</title>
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
        </header></header></div>
  
        <script>
          function toggleMenu() {
              document.querySelector('.navbar').classList.toggle('active');
          }
      </script>
      <!-- header end -->

<style>
  /*-------

   Slider

-------*/
.mbr-slider .carousel-inner > .active,
.mbr-slider .carousel-inner > .next,
.mbr-slider .carousel-inner > .prev {
    display: table;
}
.mbr-slider .carousel-control {
    background-image: none;
    width: 54px;
    height: 54px;
    top: 50%;
    margin-top: -27px;
    line-height: 54px;
    border: 2px solid #fff;
    opacity: 1;
    text-shadow: none;
    z-index: 5;
    -webkit-transition: all 0.2s ease-in-out 0s;
    -o-transition: all 0.2s ease-in-out 0s;
    transition: all 0.2s ease-in-out 0s;
}
.mbr-slider .carousel-control.left {
	margin-left: 20px;
}
.mbr-slider .carousel-control.right {
	margin-right: 20px;
}
.mbr-slider .carousel-control:hover {
	background: #fff;
	color: #000;
}
.mbr-slider .carousel-indicators {
    bottom: 20px;
}
.mbr-slider .carousel-indicators li,
.mbr-slider .carousel-indicators .active {
    width: 15px;
    height: 15px;
    margin: 3px;
    border: 2px solid #ffffff;
}

@media (max-width: 767px) {
    .mbr-slider .carousel-control {
        top: auto;
        bottom: 20px;
    }
}
.mbr-slider .mbr-overlay {
    z-index: 0;
    opacity:0.5;
}
/* boxed model */
.mbr-slider > .boxed-slider {
    position: relative;
    padding: 93px 0;
}
.mbr-slider > .container .carousel-indicators {
    margin-bottom: 93px;
}
@media (max-width: 767px) {
    .mbr-slider > .container .carousel-control {
        margin-bottom: 93px;
    }
}
.mbr-slider > .container img {
    width: 100%;
}
.mbr-slider > .container img + .row {
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    margin-left: 0;
    margin-right: 0;
    -webkit-transform: translateY(-50%);
    -moz-transform: translateY(-50%);
    transform: translateY(-50%);
}
.mbr-slider .mbr-section {
    padding-left: 0;
    padding-right: 0;
}

/* article layout */
.mbr-slider .article-slider > div {
    padding-left: 0;
    padding-right: 0;
}
.mbr-slider > .container.article-slider .carousel-indicators {
    margin-bottom: 0;
}

.is-builder .animated {
  -webkit-animation-name: none !important;
  animation-name: none !important;
}
html {
  position: relative;
  min-height: 100%;
}
.mbr-embedded-video {
  position: relative;
}
.mbr-background-video,
.mbr-background-video-preview {
  bottom: 0;
  left: 0;
  overflow: hidden;
  position: absolute;
  right: 0;
  top: 0;
}
.mbr-parallax-background,
.mbr-background {
  background-attachment: fixed !important;
  background-position: 50% 0;
  background-repeat: no-repeat;
  background-size: cover !important;
}
.mbr-hidden-scrollbar .mbr-parallax-background {
  background-size: auto 130%;
}
.mobile .mbr-parallax-background {
  background-attachment: scroll !important;
}
.mbr-background {
  background-attachment: scroll !important;
}
.mbr-navbar {
  position: relative;
  width: 100%;
}
.mbr-navbar:before {
  content: "";
  display: block;
}
.mbr-navbar__brand-link:after,
.mbr-navbar__brand-img {
  max-height: 74px;
}
.mbr-navbar:before,
.mbr-navbar__container {
  height: 98px;
}
.mbr-navbar--ss .mbr-navbar__brand-link:after,
.mbr-navbar--ss .mbr-navbar__brand-img {
  height: 74px;
}
.mbr-navbar--ss:before,
.mbr-navbar--ss .mbr-navbar__container {
  height: 98px;
}
.mbr-navbar--xs .mbr-navbar__brand-link:after,
.mbr-navbar--xs .mbr-navbar__brand-img {
  height: 32px;
}
.mbr-navbar--xs:before,
.mbr-navbar--xs .mbr-navbar__container {
  height: 56px;
}
.mbr-navbar--s .mbr-navbar__brand-link:after,
.mbr-navbar--s .mbr-navbar__brand-img {
  height: 48px;
}
.mbr-navbar--s:before,
.mbr-navbar--s .mbr-navbar__container {
  height: 72px;
}
.mbr-navbar--m .mbr-navbar__brand-link:after,
.mbr-navbar--m .mbr-navbar__brand-img {
  height: 64px;
}
.mbr-navbar--m:before,
.mbr-navbar--m .mbr-navbar__container {
  height: 88px;
}
.mbr-navbar--l .mbr-navbar__brand-link:after,
.mbr-navbar--l .mbr-navbar__brand-img {
  height: 96px;
}
.mbr-navbar--l:before,
.mbr-navbar--l .mbr-navbar__container {
  height: 120px;
}
.mbr-navbar--xl .mbr-navbar__brand-link:after,
.mbr-navbar--xl .mbr-navbar__brand-img {
  height: 128px;
}
.mbr-navbar--xl:before,
.mbr-navbar--xl .mbr-navbar__container {
  height: 152px;
}
.mbr-navbar--short .mbr-navbar__brand-link:after,
.mbr-navbar--short .mbr-navbar__brand-img {
  height: 40px;
}
.mbr-navbar--short:before,
.mbr-navbar--short .mbr-navbar__container {
  height: 64px;
}
.mbr-navbar--short .mbr-navbar__container {
  padding: 12px 0;
}
@media (max-width: 767px) {
  .mbr-navbar--short .mbr-navbar__brand-link:after,
  .mbr-navbar--short .mbr-navbar__brand-img {
    height: 31px;
  }
  .mbr-navbar--short:before,
  .mbr-navbar--short .mbr-navbar__container {
    height: 45px;
  }
  .mbr-navbar--short .mbr-navbar__container {
    padding: 7px 0;
  }
}
.mbr-navbar__brand-img {
  position: relative;
}
.mbr-navbar__brand-img,
.mbr-navbar__container,
.mbr-navbar__section {
  -webkit-transition: all 300ms ease-in-out 0s;
  -o-transition: all 300ms ease-in-out 0s;
  transition: all 300ms ease-in-out 0s;
}
.mbr-navbar__section {
  background: #2c2c2c;
  height: auto;
  position: absolute;
  top: 0;
  width: 100%;
  z-index: 1000;
}
.mbr-navbar__container {
  display: table;
  padding: 12px 0;
  width: 100%;
}
.mbr-navbar__menu-box {
  display: table;
  width: 100%;
}
.mbr-navbar__menu-box--inline-left,
.mbr-navbar__menu-box--inline-center,
.mbr-navbar__menu-box--inline-right {
  display: block;
  text-align: left;
}
.mbr-navbar__menu-box--inline-center {
  text-align: center;
}
.mbr-navbar__menu-box--inline-right {
  text-align: right;
}
.mbr-navbar__column {
  display: table-cell;
  vertical-align: middle;
}
.mbr-navbar__column--xxs {
  width: 1%;
}
.mbr-navbar__column--xs {
  width: 10%;
}
.mbr-navbar__column--s {
  width: 20%;
}
.mbr-navbar__column--m {
  width: 30%;
}
.mbr-navbar__column--l {
  width: 40%;
}
.mbr-navbar__column--xl {
  width: 50%;
}
.mbr-navbar__menu-box--inline-left .mbr-navbar__column,
.mbr-navbar__menu-box--inline-center .mbr-navbar__column,
.mbr-navbar__menu-box--inline-right .mbr-navbar__column {
  display: inline-block;
}
.mbr-navbar__items {
  float: left;
  padding-left: 0px;
  position: relative;
  left: -20px;
}
.mbr-navbar__items--right {
  float: right;
  left: 0;
}
.mbr-navbar__item {
  display: block;
  float: left;
  position: relative;
}
.mbr-navbar__hamburger {
  display: none;
  margin-top: -11px;
  position: absolute;
  right: 0;
  top: 50%;
  z-index: 10000;
}
.mbr-navbar--collapsed .mbr-navbar__container {
  position: relative;
}
.mbr-navbar--collapsed .mbr-navbar__column {
  display: block;
  width: 100%;
}
.mbr-navbar--collapsed .mbr-navbar__items--right {
  padding-top: 13px;
}
.mbr-navbar--collapsed .mbr-navbar__menu {
  background: rgba(0, 0, 0, 0.9);
  display: none;
  height: 100%;
  left: 0;
  position: fixed;
  top: 0;
  width: 100%;
  z-index: 9999;
}
.mbr-navbar--collapsed .mbr-navbar__menu-box {
  display: table-cell;
  vertical-align: middle;
}
.mbr-navbar--collapsed .mbr-navbar__items {
  float: none;
}
.mbr-navbar--collapsed .mbr-navbar__item {
  float: none;
}
.mbr-navbar--collapsed .mbr-navbar__hamburger {
  display: block;
}
.mbr-navbar--collapsed.mbr-navbar--open .mbr-navbar__menu {
  display: table;
}
.mbr-navbar--collapsed.mbr-navbar--open:not(.mbr-navbar--sticky) .mbr-navbar__section {
  background: none;
  position: fixed;
}
.mbr-navbar--collapsed.mbr-navbar--open .mbr-navbar__brand {
  visibility: hidden;
}
.mbr-navbar--collapsed.mbr-navbar--sticky.mbr-navbar--open .mbr-navbar__brand {
  visibility: visible;
}
.mbr-navbar--collapsed.mbr-navbar--open .mbr-navbar__brand-img,
.mbr-navbar--collapsed.mbr-navbar--open .mbr-navbar__container {
  -webkit-transition: none;
  -o-transition: none;
  transition: none;
}
.mbr-navbar--freeze.mbr-navbar--collapsed.mbr-navbar--open .mbr-navbar__hamburger,
.mbr-navbar--freeze.mbr-navbar--collapsed.mbr-navbar--open .mbr-navbar__hamburger:hover {
  color: #fff !important;
}
.mbr-navbar--sticky .mbr-navbar__section {
  position: fixed;
}
.mbr-navbar--absolute {
  position: absolute;
}
.mbr-navbar--transparent .mbr-navbar__section {
  background: none;
}
.mbr-navbar--stuck .mbr-navbar__section,
.mbr-navbar--relative .mbr-navbar__section {
  background: #2c2c2c;
}
@media (max-width: 991px) {
  .mbr-navbar--auto-collapse .mbr-navbar__container {
    position: relative;
  }
  .mbr-navbar--auto-collapse .mbr-navbar__column {
    display: block;
    width: 100%;
  }
  .mbr-navbar--auto-collapse .mbr-navbar__items--right {
    padding-top: 13px;
  }
  .mbr-navbar--auto-collapse .mbr-navbar__menu {
    background: rgba(0, 0, 0, 0.9);
    display: none;
    height: 100%;
    left: 0;
    position: fixed;
    top: 0;
    width: 100%;
    z-index: 9999;
  }
  .mbr-navbar--auto-collapse .mbr-navbar__menu-box {
    display: table-cell;
    vertical-align: middle;
  }
  .mbr-navbar--auto-collapse .mbr-navbar__items {
    float: none;
  }
  .mbr-navbar--auto-collapse .mbr-navbar__item {
    float: none;
  }
  .mbr-navbar--auto-collapse .mbr-navbar__hamburger {
    display: block;
  }
  .mbr-navbar--auto-collapse.mbr-navbar--open .mbr-navbar__menu {
    display: table;
  }
  .mbr-navbar--auto-collapse.mbr-navbar--open:not(.mbr-navbar--sticky) .mbr-navbar__section {
    background: none;
    position: fixed;
  }
  .mbr-navbar--auto-collapse.mbr-navbar--open .mbr-navbar__brand {
    visibility: hidden;
  }
  .mbr-navbar--auto-collapse.mbr-navbar--sticky.mbr-navbar--open .mbr-navbar__brand {
    visibility: visible;
  }
  .mbr-navbar--auto-collapse.mbr-navbar--open .mbr-navbar__brand-img,
  .mbr-navbar--auto-collapse.mbr-navbar--open .mbr-navbar__container {
    -webkit-transition: none;
    -o-transition: none;
    transition: none;
  }
}
.mbr-after-navbar:before {
  content: "";
  display: block;
  height: 98px;
}
.mbr-hamburger {
  cursor: pointer;
  height: 23px;
  width: 30px;
}
.mbr-hamburger:focus {
  outline: none;
}
.mbr-hamburger__line,
.mbr-hamburger__line:before,
.mbr-hamburger__line:after {
  content: "";
  position: absolute;
  display: block;
  height: 1px;
  cursor: pointer;
}
.mbr-hamburger__line,
.mbr-hamburger__line:before,
.mbr-hamburger__line:after {
  width: 30px;
  border-bottom: 5px solid;
  top: 9px;
}
.mbr-hamburger__line:before {
  top: -9px;
}
.mbr-hamburger__line:after {
  top: 9px;
}
.mbr-hamburger__line,
.mbr-hamburger__line:before,
.mbr-hamburger__line:after {
  -webkit-transition: all 300ms ease-in-out;
  transition: all 300ms ease-in-out;
}
.mbr-hamburger--open .mbr-hamburger__line {
  border-color: transparent;
}
.mbr-hamburger--open .mbr-hamburger__line:before,
.mbr-hamburger--open .mbr-hamburger__line:after {
  top: 0;
}
.mbr-hamburger--open .mbr-hamburger__line:before {
  -ms-transform: rotate(45deg);
  -webkit-transform: rotate(45deg);
  transform: rotate(45deg);
}
.mbr-hamburger--open .mbr-hamburger__line:after {
  top: 10px;
  -ms-transform: translatey(-10px) rotate(-45deg);
  -webkit-transform: translatey(-10px) rotate(-45deg);
  transform: translatey(-10px) rotate(-45deg);
}
@media (max-width: 767px) {
  .mbr-hamburger {
    height: 23px;
    width: 27px;
  }
  .mbr-hamburger__line,
  .mbr-hamburger__line:before,
  .mbr-hamburger__line:after {
    width: 27px;
    border-bottom: 4px solid;
    top: 9px;
  }
  .mbr-hamburger__line:before {
    top: -9px;
  }
  .mbr-hamburger__line:after {
    top: 9px;
  }
}
.mbr-brand {
  display: block;
  float: left;
  position: relative;
}
.mbr-brand,
.mbr-brand:hover {
  text-decoration: none;
}
.mbr-brand__name {
  display: block;
  font-weight: bold;
  margin-top: 5px;
  text-align: center;
}
.mbr-brand__name,
.mbr-brand__name:hover {
  text-decoration: none;
}
.mbr-brand--inline {
  display: table;
}
.mbr-brand--inline:after {
  content: "";
  display: table-cell;
  width: 1px;
}
.mbr-brand--inline .mbr-brand__logo,
.mbr-brand--inline .mbr-brand__name {
  display: table-cell;
  vertical-align: middle;
}
.mbr-brand--inline .mbr-brand__logo {
  padding-right: 10px;
}
.mbr-brand--inline .mbr-brand__name {
  margin: 0;
  text-align: left;
}
.mbr-form {
  display: table;
  margin-top: -13px;
  position: relative;
  top: 14px;
  width: 100%;
}
.mbr-form__left,
.mbr-form__right {
  display: table-cell;
  vertical-align: top;
}
.mbr-form__left {
  padding-right: 3px;
}
.mbr-form__right {
  width: 1px;
}
@media (max-width: 530px) {
  .mbr-form {
    display: block;
    margin-top: -27px;
    position: relative;
    top: 26px;
  }
  .mbr-form__left,
  .mbr-form__right {
    display: block;
  }
  .mbr-form__left {
    margin-bottom: 12px;
    padding-right: 0;
  }
  .mbr-form__right {
    width: 100%;
  }
}
.mbr-section {
  padding: 0 20px;
}
.mbr-section--no-padding {
  padding: 0;
}
.mbr-section--relative {
  position: relative;
}
.mbr-section--fixed-size {
  overflow: hidden;
}
.mbr-section--full-height {
  height: 100vh;
}
.mbr-section--full-height.mbr-after-navbar:before {
  display: none;
}
.mbr-section--bg-adapted {
  background-attachment: scroll;
  background-position: 50% 0;
  background-repeat: no-repeat;
  background-size: cover;
}
.mbr-section--gray {
  background-color: #444444;
}
.mbr-section--light-gray {
  background-color: #f0f0f0;
}
.mbr-section--dark-gray {
  background-color: #3c3c3c;
}
.mbr-section__container {
  padding: 0;
  position: relative;
  z-index: 3;
}
.mbr-section__container--center {
  text-align: center;
}
.mbr-section__container--std-padding {
  padding: 93px 0;
}
.mbr-section__container--std-top-padding {
  padding-top: 93px;
}
.mbr-section__container--std-bot-padding {
  padding-bottom: 93px;
}
.mbr-section__container--sm-padding {
  padding: 41px 0;
}
.mbr-section__container--sm-top-padding {
  padding-top: 41px;
}
.mbr-section__container--sm-bot-padding {
  padding-bottom: 41px;
}
.mbr-section__container--isolated {
  padding-bottom: 93px;
  padding-top: 93px;
}
.mbr-section__container--first {
  padding-top: 93px;
  padding-bottom: 41px;
}
.mbr-section__container--middle {
  padding-bottom: 41px;
}
.mbr-section__container--last {
  padding-bottom: 93px;
}
.mbr-section__row {
  margin-left: -24px;
  margin-right: -24px;
}
.mbr-section__col {
  overflow: hidden;
  padding-left: 24px;
  padding-right: 24px;
}
.mbr-section__left {
  padding-right: 40px;
}
.mbr-section__right {
  padding-left: 15px;
}
.mbr-section__header {
  line-height: 1.5em;
  margin: -10px 0 0;
  text-align: center;
}
@media (min-width: 768px) {
  .mbr-section--short-paddings .mbr-section__container--std-padding {
    padding: 59px 0;
  }
  .mbr-section--short-paddings .mbr-section__container--std-top-padding {
    padding-top: 59px;
  }
  .mbr-section--short-paddings .mbr-section__container--std-bot-padding {
    padding-bottom: 59px;
  }
  .mbr-section--short-paddings .mbr-section__container--sm-padding {
    padding: 41px 0;
  }
  .mbr-section--short-paddings .mbr-section__container--sm-top-padding {
    padding-top: 41px;
  }
  .mbr-section--short-paddings .mbr-section__container--sm-bot-padding {
    padding-bottom: 41px;
  }
  .mbr-section--short-paddings .mbr-section__container--isolated {
    padding-bottom: 59px;
    padding-top: 59px;
  }
  .mbr-section--short-paddings .mbr-section__container--first {
    padding-top: 59px;
    padding-bottom: 41px;
  }
  .mbr-section--short-paddings .mbr-section__container--middle {
    padding-bottom: 41px;
  }
  .mbr-section--short-paddings .mbr-section__container--last {
    padding-bottom: 59px;
  }
}
@media (max-width: 767px) {
  .mbr-section__left {
    padding-right: 15px;
  }
  .mbr-section__right {
    padding-left: 15px;
    padding-top: 51px;
  }
}
.mbr-arrow {
  bottom: 71px;
  left: 0;
  line-height: 1px;
  padding: 0 20px;
  position: absolute;
  width: 100%;
  z-index: 3;
}
.mbr-arrow__link {
  display: inline-block;
  font-size: 26px;
}
.mbr-arrow__link,
.mbr-arrow__link:hover,
.mbr-arrow__link:focus {
  color: #fff;
}
.mbr-arrow--floating .mbr-arrow__link {
  -webkit-animation: floating-arrow 1.6s infinite ease-in-out 0s;
  -o-animation: floating-arrow 1.6s infinite ease-in-out 0s;
  animation: floating-arrow 1.6s infinite ease-in-out 0s;
}
@-webkit-keyframes floating-arrow {
  from {
    -webkit-transform: translateY(0);
    transform: translateY(0);
  }
  65% {
    -webkit-transform: translateY(11px);
    transform: translateY(11px);
  }
  to {
    -webkit-transform: translateY(0);
    transform: translateY(0);
  }
}
@-o-keyframes floating-arrow {
  from {
    -webkit-transform: translateY(0);
    transform: translateY(0);
  }
  65% {
    -webkit-transform: translateY(11px);
    transform: translateY(11px);
  }
  to {
    -webkit-transform: translateY(0);
    transform: translateY(0);
  }
}
@keyframes floating-arrow {
  from {
    -webkit-transform: translateY(0);
    transform: translateY(0);
  }
  65% {
    -webkit-transform: translateY(11px);
    transform: translateY(11px);
  }
  to {
    -webkit-transform: translateY(0);
    transform: translateY(0);
  }
}
.mbr-arrow--dark .mbr-arrow__link,
.mbr-arrow--dark .mbr-arrow__link:hover,
.mbr-arrow--dark .mbr-arrow__link:focus {
  color: #252525;
}
@media (max-width: 767px) {
  .mbr-arrow {
    bottom: 41px;
  }
}
@media (max-width: 320px) {
  .mbr-arrow {
    bottom: 21px;
    text-align: center;
  }
}
@media all and (device-width: 320px) and (device-height: 568px) and (orientation: portrait) {
  .mbr-arrow {
    bottom: 31px;
  }
}
.mbr-box {
  display: table;
  width: 100%;
}
.mbr-box--fixed {
  table-layout: fixed;
}
.mbr-box--stretched {
  height: 100%;
}
.mbr-box__magnet {
  display: table-cell;
  float: none;
  height: 100%;
  margin-bottom: 0;
  margin-top: 0;
  text-align: center;
  vertical-align: middle;
}
.mbr-box__magnet--sm-padding {
  padding: 41px 0;
}
.mbr-box__magnet--top-left,
.mbr-box__magnet--top-center,
.mbr-box__magnet--top-right {
  vertical-align: top;
}
.mbr-box__magnet--bottom-left,
.mbr-box__magnet--bottom-center,
.mbr-box__magnet--bottom-right {
  vertical-align: bottom;
}
.mbr-box__magnet--top-left,
.mbr-box__magnet--center-left,
.mbr-box__magnet--bottom-left {
  text-align: left;
}
.mbr-box__magnet--top-right,
.mbr-box__magnet--center-right,
.mbr-box__magnet--bottom-right {
  text-align: right;
}
.mbr-box__container {
  height: 50%;
}
@media (max-width: 767px) {
  .mbr-box__container {
    height: 100%;
  }
  .mbr-box--adapted {
    display: block;
  }
  .mbr-box--adapted > .mbr-box__magnet {
    display: block;
    height: auto;
  }
}
.mbr-overlay {
  background: #222;
  bottom: 0;
  left: 0;
  position: absolute;
  right: 0;
  top: 0;
  z-index: 2;
}
.mbr-google-map__marker {
  color: #252525;
  display: none;
  margin: 0;
}
.mbr-google-map--loaded .mbr-google-map__marker {
  display: block;
}
.mbr-hero {
  color: #fff;
  position: relative;
}
/* .mbr-hero__text {
  color: #ffffff;
  font-size: 25px;
  /* font-weight: bold; */
  /* font-family: poppins;
  left: -2px;
  letter-spacing: 2px;
  line-height: 50px;
  margin: -18px 0 1px 0;
  padding-bottom: 41px;
  position: relative;
  top: 8px;
} */ 
/* .mbr-hero__subtext {
  font-family: poppins;
  font-size: 16px;
  line-height: 29px;
  margin: -32px 0 3px 0;
  padding: 0 0 41px 0;
  position: relative;
  top: 6px;
} */
.mbr-figure {
  display: inline-block;
  line-height: 1px;
  margin: 0;
  max-width: 100%;
  overflow: hidden;
  position: relative;
}
.mbr-figure--no-bg {
  background: none;
}
.mbr-figure--full-width {
  display: block;
  width: 100%;
}
.mbr-figure.mbr-after-navbar:before {
  display: none;
}
.mbr-figure--full-width iframe,
.mbr-figure--full-width .mbr-figure__img,
.mbr-figure--full-width .mbr-figure__map {
  width: 100%;
}
.mbr-figure iframe,
.mbr-figure__img,
.mbr-figure__map {
  max-width: 100%;
}
.mbr-figure__map {
  height: 400px;
  line-height: 1.3em;
}
.mbr-figure__map--short {
  height: 300px;
}
.mbr-figure__caption {
  background: rgba(0, 0, 0, 0.5);
  bottom: 0;
  color: #fff;
  display: block;
  font-size: 17px;
  left: 0;
  line-height: 1.3em;
  min-height: 53px;
  padding: 17px 20px;
  position: absolute;
  text-align: left;
  width: 100%;
}
.mbr-figure__caption--no-padding {
  padding: 17px 0;
}
.mbr-figure--wysiwyg .mbr-figure__caption a,
.mbr-figure--wysiwyg .mbr-figure__caption a:hover {
  color: inherit;
  text-decoration: underline;
}
.mbr-figure--caption-inside-top .mbr-figure__caption {
  bottom: auto;
  top: 0;
}
.mbr-figure--caption-outside-top .mbr-figure__caption,
.mbr-figure--caption-outside-bottom .mbr-figure__caption {
  background: none;
  position: relative;
}
.mbr-figure--no-bg.mbr-figure--caption-outside-top .mbr-figure__caption,
.mbr-figure--no-bg.mbr-figure--caption-outside-bottom .mbr-figure__caption {
  color: #252525;
}
.mbr-figure--no-bg.mbr-figure--caption-outside-top .mbr-figure__caption {
  margin-top: -3px;
  padding-top: 0;
}
.mbr-figure--no-bg.mbr-figure--caption-outside-bottom .mbr-figure__caption {
  margin-top: -2px;
  padding-bottom: 0;
  top: 2px;
}
.mbr-figure__caption--std-grid {
  background: none;
  z-index: 2;
}
@media (min-width: 768px) {
  .mbr-figure__caption--std-grid {
    width: 715px;
    left: 50%;
    margin-left: -357.5px;
    padding: 17px 0;
  }
}
@media (min-width: 992px) {
  .mbr-figure__caption--std-grid {
    width: 935px;
    margin-left: -467.5px;
  }
}
@media (min-width: 1200px) {
  .mbr-figure__caption--std-grid {
    width: 1150px;
    margin-left: -575px;
  }
}
.mbr-figure__caption--std-grid:before {
  bottom: 0;
  content: "";
  position: absolute;
  top: 0;
  width: 200%;
  z-index: -1;
  margin-left: -50%;
}
.mbr-figure--caption-inside-top .mbr-figure__caption--std-grid:before,
.mbr-figure--caption-inside-bottom .mbr-figure__caption--std-grid:before {
  background: rgba(0, 0, 0, 0.6);
}
.mbr-figure__caption-small {
  color: #ccc;
  display: block;
  font-size: 14px;
  line-height: 1.3em;
}
.mbr-figure--no-bg.mbr-figure--caption-outside-top .mbr-figure__caption-small,
.mbr-figure--no-bg.mbr-figure--caption-outside-bottom .mbr-figure__caption-small {
  color: #777;
}
@media (max-width: 767px) {
  .mbr-figure--adapted {
    display: block;
    width: 100%;
  }
  .mbr-figure--adapted iframe,
  .mbr-figure--adapted .mbr-figure__img,
  .mbr-figure--adapted .mbr-figure__map {
    width: 100%;
  }
  .mbr-figure--caption-inside-top .mbr-figure__caption,
  .mbr-figure--caption-inside-bottom .mbr-figure__caption {
    background: none;
    position: relative;
  }
  .mbr-figure--caption-inside-top .mbr-figure__caption--std-grid:before,
  .mbr-figure--caption-inside-bottom .mbr-figure__caption--std-grid:before {
    display: none;
  }
}
.mbr-reviews {
  list-style: none;
  margin: 0 -15px;
  padding: 3px 0 0 0;
}
.mbr-reviews__item {
  position: relative;
  margin-top: 39px;
}
.mbr-reviews__text {
  background: #fafafa;
  border-radius: 3px;
  border: 1px solid #ededed;
  color: #777;
  font-size: 16px;
  line-height: 26px;
  padding: 20px;
  position: relative;
}
.mbr-reviews__text:before {
  -webkit-transform: rotate(45deg);
  -ms-transform: rotate(45deg);
  -o-transform: rotate(45deg);
  transform: rotate(45deg);
  width: 14px;
  height: 14px;
  background-color: #fafafa;
  border-color: #ededed;
  border-style: none solid solid none;
  border-width: 0 1px 1px 0;
  bottom: -8px;
  content: "";
  display: block;
  left: 50px;
  position: absolute;
}
.mbr-reviews__p {
  margin: 0;
}
.mbr-reviews__author {
  margin-top: 30px;
  padding-left: 102px;
  position: relative;
}
.mbr-reviews__author--short {
  margin-top: 27px;
  padding-left: 32px;
}
.mbr-reviews__author-img {
  width: 50px;
  height: 50px;
  border-radius: 50%;
  left: 33px;
  position: absolute;
  top: 0;
}
.mbr-reviews__author-name {
  color: #777;
  font-size: 14px;
  font-weight: bold;
  position: relative;
  top: -3px;
}
.mbr-reviews__author-bio {
  color: #999;
  font-size: 12px;
}
@media (max-width: 767px) {
  .mbr-reviews__author {
    padding-bottom: 32px;
  }
  .mbr-reviews__author--short {
    padding-bottom: 1px;
  }
}
@media (min-width: 768px) and (max-width: 991px) {
  .mbr-reviews__item:nth-of-type(2n+1) {
    clear: left;
  }
}
@media (min-width: 992px) {
  .mbr-reviews__item:nth-of-type(3n+1) {
    clear: left;
  }
}
@media (max-width: 991px) {
  .mbr-header--reduce .mbr-header__text {
    padding-top: 1em;
    margin-top: -1em;
  }
}
.mbr-header {
  margin-top: -20px;
  padding: 0;
  position: relative;
  text-align: left;
  top: 10px;
}
.mbr-header--std-padding {
  padding-bottom: 41px;
}
.mbr-header--center {
  text-align: center;
}
.mbr-header__text {
  display: block;
  font-size: 25px;
  font-weight: bold;
  letter-spacing: 6px;
  line-height: 1.5em;
  margin: 0;
}
.mbr-header__subtext {
  color: #777;
  font-size: 14px;
  font-style: italic;
  letter-spacing: 1px;
  margin: 8px 0 7px 0;
}
.mbr-header--inline {
  margin-top: 0;
  padding: 41px 0 28px 0;
  top: 0;
}
.mbr-header--inline .mbr-header__text {
  letter-spacing: 4px;
  line-height: 1em;
  margin: 15px 0 0 0;
}
@media (max-width: 767px) {
  .mbr-header--inline {
    padding: 47px 0 38px 0;
  }
  .mbr-header--inline .mbr-header__text {
    display: block;
    margin: 0 0 38px 0;
  }
  .mbr-header--auto-align .mbr-header__text,
  .mbr-header--auto-align .mbr-header__subtext {
    left: 0;
    text-align: center !important;
  }
}
@media (min-width: 768px) {
  .mbr-header--reduce {
    margin-top: -5px;
    top: 2px;
  }
  .mbr-header--reduce .mbr-header__text {
    font-size: 16px;
    letter-spacing: 1px;
    line-height: 1.1em;
    padding-top: 0.4em;
    margin-top: -0.4em;
  }
}
.mbr-social-icons__icon {
  -webkit-transition: all 0.2s ease-in-out 0s;
  -o-transition: all 0.2s ease-in-out 0s;
  transition: all 0.2s ease-in-out 0s;
  color: #fff;
  cursor: pointer;
  display: inline-block;
  font-size: 29px;
  height: 56px;
  line-height: 61px;
  margin: 0 10px 13px 0;
  position: relative;
  text-align: center;
  width: 56px;
}
.mbr-social-icons__icon:hover {
  color: #fff;
}
.mbr-social-icons--style-1 .mbr-social-icons__icon:hover {
  background: #252525 !important;
}
.mbr-contacts {
  color: #9c9c9c;
  font-size: 14px;
  line-height: 1.7em;
  padding: 45px 0 46px;
}
.mbr-contacts__img {
  max-width: 100%;
  margin: 6px 0 5px 40px;
}
.mbr-contacts__img--left {
  margin-left: 0;
}
.mbr-contacts__text {
  margin: 0;
}
.mbr-contacts__header {
  color: #fff;
  font-size: 14px;
  letter-spacing: 1px;
  margin-bottom: 20px;
  margin-top: 3px;
}
.mbr-contacts__list {
  list-style: none;
  margin: 0;
  padding: 0;
}
@media (max-width: 767px) {
  .mbr-contacts__img {
    margin-bottom: 10px;
  }
  .mbr-contacts__header {
    margin-top: 20px;
    margin-bottom: 10px;
  }
  .mbr-contacts__column {
    margin-top: 37px;
  }
}
.mbr-footer {
  color: #9c9c9c;
  font-size: 13px;
  letter-spacing: 1px;
  line-height: 1.5em;
  padding: 37px 0 39px;
  word-spacing: 1px;
}
.mbr-footer__copyright {
  margin: 0;
}
.mbr-buttons {
  margin: -26px 0 13px 0;
  position: relative;
  text-align: left;
  top: 26px;
}
.mbr-buttons__btn,
.mbr-buttons__link {
  margin: 0 10px 13px 0;
}
.mbr-buttons__btn,
.mbr-buttons__link,
.mbr-buttons__btn:hover,
.mbr-buttons__link:hover {
  text-decoration: none;
}
.mbr-buttons--top {
  top: 44px;
  margin-top: -62px;
}
.mbr-buttons--no-offset {
  margin-top: 0;
  top: 0;
}
.mbr-buttons--only-links {
  left: -20px;
}
.mbr-buttons--center {
  left: 5px;
  text-align: center;
}
.mbr-buttons--center.mbr-buttons--only-links {
  left: 0;
}
.mbr-buttons--right {
  text-align: right;
}
.mbr-buttons--right .mbr-buttons__btn,
.mbr-buttons--right .mbr-buttons__link {
  margin: 0 0 13px 10px;
}
.mbr-buttons--right.mbr-buttons--only-links {
  left: 20px;
}
.mbr-buttons--activated {
  left: 5px;
  text-align: center;
}
.mbr-buttons--activated .mbr-buttons__btn,
.mbr-buttons--activated .mbr-buttons__link {
  margin-left: 0;
  margin-right: 0;
}
.mbr-buttons--activated .mbr-buttons__link {
  font-size: 25px;
  padding: 10px 30px 2px;
}
.mbr-buttons--activated .mbr-buttons__btn {
  font-size: 15px;
  margin-top: 9px;
  padding: 15px 30px;
}
.mbr-buttons--freeze.mbr-buttons--activated .mbr-buttons__link {
  font-size: 25px !important;
}
.mbr-buttons--freeze.mbr-buttons--activated .mbr-buttons__link,
.mbr-buttons--freeze.mbr-buttons--activated .mbr-buttons__link:hover {
  color: #fff !important;
}
.mbr-buttons--freeze.mbr-buttons--activated .mbr-buttons__btn {
  font-size: 15px !important;
}
@media (max-width: 991px) {
  .mbr-buttons--active {
    left: 5px;
    text-align: center;
  }
  .mbr-buttons--active .mbr-buttons__btn,
  .mbr-buttons--active .mbr-buttons__link {
    margin-left: 0;
    margin-right: 0;
  }
  .mbr-buttons--active .mbr-buttons__link {
    font-size: 25px;
    padding: 10px 30px 2px;
  }
  .mbr-buttons--active .mbr-buttons__btn {
    font-size: 15px;
    margin-top: 9px;
    padding: 15px 30px;
  }
  .mbr-buttons--freeze.mbr-buttons--active .mbr-buttons__link {
    font-size: 25px !important;
  }
  .mbr-buttons--freeze.mbr-buttons--active .mbr-buttons__link,
  .mbr-buttons--freeze.mbr-buttons--active .mbr-buttons__link:hover {
    color: #fff !important;
  }
  .mbr-buttons--freeze.mbr-buttons--active .mbr-buttons__btn {
    font-size: 15px !important;
  }
}
@media (max-width: 767px) {
  .mbr-buttons--auto-align {
    left: 5px;
    margin-top: -26px;
    text-align: center;
    top: 26px;
  }
  .mbr-buttons--auto-align.mbr-buttons--only-links {
    left: 0;
  }
}
@media (max-width: 530px) {
  .mbr-buttons {
    left: 0;
  }
  .mbr-buttons__btn,
  .mbr-buttons__link,
  .mbr-buttons--right .mbr-buttons__btn,
  .mbr-buttons--right .mbr-buttons__link {
    display: inline-block;
    margin: 0 0 13px 0;
    text-align: center;
    width: 100%;
  }
  .mbr-buttons--activated .mbr-buttons__btn,
  .mbr-buttons--activated .mbr-buttons__link,
  .mbr-buttons--active .mbr-buttons__btn,
  .mbr-buttons--active .mbr-buttons__link {
    width: auto;
  }
  .mbr-buttons--activated .mbr-buttons__btn,
  .mbr-buttons--active .mbr-buttons__btn {
    margin-top: 9px;
  }
}
.mbr-article {
  color: #777;
  font-size: 17px;
  line-height: 27px;
  text-align: left;
  position: relative;
  margin-top: -21px;
  top: 14px;
}
.mbr-article--wysiwyg h1,
.mbr-article--wysiwyg h2,
.mbr-article--wysiwyg h3,
.mbr-article--wysiwyg h4,
.mbr-article--wysiwyg h5,
.mbr-article--wysiwyg h6 {
  color: #252525;
  display: block;
  font-weight: bold;
  line-height: 1.3em;
  text-align: left;
}
.mbr-article--wysiwyg h1 {
  font-size: 27px;
  letter-spacing: 3px;
}
.mbr-article--wysiwyg h2 {
  font-size: 23px;
  letter-spacing: 2px;
}
.mbr-article--wysiwyg h3 {
  font-size: 19px;
  letter-spacing: 1px;
}
.mbr-article--wysiwyg h4 {
  font-size: 14px;
}
.mbr-article--wysiwyg h5 {
  font-size: 11px;
}
.mbr-article--wysiwyg h6 {
  font-size: 10px;
}
.mbr-article--wysiwyg p,
.mbr-article--wysiwyg ul,
.mbr-article--wysiwyg ol,
.mbr-article--wysiwyg blockquote {
  margin: 0 0 10px 0;
}
.mbr-article--wysiwyg blockquote {
  font-size: 17px;
  border-color: #f97352;
}
@media (max-width: 767px) {
  .mbr-article--auto-align.mbr-article--wysiwyg p,
  .mbr-article--auto-align {
    text-align: left !important;
  }
}
.social-likes__counter {
  -webkit-transition: all 0.2s ease-in-out 0s;
  -o-transition: all 0.2s ease-in-out 0s;
  transition: all 0.2s ease-in-out 0s;
  background: #3c3c3c;
  border-radius: 23px;
  font-size: 12px;
  height: 23px;
  line-height: 24px;
  min-width: 23px;
  padding: 0 5px;
  position: absolute;
  right: -7px;
  text-align: center;
  top: -7px;
}
.social-likes__counter_empty {
  display: none;
}
.social-likes_style-1 .social-likes__icon:hover {
  background: #252525 !important;
}
.social-likes_style-1 .social-likes__icon:hover .social-likes__counter {
  background: #f97352;
}
.social-likes_style-2 .social-likes__icon {
  background: #252525;
}
.social-likes_style-2 .social-likes__counter {
  background: #f97352;
}
.social-likes_style-2 .social-likes__icon:hover .social-likes__counter {
  background: #3c3c3c;
}
.mbr-plan {
  padding-bottom: 41px;
  padding-left: 1px;
  padding-right: 0;
  position: relative;
}
.mbr-plan--first,
.mbr-plan:first-child {
  padding-left: 0;
}
.mbr-plan--last,
.mbr-plan:last-child {
  padding-bottom: 93px;
}
.mbr-plan__box {
  background: #fff;
}
.mbr-plan__header {
  background: #444;
  overflow: hidden;
  padding: 20px 15px;
  color: #fff;
}
.mbr-plan__number {
  border-bottom: 1px dotted #ddd;
  color: #333;
  font-size: 80px;
  line-height: 0;
  margin: 0px 10px;
  padding: 41px 0;
  text-align: center;
  margin-bottom: 41px;
}
.mbr-plan__details {
  padding-bottom: 41px;
}
.mbr-plan__details ul,
.mbr-plan__list {
  list-style: none;
  margin: 0;
  padding: 0;
}
.mbr-plan__details li,
.mbr-plan__item {
  line-height: 40px;
  padding: 0 15px;
  text-align: center;
}
.mbr-plan__buttons {
  overflow: hidden;
  padding: 0 15px 41px;
}
.mbr-plan--favorite {
  margin-right: -1px;
  margin-top: -30px;
  padding-left: 0;
  top: 15px;
  z-index: 5;
}
.mbr-plan--favorite .mbr-plan__number:before {
  content: "";
  display: block;
  height: 15px;
}
.mbr-plan--favorite .mbr-plan__box {
  padding-bottom: 15px;
  box-shadow: 0px 0px 20px 5px rgba(0, 0, 0, 0.1);
}
.mbr-plan--primary .mbr-plan__header {
  background: #4c6972;
}
.mbr-plan--success .mbr-plan__header {
  background: #7ac673;
}
.mbr-plan--info .mbr-plan__header {
  background: #27aae0;
}
.mbr-plan--warning .mbr-plan__header {
  background: #faaf40;
}
.mbr-plan--danger .mbr-plan__header {
  background: #f97352;
}
@media (max-width: 767px) {
  .mbr-plan,
  .mbr-plan--first,
  .mbr-plan:first-child {
    padding-left: 15px;
    padding-right: 15px;
  }
  .mbr-plan__number {
    font-size: 79px;
  }
  .mbr-plan__details {
    font-size: 17px;
  }
  .mbr-plan--favorite {
    margin: 0;
    top: 0;
  }
}
.mbr-number {
  display: inline-block;
  margin-top: -0.12em;
}
.mbr-number__num {
  display: inline-table;
  height: 1em;
}
.mbr-number__group {
  display: table-cell;
  font-weight: bold;
  position: relative;
  vertical-align: middle;
}
.mbr-number__left {
  display: none;
  font-size: 0.34em;
  line-height: 0;
  padding: 0px 5px;
  vertical-align: super;
}
.mbr-number__right {
  display: none;
  font-size: 0.25em;
  padding: 0px 5px;
  vertical-align: middle;
  white-space: nowrap;
}
.mbr-number__caption {
  display: block;
  font-size: 0.19em;
  line-height: 1em;
  opacity: 0.5;
  padding-top: 0.5em;
  text-align: center;
}
.mbr-number--price .mbr-number__value {
  padding-right: 0.28em;
}
.mbr-number--price .mbr-number__left {
  display: inline;
}
.mbr-number--short-price .mbr-number__left,
.mbr-number--short-price .mbr-number__right {
  display: inline;
}
.mbr-number--short-price .mbr-number__caption {
  display: none;
}
.mbr-number--inverse-price .mbr-number__group {
  top: 0.1em;
}
.mbr-number--inverse-price .mbr-number__left {
  display: none;
}
.mbr-number--inverse-price .mbr-number__value {
  padding-left: 0.28em;
}
.mbr-number--inverse-price .mbr-number__right {
  display: inline;
}
.engine {
    position: absolute;
	text-indent: -2400px;
	text-align: center;
	padding: 0;
}
  .mbr-hero {
            background: linear-gradient(45deg, 	#898989b6, #E9EAEC);
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 24px;
            border-radius: 10px;
        }
        .mbr-hero{
            font-size: 20px;
            font-family: poppins;
            font-weight: bolder;
            margin-bottom: 10px;
            color: #3c3c3c;
        }

        .mbr-hero__text{
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .mbr-hero__subtext {
            font-size: 15px;
            max-width: 700px;
            margin: 0 auto;
            font-weight: 300;
        }
</style>
<section class="mbr-slider mbr-section mbr-section--no-padding carousel slide" data-ride="carousel" data-wrap="true" data-interval="5000" id="slider-5" style="background-color: #4c6972;">
  <div class="mbr-section__container">
      <div>
          <ol class="carousel-indicators">
              <li data-app-prevent-settings="" data-target="#slider-5" data-slide-to="0" class="active"></li><li data-app-prevent-settings="" data-target="#slider-5" data-slide-to="1"></li><li data-app-prevent-settings="" data-target="#slider-5" class="" data-slide-to="2"></li>
          </ol>
          <div class="carousel-inner" role="listbox">
              <div class="mbr-box mbr-section mbr-section--relative mbr-section--fixed-size mbr-section--bg-adapted item dark center mbr-section--full-height active" style="background-image: url(banner/2.png);">
                  <div class="mbr-box__magnet mbr-box__magnet--center-right mbr-box__magnet--sm-padding">
                                          
                      <div class=" container">
                          
                          <div class="row">
                              <div class=" col-md-6 col-md-offset-5">  

                              <div class="mbr-hero">
                                <h4 style="color: #333333ad; font-size: 20px;font-family: poppins; margin-right: 15px; font-weight: bold;">A1 Sportsx</h4>
                                  <h1 class="mbr-hero__text">Premium Sports Gear, A1 Quality</h1>

                                  <p class="mbr-hero__subtext">Push your limits and achieve greatness with top-tier sports gear and expert insights. Whether you're training, competing, or just having fun, A1 Sports is your ultimate companion in the world of athletics.</p>
                              </div>
                              <div class="mbr-buttons btn-inverse mbr-buttons--left mbr-buttons--right"><a class="mbr-buttons__btn btn btn-lg" href="#"></a> <a class="mbr-buttons__btn btn btn-lg btn-default" href="#"></a></div>
                              </div>
                          </div>
                      </div>
                  </div>
              </div><div class="mbr-box mbr-section mbr-section--relative mbr-section--fixed-size mbr-section--bg-adapted item dark center mbr-section--full-height" style="background-image: url(images/banner/2.png);">
                  <div class="mbr-box__magnet mbr-box__magnet--center-center mbr-box__magnet--sm-padding">
                                          
                      <div class=" container">
                          
                          <div class="row">
                              <div class=" col-md-8 col-md-offset-2">  

                              <div class="mbr-hero">
                                <h4 style="color: #333333ad; font-size: 20px;font-family: poppins; margin-right: 15px; font-weight: bold;">A1 Sportsx</h4>

                                  <h1 class="mbr-hero__text">Gear Up for Success</h1>
                                  <p class="mbr-hero__subtext">From premium apparel to cutting-edge equipment, we provide everything you need to perform at your best. Experience the perfect blend of comfort, durability, and innovation with our top-quality products.</p>
                              </div>
                              <div class="mbr-buttons btn-inverse mbr-buttons--center"><a class="mbr-buttons__btn btn btn-lg" href="#"></a> <a class="mbr-buttons__btn btn btn-lg btn-default" href="#"></a></div>
                              </div>
                          </div>
                      </div>
                  </div>
              </div><div class="mbr-box mbr-section mbr-section--relative mbr-section--fixed-size mbr-section--bg-adapted item dark center mbr-section--full-height" style="background-image: url(banner/1.png);">
                  <div class="mbr-box__magnet mbr-box__magnet--center-left mbr-box__magnet--sm-padding">
                                          
                      <div class=" container">
                          
                          <div class="row">
                              <div class=" col-md-6 col-md-offset-1">  

                              <div class="mbr-hero">
                                <h4 style="color: #333333ad;font-size: 20px;font-family: poppins; margin-right: 15px; font-weight: bold;">A1 Sportsx</h4>

                                  <h1 class="mbr-hero__text">Providing Premium Sports Equipment Worldwide</h1>

                                  <p class="mbr-hero__subtext">Unlock your full potential with expert training tips, workout guides, and performance strategies. Stay ahead of the competition and turn your passion into excellence with A1 Sports!  </p>
                              </div>
                              <div class="mbr-buttons btn-inverse mbr-buttons--left"><a class="mbr-buttons__btn btn btn-lg" href="#"></a> <a class="mbr-buttons__btn btn btn-lg btn-default" href="#"></a></div>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
          
          <a data-app-prevent-settings="" class="left carousel-control" role="button" data-slide="prev" href="#slider-5">
              <span aria-hidden="true"> &lt;</span>
              <span class="sr-only">Previous</span>
          </a>
          <a data-app-prevent-settings="" class="right carousel-control" role="button" data-slide="next" href="#slider-5">
              <span aria-hidden="true">&gt;</span>
              <span class="sr-only">Next</span>
          </a>
      </div>
  </div>
</section>

      <!-- <div id="mainbanner">
        <div class="flexslider">
          <ul class="slides">
            <li>
              <img src="banner/2.png" alt="" />
              <div class="container">
                <div class="kode-caption">       
                	<h2>Elevate Your Game with A1 Sports</h2>
                    <div class="clearfix"></div>        
                  <p>Push your limits and achieve greatness with top-tier sports gear and expert insights. Whether you're training, competing, or just having fun, A1 Sports is your ultimate companion in the world of athletics.
                  </p>
                  <div class="clearfix"></div>
                  <a class="kode-modren-btn thbg-colortwo" href="#">Read More</a>
                </div>
              </div>
            </li>
            <li>
              <img src="banner/3.png" alt="" />
              <div class="container">
                <div class="kode-caption">       
                	<h2> Gear Up for Success</h2> 
                    <div class="clearfix"></div>          
                  <p>From premium apparel to cutting-edge equipment, we provide everything you need to perform at your best. Experience the perfect blend of comfort, durability, and innovation with our top-quality products.
                  </p>
                  <div class="clearfix"></div>
                  <a class="kode-modren-btn thbg-colortwo" href="#">Read More</a>
                </div>
              </div>
            </li>
            <li>
              <img src="banner/1.png" alt="" />
              <div class="container">
                <div class="kode-caption">       
                	<h2>Train Smarter, Play Harder </h2>
                    <div class="clearfix"></div>        
                  <p>Unlock your full potential with expert training tips, workout guides, and performance strategies. Stay ahead of the competition and turn your passion into excellence with A1 Sports!  </p>
                  <div class="clearfix"></div>
                  <a class="kode-modren-btn thbg-colortwo" href="#">Read More</a>
                </div>
              </div>
            </li>
          </ul>
        </div>
      </div> -->
      <!--// Main Banner //-->


<!--// About Start //-->
<style>
  * {
  font-family: Nunito, sans-serif;
}

.responsive-container-block {
  min-height: 75px;
  height: fit-content;
  width: 100%;
  padding-top: 0px;
  padding-right: 0px;
  padding-bottom: 0px;
  padding-left: 0px;
  display: flex;
  flex-wrap: wrap;
  margin-top: 0px;
  margin-right: auto;
  margin-bottom: 0px;
  margin-left: auto;
  justify-content: flex-start;
}

.text-blk {
  margin-top: 0px;
  margin-right: 0px;
  margin-bottom: 0px;
  margin-left: 0px;
  padding-top: 10px;
  padding-right: 10px;
  padding-bottom: 10px;
  padding-left: 10px;
  line-height: 25px;
}

.responsive-container-block.bigContainer {
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding-top: 10px;
  padding-right: 50px;
  padding-bottom: 10px;
  padding-left: 50px;
}

.text-blk.headingText {
  font-size: 23px;
  font-weight: 700;
  line-height: 28px;
  color: rgb(0, 135, 177);
  margin-top: 0px;
  margin-right: 0px;
  margin-bottom: 10px;
  margin-left: 0px;
  padding-top: 0px;
  padding-right: 10px;
  padding-bottom: 0px;
  padding-left: 0px;
}

.allText {
  padding-top: 0px;
  padding-right: 0px;
  padding-bottom: 0px;
  padding-left: 0px;
  width: 50%;
  margin-top: 0px;
  margin-right: 0px;
  margin-bottom: 0px;
  margin-left: 0px;
}

.text-blk.subHeadingText {
  color: rgb(102, 102, 102);
  font-size: 32px;
  line-height: 40px;
  font-weight: 700;
  margin-top: 0px;
  margin-right: 0px;
  margin-bottom: 15px;
  margin-left: 0px;
  padding-top: 0px;
  padding-right: 10px;
  padding-bottom: 0px;
  padding-left: 0px;
}

.text-blk.description {
  font-size: 18px;
  line-height: 28px;
  color: rgb(153, 153, 153);
  padding-top: 0px;
  padding-right: 10px;
  padding-bottom: 0px;
  padding-left: 0px;
  margin-top: 0px;
  margin-right: 0px;
  margin-bottom: 40px;
  margin-left: 0px;
}

.explore {
  font-size: 18px;
  line-height: 28px;
  color: rgb(255, 255, 255);
  background-color: rgb(65, 160, 108);
  border-top-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 0px;
  border-left-width: 0px;
  border-top-style: outset;
  border-right-style: outset;
  border-bottom-style: outset;
  border-left-style: outset;
  border-top-color: rgb(146, 244, 215);
  border-right-color: rgb(146, 241, 244);
  border-bottom-color: rgb(154, 244, 146);
  border-left-color: rgb(98, 161, 79);
  border-image-source: initial;
  border-image-slice: initial;
  border-image-width: initial;
  border-image-outset: initial;
  border-image-repeat: initial;
  cursor: pointer;
  box-shadow: rgba(244, 152, 146, 0.25) 0px 10px 20px;
  border-top-left-radius: 10px;
  border-top-right-radius: 10px;
  border-bottom-right-radius: 10px;
  border-bottom-left-radius: 10px;
  padding-top: 9px;
  padding-right: 45px;
  padding-bottom: 9px;
  padding-left: 45px;
}

.explore:hover {
  background-image: initial;
  background-position-x: initial;
  background-position-y: initial;
  background-size: initial;
  background-repeat-x: initial;
  background-repeat-y: initial;
  background-attachment: initial;
  background-origin: initial;
  background-clip: initial;
  background-color: rgb(234, 255, 240);
  color: rgb(32, 126, 60);
}

.responsive-container-block.Container {
  margin-top: 80px;
  margin-right: auto;
  margin-bottom: 50px;
  margin-left: auto;
  justify-content: center;
  align-items: center;
  max-width: 1320px;
  padding-top: 10px;
  padding-right: 10px;
  padding-bottom: 10px;
  padding-left: 10px;
}

.responsive-container-block.Container.bottomContainer {
  flex-direction: row;
  margin-top: 50px;
  margin-right: auto;
  margin-bottom: 50px;
  margin-left: auto;
}

.allText.aboveText {
  margin-top: 0px;
  margin-right: 0px;
  margin-bottom: 0px;
  margin-left: 40px;
}

.allText.bottomText {
  margin-top: 0px;
  margin-right: 10px;
  margin-bottom: 0px;
  margin-left: 0px;
}

.mainVideo {
  width: 85%;
  height: 450px;
  margin-top: -30px;
  margin-right: 0px;
  margin-bottom: 0px;
  margin-left: 0px;
  border-top-left-radius: 10px;
  border-top-right-radius: 10px;
  border-bottom-right-radius: 10px;
  border-bottom-left-radius: 10px;
}

.videoContainer {
  width: 46%;
  height: 600px;
  display: flex;
  justify-content: flex-start;
  align-items: center;
  position: relative;
  padding-top: 0px;
  padding-right: 0px;
  padding-bottom: 0px;
  padding-left: 10px;
}

.mainVideo {
  z-index: 10;
}

.dotsImg {
  position: absolute;
  width: 80%;
  height: 600px;
  top: 0px;
  right: 0px;
  object-fit: cover;
}

@media (max-width: 1024px) {
  .responsive-container-block.Container {
    max-width: 850px;
  }

  .text-blk.description {
    font-size: 18px;
  }

  .allText {
    width: 40%;
    margin-top: 0px;
    margin-right: 0px;
    margin-bottom: 0px;
    margin-left: 20px;
  }

  .responsive-container-block.bigContainer {
    padding-top: 10px;
    padding-right: 10px;
    padding-bottom: 10px;
    padding-left: 10px;
  }

  .text-blk.subHeadingText {
    font-size: 30px;
  }

  .responsive-container-block.Container.bottomContainer {
    margin-top: 80px;
    margin-right: auto;
    margin-bottom: 50px;
    margin-left: auto;
  }

  .responsive-container-block.Container {
    max-width: 830px;
  }

  .allText.aboveText {
    margin-top: 30px;
    margin-right: 0px;
    margin-bottom: 0px;
    margin-left: 40px;
  }

  .allText.bottomText {
    margin-top: 30px;
    margin-right: 40px;
    margin-bottom: 0px;
    margin-left: 0px;
  }

  .allText.bottomText {
    width: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    margin-top: 30px;
    margin-right: 0px;
    margin-bottom: 30px;
    margin-left: 0px;
  }

  .responsive-container-block.Container.bottomContainer {
    flex-direction: column;
  }

  .text-blk.headingText {
    text-align: center;
    font-size: 22px;
  }

  .text-blk.subHeadingText {
    text-align: center;
  }

  .text-blk.description {
    text-align: center;
  }

  .explore {
    margin-top: 0px;
    margin-right: auto;
    margin-bottom: 0px;
    margin-left: auto;
  }

  #inc0s {
    margin-top: 0px;
    margin-right: auto;
    margin-bottom: 0px;
    margin-left: auto;
  }

  .dotsImg {
    width: 50%;
    left: 50%;
    transform: translateX(-50%);
  }

  .videoContainer {
    width: 100%;
    padding-top: 0px;
    padding-right: 0px;
    padding-bottom: 0px;
    padding-left: 0px;
  }

  .mainVideo {
    width: 100%;
  }

  .allText.bottomText {
    margin-top: 30px;
    margin-right: 0px;
    margin-bottom: 60px;
    margin-left: 0px;
  }

  .text-blk.description {
    padding-top: 0px;
    padding-right: 0px;
    padding-bottom: 0px;
    padding-left: 0px;
  }

  .text-blk.headingText {
    padding-top: 0px;
    padding-right: 0px;
    padding-bottom: 0px;
    padding-left: 0px;
  }

  .text-blk.subHeadingText {
    padding-top: 0px;
    padding-right: 0px;
    padding-bottom: 0px;
    padding-left: 0px;
  }

  .mainVideo {
    margin-top: 0px;
    margin-right: 0px;
    margin-bottom: 0px;
    margin-left: 0px;
  }
}

@media (max-width: 768px) {
  .allText {
    width: 100%;
    margin-top: 0px;
    margin-right: 0px;
    margin-bottom: 0px;
    margin-left: 0px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding-top: 0px;
    padding-right: 0px;
    padding-bottom: 0px;
    padding-left: 0px;
  }

  .responsive-container-block.Container {
    flex-direction: column;
    height: auto;
  }

  .text-blk.headingText {
    text-align: center;
  }

  .text-blk.subHeadingText {
    text-align: center;
    font-size: 28px;
    line-height: 38px;
  }

  .text-blk.description {
    text-align: center;
    font-size: 18px;
    line-height: 27px;
  }

  .allText {
    margin-top: 40px;
    margin-right: 0px;
    margin-bottom: 0px;
    margin-left: 0px;
  }

  .allText.aboveText {
    margin-top: 40px;
    margin-right: 0px;
    margin-bottom: 0px;
    margin-left: 0px;
  }

  .responsive-container-block.Container {
    margin-top: 80px;
    margin-right: auto;
    margin-bottom: 50px;
    margin-left: auto;
  }

  .responsive-container-block.Container.bottomContainer {
    margin-top: 50px;
    margin-right: auto;
    margin-bottom: 50px;
    margin-left: auto;
    padding-top: 0px;
    padding-right: 0px;
    padding-bottom: 0px;
    padding-left: 10px;
  }

  .allText.bottomText {
    margin-top: 40px;
    margin-right: 0px;
    margin-bottom: 0px;
    margin-left: 0px;
  }

  .allText.bottomText {
    margin-top: 40px;
    margin-right: 0px;
    margin-bottom: 60px;
    margin-left: 0px;
  }

  .mainVideo {
    height: 400px;
  }

  .videoContainer {
    height: 550px;
  }

  .explore {
    font-size: 16px;
    padding-top: 8px;
    padding-right: 40px;
    padding-bottom: 8px;
    padding-left: 40px;
  }

  .responsive-container-block.bigContainer {
    padding-top: 0px;
    padding-right: 50px;
    padding-bottom: 0px;
    padding-left: 50px;
  }
}

@media (max-width: 500px) {
  .responsive-container-block.Container {
    padding-top: 10px;
    padding-right: 0px;
    padding-bottom: 10px;
    padding-left: 0px;
    width: 100%;
    max-width: 100%;
  }

  .responsive-container-block.bigContainer {
    padding-top: 10px;
    padding-right: 25px;
    padding-bottom: 10px;
    padding-left: 25px;
  }

  .allText {
    padding-top: 0px;
    padding-right: 0px;
    padding-bottom: 0px;
    padding-left: 0px;
    width: 100%;
  }

  .responsive-container-block.bigContainer {
    padding-top: 10px;
    padding-right: 20px;
    padding-bottom: 10px;
    padding-left: 20px;
  }

  .explore {
    font-size: 16px;
    line-height: 25px;
    padding: 8px 35px 8px 35px;
  }

  .dotsImg {
    width: 80%;
    height: 100%;
  }

  .mainVideo {
    height: 260px;
  }

  .videoContainer {
    height: 320px;
  }

  .responsive-container-block.Container.bottomContainer {
    padding: 0 0 0 0;
  }

  .text-blk.description {
    font-size: 16px;
    line-height: 23px;
    margin: 0 0 30px 0;
  }

  .text-blk.subHeadingText {
    font-size: 24px;
  }

  @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@200;300;400;600;700;800&amp;display=swap');



.wk-desk-1 {
  width: 8.333333%;
}

.wk-desk-2 {
  width: 16.666667%;
}

.wk-desk-3 {
  width: 25%;
}

.wk-desk-4 {
  width: 33.333333%;
}

.wk-desk-5 {
  width: 41.666667%;
}

.wk-desk-6 {
  width: 50%;
}

.wk-desk-7 {
  width: 58.333333%;
}

.wk-desk-8 {
  width: 66.666667%;
}

.wk-desk-9 {
  width: 75%;
}

.wk-desk-10 {
  width: 83.333333%;
}

.wk-desk-11 {
  width: 91.666667%;
}

.wk-desk-12 {
  width: 100%;
}

@media (max-width: 1024px) {
  .wk-ipadp-1 {
    width: 8.333333%;
  }

  .wk-ipadp-2 {
    width: 16.666667%;
  }

  .wk-ipadp-3 {
    width: 25%;
  }

  .wk-ipadp-4 {
    width: 33.333333%;
  }

  .wk-ipadp-5 {
    width: 41.666667%;
  }

  .wk-ipadp-6 {
    width: 50%;
  }

  .wk-ipadp-7 {
    width: 58.333333%;
  }

  .wk-ipadp-8 {
    width: 66.666667%;
  }

  .wk-ipadp-9 {
    width: 75%;
  }

  .wk-ipadp-10 {
    width: 83.333333%;
  }

  .wk-ipadp-11 {
    width: 91.666667%;
  }

  .wk-ipadp-12 {
    width: 100%;
  }
}

@media (max-width: 768px) {
  .wk-tab-1 {
    width: 8.333333%;
  }

  .wk-tab-2 {
    width: 16.666667%;
  }

  .wk-tab-3 {
    width: 25%;
  }

  .wk-tab-4 {
    width: 33.333333%;
  }

  .wk-tab-5 {
    width: 41.666667%;
  }

  .wk-tab-6 {
    width: 50%;
  }

  .wk-tab-7 {
    width: 58.333333%;
  }

  .wk-tab-8 {
    width: 66.666667%;
  }

  .wk-tab-9 {
    width: 75%;
  }

  .wk-tab-10 {
    width: 83.333333%;
  }

  .wk-tab-11 {
    width: 91.666667%;
  }

  .wk-tab-12 {
    width: 100%;
  }
}

@media (max-width: 500px) {
  .wk-mobile-1 {
    width: 8.333333%;
  }

  .wk-mobile-2 {
    width: 16.666667%;
  }

  .wk-mobile-3 {
    width: 25%;
  }

  .wk-mobile-4 {
    width: 33.333333%;
  }

  .wk-mobile-5 {
    width: 41.666667%;
  }

  .wk-mobile-6 {
    width: 50%;
  }

  .wk-mobile-7 {
    width: 58.333333%;
  }

  .wk-mobile-8 {
    width: 66.666667%;
  }

  .wk-mobile-9 {
    width: 75%;
  }

  .wk-mobile-10 {
    width: 83.333333%;
  }

  .wk-mobile-11 {
    width: 91.666667%;
  }

  .wk-mobile-12 {
    width: 100%;
  }
}
}
</style>
    <!--// Content //-->
    <div class="responsive-container-block bigContainer">
      <div class="responsive-container-block Container bottomContainer">
        <div class="allText bottomText">
          <p class="text-blk headingText" style="font-size: 16px; font-family: poppins; color: #3c3c3c;">
            About
          </p>
          <p class="text-blk subHeadingText" style="font-size: 22px; font-family: poppins; color: #236e48;">
            "Ultimate Sports Gear & Updates"
          </p>
          <p class="text-blk description" style="font-size: 14px; font-family: poppins; color: #3c3c3c;">
            At A1 Sportsx, we provide exciting opportunities for athletes, retailers, and distributors to access premium sports gear. Partner with us to grow your business, enhance performance, and innovate in the ever-evolving sports industry.
          </p>
          <p class="text-blk description" style="font-size: 14px; font-family: poppins; color: #3c3c3c;">A1 Sportsx offers exceptional opportunities for athletes, retailers, and distributors to thrive in the competitive sports industry. Whether you're looking for high-quality gear, business partnerships, or innovative solutions, we support your journey with reliable products, expert guidance, and a commitment to excellence in sports manufacturing and distribution.</p>
          <a>
            <button class="explore"><a href="about.html">
              View More</a>
            </button>
          </a>
        </div>
        <div class="videoContainer">
          <iframe allowfullscreen="allowfullscreen" class="mainVideo" controls="controls" src="banner/abb.png">
          </iframe>
          <img class="dotsImg image-block" src="extra-images/bg/1.png">
        </div>
      </div>
    </div>
<!--// About end //-->

      <!--// Main Content //-->
      <!-- <div class="kode-content">
        
		<section class="pick-event padding-30-topbottom margin-top-minus-40">
        	<div class="container">
            	<div class="heading">
                    <h2>Search Match</h2>
                </div>
                <div class="form">
                	<div class="cover">
                    	<input type="text">
                        <i class="fa fa-search"></i>
                    </div>
                    <div class="cover">
                    	<input type="text">
                        <i class="fa fa-calendar"></i>
                    </div>
                    <div class="cover">
                        <div class="dropdown">
                            <button aria-expanded="true" data-toggle="dropdown" id="dropdownMenu1" type="button" class="dropdown-toggle">
                            Dropdown
                            <i class="fa fa-bars"></i>
                            </button>
                            <ul aria-labelledby="dropdownMenu1" role="menu" class="dropdown-menu">
                                <li role="presentation"><a href="#" tabindex="-1" role="menuitem">Action</a></li>
                                <li role="presentation"><a href="#" tabindex="-1" role="menuitem">Another action</a></li>
                                <li role="presentation"><a href="#" tabindex="-1" role="menuitem">Something else here</a></li>
                                <li role="presentation"><a href="#" tabindex="-1" role="menuitem">Separated link</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="cover">
                    	<a class="kode-modren-btn thbg-colortwo">Find Event</a>
                    </div>
                </div>
            </div>
        </section>		

        <!--// Page Content //-->
        <!-- <section class="kode-pagesection padding-30-topbottom bg-white" style="font-size: 14px; font-family: poppins;">
          <div class="container">
            <div class="row">

              <div class="kode-result-list shape-view col-md-12">
				<div class="heading heading-12 margin-top30-bottom80">
					<p>Devoted to</p>
					<h2><span class="left"></span>Current Match Statistics <span class="right"></span></h2>
				</div>
				<div class="clear clearfix"></div>
                <div class="row">
                  <div class="col-md-6">
                    <article>
                      <span class="kode-result-count thbg-colortwo">3</span>
                      <div class="kode-result-thumb">
                        <a href="#"><img src="extra-images/result-logo1.png" alt=""></a>
                      </div>
                      <div class="kode-result-info">
                        <h2><a href="#">Tiburones</a> <span>Win</span></h2>
                        <ul>
                          <li>CareaL <span>(17’)</span></li>
                          <li>Wellington Silva <span>(51’)</span></li>
                          <li>John gaga <span>(91’)</span></li>
                        </ul>
                      </div>
                    </article>
                  </div>
                  <div class="col-md-6">
                    <article class="kode-even">
                      <span class="kode-result-count thbg-colortwo">2</span>
                      <div class="kode-result-thumb">
                        <a href="#"><img src="extra-images/result-logo2.png" alt=""></a>
                      </div>
                      <div class="kode-result-info">
                        <h2><a href="#">Club DE.C.V</a> <span>Los</span></h2>
                        <ul>
                          <li>CareaL <span>(17’)</span></li>
                          <li>Wellington Silva <span>(51’)</span></li>
                        </ul>
                      </div>
                    </article>
                  </div>
                </div>
              </div>
              
            </div>
          </div>
        </section> -->
        <!--// Page Content //-->
		
		 <!--// Page Content //-->
        <!-- <section class="kode-pagesection kode-sport-section kode-parallax">
          <div class="container">
            <div class="row">
                <div class="col-md-12">
					<div class="heading heading-12 margin-top5-bottom10-flat">
						<p>Is Your Team Ready For Next Match!</p>
						<h2><span class="left"></span>Next Match Started In<span class="right"></span></h2>
					</div>
                  <div class="kode-fixer-counter">
                    <div id="kodeCountdown"></div>
                  </div>
                  <div class="kode-team-match">
                    <ul>
                      <li><a href="#"><img src="extra-images/fixer-logo1.png" alt=""></a></li>
                      <li class="home-kode-vs"><a href="#" class="kode-modren-btn thbg-colortwo">vs</a></li>
                      <li><a href="#"><img src="extra-images/fixer-logo2.png" alt=""></a></li>
                    </ul>
                    <div class="clearfix"></div>
                    <span class="kode-subtitle">Cycle Racing, Hockey May 18, 2015 14:30 - 16:00 CAMBRIDGESHIRE-UK</span>
                  </div>

                </div>
              </div>
            </div>
        </section> -->
        <!--// Page Content //-->
		
        <!--// Page Content //-->
        <!-- <section class="kode-pagesection top_player_section" style="font-size: 14px; font-family: poppins;" >
          <div class="container">
            <div class="row">

              <div class="col-md-12">
                <div class="kode-section-title"> <h2>Top Player</h2> </div>

                  <div class="owl-carousel-team owl-theme kode-team-list next-prev-style">
                    <div class="item">
                      <figure><a href="#" class="kode-team-thumb"><img src="extra-images/pr1.png" alt=""></a>
                        <figcaption>
                          <ul class="kode-team-network">
                            <li><a href="#" class="fa fa-facebook"></a></li>
                            <li><a href="#" class="fa fa-twitter"></a></li>
                            <li><a href="#" class="fa fa-linkedin"></a></li>
                          </ul>
                          <div class="clearfix"></div>
                          <h2><a href="#">Sergio Ramos</a></h2>
                          <a href="#" class="kode-modren-btn thbg-colortwo">View Detail</a>
                        </figcaption>
                      </figure>
                    </div>
                    <div class="item">
                      <figure><a href="#" class="kode-team-thumb"><img src="extra-images/pr3.png" alt=""></a>
                        <figcaption>
                          <ul class="kode-team-network">
                            <li><a href="#" class="fa fa-facebook"></a></li>
                            <li><a href="#" class="fa fa-twitter"></a></li>
                            <li><a href="#" class="fa fa-linkedin"></a></li>
                          </ul>
                          <div class="clearfix"></div>
                          <h2><a href="#">Wayne Rooney</a></h2>
                          <a href="#" class="kode-modren-btn thbg-colortwo">Vew Detail</a>
                        </figcaption>
                      </figure>
                    </div>
                    <div class="item">
                      <figure><a href="#" class="kode-team-thumb"><img src="extra-images/pr2.png" alt=""></a>
                        <figcaption>
                          <ul class="kode-team-network">
                            <li><a href="#" class="fa fa-facebook"></a></li>
                            <li><a href="#" class="fa fa-twitter"></a></li>
                            <li><a href="#" class="fa fa-linkedin"></a></li>
                          </ul>
                          <div class="clearfix"></div>
                          <h2><a href="#">Iker Casillas</a></h2>
                          <a href="#" class="kode-modren-btn thbg-colortwo">Vew Detail</a>
                        </figcaption>
                      </figure>
                    </div>
                    <div class="item">
                      <figure><a href="#" class="kode-team-thumb"><img src="extra-images/player-4.jpg" alt=""></a>
                        <figcaption>
                          <ul class="kode-team-network">
                            <li><a href="#" class="fa fa-facebook"></a></li>
                            <li><a href="#" class="fa fa-twitter"></a></li>
                            <li><a href="#" class="fa fa-linkedin"></a></li>
                          </ul>
                          <div class="clearfix"></div>
                          <h2><a href="#">Sergio Ramos</a></h2>
                          <a href="#" class="kode-modren-btn thbg-colortwo">Vew Detail</a>
                        </figcaption>
                      </figure>
                    </div>
                  </div>

              </div>
              
            </div>
          </div>
        </section> -->
        <!--// Page Content //-->
		
		<!-- <div class="kd-pagesection project_fact_inline">
        <div class="container">
          <div class="row">

            <div class="col-md-12">

              <!--// Counter Section //-->
              <!-- <div class="kd-counter"> -->
                <!-- <ul class="row">
                  <li class="col-md-3">
                    <i class="fa fa-soccer-ball-o fa-3x"></i>
                    <span class="word-count">3586</span>
                    <small>League Goals</small>
                  </li>
                  <li class="col-md-3">
                    <i class="fa fa-users fa-3x"></i>
                    <span class="word-count">206</span>
                    <small>League Players</small>
                  </li>
                  <li class="col-md-3">
                    <i class="fa fa-flag fa-3x"></i>
                    <span class="word-count">356</span>
                    <small>League Teams</small>
                  </li>
                  <li class="col-md-3">
                    <i class="fa fa-trophy fa-3x"></i>
                    <span class="word-count">57</span>
                    <small>League Awards</small>
                  </li>
                </ul>
              </div> -->
              <!--// Counter Section //-->

            <!-- </div>

          </div>
        </div>
      </div> -->
		 
		   <!--// Page Content //-->
        <!-- <section class="kode-pagesection kode-next-match-stat" >
          <div class="container">
            <div class="row">
<div class="col-md-12">
					<div class="heading heading-12 margin-top30-bottom10">
						<p>Is Your Team Ready For Next Match!</p>
						<h2><span class="left"></span>Match Of The Month<span class="right"></span></h2>
					</div>
				</div>	
		 <div class="col-md-4">
                  
                  <table class="kode-table kode-table-v2">
                    <thead>
                      <tr>
                        <th>Team</th>
                        <th>w</th>
                        <th>d</th>
                        <th>l</th>
                        <th>pts</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>Chelsea</td>
                        <td>11</td>
                        <td>02</td>
                        <td>00</td>
                        <td>42</td>
                      </tr>
                       <tr>
                        <td>Aresenal</td>
                        <td>11</td>
                        <td>02</td>
                        <td>00</td>
                        <td>42</td>
                      </tr>
                      <tr>
                        <td>Real Soccer</td>
                        <td>11</td>
                        <td>02</td>
                        <td>00</td>
                        <td>42</td>
                      </tr>
                      <tr>
                        <td>Real Madrid</td>
                        <td>11</td>
                        <td>02</td>
                        <td>00</td>
                        <td>42</td>
                      </tr>
                      <tr>
                        <td>City Club</td>
                        <td>11</td>
                        <td>02</td>
                        <td>00</td>
                        <td>42</td>
                      </tr>
                       <tr>
                        <td>Aresenal</td>
                        <td>11</td>
                        <td>02</td>
                        <td>00</td>
                        <td>42</td>
                      </tr>
                     
                      <tr>
                        <td>Real Madrid</td>
                        <td>11</td>
                        <td>02</td>
                        <td>00</td>
                        <td>42</td>
                      </tr>
                    </tbody>
                 </table>

                </div>		
		<div class="col-md-8">
			<div class="kode-inner-fixer">
				<div class="kode-team-match">
					<ul>
						<li><a href="#"><img src="extra-images/fixer-logo1.png" alt=""></a></li>
						<li class="home-kode-vs"><a href="#" class="kode-modren-btn thbg-colortwo">vs</a></li>
						<li><a href="#"><img src="extra-images/fixer-logo2.png" alt=""></a></li>
					</ul>
					<div class="clearfix"></div>
					<h3>Necca VS Hearld United</h3>
					<span class="kode-subtitle">Match Between Both Big Teams Starts <br />18, 2015 14:30 - 16:00 CAMBRIDGESHIRE-UK</span>
				</div>
			</div>
		</div>
		
              
            </div>
          </div>
        </section> -->
        <!--// Page Content //-->
		
<!-- 		
		<section class="kode-pagesection kode-video-section kode-parallax kode-gallery-pretty">
        	<div class="container">
            	<h2>Running Tutorial Session</h2>
                <a data-gal="prettyphoto" href="http://vimeo.com/7874398"><i class="fa fa-play"></i></a>
                <h4>Trainer : Roy Stone</h4>
                <p>Source: Youtube, Vimeo</p>
            </div>
        </section> -->

		 <!--// Page Content //-->
        <!-- <section class="kode-pagesection margin-bottom-40">
          <div class="container">
            <div class="row">
				<div class="col-md-12">
					<div class="heading heading-12 margin-top30-bottom10">
						<p>Is Your Team Ready For Next Match!</p>
						<h2><span class="left"></span>Matches Summery<span class="right"></span></h2>
					</div>
				</div>	
                <div class="col-md-8"  style="font-size: 12px; font-family: poppins;">
                  
                  <table class="kode-table">
                    <thead>
                      <tr>
                        <th>Upcoming Match</th>
                        <th>Date</th>
                        <th>Venue</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>City Club <span>VS</span>Soccer Queen</td>
                        <td>18/05/2015  14:30 - 16:00</td>
                        <td>Wembley Stadium</td>
                      </tr>
                       <tr>
                        <td>City Club <span>VS</span>Soccer Queen</td>
                        <td>18/05/2015  14:30 - 16:00</td>
                        <td>Wembley Stadium</td>
                      </tr>
                      <tr>
                        <td>City Club <span>VS</span>Soccer Queen</td>
                        <td>18/05/2015  14:30 - 16:00</td>
                        <td>Wembley Stadium</td>
                      </tr>
                      <tr>
                        <td>City Club <span>VS</span>Soccer Queen</td>
                        <td>18/05/2015  14:30 - 16:00</td>
                        <td>Wembley Stadium</td>
                      </tr>
                      <tr>
                        <td>City Club <span>VS</span>Soccer Queen</td>
                        <td>18/05/2015  14:30 - 16:00</td>
                        <td>Wembley Stadium</td>
                      </tr>
                      <tr>
                        <td>City Club <span>VS</span>Soccer Queen</td>
                        <td>18/05/2015  14:30 - 16:00</td>
                        <td>Wembley Stadium</td>
                      </tr>
                    </tbody>
                 </table>

                </div>

                <div class="col-md-4" style="font-size: 12px; font-family: poppins;">
                  
                  <table class="kode-table kode-table-v2">
                    <thead>
                      <tr>
                        <th>Team</th>
                        <th>w</th>
                        <th>d</th>
                        <th>l</th>
                        <th>pts</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>Chelsea</td>
                        <td>11</td>
                        <td>02</td>
                        <td>00</td>
                        <td>42</td>
                      </tr>
                       <tr>
                        <td>Aresenal</td>
                        <td>11</td>
                        <td>02</td>
                        <td>00</td>
                        <td>42</td>
                      </tr>
                      <tr>
                        <td>Real Soccer</td>
                        <td>11</td>
                        <td>02</td>
                        <td>00</td>
                        <td>42</td>
                      </tr>
                      <tr>
                        <td>Real Madrid</td>
                        <td>11</td>
                        <td>02</td>
                        <td>00</td>
                        <td>42</td>
                      </tr>
                      <tr>
                        <td>City Club</td>
                        <td>11</td>
                        <td>02</td>
                        <td>00</td>
                        <td>42</td>
                      </tr>
                       <tr>
                        <td>Aresenal</td>
                        <td>11</td>
                        <td>02</td>
                        <td>00</td>
                        <td>42</td>
                      </tr>
                      <tr>
                        <td>Real Soccer</td>
                        <td>11</td>
                        <td>02</td>
                        <td>00</td>
                        <td>42</td>
                      </tr>
                      <tr>
                        <td>Real Madrid</td>
                        <td>11</td>
                        <td>02</td>
                        <td>00</td>
                        <td>42</td>
                      </tr>
                    </tbody>
                 </table>

                </div>
              </div>
            </div>
        </section> -->
        <!--// Page Content //-->
      
	  
		

        <!--// Page Content //-->
        <!-- <section class="kode-pagesection kode-parallax kode-dark-overlay kode-modern-expert-blogger">
          <div class="container">
            <div class="row">

                <div class="col-md-12">
					<div class="heading heading-12 margin-top-bottom-30">
						<p>Is Your Team Ready For Next Match!</p>
						<h2 class="color-white"><span class="left"></span>Modern Expert Opinion<span class="right"></span></h2>
					</div>
                  
                  <div class="kode-blog-list kode-large-blog">
                    <ul class="row">

                      <li class="col-md-4">
                        <div class="kode-time-zoon">
                          <time datetime="2008-02-14 20:00">08<span>Feb</span></time>
                          <h5 style="font-family: poppins;font-weight: 700;"><a href="#" style="font-size: 18px; font-family: poppins;">Cricket : Elevate Your Game</a></h5>
                        </div>
                        <figure><a href="#"><img src="images/prettyPhoto/dark_rounded/1.png" alt=""></a></figure>
                        <div class="kode-blog-info">
                          <p style="font-size: 13px; font-family: poppins;">Cricket is more than just a game; it's a passion. Get expert insights, match strategies, and professional tips to enhance your skills. Stay ahead with the latest trends in batting, bowling, and fielding.</p> -->
                          <!-- <a href="#" class="kode-blog-btn">Read More</a> -->
                          <!-- <div class="clearfix"></div>
                          <ul class="kode-team-network">
                            <li><a class="fa fa-facebook" href="#"></a></li>
                            <li><a class="fa fa-twitter" href="#"></a></li>
                            <li><a class="fa fa-linkedin" href="#"></a></li>
                          </ul>
                        </div>
                      </li>
                      <li class="col-md-4">
                        <div class="kode-time-zoon">
                          <time datetime="2008-02-14 20:00">08<span>Feb</span></time>
                          <h5 style="font-family: poppins;font-weight: 700;"><a href="#" style="font-size: 18px; font-family: poppins;">Football : Master the Field</a></h5>
                        </div>
                        <figure><a href="#"><img src="images/prettyPhoto/dark_rounded/2.png" alt=""></a></figure>
                        <div class="kode-blog-info">
                          <p style="font-size: 13px; font-family: poppins;">From dribbling techniques to game-winning strategies, explore expert opinions on how to dominate the football field. Learn from professionals and improve your game today!
                          </p> -->
                          <!-- <a href="#" class="kode-blog-btn">Read More</a> -->
                          <!-- <div class="clearfix"></div>
                          <ul class="kode-team-network">
                            <li><a class="fa fa-facebook" href="#"></a></li>
                            <li><a class="fa fa-twitter" href="#"></a></li>
                            <li><a class="fa fa-linkedin" href="#"></a></li>
                          </ul>
                        </div>
                      </li>
                      <li class="col-md-4">
                        <div class="kode-time-zoon">
                          <time datetime="2008-02-14 20:00">08<span>Feb</span></time>
                          <h5 style="font-family: poppins;font-weight: 700;"><a href="#" style="font-size: 18px; font-family: poppins;">Multi-Sports Training & Gear</a></h5>
                        </div>
                        <figure><a href="#"><img src="images/prettyPhoto/dark_rounded/3.png" alt=""></a></figure>
                        <div class="kode-blog-info">
                          <p style="font-size: 13px; font-family: poppins;"
                          >Whether it’s basketball, tennis, or other sports, get the latest updates on training techniques, gear recommendations, and fitness tips to stay at the top of your game.
                          </p> -->
                          <!-- <a href="#" class="kode-blog-btn">Read More</a> -->
                          <!-- <div class="clearfix"></div>
                          <ul class="kode-team-network">
                            <li><a class="fa fa-facebook" href="#"></a></li>
                            <li><a class="fa fa-twitter" href="#"></a></li>
                            <li><a class="fa fa-linkedin" href="#"></a></li>
                          </ul>
                        </div>
                      </li>

                    </ul>
                    <div class="kode-align-btn"><a href="#" class="kode-modren-btn thbg-colortwo">View More</a></div>
                  </div>
                </div>
              </div>
            </div>
        </section> -->
        <!--// Page Content //-->
		  <!--// Page Content //-->
		<section class="kode-pagesection kode-matches-gallery">
			<div class="container">
				<div class="row">
					<div class="col-md-12">                  
						<div class="heading heading-12 margin-bottom-50">
							<p>Experience Innovation in Our Product Gallery</p>
							<h2 class="color-black"><span class="left"></span>Explore Our Sports Photos
                <span class="right"></span></h2>
						</div>
					</div>	
					 <div class="kode-pagecontent col-md-12">

                  <div class="kode-gallery kode-gallery-pretty">
                    <ul class="row">
                      <li class="col-md-4">
                        <figure><a href="#"><img src="extra-images/gallery/5.png" alt=""></a>
                          <figcaption><a data-gal="prettyphoto" href="extra-images/gallery/5.png" class="kode-gallery-hover thbg-color"><i class="fa fa-plus"></i></a></figcaption>
                        </figure>

                      </li>
                      <li class="col-md-4">
                        <figure><a href="#"><img src="extra-images/gallery2/15.png" alt=""></a>
                          <figcaption><a data-gal="prettyphoto" href="extra-images/gallery2/15.png" class="kode-gallery-hover thbg-color"><i class="fa fa-plus"></i></a></figcaption>
                        </figure>

                      </li>
                      <li class="col-md-4">
                        <figure><a href="#"><img src="extra-images/gallery/2.png" alt=""></a>
                          <figcaption><a data-gal="prettyphoto" href="extra-images/gallery/2.png" class="kode-gallery-hover thbg-color"><i class="fa fa-plus"></i></a></figcaption>
                        </figure>

                      </li>
                      <li class="col-md-4">
                        <figure><a href="#"><img src="extra-images/gallery/10.png" alt=""></a>
                          <figcaption><a data-gal="prettyphoto" href="extra-images/gallery/10.png" class="kode-gallery-hover thbg-color"><i class="fa fa-plus"></i></a></figcaption>
                        </figure>

                      </li>
                      <li class="col-md-4">
                        <figure><a href="#"><img src="extra-images/gallery/8.png" alt=""></a>
                          <figcaption><a data-gal="prettyphoto" href="extra-images/gallery/8.png" class="kode-gallery-hover thbg-color"><i class="fa fa-plus"></i></a></figcaption>
                        </figure>

                      </li>
                      <li class="col-md-4">
                        <figure><a data-ral="" href="#"><img src="extra-images/gallery2/10.png" alt=""></a>
                          <figcaption><a data-gal="prettyphoto" href="extra-images/gallery2/10.png" class="kode-gallery-hover thbg-color"><i class="fa fa-plus"></i></a></figcaption>
                        </figure>

                      </li>
                    </ul>
                  </div>

                </div>
				<div class="kode-align-btn"><a class="kode-modren-btn thbg-colortwo" href="gallery.html" style="color: #f0f0f0;">View More</a></div>
				</div>
			</div>
		</section>
        <!--// Page Content //-->
       
		
		<!--// Page Content //-->
        <section class="kode-pagesection kode-parallax kode-dark-overlay kode-woo-products-style">
          <div class="container">
            <div class="row">

              <div class="col-md-12">
                <div class="kode-section-title kode-white"> <h2 style="font-size: 18px; font-family: poppins;">Top Product</h2> </div>
                <div class="kode-shop-list">

                  <div class="owl-carousel owl-theme">
                    <div class="item">
                      <div class="kode-pro-inner">
                        <figure><a href="#"><img src="images/products/7.png" alt=""></a>
                          <figcaption>
                            <h4><a href="#" style="font-size: 16px; font-family: poppins; font-weight: 500;">Kashmir Willow Cricket Kit
                            </a></h4>
                            <!-- <p class="kode-pro-cat"><a href="#">Categories</a></p> -->
                          </figcaption>
                        </figure>
                        <!-- <div class="kode-pro-info">
                          <a href="#" class="add_to_cart"><i class="fa fa-shopping-cart"></i> Add To Cart</a>
                          <span>55$</span>
                        </div> -->
                      </div>
                    </div>
                    <div class="item">
                      <div class="kode-pro-inner">
                        <figure><a href="#"><img src="images/products/3.png" alt=""></a>
                          <figcaption>
                            <h4><a href="#" style="font-size: 16px; font-family: poppins; font-weight: 500;">Tennis Bat
                            </a></h4>
                            <!-- <p class="kode-pro-cat"><a href="#">Categories</a></p> -->
                          </figcaption>
                        </figure>
                        <!-- <div class="kode-pro-info">
                          <a href="#" class="add_to_cart"><i class="fa fa-shopping-cart"></i> Add To Cart</a>
                          <span>55$</span>
                        </div> -->
                      </div>
                    </div>
                    <div class="item">
                      <div class="kode-pro-inner">
                        <figure><a href="#"><img src="images/products/12.png" alt=""></a>
                          <figcaption>
                            <h4><a href="#" style="font-size: 16px; font-family: poppins; font-weight: 500;">Kipping Gloves</a></h4>
                            <!-- <p class="kode-pro-cat"><a href="#">Categories</a></p> -->
                          </figcaption>
                        </figure>
                        <!-- <div class="kode-pro-info">
                          <a href="#" class="add_to_cart"><i class="fa fa-shopping-cart"></i> Add To Cart</a>
                          <span>55$</span>
                        </div> -->
                      </div>
                    </div>
                    <div class="item">
                      <div class="kode-pro-inner">
                        <figure><a href="#"><img src="images/products/5.png" alt=""></a>
                          <figcaption>
                            <h4><a href="#" style="font-size: 16px; font-family: poppins; font-weight: 500;">Leather Ball</a></h4>
                            <!-- <p class="kode-pro-cat"><a href="#">Categories</a></p> -->
                          </figcaption>
                        </figure>
                        <!-- <div class="kode-pro-info">
                          <a href="#" class="add_to_cart"><i class="fa fa-shopping-cart"></i> Add To Cart</a>
                          <span>55$</span>
                        </div> -->
                      </div>
                    </div>
                    <div class="item">
                      <div class="kode-pro-inner">
                        <figure><a href="#"><img src="images/products2/1.png" alt=""></a>
                          <figcaption>
                            <h4><a href="#" style="font-size: 16px; font-family: poppins; font-weight: 500;">Wicket Kipping Gloves</a></h4>
                            <!-- <p class="kode-pro-cat"><a href="#">Categories</a></p> -->
                          </figcaption>
                        </figure>
                        <!-- <div class="kode-pro-info">
                          <a href="#" class="add_to_cart"><i class="fa fa-shopping-cart"></i> Add To Cart</a>
                          <span>55$</span>
                        </div> -->
                      </div>
                    </div>
                  </div>

                </div>
              </div>
              
            </div>
          </div>
        </section>
        <!--// Page Content //-->

   
        <!------------Design By Pradeep Singh Tomar----------->
        <div class="kode-pagesection padding-top-bottom">
          <div class="container" >
            <div class="row">

                <div class="col-md-12" style="height: 430px;">                  
				  	<div class="heading heading-12 margin-bottom-50">
						<p>Is Your Team Ready For Next Match!</p>
						<h2 class="color-black"><span class="left"></span>Our Testimonials<span class="right"></span></h2>
					</div>
                  <!--TESTIMONIAL STYLE 1 START-->
				<div class="kode-testimonials-6">
					
					<ul class="bxslider">
						<li>
							<div class="kode-text" style="font-size: 15px; font-family: poppins;">
                <h4>"Unmatched Coaching & Facilities!"</h4>
								<p style="font-size: 15px; font-family: poppins;margin-top: 15px;">A1 Sports has completely transformed my game. <br>The expert coaching and top-notch facilities helped me refine my skills and boost my confidence on the field.</p>
								<!-- <div class="client-name">
									<h4>Rahul Sharma, Club Cricketer
                  </h4>
									<div class="kode-thumb">
										<img src="extra-images/testimonial-1.jpg" alt="">
									</div>
								</div> -->
							</div>
						</li>
						<li>
							<div class="kode-text" style="font-size: 15px; font-family: poppins;">
                <h4>"Best Place for Young Cricketers!"</h4>
								<p style="font-size: 15px; font-family: poppins;margin-top: 15px;" >The training sessions are intense yet enjoyable, <br>and the guidance from experienced professionals has been invaluable in improving my batting and bowling techniques.</p>
								<div class="client-name">
									<!-- <h4>Ananya Verma, U-19 State Player</h4>
									<div class="kode-thumb">
										<img src="extra-images/testimonial-1.jpg" alt="">
									</div>
								</div> -->
							</div>
						</li>
						<li>
							<div class="kode-text" style="font-size: 15px; font-family: poppins;">
                <h4> "A Dream Training Experience!"</h4>
								<p style="font-size: 15px; font-family: poppins;margin-top: 15px;">From fitness training to match simulations, <br>A1 Sports provides everything a cricketer needs. The personalized coaching made a huge difference in my performance.</p>
								<!-- <div class="client-name">
									<h4>Vikram Nair, Ranji Trophy Player</h4>
									<div class="kode-thumb">
										<img src="extra-images/testimonial-1.jpg" alt="">
									</div>
								</div> -->
							</div>
						</li>
						<li>
							<div class="kode-text" style="font-size: 15px; font-family: poppins;">
                <h4>"A Game-Changer for My Cricket Career!"</h4>
								<p style="font-size: 15px; font-family: poppins;margin-top: 15px;">A1 Sports has provided me with world-class coaching, <br>state-of-the-art facilities, and a supportive environment to grow as a cricketer. The personalized training sessions have significantly improved my batting and bowling skills. Grateful to be part of such an amazing academy!</p>
								<!-- <div class="client-name">
									<h4>Rahul Sharma, Club Cricketer</h4>
									<div class="kode-thumb">
										<img src="extra-images/testimonial-1.jpg" alt="">
									</div>
								</div> -->
							</div>
						</li>
					</ul>
				</div>
				<!--TESTIMONIAL STYLE 1 END-->
                </div>
			   </div>
            </div>
        </div>
		
		<!--// Page Content //-->
        <!-- <div class="kode-pagesection padding-top-bottom">
          <div class="container">
            <div class="row">

                <div class="col-md-12">
                  <div class="kode-partner">
                    <ul class="row">
                      <li class="col-md-3"><a href="#"><img src="extra-images/partner-logo2.jpg" alt=""></a></li>
                      <li class="col-md-3"><a href="#"><img src="extra-images/partner-logo3.jpg" alt=""></a></li>
                      <li class="col-md-3"><a href="#"><img src="extra-images/partner-logo4.jpg" alt=""></a></li>
                      <li class="col-md-3"><a href="#"><img src="extra-images/partner-logo5.jpg" alt=""></a></li>
                    </ul>
                  </div>
                </div>

              </div>
            </div>
        </div> -->
        <!--// Page Content //-->
		


      <!-- </div> -->
      <!--// Main Content //-->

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
      </div></div> -->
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
                  <h3>About A1 Sportsx</h3>
                  <ul class="kode-form-list" style="font-size: 12px;font-family: poppins;">
                    <li style="font-family: poppins;"><i class="fa fa-home" style="color: #000000;"></i> <p><strong>Address:</strong> A1 Sportsx 174 Ram bag <br> suraj kund road  Meerut 250001</p></li>
                    <li><i class="fa fa-phone" style="color: #000000;"></i> <p><strong>Phone:</strong> +91-9410276373</p></li>
                    <li><i class="fa fa-envelope-o" style="color: #000000;"></i> <p><strong>Email:</strong> Sohitahlawat0121@gmail.com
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
                    <!-- <li>
                      <a href="#" class="tw-bg1"><i class="fa fa-twitter"></i></a>
                    </li> -->
                    <li>
                      <a href="#" class="fb-bg1"><i class="fa fa-facebook"></i></a>
                    </li>
                    <li>
                      <a href="#" class="youtube-bg1"><i class="fa fa-youtube"></i></a>
                    </li>
                    <!-- <li>
                      <a href="#" class="linkedin-bg1"><i class="fa fa-linkedin"></i></a>
                    </li>
                    <li>
                      <a href="#" class="tw-bg1"><i class="fa fa-twitter"></i></a>
                    </li> -->
                    <li>
                      <a href="#" class="fb-bg1"><i class="fa fa-instagram"></i></a>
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
                  <p>© 2025 A1 Sportsx. All Right Reserved</p>
                </div>
                <div class="col-md-6">
                  <a href="#" id="kode-topbtn" class="thbg-colortwo"><i class="fa fa-angle-up"></i></a>
                </div>
              </div>
            </div>      </div>
    <div class="clearfix clear"></div>
        </div>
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