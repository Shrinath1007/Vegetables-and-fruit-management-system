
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
					<h1>Crops</h1>	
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
					<li class="hvr-bounce-to-bottom"><a href="user_order_details.php">Order Details</a></li>
					<li class="hvr-bounce-to-bottom register-signin"><a href="register.php">Sign Up</a></li>
					<li class="hvr-bounce-to-bottom register-signin"><a href="signin.php">Sign IN</a></li>
					<li class="hvr-bounce-to-bottom register-signin"><a href="admin/admin_index.php">Admin</a></li>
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
	<!--//baner-->
	<!--about-->
	<div class="about"> 
		<div class="container">
			<h3 class="title">Payment</h3>
			<div class="about-text">
				<table class="table" id="table">
          <tr style="background: black; color: white;">
            <th>sl no</th>
            <th>Name</th>
            <th>QTY</th>
            <th>Rate</th>
            <th>Total Amount</th>
          </tr>
          <tbody>
            
          </tbody>
        </table>

        <div style="margin: auto;">
          <b>TOTAL AMOUNT : </b> <span id="totalAmount">₹ 0.00</span> 
        </div>
				<div class="clearfix"> </div>

				<div class="container">
		      <div class="heading_container">
		        <h2>
		        	<br>
		        	<br>
		          ADD SHIPPING DETAILS
		          <br>
		        </h2>
		      </div>
		      <div class="row">
		        <div class="col-md-6 form-group">
		          <label>Name</label>
		          <input type="text" id="txtName" class="form-control" onkeypress="return alphaOnly(event);">
		        </div>

		        <div class="col-md-6 form-group">
		          <label>Mobile Number</label>
		          <input type="text" id="txtMobileNo" class="form-control" maxlength="10" onkeypress="return isNumberKey(event);">
		        </div>

		        <div class="col-md-6 form-group">
		          <label>Email </label>
		          <input type="text" id="txtEmail" class="form-control">
		        </div>

		        <div class="col-md-6 form-group">
              <label>Order Date </label>
              <input type="date" id="txtOrderDate" class="form-control">
            </div>

		        <div class="col-md-12 form-group">
		          <label>Address</label>
		          <input type="text" id="txtAddress" class="form-control">
		        </div>

		        <div class="col-md-6">
		          <div class="detail-box">
		            <button type="button" onclick="payment()" class="btn-submit">PAYMENT</button>
		          </div>
		        </div>
		        <div class="col-md-4"></div>

		      </div>
		    </div>
			</div>
		</div>
	</div>

		<input type="hidden" id="productImage">
    <input type="hidden" id="productQTY">
    <input type="hidden" id="productName">
    <input type="hidden" id="productPrice">
    <input type="hidden" id="productTotal">
    <input type="hidden" id="productVendor">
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
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script src="static/web/js/jsProfile.js"></script>

    <script type="text/javascript">

    var j = 0;
    var lclTotalCal = 0;
      function getBuy() {

        var formData = new FormData();
        var url = window.location.href;
        var count = window.location.href.length;
        var mainValue = url.substring(count, count-2);
        var lclSearch = mainValue.search("=");
        if(lclSearch != -1) {
          var mainValue1 = url.substring(count, count-1);
        } else {
          var mainValue1 = url.substring(count, count-2);
        }

        $.ajax({

          url: "/get_buy",
          type: "POST",
          data: formData,
          processData: false,
          contentType: false,
          success: function(response) {

            for(var i = 0; i < response.length; i++) {
              
              var totalAmt = mainValue1 * parseInt(response[i].cp_price);
              if(isNaN(totalAmt)) {
                
              } else {
                j = j + 1;
                $("#table").append('<tr><td>'+j+'</td><td>'+response[i].cp_name+'</td><td>'+mainValue1+'</td><td>'+response[i].cp_price+'</td><td>'+ totalAmt+'</td></tr>');

	            if($("#productQTY").val() == "") {
                  $("#productQTY").val(mainValue1)
              } else {
                  $("#productQTY").val($("#productQTY").val() + "<>" + mainValue1);
              }

              if($("#productName").val() == "") {
                  $("#productName").val(response[i].cp_name)
              } else {
                  $("#productName").val($("#productName").val() + "<>" + response[i].cp_name);
              }

              if($("#productPrice").val() == "") {
                  $("#productPrice").val(response[i].cp_price)
              } else {
                  $("#productPrice").val($("#productPrice").val() + "<>" + response[i].cp_price);
              }

              if($("#productTotal").val() == "") {
                  $("#productTotal").val(totalAmt)
              } else {
                  $("#productTotal").val($("#productTotal").val() + "<>" + totalAmt);
              }

                lclTotalCal = lclTotalCal + totalAmt;
              }
              $("#totalAmount").text("₹ " + lclTotalCal);
            }

          }

        });
      }

      function getData() {

        let formData = new FormData();
        formData.append("action", "get_cart_details");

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
              $("#table").append('<tr><td>'+j+'</td><td>'+lclJSON[i].ct_name+'</td><td>'+lclJSON[i].ct_weight+'</td><td>'+lclJSON[i].ct_price+'</td><td>'+lclJSON[i].ct_total_amount+'</td></tr>');

		            if($("#productQTY").val() == "") {
	                  $("#productQTY").val(lclJSON[i].ct_weight)
	              } else {
	                  $("#productQTY").val($("#productQTY").val() + "<>" + lclJSON[i].ct_weight);
	              }

                if($("#productVendor").val() == "") {
	                  $("#productVendor").val(lclJSON[i].ct_created_by)
	              } else {
	                  $("#productVendor").val($("#productVendor").val() + "<>" + lclJSON[i].ct_created_by);
	              }

	              if($("#productName").val() == "") {
	                  $("#productName").val(lclJSON[i].ct_name)
	              } else {
	                  $("#productName").val($("#productName").val() + "<>" + lclJSON[i].ct_name);
	              }

	              if($("#productPrice").val() == "") {
	                  $("#productPrice").val(lclJSON[i].ct_price)
	              } else {
	                  $("#productPrice").val($("#productPrice").val() + "<>" + lclJSON[i].ct_price);
	              }

	              if($("#productTotal").val() == "") {
	                  $("#productTotal").val(lclJSON[i].ct_total_amount)
	              } else {
	                  $("#productTotal").val($("#productTotal").val() + "<>" + lclJSON[i].ct_total_amount);
	              }

	              lclTotalCal = lclTotalCal + parseInt(lclJSON[i].ct_total_amount);
            }

            $("#totalAmount").text("₹ " + lclTotalCal);

          }

        });
      }

getData();



  function placeOrder(transactionID) {

    let formData = new FormData();

    formData.append("txtName", $("#txtName").val());
    formData.append("txtEmail", $("#txtEmail").val());
    formData.append("txtMobileNo", $("#txtMobileNo").val());
    formData.append("txtAddress", $("#txtAddress").val());
    formData.append("transactionID", transactionID);
    // formData.append("txtVendor", $("#productVendor").val());
    const lclTotalAmt = ($("#totalAmount").text().trim()).substring(1);
    formData.append("txtDate", $("#txtOrderDate").val());
    formData.append("totalAmt", lclTotalAmt);
    formData.append("productQTY", $("#productQTY").val());
    formData.append("productName", $("#productName").val());
    formData.append("productPrice", $("#productPrice").val());
    formData.append("productTotal", $("#productTotal").val());
    formData.append("productVendor", $("#productVendor").val());

    formData.append("action", "placeOrder");

    var d = new Date();
    var date = d.getDate();
    var date1 = d.getDate() + 7;

    var d = new Date();
    var month = d.getMonth()+1;

    var d = new Date();
    var year = d.getFullYear();

    var lclDate = date+"-"+month+"-"+year;
    var txtDateShipping = date1+"-"+month+"-"+year;
  
    $.ajax({
      beforeSend: function () {
        $("#payment").attr("disabled", true);
      },
      url: "backend/process_web.php",
      type: "POST",
      data: formData,
      processData: false,
		  contentType: false,
      success: function (result) {
        window.location = "index.php";
      },
      error: function (request, error) {
        console.error(error);
      },
      complete: function () {
        $("#payment").attr("disabled", false);
      },
    });
  }

 function payment() {

      if ($("#txtName").val().trim().length < 1) {
          alert("Please Enter Full Name");
          $("#txtName").focus();
          return false;
      }

      if ($("#txtMobileNo").val().trim().length < 1) {
          alert("Please Enter Mobile number");
          $("#txtMobileNo").focus();
          return false;
      }

      if ($("#txtMobileNo").val().trim().length < 10) {
          alert("Please Enter Correct Mobile number");
          $("#txtMobileNo").focus();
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

      if ($("#txtAddress").val().trim().length < 1) {
          alert("Please Enter Address");
          $("#txtAddress").focus();
          return false;
      }

          var lclTotalAmt = ($("#totalAmount").text().trim()).substring(1);

           var totalAmount = lclTotalAmt;
           var options = {
           "key": "rzp_test_aKbqVbQ3Ciq9KZ",
           "amount": (totalAmount*100),
           "name": "FARMICO",
           "description": "Payment",
           "handler": function (response) {
            alert("Payment is successfull");
            // console.log(response.razorpay_payment_id);
            placeOrder(response.razorpay_payment_id)

           },
           "prefill": {
               "contact": $("#txtMobileNo").val(),
               "email":   $("#txtEmail").val(),
           },
            
           "theme": {
               "color": "#4caf50"
           }
         };
         var rzp1 = new Razorpay(options);
         rzp1.open();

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


function getCheckoutProfile() {

  let formData = new FormData();
  formData.append("action", "get_profile_details_checkout");

  $.ajax({

      url: "backend/process_web.php",
      type: "POST",
      data:formData,
      processData: false,
      contentType: false,
      success: function (response) {
        let lclJSON = JSON.parse(response);
        $("#txtName").val(lclJSON[0].rg_name);
        $("#txtMobileNo").val(lclJSON[0].rg_mobile);
        $("#txtEmail").val(lclJSON[0].rg_email);
      },
      error: function (request, error) {
        console.error(error);
      },
      complete: function () {

      },
    });

}

getCheckoutProfile();
</script>
</body>
</html>