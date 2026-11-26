<?php
require_once("../../include/config.php");
require_once("../../class/tblOp.php");	
$obj_success_story	=	new tblOp("success_stories");
$vid 			= 	isset($_GET['vid']) ? $_GET['vid'] : "";
$vtype 			= 	isset($_GET['vtype']) ? $_GET['vtype'] : "";
$getVideo		=	$obj_success_story->getRow("success_story_id='$vid'");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>BLK Hospital</title>
</head>
<body bgcolor="#EBECDE" leftmargin="50px;">
<table border="0" style="border:solid 5px #ADC867;"><tr><td align="center">
<script type="text/javascript" src="../scripts/flashembed.min.js"></script>	
<?php
$script=str_replace('width="425"','width="315"',$getVideo['video_script']);
$script=str_replace('height="344"','height="278"',$script);
echo $script;

?>
</td></tr></table>
</body>
</html>
