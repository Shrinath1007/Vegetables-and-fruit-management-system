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
			addCategory($params, $con);
			break;

		case 'update':
			updateCategory($params, $con);
			break;

		case 'delete':
			deleteClass($params, $con);
			break;
	}

	function addCategory($params, $con) {
		$lclQuery1 = "SELECT * FROM categories WHERE ca_name = '".$params['txtName']."' AND ca_status = 0";
	    $lclResult1 = $con->query($lclQuery1); 

	    if($lclResult1->rowCount() > 0) {
	         echo "10";
	    } else {
		$lclQuery = $con->prepare("INSERT INTO categories (ca_name,ca_created_by) VALUES(:ca_name,:ca_created_by)");

		$lclQuery->bindParam(':ca_name', $params['txtName']);
		$lclQuery->bindParam(':ca_created_by',$_SESSION["user_email"]);

		$lclResult = $lclQuery->execute();
		echo "1";
	}
}

	function updateCategory($params, $con) {
		$lclQuery1 = "SELECT * FROM categories WHERE ca_name = '".$params['txtName1']."'";
	    $lclResult1 = $con->query($lclQuery1); 

	    if($lclResult1->rowCount() > 0) {
	         echo "10";
	    } else {

		$lclQuery = $con->prepare("UPDATE categories SET 
							  ca_name = :ca_name
							  WHERE ca_id = :ca_id");

		$lclQuery->bindParam(':ca_name', $params['txtName1']);
		$lclQuery->bindParam(':ca_id', $params["id"]);
		$lclResult = $lclQuery->execute();
		echo "1";
	}
}

	function deleteClass($params, $con) {

		$lclQuery = "DELETE FROM categories WHERE ca_id = ".$params['id'];

		$lclQuery = $con->query($lclQuery);
		echo "1";
	}


?>

