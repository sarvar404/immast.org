<?php
	ob_start();
	session_start();
	
	require_once ("../../include/config.php");
	include("../../class/tblOp.php");
	$obj_admin=new tblOp("admin");


	
	
	$loginQuerys = $obj_admin->getRow("username = '{$_POST['username']}' AND userpassword = '{$_POST['userpassword']}' AND userstatus = '1'");
	

	
	if ($loginQuerys) {
		
		$adminId 		= 	$loginQuerys["userid"];
		$adminUser 		= 	$loginQuerys["username"];
		$adminType 		= 	$loginQuerys["role_id"];
	
		
		$_SESSION['userid']=$adminId;
		$_SESSION['username']=$adminUser;
		$_SESSION['role_id']=$adminType ;
		
		
		header("Location:adminWelcome.php");
	}	else { 
		header("Location:../index.php?login=error");
	}
?>
