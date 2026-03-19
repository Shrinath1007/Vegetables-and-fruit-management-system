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
			add($params, $con);
			break;

		case 'update':
			update($params, $con);
			break;

		case 'delete':
			delete($params, $con);
			break;
	}

	function add($params, $con) {
		$lclQuery1 = "SELECT * FROM shipping_charges WHERE sc_distance_from = '".$params['txtFromKilometer']."' AND sc_status = 0";
	    $lclResult1 = $con->query($lclQuery1); 

	    if($lclResult1->rowCount() > 0) {
	         echo "10";
	    } else {
		$lclQuery = $con->prepare("INSERT INTO shipping_charges (sc_distance_from, sc_distance_to, sc_amount, sc_created_by) VALUES(:sc_distance_from, :sc_distance_to, :sc_amount, :sc_created_by)");

		$lclQuery->bindParam(':sc_distance_from', $params['txtFromKilometer']);
		$lclQuery->bindParam(':sc_distance_to', $params['txtToKilometer']);
		$lclQuery->bindParam(':sc_amount', $params['txtAmount']);
		$lclQuery->bindParam(':sc_created_by',$_SESSION["user_email"]);

		$lclResult = $lclQuery->execute();
		echo "1";
	}
}

	function update($params, $con) {

		$lclQuery = $con->prepare("UPDATE shipping_charges SET 
							  sc_distance_from = :sc_distance_from,
							  sc_distance_to = :sc_distance_to,
							  sc_amount = :sc_amount

							  WHERE sc_id = :sc_id");

		$lclQuery->bindParam(':sc_distance_from', $params['txtFromKilometer1']);
		$lclQuery->bindParam(':sc_distance_to', $params['txtToKilometer1']);
		$lclQuery->bindParam(':sc_amount', $params['txtAmount1']);
		$lclQuery->bindParam(':sc_id', $params["id"]);
		$lclResult = $lclQuery->execute();
		echo "1";
	}


	function delete($params, $con) {

		$lclQuery = $con->prepare("UPDATE shipping_charges SET 
							  sc_status = :sc_status
							  
							  WHERE sc_id = :sc_id");

		$lclQuery->bindParam(':sc_status', $lclStatus);
		$lclQuery->bindParam(':sc_id', $params["id"]);
		$lclStatus = 1;
		$lclResult = $lclQuery->execute();

		echo "1";
	}


?>