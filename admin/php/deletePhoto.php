<?php
ob_start();
session_start();
	require_once ("../../include/include.php");
	$objProimage   = new profile_image();
	$d_id	= isset($_GET["d_id"]) ? $_GET["d_id"] : "";
	$type	= isset($_GET["type"]) ? $_GET["type"] : "";
		
	if($d_id <> ""){
		 $name = $arrGetRow['pi_image1'];
		 $path = "../../uploaded_files/doctors/".$name;
		 $objError	=	$objProimage->updateField(array('pi_image1' => ''),"doctor_id ='$d_id'");
		 if($objError){ 
		 	//unlink($path);
		 	header("Location:add_doctors.php?uid=$d_id&msg=Photo deleted successfully");
		 }
		 else
		 {
		 	header("Location:add_doctors.php?uid=$d_id&msg=Error! cannot be deleted");
		 }
	}
	
	 
?>
 
