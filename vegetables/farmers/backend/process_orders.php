<?php
	session_start();
	include_once('conn.php');
	$lclCon = new DatabaseClass();
	$con = $lclCon->getCon();
	$con->exec("SET NAMES 'utf8'");
	$params = $_REQUEST;
	$action = $params['action'];

	switch ($action) {
		case 'get_order_details':
			getOrderDetails($params, $con);
			break;
	}

	function getOrderDetails($params, $con) {

		$orders = array();
		$lclQuery = "SELECT * FROM app_purchasedproducts WHERE ps_vendor_email = '".$_SESSION['user_email']."'";
    	$lclResult = $con->query($lclQuery); 

	    while($row = $lclResult->fetch(PDO::FETCH_ASSOC)) {
			$orders[] = $row;
		}
		echo json_encode($orders);
	}


?>

