<?php
	session_start();
	// error_reporting(0);
	include_once('../admin/backend/conn.php');
	$lclCon = new DatabaseClass();
	$con = $lclCon->getCon();
	$con->exec("SET NAMES 'utf8'");
	$params = $_REQUEST;
	$action = $params['action'];

	switch ($action) {

		case 'get_home_details':
			getHomeDetails($params, $con);
			break;

		case 'get_single_item':
			getSingleDetails($params, $con);
			break;

		case 'get_purchase_details':
			getPurchaseDetails($params, $con);
			break;

		case 'add_cart':
			addCart($params, $con);
			break;

		case 'get_cart_details':
			getCartDetails($params, $con);
			break;

		case 'delete_cart':
			deleteCart($params, $con);
			break;


		case 'get_profile':
			getProfile($params, $con);
			break;

		case 'get_profile_details_checkout':
			getProfileDetails($params, $con);
			break;

		case 'register':
			register($params, $con);
			break;

		case 'login':
			login($params, $con);
			break;

		case 'contact':
			insertContact($params, $con);
			break;

		case 'get_collection_details':
			getCollectionDetails($params, $con);
			break;

		case 'placeOrder':
			placeOrder($params, $con);
			break;

		case 'get_search_details':
			getSearchDetails($params, $con);
			break;

		case 'customer_register':
			addCustomer($params, $con);
			break;

		case 'verify_otp':
			verifyOTP($params, $con);
			break;

		case 'resend_otp':
			resendOTP($params, $con);
			break;

		case 'notification':
			saveNotification($params, $con);
			break;

		case 'check_shipping_charges':
			checkShippingCharges($params, $con);
			break;

		case 'get_orders_details':
			getOrderDetails($params, $con);
			break;

		case 'get_purchased_product_details':
			getPurchasedProductDetails($params, $con);
			break;

	}

	function register($params, $con) {

		$lclQueryExist1 = "SELECT count(*) FROM app_register WHERE rg_mobile = '".$params['txtMobileNo']."' OR rg_email = '".$params['txtEmail']."'";
    	$lclResultExist1 = $con->query($lclQueryExist1);
    	$lclResCount1 = $lclResultExist1->fetchColumn();

    	if($lclResCount1 == 1) {
    		echo "10";

    	} else {

			$lclQuery = $con->prepare("INSERT INTO app_register (rg_name, rg_mobile, rg_email, rg_password) VALUES(:rg_name, :rg_mobile, :rg_email, :rg_password)");

			$lclQuery->bindParam(':rg_name', $params['txtName']);
			$lclQuery->bindParam(':rg_mobile', $params['txtMobileNo']);
			$lclQuery->bindParam(':rg_email', $params['txtEmail']);
			$lclQuery->bindParam(':rg_password', $params['txtPassword']);

			$lclResult = $lclQuery->execute();
	        echo "1";
		}
	}

	function login($params, $con) {

		$lclQueryExist = "SELECT count(*) FROM app_register WHERE (rg_email = '".$params['txtEmail']."') AND rg_password = '".$params['txtPassword']."'";
    	$lclResultExist = $con->query($lclQueryExist);

    	$lclResCount = $lclResultExist->fetchColumn();

		if($lclResCount == 1) {

			$lclQuery = "SELECT * FROM app_register WHERE rg_email = '".$params['txtEmail']."'";
    		$lclResult = $con->query($lclQuery);

			if($row = $lclResult->fetch(PDO::FETCH_ASSOC)) {
				$_SESSION['name'] = $row['rg_name']; 
				$_SESSION['mobile'] = $row['rg_mobile'];
				$_SESSION['email'] = $row['rg_email'];
				$_SESSION['id'] = $row['rg_id'];

			}

	        echo "1";

	    } else {
	       	echo "10";
	    }
	}

	function getProfile($params, $con) {
		if(isset($_SESSION['email'])) {
			echo 1;
		} else {
			echo 0;
		}
	}

	function insertContact($params, $con) {

		$sql = $con->prepare("INSERT INTO app_contact (co_name, co_email, co_mobile, co_message) VALUES(:co_name, :co_email, :co_mobile, :co_message)");
            $sql->bindParam(':co_name', $params['txtName']);
            $sql->bindParam(':co_email', $params['txtEmail']);
            $sql->bindParam(':co_mobile', $params['txtMobileNo']);
            $sql->bindParam(':co_message', $params["txtMessage"]);
            $lclResult = $sql->execute();
            echo "1";
	}

	

	function getHomeDetails($params, $con) {

		$prodcuts = array();
		$lclQuery1 = "SELECT * FROM app_product";
		$lclResult1 = $con->query($lclQuery1);
			
		while($row1 = $lclResult1->fetch(PDO::FETCH_ASSOC)) {
			$prodcuts[] = $row1;
		}

		echo json_encode($prodcuts);

	}

	function getSingleDetails($params, $con) {

		$prodcuts = array();
		$lclQuery1 = "SELECT * FROM app_product WHERE ap_id = ".$params['id']."";
		$lclResult1 = $con->query($lclQuery1);
			
		while($row1 = $lclResult1->fetch(PDO::FETCH_ASSOC)) {
			$prodcuts[] = $row1;
		}

		echo json_encode($prodcuts);

	}

	
	function getProfileDetails($params, $con) {

		$profile = array();
		$lclQuery1 = "SELECT * FROM app_register WHERE rg_email = '".$_SESSION['email']."'";
		$lclResult1 = $con->query($lclQuery1);
			
		while($row1 = $lclResult1->fetch(PDO::FETCH_ASSOC)) {
			$profile[] = $row1;
		}

		echo json_encode($profile);

	}

	function getPurchaseDetails($params, $con) {

		$vegFruits = array();
		$lclQuery1 = "SELECT * FROM products WHERE pd_status = 0 AND (pd_category_name = 'Vegitables' OR pd_category_name = 'Fruits')";
		$lclResult1 = $con->query($lclQuery1);
			
		while($row1 = $lclResult1->fetch(PDO::FETCH_ASSOC)) {
			$vegFruits[] = $row1;
		}

		$foodGrainsDryFruits = array();
		$lclQuery2 = "SELECT * FROM products WHERE pd_status = 0 AND (pd_category_name = 'Dry Fruits' OR pd_category_name = 'Food Grains')";
		$lclResult2 = $con->query($lclQuery2);
			
		while($row2 = $lclResult2->fetch(PDO::FETCH_ASSOC)) {
			$foodGrainsDryFruits[] = $row2;
		}

		$bestProducts = array();
		$lclQuery3 = "SELECT * FROM products WHERE pd_status = 0 ORDER BY RAND() LIMIT 5";
		$lclResult3 = $con->query($lclQuery3);
			
		while($row3 = $lclResult3->fetch(PDO::FETCH_ASSOC)) {
			$bestProducts[] = $row3;
		}

		$saleProducts = array();
		$lclQuery4 = "SELECT * FROM products WHERE pd_status = 0 AND (pd_category_name = 'Vegitables' OR pd_category_name = 'F') ORDER BY pd_id DESC LIMIT 5";
		$lclResult4 = $con->query($lclQuery4);
			
		while($row4 = $lclResult4->fetch(PDO::FETCH_ASSOC)) {
			$saleProducts[] = $row4;
		}

		$newProducts = array();
		$lclQuery5 = "SELECT * FROM products WHERE pd_status = 0 AND (pd_category_name = 'Dry Fruits' OR pd_category_name = 'Food Grains') ORDER BY RAND() LIMIT 5";
		$lclResult5 = $con->query($lclQuery5);
			
		while($row5 = $lclResult5->fetch(PDO::FETCH_ASSOC)) {
			$newProducts[] = $row5;
		}

		$naturalLocal = array();
		$lclQuery6 = "SELECT * FROM products WHERE pd_status = 0 LIMIT 15";
		$lclResult6 = $con->query($lclQuery6);
			
		while($row6 = $lclResult6->fetch(PDO::FETCH_ASSOC)) {
			$naturalLocal[] = $row6;
		}

		echo json_encode(array("vegFruits" => $vegFruits, "foodGrainsDryFruits" => $foodGrainsDryFruits, "bestProducts" => $bestProducts, "saleProducts" => $saleProducts, "newProducts" => $newProducts, "naturalLocal" => $naturalLocal));

	}

	function getCollectionDetails($params, $con) {

		$productList = array();
		$lclQuery1 = "SELECT * FROM products WHERE pd_status = 0 LIMIT 5";
		$lclResult1 = $con->query($lclQuery1);
			
		while($row1 = $lclResult1->fetch(PDO::FETCH_ASSOC)) {
			$productList[] = $row1;
		}

		$categoryList = array();
		$lclQuery2 = "SELECT * FROM products WHERE pd_status = 0 AND pd_category_name = '".$params["txtCategory"]."' LIMIT 20";
		$lclResult2 = $con->query($lclQuery2);
			
		while($row2 = $lclResult2->fetch(PDO::FETCH_ASSOC)) {
			$categoryList[] = $row2;
		}

		echo json_encode(array("productList" => $productList, "categoryList" => $categoryList));
	}

	function getSearchDetails($params, $con) {

		$productList = array();
		$lclQuery1 = "SELECT * FROM products WHERE pd_status = 0 LIMIT 5";
		$lclResult1 = $con->query($lclQuery1);
			
		while($row1 = $lclResult1->fetch(PDO::FETCH_ASSOC)) {
			$productList[] = $row1;
		}

		$categoryList = array();
		$lclQuery2 = "SELECT * FROM products WHERE pd_status = 0 AND pd_name LIKE '%".$params["txtSearch"]."%' LIMIT 20";
		$lclResult2 = $con->query($lclQuery2);
			
		while($row2 = $lclResult2->fetch(PDO::FETCH_ASSOC)) {
			$categoryList[] = $row2;
		}

		echo json_encode(array("productList" => $productList, "categoryList" => $categoryList));
	}


	function addCart($params, $con) {

			$lclQuery = "SELECT * FROM app_product WHERE ap_id = ".$params['txtID']."";
			$lclResult = $con->query($lclQuery);
				
			if($row = $lclResult->fetch(PDO::FETCH_ASSOC)) {
				$lclProductName = $row['ap_name'];
				$lclProductPrice = $row['ap_rate'];
				$lclProductQty = $row['ap_weight'];
				$lclProductImage = $row['ap_image'];
				$lclProductCreatedBy = $row['ap_created_by'];

				$lclTotalPrice = $params['selQTY'] * $lclProductPrice;

				$sql = $con->prepare("INSERT INTO app_cart (ct_name, ct_image, ct_weight, ct_price, ct_total_amount, ct_ordered_by, ct_created_by) VALUES(:ct_name, :ct_image, :ct_weight, :ct_price, :ct_total_amount, :ct_ordered_by, :ct_created_by)");
	            $sql->bindParam(':ct_name', $lclProductName);
	            $sql->bindParam(':ct_image', $lclProductImage);
	            $sql->bindParam(':ct_weight', $params['selQTY']);
	            $sql->bindParam(':ct_price', $lclProductPrice);
	            $sql->bindParam(':ct_total_amount', $lclTotalPrice);
	            $sql->bindParam(':ct_ordered_by', $_SESSION['email']);
	            $sql->bindParam(':ct_created_by', $lclProductCreatedBy);

	            $lclResult = $sql->execute();
	            echo "1";
			}
		}


	function getCartDetails($params, $con) {

		$cartDetails = array();
		$lclQuery1 = "SELECT * FROM app_cart WHERE (ct_ordered_by = '".$_SESSION['mobile']."' OR ct_ordered_by = '".$_SESSION['email']."')";
		$lclResult1 = $con->query($lclQuery1);
			
		while($row1 = $lclResult1->fetch(PDO::FETCH_ASSOC)) {
			$cartDetails[] = $row1;
		}

		echo json_encode($cartDetails);
	}

	function deleteCart($params, $con) {
		$cartDetails = array();

		$lclQuery1 = "UPDATE cart SET ct_status = 1
		 WHERE ct_id = '".$params['txtProductID']."'";
		$lclResult1 = $con->query($lclQuery1);

	}


	function placeOrder($params, $con) {

		$lclQuery = $con->prepare("INSERT INTO app_order (or_name, or_total_amount, or_address, or_ordered_by, or_date, or_transaction_id) VALUES(:or_name, :or_total_amount, :or_address, :or_ordered_by, :or_date, :or_transaction_id)");

		$lclDate = date("d-m-Y");

		$lclQuery->bindParam(':or_name', $params['txtName']);
		$lclQuery->bindParam(':or_total_amount', $params['totalAmt']);
		$lclQuery->bindParam(':or_address', $params['txtAddress']);
		$lclQuery->bindParam(':or_ordered_by', $_SESSION['email']);
		$lclQuery->bindParam(':or_date', $params['txtDate']);
		$lclQuery->bindParam(':or_transaction_id', $params['transactionID']);
		$lclResult = $lclQuery->execute();

		$lastOrderId = $con->lastInsertId();

		// Provided product data
		$productQTY = explode("<>", $params['productQTY']);
		$productName = explode("<>", $params['productName']);
		$productPrice = explode("<>", $params['productPrice']);
		$productTotal = explode("<>", $params['productTotal']);
		$productVendor = explode("<>", $params['productVendor']);
		$productImage = "default.jpg";
		$productWeight = 1;

		$purchasedProductQuery = $con->prepare("INSERT INTO app_purchasedproducts (ps_or_id, ps_product_name, ps_image, ps_weight, ps_price, ps_total_amt, ps_user_name, ps_user_email, ps_vendor_email) VALUES(:ps_or_id, :ps_product_name, :ps_image, :ps_weight, :ps_price, :ps_total_amt, :ps_user_name,  :ps_user_email, :ps_vendor_email)");

		for ($i = 0; $i < count($productQTY); $i++) {
			$purchasedProductQuery->bindParam(':ps_or_id', $lastOrderId);
			$purchasedProductQuery->bindParam(':ps_product_name', $productName[$i]);
			$purchasedProductQuery->bindParam(':ps_image', $productImage);
			$purchasedProductQuery->bindParam(':ps_weight', $productQTY[$i]);
			$purchasedProductQuery->bindParam(':ps_price', $productPrice[$i]);
			$purchasedProductQuery->bindParam(':ps_total_amt', $productTotal[$i]);
			$purchasedProductQuery->bindParam(':ps_user_name', $_SESSION['name']);
			$purchasedProductQuery->bindParam(':ps_user_email', $_SESSION['email']);
			$purchasedProductQuery->bindParam(':ps_vendor_email', $productVendor[$i]);
			$purchasedProductQuery->execute();
		}

		$deleteQuery = $con->prepare("DELETE FROM app_cart WHERE ct_ordered_by = :ct_ordered_by");
		$deleteQuery->bindParam(':ct_ordered_by', $_SESSION['email']);
		$deleteQuery->execute();

        echo "1";
	}

	function addCustomer($params, $con) {

		$lclQueryExist1 = "SELECT count(*) FROM customer_register WHERE cr_mobile = '".$params['txtMobile']."' OR cr_email = '".$params['txtEmail']."'";
    	$lclResultExist1 = $con->query($lclQueryExist1);
    	$lclResCount1 = $lclResultExist1->fetchColumn();

    	if($lclResCount1 == 1) {
    		echo "10";

    	} else {

			$lclQuery = $con->prepare("INSERT INTO customer_register (cr_name, cr_mobile, cr_email, cr_address) VALUES(:cr_name, :cr_mobile, :cr_email, :cr_address)");

			$lclQuery->bindParam(':cr_name', $params['txtName']);
			$lclQuery->bindParam(':cr_mobile', $params['txtMobile']);
			$lclQuery->bindParam(':cr_email', $params['txtEmail']);
			$lclQuery->bindParam(':cr_address', $params['txtAddress']);

			$lclResult = $lclQuery->execute();
	        echo "1";
		}
	}

	function verifyOTP($params, $con) {

		$lclQueryExist1 = "SELECT count(*) FROM verify_otp WHERE vo_mobile_no = '".$_SESSION['mobile']."' AND vo_otp = '".$params['txtOTP']."' AND vo_status = 0";
    	$lclResultExist1 = $con->query($lclQueryExist1);
    	$lclResCount1 = $lclResultExist1->fetchColumn();

    	if($lclResCount1 == 1) {

    		$lclUpdate = "UPDATE verify_otp SET vo_status = 1
    		 WHERE vo_mobile_no = '".$_SESSION['mobile']."'";
    		$lclRes = $con->query($lclUpdate);

    		$lclUpdate = "UPDATE user_login SET us_otp_verified = 'Yes'
    		 WHERE us_mobile = '".$_SESSION['mobile']."'";
    		$lclRes = $con->query($lclUpdate);
    		echo "1";

    	} else {

	        echo "10";
		}
	}

	function resendOTP($params, $con) {

		$lclUpdate = "UPDATE verify_otp SET vo_status = 1
		 WHERE vo_mobile_no = '".$_SESSION['mobile']."'";
		$lclRes = $con->query($lclUpdate);


		$lclOTP = mt_rand(100000, 999999);
		$lclQuery1 = $con->prepare("INSERT INTO verify_otp (vo_mobile_no, vo_otp) VALUES(:vo_mobile_no, :vo_otp)");
		$lclQuery1->bindParam(':vo_mobile_no', $_SESSION['mobile']);
		$lclQuery1->bindParam(':vo_otp', $lclOTP);

		$lclResult = $lclQuery1->execute();
		echo "1";

	}

	function saveNotification($params, $con) {
		$lclQueryExist1 = "SELECT count(*) FROM notification WHERE nt_email = '".$params['txtEmailNotification']."'";
    	$lclResultExist1 = $con->query($lclQueryExist1);
    	$lclResCount1 = $lclResultExist1->fetchColumn();

    	if($lclResCount1 == 1) {
    		echo "10";

    	} else {

			$lclQuery = $con->prepare("INSERT INTO notification (nt_email) VALUES(:nt_email)");

			$lclQuery->bindParam(':nt_email', $params['txtEmailNotification']);

			$lclResult = $lclQuery->execute();
			echo "1";
		}
	}

	function checkShippingCharges($params, $con) {

		$lclQuery = "SELECT * FROM area WHERE ar_name = '".$params['selArea']."'";
		$lclResult = $con->query($lclQuery);
			
		if($row = $lclResult->fetch(PDO::FETCH_ASSOC)) {
			$lclDistance = $row['ar_distance'];
		}

		$lclQuery = "SELECT * FROM shipping_charges WHERE sc_distance_from = ".$lclDistance."";
		$lclResult = $con->query($lclQuery);
			
		if($row = $lclResult->fetch(PDO::FETCH_ASSOC)) {
			echo $lclAmount = $row['sc_amount'];
		} else {
			echo "40";
		}

		// echo json_encode($cartDetails);
	}

	function getOrderDetails($params, $con) {

		$orderDetails = array();
		$lclQuery1 = "SELECT * FROM app_purchasedproducts WHERE ps_user_email = '".$_SESSION['email']."'";
		$lclResult1 = $con->query($lclQuery1);
			
		while($row1 = $lclResult1->fetch(PDO::FETCH_ASSOC)) {
			$orderDetails[] = $row1;
		}

		echo json_encode($orderDetails);
	}

	function getPurchasedProductDetails($params, $con) {

		$orderDetails = array();
		$lclQuery1 = "SELECT * FROM purchased_products WHERE pp_od_id = '".$params['id']."'";
		$lclResult1 = $con->query($lclQuery1);
			
		while($row1 = $lclResult1->fetch(PDO::FETCH_ASSOC)) {
			$orderDetails[] = $row1;
		}

		echo json_encode($orderDetails);
	}


?>