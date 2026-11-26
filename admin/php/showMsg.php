<?php
require_once("../include/mscFunctions.php");
require_once("../../include/config.php");
require_once("../../class/tblOp.php");	

$objTemplates	= new tblOp('templates');
$temp			= isset($_GET['temp']) ? $_GET['temp'] : "";
$tid			= isset($_GET['template']) ? $_GET['template'] : "";
if($tid){
	$arrGetTemplate	= $objTemplates->getRow("template_id = '{$tid}'");
	$arrGetUpdated	= $objTemplates->getRow("template_id = '0'");
}
else{
	$arrGetTemplate	= $objTemplates->getRow("template_id = '{$temp}'");
}
$message		= $arrGetUpdated['template_content'] ;
$temContent		= $arrGetTemplate['template_content'] ;
$temContent		= $arrGetTemplate['template_content'];

eval("\$temContent = \"$temContent\";");
echo $temContent;


?>
