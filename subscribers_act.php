<?php
ob_start();
session_start(); 
include("include/jgh_header.php");
$objSubscribers		= new tblOp('subscribers');

if($_POST)
{
$email = $_POST['email'];
$name = $_POST['name'];

$insertArray = array(
						"subs_email"=>$email,
						"subs_name"=>$name
					);
					$objSubscribers->insert($insertArray);
					header("location:thankyou.php?subscriber=1001");
}

?>