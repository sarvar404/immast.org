<?php
require_once ("../include/header.php");

define("COUNT", 25);

$obj_succes_story			= 	new tblOp("success_stories");
$objPatientMaster			= 	new tblOp("patientMaster");
$objHospital 	= new hospitals("hospitalMaster");

       // search start
             
        if($_REQUEST['flag']){
               unset($_SESSION['search']);
               $pgNo	 = $_GET["pgNo"] ? $_GET["pgNo"] : 1;
        }
                
       
        $_SESSION['search']['type']=$_REQUEST['type'] ? $_REQUEST['type'] :  $_SESSION['search']['type'];
        $_SESSION['search']['app_date_time']=$_REQUEST['app_date_time'] ? $_REQUEST['app_date_time'] : $_SESSION['search']['app_date_time'];
       // $_SESSION['search']['searchHospitalId']=$_REQUEST['searchHospitalId'] ? $_REQUEST['searchHospitalId'] :  $_SESSION['search']['searchHospitalId'];
             
        $_SESSION['search']['pgNo']=$pgNo ? $pgNo : $_SESSION['search']['pgNo'];
        	
       $condition="view_status='1'";
	if($_SESSION['search']['type']){
	       
	         $condition.=" and type='{$_SESSION['search']['type']}'"; 
	          
	}
	if($_SESSION['search']['searchHospitalId']){
		//$condition.=" and hospital_id={$_SESSION['search']['searchHospitalId']}";	
	}
	if($_SESSION['search']['app_date_time']){
	        $searchDate= date("Y-m-d",strtotime($_SESSION['search']['app_date_time']));
	        $condition.=" and date_format(add_date,'%Y-%m-%d')='$searchDate'";
	}
	// end search





$from			= 	$_SESSION['search']['pgNo'] * COUNT - COUNT;
$urlPgNo		= 	"<td><a href=list_successStory.php?pgNo={pgNo} class=pageLink>{pgTxt}</a></td>";
$slNo =$from+1;
if($_REQUEST['did']){
	$objError	= 	$obj_succes_story->delete("success_story_id = '{$_REQUEST['did']}'");
	//header("Location:list_success_story.php?pgNo=$pgNo");
}

if($_REQUEST['sid']){
	$status		= 	($status == "1") ? "0" : "1";
	$objError	= 	$obj_succes_story->updatefield(array('status' => $status), "success_story_id = '{$_REQUEST['sid']}'");
	//header("Location:list_success_story.php?pgNo=$pgNo");
	if(!is_a($objError,"PEAR_Error"))
	
		$msg	=	"Status updated successfully";
}

if($_REQUEST['pid']){
	$publish		= 	($publish == "1") ? "0" : "1";
	$objError	= 	$obj_succes_story->updatefield(array('publish_status' => $publish), "success_story_id = '{$_REQUEST['pid']}'");
	header("Location:list_successStory.php?pgNo=$pgNo");
	if(!is_a($objError,"PEAR_Error"))
	
		$msg	=	"Status updated successfully";
}
if($_REQUEST['hpid']){
        $hpid=$_REQUEST['hpid'];
	$homefeatured		= 	($_REQUEST['home'] == "1") ? "0" : "1";
	$obj_succes_story->updatefield(array('home' => '0'));
	$objError	= 	$obj_succes_story->updatefield(array('home' => $homefeatured), "success_story_id = '$hpid'");
	header("Location:list_successStory.php?pgNo=$pgNo");
	if(!is_a($objError,"PEAR_Error"))
	
		$msg	=	"Status updated successfully";
}

if($_REQUEST['fid']){
				//$objNewsEvents->update(array("featured"=>'N'),"");
				$featured		=	($_GET['featured']=='1') ? '0' : '1';	
				$obj_succes_story->updateField(array("featured"=>$featured),"success_story_id=".$_REQUEST['fid']);
}

if($_POST){
	$fid	=	$_POST['success_story_id'];
	$count	=	count($_POST['success_story_id']);
	$prty	=	$_POST['priority'];
	for($i=0;$i < $count;$i++){
		$obj_succes_story->update(array("priority"=>$prty[$i]),"success_story_id=".$fid[$i]);
	}
}


$arrGetFaqs		=	$obj_succes_story->getLimit($from, COUNT, $condition,"priority,featured DESC");	//$arrGetFaqs		=	$obj_succes_story->getLimit($from, COUNT, $condition,"priority,featured DESC");	
	
$totalPages1		=	$obj_succes_story->count($condition);
$totalPages		=	ceil($totalPages1/COUNT);
 $paginationStr 	= $obj_succes_story->getPageLinkNew($_SESSION['search']['pgNo'], $totalPages, $urlPgNo, COUNT);
pageTitle("PATIENT STORIES/TESTIMONIAL");
	$data_rightLink=rightSideLinks();



?>
<script language="javascript" type="text/javascript" src="../../scripts/ViewDivision.js"></script>
<script language="javascript" type="text/javascript" src="../scripts/xml_request.js"></script>

<DIV id=preview_div style="DISPLAY: none; Z-INDEX: 110; POSITION: absolute"></DIV>	
<link rel="stylesheet" href="../scripts/ajax-tooltip.css" media="screen" type="text/css">
<table width="95%" border="0"cellpadding="2" cellspacing="1" align="center" class="tbl_content" style="display:none">
<form name="frmsearch" action="" method="GET">
 <tr height="35" valign="middle">
	<?php /*<td align="right" >Posted By&nbsp;</td><td>
	<select name="type" id="type" class="textbox" style="width:120px" >
		<option value="" <?php echo (empty($_SESSION['search']['type']) ? "selected" : "" )?>>Select User</option>
		<option value="1" <?php echo  ($_SESSION['search']['type']==1? "selected" : "" )?>>Patient</option>
		<option value="2" <?php echo  ($_SESSION['search']['type']==2? "selected" : "" )?>>Admin/Staff</option>
		
	</select>
	</td>
		<?php*/
	/* if($_SESSION['role_id']==1){
	        $hospitalData=$objHospital->getOptions("hospitalId","hospitalName",$_SESSION['search']['searchHospitalId'],"status='1'","priority,hospitalName ASC");
	 }
	 else{
	        $hospitalData=$objHospital->assignedHospitals("hospitalId","hospitalName",$_SESSION['search']['searchHospitalId'],"h.status='1' and ur.userId='{$_SESSION['userid']}'","priority,hospitalName ASC");
	 }
           */
	?>
	<!--<td align="right" >Hospital&nbsp;</td><td>
	<select name="searchHospitalId" id="searchHospitalId" class="textbox" style="width:120px">
		<option value="">Select</option>
		<?php echo $hospitalData?>
	</select>
	</td>-->
	
	<td>Posted Date&nbsp;:&nbsp;
        <input type="text" name="app_date_time" id="app_date_time" class="textbox" style="width:50px" value="<?php echo ($_SESSION['search']['app_date_time'] ? $_SESSION['search']['app_date_time'] : '')?>"/><a href="javascript:;" name="AnchorTo" id="AnchorTo" onClick="popUpCalendar(frmsearch.image1, document.getElementById('app_date_time'), 'dd-mm-yyyy')"><img src="../images/calendar.png" alt="Date Selector" name="image1" hspace="3" border="0" align="absmiddle" id="image1" onMouseOver="window.status='Pop up a calendar to select a date';return true" onMouseOut="window.status=''; return true;"></a>
       </td><td><input type="hidden" name="flag" value="1" class="textbox" style="width:180px"><input type="image" src="../images/search.gif"></td><td><a href="javascript:void(0)" onclick="resetSearch()"><img src="../images/reset2.jpg" border="0" ></a></td>
 </tr>
 </form>
</table>
<?php pageLinks($linkId);?>
<table width="95%" border="0" cellpadding="1" cellspacing="1" class="form_bg_content" align="center">
 <form name="frmFaq" action="" method="post" >
				<tr class="rowhead" height="22"> 
					<td width="5%" align="left" height="22"><strong>SL#</strong></td>
					<td width="8%" align="center"><strong>Priority</strong></td>
					<td width="63%" align="left"><strong>Title</strong></td>
					<!--<td width="17%" align="center"><strong>Added Date </strong></td>-->
					 <?php if($data_rightLink){ ?>
					<td align="center"  colspan="3"><strong>Action</strong></td>
					 <?php  } ?>	
				</tr>
<?php	

	$i = 1;			
	if ($arrGetFaqs){
		foreach($arrGetFaqs as $key => $val){
			if( $val['success_story_id']){
?>


													<tr  height="22" class="row_odd"> 
													  <td height="22" align="center" ><?php echo ((COUNT*$_SESSION['search']['pgNo'])-COUNT+$i++)?><input name="success_story_id[]" type="hidden" id="success_story_id[]" value="<?php echo $val['success_story_id']?>" size="1" maxlength="2"></td>
													 <td style="padding-left:5px" align="center"><input type="text"  name="priority[]"  style="width:25px; text-align:right" class="textbox" value="<?php echo $val['priority']?>"/></td> 
													  <td height="22" align="left" >&nbsp;<a href="#"  onmouseout="hidetrail()" onmouseover="ViewFaq(<?php echo $val["success_story_id"]?>)" class="text" ><?php echo $val['case_title']?></a></td>
													  <!--<td height="22" align="center" ><?php echo date('d-F-Y',strtotime($val['add_date']))?></td>-->
													   <?php if($data_rightLink){ ?>
													  <td height="22" align="center"><?php rightSideLinksAction($data_rightLink,$val['success_story_id'],$val['status'],"","","",$val['featured'],"","",$val['home']);?></td>	
													   <?php  } ?>							
													</tr>
<?php
				}
			}
			$i++;
}
?>
						
												
												</table>
												<table border="0" cellpadding="0" cellspacing="0" align="center" width="95%" class="form_bg_content">
	 <tr >
	                 <td colspan="2"><input  type="image" src="../images/priority.gif" name="submit"  ></td><td align="right">Displaying <?php echo $slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages1 )?$slNo+COUNT-1:$totalPages1?> of <?php echo $totalPages1?>&nbsp;&nbsp;</td><td colspan="3"> <table cellpadding="0" cellspacing="0" align="right"><?php echo $paginationStr?></table></td>
	        </tr>
	
	</table>
	</form>
<?php

	include("../include/footer.php");
?>
<script language="javascript" type="text/javascript">
//............... View Customer .............................
function ViewFaq(success_story_id)
{	showDiv("",'Success Story',400,300);	 
	http.open('get', 'ajaxCommon.php?action=success_story&success_story_id='+success_story_id);
	http.onreadystatechange = handleViewFaq; 
	http.send(null);	
	
}
function handleViewFaq()
{	if(http.readyState == 4)
	{	var response = http.responseText;	
		putDataOnDiv(response);		
	}		
}
function resetSearch(){
        document.frmsearch.reset();
        location.href='list_successStory.php?flag=1';
}
function paginagtionLink(pageNo){
	
               location.href='list_successStory.php?pgNo='+pageNo;
}
</script>
<style>
/* CSS Document */

 
BODY {
	PADDING-RIGHT: 0px; PADDING-LEFT: 0px; PADDING-BOTTOM: 0px; MARGIN: 0px; PADDING-TOP: 0px;
	
}
.heading{
background-color:#B66E8E;color:022637;font-size:14px;font-weight:bold; /*---- title bar ----*/
}
#loader_container {
	WIDTH: 100%; POSITION: absolute; TOP: 40%; TEXT-ALIGN: center;
}
#loader {
	BORDER-RIGHT: #6a6a6a 1px solid; PADDING-RIGHT: 0px; BORDER-TOP: #6a6a6a 1px solid; DISPLAY: block; PADDING-LEFT: 0px; FONT-SIZE: 10px; Z-INDEX: 255; PADDING-BOTTOM: 16px; MARGIN: 0px auto; BORDER-LEFT: #6a6a6a 1px solid; WIDTH: 135px; COLOR: #000000; PADDING-TOP: 10px; BORDER-BOTTOM: #6a6a6a 1px solid; FONT-FAMILY: Tahoma, Helvetica, sans; BACKGROUND-COLOR: #ffffff; TEXT-ALIGN: left
}
#progress {
	FONT-SIZE: 1px; LEFT: 10px; WIDTH: 1px; POSITION: relative; TOP: 1px; HEIGHT: 5px; BACKGROUND-COLOR: #9d9d94
} 
#loader_bg {
	FONT-SIZE: 1px; LEFT: 8px; WIDTH: 113px; POSITION: relative; TOP: 8px; HEIGHT: 7px; BACKGROUND-COLOR: #ebebe4
}
.title_h2 {
	PADDING-RIGHT: 0px; PADDING-LEFT:8px; PADDING-BOTTOM: 0px; WIDTH: 200px; PADDING-TOP: 5px
}
.border_preview {
	BORDER : B66E8E 1px  solid;  Z-INDEX: 100; BACKGROUND: #fff;  POSITION: absolute; background-color:#F7EDF8;   /* FcFcFcF7EDF8*/
}
.preview_temp_load {
	PADDING-RIGHT: 1px; PADDING-LEFT: 1px; PADDING-BOTTOM: 1px; VERTICAL-ALIGN: middle; PADDING-TOP: 1px; TEXT-ALIGN: center; font-family:Arial, Helvetica, sans-serif;font-size: 11px;
	background-color:#CFCFCF;
}
.preview_temp_load IMG {
	VERTICAL-ALIGN: middle; TEXT-ALIGN: center; border:1px solid #FFFFFF; 
}
 .title{
 font-size:12px;font-weight:bold;padding:2px;
 font-family:Arial, Helvetica, sans-serif;background:#C9C9C9;color:#000000;
 }

</style>
