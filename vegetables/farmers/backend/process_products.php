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

		case 'get':
			getData($params, $con);
			break;

		case 'update':
			update($params, $con);
			break;

		case 'delete':
			delete($params, $con);
			break;
	}

	function add($params, $con) {

		$lclQuery = "SELECT AUTO_INCREMENT as next_id
             FROM information_schema.tables
             WHERE table_name = 'app_product'
             AND table_schema = DATABASE()";

		$lclResult = $con->query($lclQuery);

		if($lclResult->rowCount() > 0) {
			if($row = $lclResult->fetch(PDO::FETCH_ASSOC)) {
				$lclID = $row['next_id'];
			} else {
				$lclID = 1;
			}
		} else {
			$lclID = 1;
		}

		move_uploaded_file($_FILES["txtImage"]["tmp_name"],"../../uploads/img/".$lclID.".jpg");       
        $imageURL ="uploads/img/".$lclID.".jpg";

        $lclQuery = $con->prepare("INSERT INTO app_product (ap_image, ap_name, ap_weight, ap_rate, ap_description, ap_created_by) VALUES(:ap_image, :ap_name, :ap_weight, :ap_rate, :ap_description, :ap_created_by)");

		$lclQuery->bindParam(':ap_image', $imageURL);
		$lclQuery->bindParam(':ap_name', $params['txtName']);
		$lclQuery->bindParam(':ap_weight', $params['txtQTY']);
		$lclQuery->bindParam(':ap_rate', $params['txtPrice']);
		$lclQuery->bindParam(':ap_description', $params['txtDescription']);
		$lclQuery->bindParam(':ap_created_by', $_SESSION["user_email"]);
		$lclResult = $lclQuery->execute();
		echo "1";
	}


	function update($params, $con) {

		if($params["txtImage1"] == "") {
			move_uploaded_file($_FILES["phPhoto1"]["tmp_name"],"../../uploads/img/".$params["id"].".jpg");       
        	$imageURL ="uploads/img/".$params["id"].".jpg";
		} else {
			$imageURL = $params["txtImage1"];
		}

		$lclQuery = $con->prepare("UPDATE app_product SET 
							  ap_image = :ap_image,
							  ap_name = :ap_name,
							  ap_weight = :ap_weight,
							  ap_rate = :ap_rate,
							  ap_description = :ap_description
							  WHERE ap_id = :ap_id");

		$lclQuery->bindParam(':ap_image', $imageURL);
		$lclQuery->bindParam(':ap_name', $params['txtName1']);
		$lclQuery->bindParam(':ap_weight', $params['txtQTY1']);
		$lclQuery->bindParam(':ap_rate', $params['txtPrice1']);
		$lclQuery->bindParam(':ap_description', $params['txtDescription1']);
		$lclQuery->bindParam(':ap_id', $params["id"]);
		$lclResult = $lclQuery->execute();
		echo "1";
	}

	function getData($params, $con) {

		$data = [];
	
		  $lclQuery = "SELECT * FROM app_product";
	
		$lclResult = $con->query($lclQuery);
	
		if ($lclResult->rowCount() > 0) {
			while ($row = $lclResult->fetch(PDO::FETCH_ASSOC)) {
				$data[] = $row;
			}
		 }
		echo json_encode($data);
	}

	function delete($params, $con) {

		$lclQuery = "DELETE FROM app_product WHERE ap_id = ".$params['id'];

		$lclQuery = $con->query($lclQuery);
		echo "1";
	}


?>