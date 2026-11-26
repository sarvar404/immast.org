<?php 
include('include/config.php');
require_once("class/tblOp.php");
require_once("class/links.php");
require_once("include/mscFunctions.php");
$objLinks    = new links('links');
$objContent		= new tblOp('pagecontents');
$objTestimonials= new tblOp('success_stories');
$objSpeciality= new tblOp('specialityMaster');
$objNews= new tblOp('news');
$objDoctor= new tblOp('doctors');
$objCountry= new tblOp('country');
$fetchParent = $objLinks->getFields("link_id,link_text,link_parent_id,short_url,link_url","link_parent_id='1' AND link_status='1'","link_priority",9);
$fetchFooter = $objLinks->getFields("link_id,link_text,link_parent_id,short_url,link_url","link_parent_id='1' AND link_status='1'","link_priority",57);
$splArray1 = $objSpeciality->getFields("*","status='1'","priority",'100');
$splArray2 = $objSpeciality->getFields("*","status='1'" ,"priority",'8,9');
$headerArray = $objSpeciality->getFields("*","status='1'" ,"priority",'');
$splCoeArray = $objSpeciality->getFields("*","status='1'","priority","");
$testimonialArray = $objTestimonials->getFields("*","view_status='1' and featured='1'","priority",4);
$newsArray = $objNews->getFields("*","news_status='1' and featured='1'","priority","");	
/*******************************CODE START FOR PAGE CONTENT*********************************/
$id = $_GET['linkid'];
$queryId = "SELECT * FROM links WHERE short_url='$id' AND link_status='1'";
$rec = mysqli_query($queryId);
$fetch = mysqli_fetch_array($rec);
$linkid	=	$fetch['link_id'];
$getLink =	$objLinks->getRow("link_id=".$linkid);
$pgContent = $objContent->getRow("link_id='$linkid'"); 
$objLogo = new tblOp('bannerManagement');
$loho_array = $objLogo->getRow("status='1'");


?>