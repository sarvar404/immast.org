<?php
	require_once ("../../include/config.php");
	require_once("../../class/tblOp.php");	
	$objDoctors    = new tblOp("doctors");
	
	$d_id	= isset($_GET["d_id"]) ? $_GET["d_id"] : "";
	$type	= isset($_GET["type"]) ? $_GET["type"] : "";
		
	if($d_id <> ""){
	 $arrGetRow = $objDoctors->getSingleField("pi_image1","doctor_id = '$d_id'");
	 //print_r($arrGetRow);
	 if($type==1)
	  $path = "../../uploaded_files/doctors/".$arrGetRow['pi_image1'];
	 else if($type==2)
	  $path	= "../../uploaded_files/doctors/".$arrGetRow['pi_image2'];
         else
          $path	= "../../uploaded_files/doctors/".$arrGetRow['pi_image3'];
	} 
	
	//echo $path;
?>
 <!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title><?php echo DOCUMENT_TITLE?></title>
</head>
<body>
<table align="center"  border="0" cellspacing="" cellpadding="4" height="98%" width="98%" style="border: 1px solid #000000" bgcolor="#CCCCCC">
 <tr>
  <td>
   <table  border="0" cellpadding="2" align="center" cellspacing="0" bgcolor="#000000">				
    <tr bgcolor="#CCCCCC">
     <td align="center" valign="middle"><img src="<?php echo $path;?>" border="0" width="154" height="161"></td>
    </tr>
   </table>
  </td>
 </tr>
</table>
</body>
</html>
