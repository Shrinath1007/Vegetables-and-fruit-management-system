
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
					<h1>Vegetables & Fruits</h1>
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
					<li class="hvr-bounce-to-bottom "><a href="index.php">Home</a></li>
					<li class="hvr-bounce-to-bottom"><a href="about.php">About</a></li>
					<li class="hvr-bounce-to-bottom"><a href="gallery.php">Gallery</a></li>	
					<li class="hvr-bounce-to-bottom"><a href="web_crops.php">Shop</a></li>
					<li class="hvr-bounce-to-bottom"><a href="contact.php">Contact Us</a></li>
					<li class="hvr-bounce-to-bottom"><a href="user_order_details.php">Order Details</a></li>
					<li class="hvr-bounce-to-bottom register-signin active"><a href="register.php">Sign Up</a></li>
					<li class="hvr-bounce-to-bottom register-signin"><a href="signin.php">Sign IN</a></li>
					<li class="hvr-bounce-to-bottom register-signin"><a href="admin/admin_index.php">Admin</a></li>
					<!-- <li class="hvr-bounce-to-bottom register-signin"><a href="/web_farmers/">Farmers</a></li> -->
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
					<img src="static/web/images/veg10.jpg" height="250px"/>

				</div>
				<div class="col-md-6 baner-top">
					<img src="static/web/images/veg11.jpg"height="250px" alt=""/>
				</div>
				<div class="clearfix"> </div>
			</div>
		</div>
	</div>

	<div class="contact">
		<div class="container">
			<h3 class="title">Sign UP</h3>
			<div class="contact-form">
				<form>
					<div class="col-md-8 cnt-inpt">
						<input type="text" id="txtName" placeholder="Name" onkeypress="return alphaOnly(event);">
					</div>
					<div class="col-md-8 cnt-inpt">
						<input type="text" id="txtEmail" placeholder="Email">
					</div>

					<div class="col-md-8 cnt-inpt">
						<input type="text" id="txtMobileNo" placeholder="Mobile Number" maxlength="10" onkeypress="return isNumberKey(event);">
					</div>

					<div class="col-md-8 cnt-inpt">
						<input type="password" id="txtPassword" placeholder="Password">
						<input type="checkbox" id="showPassword"> Show Password
						<br>
						<span style="color: red; font-size: 13px;">Password Format(1 Number, 1 Uppercase, 1 Lowercase, 1 Special Symbol and atleast 8 Length)</span>
						
					</div>
					
					<div class="col-md-8 cnt-inpt">
						<input type="button" value="Submit" id="btn_submit">
					</div>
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

    <script type="text/javascript">
    	$(document).ready(function(){

		    $("#btn_submit").click(function (e) {
		      //verification
		      if ($("#txtName").val().trim().length < 1) {
		          alert("Please Enter Full Name");
		          $("#txtName").focus();
		          return false;
		      }

		      if ($("#txtEmail").val().trim().length < 1) {
		          alert("Please Enter Email");
		          $("#txtEmail").focus();
		          return false;
		      }

		      if (!validateEmail($("#txtEmail").val())) {
		          alert("Please Enter Valid Email");
		          $("#txtEmail").focus();
		          return false;
		      }

		       if ($("#txtMobileNo").val().trim().length < 10) {
		          alert("Please Enter Mobile number");
		          $("#txtMobileNo").focus();
		          return false;
		      	}

		      if ($("#txtPassword").val().trim().length < 1) {
		          alert("Please Enter Password");
		          $("#txtPassword").focus();
		          return false;
		      }

		      	pass = document.getElementById("txtPassword").value;
				  console.log(pass);
				  regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;
				  if (regex.exec(pass) == null) {
				    alert('Please Enter Valid Password Format');
				    return false;
				  }

				    let formData = new FormData();

					formData.append("txtName", $("#txtName").val());
					formData.append("txtEmail", $("#txtEmail").val());
					formData.append("txtMobileNo", $("#txtMobileNo").val());
					formData.append("txtPassword", $("#txtPassword").val());
					formData.append("action", "register");
					

		      $.ajax({
		        beforeSend: function () {
		          $("#btn_submit").attr("disabled", true);
		        },
		        url: "backend/process_web.php",
		        type: "POST",
		        data: formData,
				processData: false,
    			contentType: false,
		        success: function (result) {

		          if(result == "10") {
		            alert("You are already Registered, Try to Login");
		          } else {
		            alert("Registration Successful");
		            window.location = "signin.php";
		          }
		          
		        },
		        error: function (request, error) {
		          console.error(error);
		        },
		        complete: function () {
		          $("#btn_submit").attr("disabled", false);
		        },
		      });
		    });

		  });

$(document).ready(function() {
    $("#showPassword").change(function(){
        $(this).prop("checked") ?  $("#txtPassword").prop("type", "text") : $("#txtPassword").prop("type", "password");    
    });
});

function alphaOnly(event) {
  var key = event.which ? event.which : event.keyCode;
  return (
    (key >= 65 && key <= 90) ||
    key == 8 ||
    (event.charCode >= 97 && event.charCode <= 122) ||
    event.charCode == 32
  );
}

function validateEmail(paramEmailID) {
  var filter = /^[0-9a-z.]+\@[a-z0-9]+\.[a-zA-z0-9]{2,4}$/;
  
  if (filter.test(paramEmailID)) {
    return true;
  } else {
    return false;
  }
}

function isNumberKey(evt) {
  var charCode = (evt.which) ? evt.which : event.keyCode;
  if (charCode > 31 && (charCode < 48 || charCode > 57)) {
      return false;
  }
  return true;
}
</script>
</body>
</html>