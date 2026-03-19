<?php
	session_start();
	// error_reporting(0);
	include_once('conn.php');
	$lclCon = new DatabaseClass();
	$con = $lclCon->getCon();
	$con->exec("SET NAMES 'utf8'");
	$params = $_REQUEST;
	$action = $params['action'];

	switch ($action) {
		case 'add':
			addData($params, $con);
			break;

		case 'get':
			getData($params, $con);
			break;

		case 'update':
			updateData($params, $con);
			break;

		case 'delete':
			deleteData($params, $con);
			break;
	}

	function addData($params, $con) {

		$lclQuery = "SELECT * FROM app_adminmaster WHERE ad_email = '".$params['txtEmail']."'";
	    $lclResult = $con->query($lclQuery); 


 		if($lclResult->rowCount() > 0) {
	         echo "10";
	    } else {
	    	
			$lclQuery = $con->prepare("INSERT INTO app_adminmaster (ad_name, ad_email, ad_mobile, ad_password, ad_role) VALUES(:ad_name, :ad_email, :ad_mobile, :ad_password, :ad_role)");

			$lclQuery->bindParam(':ad_name', $params['txtName']);
			$lclQuery->bindParam(':ad_email', $params['txtEmail']);
			$lclQuery->bindParam(':ad_mobile', $params['txtMobileNo']);
			$lclQuery->bindParam(':ad_password', $params['txtPassword']);
			$lclQuery->bindParam(':ad_role', $params['selRole']);
			// $lclQuery->bindParam(':ad_created_by', $_SESSION["user_email"]);
			$lclResult = $lclQuery->execute();
			echo "1";
		}


		
	}
	function getData($params, $con) {

		$data = [];
	
		  $lclQuery = "SELECT * FROM app_adminmaster";
	
		$lclResult = $con->query($lclQuery);
	
		if ($lclResult->rowCount() > 0) {
			while ($row = $lclResult->fetch(PDO::FETCH_ASSOC)) {
				$data[] = $row;
			}
		 }
		echo json_encode($data);
	}

	function updateData($params, $con) {

		$lclQuery = $con->prepare("UPDATE app_adminmaster SET 
							  ad_name = :ad_name,
							  ad_email = :ad_email,
							  ad_mobile = :ad_mobile,
							  ad_password = :ad_password,	
							  ad_role = :ad_role
							  WHERE ad_id = :ad_id");

		$lclQuery->bindParam(':ad_name', $params['txtName1']);
		$lclQuery->bindParam(':ad_email', $params['txtEmail1']);
		$lclQuery->bindParam(':ad_mobile', $params['txtMobileNo1']);
		$lclQuery->bindParam(':ad_password', $params['txtPassword1']);
		$lclQuery->bindParam(':ad_role', $params['selRole1']);
		$lclQuery->bindParam(':ad_id', $params["id"]);
		$lclResult = $lclQuery->execute();
		echo "1";
	}

	function deleteData($params, $con) {

		$lclQuery = "DELETE FROM app_adminmaster WHERE ad_id = ".$params['id'];

		$lclQuery = $con->query($lclQuery);
		echo "1";
	}


?>

