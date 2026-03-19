
<DOCTYPE html>
<html>
<head>
<title>VEGETABLES & Fruits</title>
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

<style type="text/css">
	td {
    color: black !important;
	}
</style>

</head>
<body>
	<!--header-->
	<div class="logo">
		<div class="container">
			<div class="logo-info">
				<a href="index.php">
					<h1>Vegetables & Fruits</h1>	
					<!-- <span class="glyphicon glyphicon-grain" aria-hidden="true"></span> -->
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
					<li class="hvr-bounce-to-bottom"><a href="index.php">Home</a></li>
					<li class="hvr-bounce-to-bottom"><a href="about.php">About</a></li>
					<li class="hvr-bounce-to-bottom"><a href="gallery.php">Gallery</a></li>	
					<li class="hvr-bounce-to-bottom active"><a href="web_crops.php">Shop</a></li>
					<li class="hvr-bounce-to-bottom"><a href="contact/">Contact Us</a></li>
					<li class="hvr-bounce-to-bottom"><a href="user_order_details.php">Order Details</a></li>
					<li class="hvr-bounce-to-bottom register-signin"><a href="register.php">Sign Up</a></li>
					<li class="hvr-bounce-to-bottom register-signin"><a href="signin.php">Sign IN</a></li>
					<li class="hvr-bounce-to-bottom register-signin"><a href="admin/admin_index.php">Admin</a></li>
					<!-- <li class="hvr-bounce-to-bottom register-signin"><a href="/web_farmers/">Farmers</a></li> -->
					<li class="hvr-bounce-to-bottom signout"><a href="index.php" id="signout">Sign Out</a></li>
				</ul>	
				<div class="clearfix"> </div>
			</div>	
		</nav>		
	</div>

	<input type="hidden" id="txtID" value="<?php echo $_GET['q'] ?>">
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
	<!--//baner-->
	<!--about-->
	<div class="about"> 
		<div class="container">
			<h3 class="title">Shop</h3>
			<div class="about-text">
				<div class="col-md-6 about-text-left">
					<img src="static/web/images/img11.jpg" class="img-responsive" id="image" alt=""/>
				</div>
				<div class="col-md-6 about-text-right">
					<h4 id="divProductName">Crop Name</h4>
					<p id="description">Description</p>
					<br>
					<select id="selQTY">
						<!-- <option value=""> Select KG</option> -->
						<option value="1">1</option>
						<option value="2">2</option>
						<option value="3">3</option>
						<option value="4">4</option>
						<option value="5">5</option>
						<option value="6">6</option>
						<option value="7">7</option>
						<option value="8">8</option>
						<option value="9">9</option>
						<option value="10">10</option>
						<option value="11">11</option>
						<option value="12">12</option>
						<option value="13">13</option>
						<option value="14">14</option>
						<option value="15">15</option>
						<option value="16">16</option>
						<option value="17">17</option>
						<option value="18">18</option>
						<option value="19">19</option>
						<option value="20">20</option>
					</select>
					<br><br>
					<b>1 Qty Price : <span id="spanRate">100</span>/KG<br><br>
					<span id="spanTotalQty" style="display: none;">1</span>
					Total Price : <span id="spanTotalAmt">100</span></b>

					<div>
						<input type="button" id="btnCart" value="Add to Cart" class="btn-submit">
						<!-- <input type="button" id="btnBuy" value="Buy" class="btn-submit"> -->
					</div>
				</div>
				<div class="clearfix"> </div>
			</div>
		</div>
		<div class="about-slid"> 
			<div class="container">
				<div class="about-slid-info"> 
					<h2>Lorem Ipsum is has a moreless</h2>
					<p>Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet embarrassing hidden in the middle of text.</p>
				</div>
			</div>
		</div>
	</div>
	<div class="about-team">		
		<div class="container">
			<h3 class="title">Our Products</h3>
			<div class="row team-row">
				<div class="col-sm-6 col-md-3 team-grids">
					<div class="thumbnail team-thmnl">
						<img src="static/web/images/img12.jpg" class="img-responsive zoom-img" alt="...">
						<div class="caption">
							<h4><a href="#">vaura tegsner</a></h4>
							<p>Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary</p>						
						</div>
					</div>
				</div>
				<div class="col-sm-6 col-md-3 team-grids">
					<div class="thumbnail team-thmnl">
						<img src="static/web/images/img13.jpg" class="img-responsive zoom-img" alt="...">
						<div class="caption">
							<h4><a href="#">Jark Kohnson</a></h4>
							<p>Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary</p>						
						</div>
					</div>
				</div>
				<div class="col-sm-6 col-md-3 team-grids">
					<div class="thumbnail team-thmnl">
						<img src="static/web/images/img14.jpg" class="img-responsive zoom-img" alt="...">
						<div class="caption">
							<h4><a href="#">goes mehak</a></h4>
							<p>Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary</p>						
						</div>
					</div>
				</div>
				<div class="col-sm-6 col-md-3 team-grids">
					<div class="thumbnail team-thmnl">
						<img src="static/web/images/img15.jpg" class="img-responsive zoom-img" alt="...">
						<div class="caption">
							<h4><a href="#">Jark Kohnson</a></h4>
							<p>Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary</p>						
						</div>
					</div>
				</div>
				<div class="clearfix"> </div>
			</div>
		</div>
	</div>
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
							<li><span class="glyphicon glyphicon-map-marker" aria-hidden="true"></span>Vegetables PVT LTD</li>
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
				<p>Copyright © <span id="currentYear"></span> Crops. All rights reserved | Design by <a>Vegetables</a></p>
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

    $(document).ready(function() {

      $("#selQTY").change(function() {
        var lclAmt = ($("#spanRate").text().trim()).substring(1);
        var lclTotalAmt = ($("#selQTY").val() * lclAmt).toFixed(2);
        $("#spanTotalAmt").text("₹"+lclTotalAmt);
      });

      $("#btnCart").click(function() {

      	// if(parseInt($("#selQTY").val()) > parseInt($("#spanTotalQty").text())) {
        //   alert("Please check, you are purchasing more than the stock and stock is : "+$("#spanTotalQty").text()+" Quantity");
        //   return false;
        // }
        let formData = new FormData();
		
		formData.append("txtID", $("#txtID").val());
		formData.append("selQTY", $("#selQTY").val());
		formData.append("action", "add_cart");

        // $("#btnCart").attr("disabled", true);
        $.ajax({

          url: "backend/process_web.php",
          type: "POST",
          data: formData,
		  processData: false,
		  contentType: false,
          success: function(response) {
            if(response == "10") {
              window.location = "sigin.php";
            } else {
              window.location = "cart.php";
            }
          }

        });
      });

      $("#btnBuy").click(function() {

      	if(parseInt($("#selQTY").val()) > parseInt($("#spanTotalQty").text())) {
          alert("Please check, you are purchasing more than the stock and stock is : "+$("#spanTotalQty").text()+" Quantity");
          return false;
        }
        let formData = new FormData();
		formData.append("txtID", $("#txtID").val());

        $("#btnBuy").attr("disabled", true);
        $.ajax({

          url: "/check_buy_login",
          type: "POST",
          data: {selQTY: $("#selQTY").val()},
          processData: false,
          contentType: false,
          success: function(response) {
            if(response == "10") {
              window.location = "/signin";
            } else {
              window.location = "checkout.php?id="+response+"qty="+$("#selQTY").val();
            }
          }

        });
      });
    });


      function getData() {

        let formData = new FormData();
		
		formData.append("id", $("#txtID").val());
		formData.append("action", "get_single_item");

        $.ajax({

          url: "backend/process_web.php",
          type: "POST",
          data: formData,
          processData: false,
          contentType: false,
          success: function(response) {
			let lclJSON = JSON.parse(response);
            $("#image").attr("src", lclJSON[0].ap_image);
            $("#divProductName").html(lclJSON[0].ap_name);
            $("#farmerName").html(lclJSON[0].ap_created_name);
            $("#spanRate").html("₹"+lclJSON[0].ap_rate);
            $("#spanTotalQty").html(100000);
            $("#spanTotalAmt").html("₹"+lclJSON[0].ap_rate);
            $("#description").html(lclJSON[0].ap_description);
          }

        });
      }

      getData();

  </script>
</body>
</html>