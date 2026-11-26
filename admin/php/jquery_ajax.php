<?php
/***************************************************************************
    //Company       : netBIOS technologies
    //App           : ARTEMIS HEALTH INSTITUTE
    //Page          : jquery_ajax.php
    //Created By    : Dhaneesh Kumar T.S.
    //Created On    : 16.02.2010
    
*****************************************************************************/
ob_start();
//require_once("security_checking.php");
require_once("../../include/config.php");
require_once("../../class/tblOp.php");
ob_end_clean();

$obj_doctors =new tblOp("doctors");
$task       = $_REQUEST['task'];
		
switch($task)
{
	case 'USER_DUPLICATION':
		$cond = "username = '".trim($_REQUEST['user_name'])."' ";
		$res  = $obj_admin -> getSingleField("username",$cond);

		echo ($res)?1:0;
		
	break;
	case 'SPECIALITY_NAME_DUPLICATION':
		$cond = "speciality_name = '".trim($_REQUEST['speciality_name'])."' ";
		$res  = $obj_speciality -> getSingleField("speciality",$cond);

		echo ($res)?1:0;
		
	break;
	case 'DOCTOR_USER_DUPLICATION':
		$cond = "doctor_username = '".trim($_REQUEST['doctor_username'])."' ";
		$res  = $obj_doctors ->getSingleField("doctor_username",$cond);

		echo ($res)?1:0;
		
	break;
	case 'DOCTOR_FOLDER_NAME_DUPLICATION':
		$cond = "folder_name = '".trim($_REQUEST['folder_name'])."' ";
		$res  = $obj_doctors -> getSingleField("folder_name",$cond);

		echo ($res)?1:0;
		
	break;
	
			
}//end - switch case
		
?>
