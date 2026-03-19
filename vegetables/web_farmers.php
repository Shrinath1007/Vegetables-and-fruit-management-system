
<DOCTYPE html>
<html>
<head>
<title>FARMICO</title>
<link href="static/web/css/bootstrap.css" type="text/css" rel="stylesheet" media="all">
<link href="static/web/css/style.css" type="text/css" rel="stylesheet" media="all">

<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="keywords" content="">
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<script src="static/web/js/jquery-1.11.1.min.js"></script> 
<script type="text/javascript" src="static/web/js/move-top.js"></script>
<script type="text/javascript" src="static/web/js/easing.js"></script>	
<script type="text/javascript">
		jQuery(document).ready(function($) {
			$(".scroll").click(function(event){		
				event.preventDefault();
				$('html,body').animate({scrollTop:$(this.hash).offset().top},1000);
			});
		});
</script>
<!--//end-smoth-scrolling-->
</head>
<body>
	<!--header-->
	<div class="logo">
		<div class="container">
			<div class="logo-info">
				<a href="index.php">
					<h1>Farmico</h1>	
					<span class="glyphicon glyphicon-grain" aria-hidden="true"></span>
				</a>
			</div>
		</div>	
	</div>
	<!--//header-->		
	<!--navigation-->
	<div class="top-nav">
		<nav class="navbar navbar-default">
			<div class="container">
				<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">Menu						
				</button>
			</div>
			<!-- Collect the nav links, forms, and other content for toggling -->
			<div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
				<ul class="nav navbar-nav">
					<li class="hvr-bounce-to-bottom active"><a href="index.php">Home</a></li>
					<li class="hvr-bounce-to-bottom"><a href="about.php">About</a></li>
					<li class="hvr-bounce-to-bottom"><a href="gallery.php">Gallery</a></li>	
					<li class="hvr-bounce-to-bottom"><a href="web_crops.php">Shop</a></li>
					<li class="hvr-bounce-to-bottom"><a href="contact.php">Contact Us</a></li>
					<li class="hvr-bounce-to-bottom"><a href="/user_order_details.php">Order Details</a></li>
					<li class="hvr-bounce-to-bottom register-signin"><a href="register.php">Sign Up</a></li>
					<li class="hvr-bounce-to-bottom register-signin"><a href="signin.php">Sign IN</a></li>
					<li class="hvr-bounce-to-bottom register-signin"><a href="admin/admin_index.php">Admin</a></li>
					<li class="hvr-bounce-to-bottom register-signin"><a href="web_farmers.php">Farmers</a></li>
					<li class="hvr-bounce-to-bottom signout"><a href="index.php" id="signout">Sign Out</a></li>
				</ul>	
				<div class="clearfix"> </div>
			</div>	
		</nav>		
	</div>
	<!--//navigation-->
	<!--baner-->
	<div class="baner about-bnr">
		<div class="container">
			<div class="baner-grids">
				<div class="col-md-6 baner-top">
					<img src="static/web/images/img16.jpg" alt=""/>
				</div>
				<div class="col-md-6 baner-top">
					<img src="static/web/images/img17.jpg" alt=""/>
				</div>
				<div class="clearfix"> </div>
			</div>
		</div>
	</div>
	<div class="contact">
		<div class="container">
			<h3 class="title">Farmer Registrations</h3>
			<div class="contact-form">
				<form>
					
					<div class="col-md-12 cnt-inpt">
						<input type="text" id="txtName" placeholder="Name">
					</div>
					<div class="col-md-12 cnt-inpt">
						<input type="email" id="txtEmail" placeholder="Email">
					</div>
					<div class="col-md-12 cnt-inpt">
						<input type="text" id="txtMobileNo" placeholder="Mobile Number" maxlength="10">
					</div>

					<div class="col-md-12 cnt-inpt">
						<input type="password" id="txtPassword" placeholder="Password">
					</div>
					
					<input type="hidden" id="selRole" value="Farmer">
					<input type="button" id="btn_submit" value="Submit">
				</form>
			</div>			
		</div>
	</div>
	<!--//contact-->	
	<!-- footer -->
	<div class="footer">	
		<div class="container">
			<div class="footer-grids">
				<div class="col-md-3 footer-grid">
					<h3 class="title">Services</h3>
					<ul>
						<li><a href="#">Delivery</a></li>
						<li><a href="#">Shipping</a></li>
						<li><a href="#">Good Products</a></li>
						<li><a href="#">Online Payment</a></li>
					</ul>
				</div>
				<div class="col-md-3 footer-grid">
					<h3 class="title">Information</h3>
					 <ul>
						<li><a href="#">Buy Online</a></li>
						<li><a href="#">Good Products</a></li>
						<li><a href="#">Archives</a></li>
						<li><a href="#">Our Staff</a></li>
					</ul>
				</div>
				<div class="col-md-3 footer-grid">
					<h3 class="title">More details</h3>
					<ul>
						<li><a href="about">About us</a></li>
						<li><a href="#">Privacy Policy</a></li>
						<li><a href="#">Terms & Conditions</a></li>
						<li><a href="contact">Contact Us</a></li>
					</ul>
				</div>
				<div class="col-md-3 footer-grid contact-grid">
						<h3 class="title">Contact us</h3>
						<ul>
							<li><span class="glyphicon glyphicon-map-marker" aria-hidden="true"></span>Farmico PVT LTD</li>
							<li><span class="glyphicon glyphicon-earphone" aria-hidden="true"></span>+91 999999999</li>
							<li><span class="glyphicon glyphicon-envelope" aria-hidden="true"></span><a href="mailto:example@mail.com">info@gmail.com</a></li>
						</ul>
				</div>
				<div class="clearfix"> </div>
			</div>
		</div>
	</div>
	<div class="copy">
		<div class="container">
			<div class="copy-left">
				<p>Copyright © <span id="currentYear"></span> Crops. All rights reserved | Design by <a>Farmico</a></p>
			</div>
			<div class="social-icons">
				<ul>
					<li><a href="#" class="fb"></a></li>
					<li><a href="#"></a></li>
					<li><a href="#" class="gg"></a></li>
					<li><a href="#" class="pn"></a></li>					
				</ul>	
			</div>
			<div class="clearfix"> </div>
		</div>
	</div>
	<!--//footer-->
	<!--smooth-scrolling-of-move-up-->
	<script type="text/javascript">
		$(document).ready(function() {
			$().UItoTop({ easingType: 'easeOutQuart' });
		});
	</script>
	<a href="#" id="toTop" style="display: block;"> <span id="toTopHover" style="opacity: 1;"> </span></a>
    <script src="static/web/js/bootstrap.js"></script>
    <script src="static/web/js/jsProfile.js"></script>
</body>
</html>

<script type="text/javascript">

	function validateEmail(paramEmailID) {
        var filter = /^[0-9a-z.]+\@[a-z0-9]+\.[a-zA-z0-9]{2,4}$/;

        if (filter.test(paramEmailID)) {
            return true;
        } else {
            return false;
        }
    }

    function alphaOnly(event) {
        var key = event.which ? event.which : event.keyCode;
        return (
            (key >= 65 && key <= 90) ||
            key == 8 ||
            (event.charCode >= 97 && event.charCode <= 122) ||
            event.charCode == 32
        );
    }

    function isNumberKey(evt) {
        var charCode = (evt.which) ? evt.which : event.keyCode;
        if (charCode > 31 && (charCode < 48 || charCode > 57)) {
            return false;
        }
        return true;
    }


$("#btn_submit").click(function (e) {
  //verification
  if ($("#txtName").val().trim().length < 1) {
    alert("Please Enter Name");
    $("#txtName").focus();
    return false;
  }

  if (!validateEmail($("#txtEmail").val())) {
    alert("Please Enter Correct Email");
    $("#txtEmail").focus();
    return false;
  }

  if ($("#txtMobileNo").val().trim().length < 10) {
    alert("Please Enter 10 Digits of Mobile Number");
    $("#txtMobileNo").focus();
    return false;
  }

  if ($("#txtPassword").val().trim().length < 1) {
    alert("Please Enter Password");
    $("#txtPassword").focus();
    return false;
  }


  $.ajax({
    beforeSend: function () {
      $(".btn .spinner-border").show();
      $("#btn_add").attr("disabled", true);
    },
    url: "/insert_post_admin",
    type: "POST",
    data: {
          txtName: $("#txtName").val(),
          txtEmail: $("#txtEmail").val(),
          txtMobileNo: $("#txtMobileNo").val(),
          txtPassword: $("#txtPassword").val(),
          selRole: $("#selRole").val()
    },
    success: function (result) {
      alert("Registration Succesfully");
      location.reload();
      
    },
    error: function (request, error) {
      console.error(error);
    },
    complete: function () {
      $(".btn .spinner-border").hide();
      $("#btn_add").attr("disabled", false);
    },
  });
});
</script>