<?php

	ob_start();
	session_start();
	if($_COOKIE["userid"]=="")	{
		header("Location: ../index.php?loginStatus=error");
	}
	require_once("../include/mscFunction.php");
	require_once ("../../include/include.php");	

?>
