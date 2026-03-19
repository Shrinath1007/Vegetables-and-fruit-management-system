<?php
	session_start();
  	session_unset($_SESSION["infynow_username"]);
  	// session_destroy();
  	header("Location: ../index");
?>