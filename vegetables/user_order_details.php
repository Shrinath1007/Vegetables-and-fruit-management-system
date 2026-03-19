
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

<style type="text/css">
	td {
    color: black !important;
	}
</style>
<!--//end-smoth-scrolling-->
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
					<li class="hvr-bounce-to-bottom "><a href="index.php">Home</a></li>
					<li class="hvr-bounce-to-bottom"><a href="about.php">About</a></li>
					<li class="hvr-bounce-to-bottom"><a href="gallery.php">Gallery</a></li>	
					<li class="hvr-bounce-to-bottom"><a href="web_crops.php">Shop</a></li>
					<li class="hvr-bounce-to-bottom"><a href="contact.php">Contact Us</a></li>
					<li class="hvr-bounce-to-bottom active"><a href="user_order_details.php">Order Details</a></li>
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
	<!--//navigation-->
	<!--baner-->
	<div class="baner about-bnr">
		<div class="container">
			<div class="baner-grids">
				<div class="col-md-6 baner-top">
					<img src="static/web/images/veg10.jpg" height="250px"/>

				</div>
				<div class="col-md-6 baner-top">
					<img src="static/web/images/veg11.jpg" height="250px" alt=""/>
				</div>
				<div class="clearfix"> </div>
			</div>
		</div>
	</div>
	<!--//baner-->
	<!--about-->
	<div class="about"> 
		<div class="container">
			<div class="" style="display: none;">

          <table id="tablePrintHeader">
              <tr>
                  <th style="font-size: 40px;" id="txtHead">Tax Invoice</th>
                  
              </tr>

              <tr>
                <!-- <th id="thShippingDate"></th> -->
              </tr>
          </table>

          <table class="table" id="tablePrintBody">
              <thead>
                  <tr>
                      <th>SI NO</th>
                      <th>Product Name</th>
                      <th>QTY</th>
                      <th>Price</th>
                      <th>Total</th>
                  </tr>
              </thead>
              <tbody id="tableData">
                 
              </tbody>
          </table>
        <span id="printTotal"><b>Total </b> <span id="totalAmount">₹0.00</span></span>
      </div>

      <div class="">
          <span style="font-size: 40px;">Tax Invoice</span>
          <table class="table" id="tableBody">
            
              <thead>
                  <tr>
                      <th>SI NO</th>
                      <th>Product Name</th>
                      <th>QTY</th>
                      <th>Price</th>
                      <th>Total</th>
                  </tr>
              </thead>
              <tbody id="printTable">
                 
              </tbody>
          </table>
        <span id=""><b>Total </b> <span id="totalAmount1">₹0.00</span></span>
        <p>
          <!-- <button type="button" id="btnPrint" class="btn btn-success">Print</button> -->
        <p>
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
							<li><span class="glyphicon glyphicon-map-marker" aria-hidden="true"></span>Farmico PVT LTD</li>
							<li><span class="glyphicon glyphicon-earphone" aria-hidden="true"></span>+91 999999999</li>
							<li><span class="glyphicon glyphicon-envelope" aria-hidden="true"></span><a href="mailto:example@mail.com">mail@example.com</a></li>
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
    <script src="static/web/js/print.js"></script>
    <script src="static/web/js/jsProfile.js"></script>

    <script type="text/javascript">
      var j = 0;
    var lclTotalCal = 0;
      function getBuy() {
        let formData = new FormData();
		formData.append("action", "get_orders_details")
		
        $.ajax({

          url: "backend/process_web.php",
          type: "POST",
          data: formData,
          processData: false,
          contentType: false,
          success: function(response) {

			let lclJSON = JSON.parse(response);

            for(var i = 0; i < lclJSON.length; i++) {

                j = j + 1;
                $("#tableData").append('<tr><td>'+j+'</td><td>'+lclJSON[i].ps_product_name	+'</td><td>'+lclJSON[i].ps_weight+'</td><td>'+lclJSON[i].ps_price+'</td><td>'+ lclJSON[i].ps_total_amt+'</td></tr>');
                $("#printTable").append('<tr><td>'+j+'</td><td>'+lclJSON[i].ps_product_name+'</td><td>'+lclJSON[i].ps_weight+'</td><td>'+lclJSON[i].ps_price+'</td><td>'+ lclJSON[i].ps_total_amt+'</td></tr>');
                lclTotalCal = lclTotalCal + parseInt((lclJSON[i].ps_total_amt));
              // alert(lclTotalCal);
              $("#thShippingDate").text("Shipping Date : " + lclJSON[i].pp_shipped_date);
              
            }
            $("#totalAmount").text("₹ " + lclTotalCal);
            $("#totalAmount1").text("₹ " + lclTotalCal);

          }

        });
      }
      getBuy();

      $(document).ready(function() {

        $("#btn_search").click(function (e) {
          //verification
          if ($("#txtSearch").val().trim().length < 1) {
              alert("Please Enter Text to Proceed");
              $("#txtSearch").focus();
              return false;
          }
          window.location = "/search?q="+$("#txtSearch").val(); 

        });
      });

      $(document).on("click", "#btnPrint", function (e) {

            $("#tablePrintHeader, #tablePrintBody, #printTotal").printThis({
                debug: true,               // show the iframe for debugging
                importCSS: true,            // import page CSS
                importStyle: true,          // import style tags
                printContainer: true,       // grab outer container as well as the contents of the selector
                loadCSS:"http://localhost/vegetables/static/web/css/print.css", // path to additional css file - use an array [] for multiple
                pageTitle: "TAX INVOICE",   // add title to print page
                removeInline: true,         // remove all inline styles from print elements
                printDelay: 300,            // variable print delay; depending on complexity a higher value may be necessary
                base: true,                
                footer: "",                 // prefix to html
                formValues: true            // preserve input/form values
            });            
        });

  </script>
</body>
</html>