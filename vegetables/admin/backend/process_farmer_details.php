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

		$lclQuery = "SELECT * FROM app_farmer WHERE fr_email = '".$params['txtEmail']."'";
	    $lclResult = $con->query($lclQuery); 


 		if($lclResult->rowCount() > 0) {
	         echo "10";
	    } else {
	    	
			$lclQuery = $con->prepare("INSERT INTO app_farmer (fr_name, fr_email, fr_mobile, fr_password, fr_address) VALUES(:fr_name, :fr_email, :fr_mobile, :fr_password, :fr_address)");

			$lclQuery->bindParam(':fr_name', $params['txtName']);
			$lclQuery->bindParam(':fr_email', $params['txtEmail']);
			$lclQuery->bindParam(':fr_mobile', $params['txtMobileNo']);
			$lclQuery->bindParam(':fr_password', $params['txtPassword']);
			$lclQuery->bindParam(':fr_address', $params['txtAddress']);
			$lclResult = $lclQuery->execute();
			echo "1";
		}


		
	}
	function getData($params, $con) {

		$data = [];
	
		  $lclQuery = "SELECT * FROM app_farmer";
	
		$lclResult = $con->query($lclQuery);
	
		if ($lclResult->rowCount() > 0) {
			while ($row = $lclResult->fetch(PDO::FETCH_ASSOC)) {
				$data[] = $row;
			}
		 }
		echo json_encode($data);
	}

	function updateData($params, $con) {

		$lclQuery = $con->prepare("UPDATE app_farmer SET 
							  fr_name = :fr_name,
							  fr_email = :fr_email,
							  fr_mobile = :fr_mobile,
							  fr_address = :fr_address,	
							  fr_password = :fr_password
							  WHERE fr_id = :fr_id");

		$lclQuery->bindParam(':fr_name', $params['txtName1']);
		$lclQuery->bindParam(':fr_email', $params['txtEmail1']);
		$lclQuery->bindParam(':fr_mobile', $params['txtMobileNo1']);
		$lclQuery->bindParam(':fr_address', $params['txtAddress1']);
		$lclQuery->bindParam(':fr_password', $params['txtPassword1']);
		$lclQuery->bindParam(':fr_id', $params["id"]);
		$lclResult = $lclQuery->execute();
		echo "1";
	}

	function deleteData($params, $con) {

		$lclQuery = "DELETE FROM app_farmer WHERE fr_id = ".$params['id'];

		$lclQuery = $con->query($lclQuery);
		echo "1";
	}


?>

