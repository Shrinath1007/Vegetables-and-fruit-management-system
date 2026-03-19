<?php
	session_start();
	// error_reporting(0);
	include_once('conn.php');
	$lclCon = new DatabaseClass();
	$con = $lclCon->getCon();

	$lclQuery = "SELECT * FROM app_adminmaster WHERE ad_email = '".$_POST["txtEmail"]."' AND ad_password = '".$_POST["txtPassword"]."'";
	$lclResult = $con->query($lclQuery);

	if($lclResult->rowCount() > 0) {
		if($row = $lclResult->fetch(PDO::FETCH_ASSOC)) {
			$_SESSION["user_email"] = $_POST["txtEmail"];
			$_SESSION["username"] = $row['ad_name'];
			$_SESSION["role"] = $row['ad_role'];
			echo $_SESSION["role"];
			
		}
	} else {
		$lclQuery = "SELECT * FROM app_farmer WHERE fr_email = '".$_POST["txtEmail"]."' AND fr_password = '".$_POST["txtPassword"]."'";
		$lclResult = $con->query($lclQuery);

		if($lclResult->rowCount() > 0) {
			if($row = $lclResult->fetch(PDO::FETCH_ASSOC)) {
				$_SESSION["user_email"] = $_POST["txtEmail"];
				$_SESSION["username"] = $row['ad_name'];
				$_SESSION["role"] = $row['ad_role'];
				echo $_SESSION["role"];
				
			}
		} else {
			echo "10";
		}
	}

?>