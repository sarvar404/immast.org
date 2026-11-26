<?php
require_once ("../include/header.php");

define("COUNT",25);

$objFaq			= 	new tblOP("faq");




       // search start
             
        if($_REQUEST['flag']){
               unset($_SESSION['search']);
               $pgNo	 = $_GET["pgNo"] ? $_GET["pgNo"] : 1;
               $msg="";
        }
                
       
        $_SESSION['search']['faq_question']=$_REQUEST['faq_question'] ? $_REQUEST['faq_question'] :  $_SESSION['search']['faq_question'];
             
        $_SESSION['search']['pgNo']=$pgNo ? $pgNo : $_SESSION['search']['pgNo'];
        	
        $con=1;
	if($_SESSION['search']['faq_question']){
	         $con.=" and faq_question like '{$_SESSION['search']['faq_question']}%' "; 
	}
	// end search




$from			= 	$_SESSION['search']['pgNo'] * COUNT - COUNT;
$urlPgNo = "<td><a href='javascript:void(0)' onclick='paginagtionLink({pgNo})' class=pagelink >{pgTxt}</a></td>";
$slNo =$from+1;

if($_REQUEST['did']){
	$objError	= 	$objFaq->delete("faq_id = '{$_REQUEST['did']}'");
	header("Location:list_faq.php?pgNo=$pgNo&msg=d");
}
if($_POST){
	$fid	=	$_POST['faq_id'];
	$count	=	count($_POST['faq_id']);
	$prty	=	$_POST['priority'];
	for($i=0;$i < $count;$i++){
		$objFaq->update(array("priority"=>$prty[$i]),"faq_id=".$fid[$i]);
	}
}
if($_REQUEST['sid']){
	$status		= 	($status == "1") ? "0" : "1";
	$objError	= 	$objFaq->updatefield(array('status' => $status), "faq_id = '{$_REQUEST['sid']}'");
	//header("Location:list_faq.php?pgNo=$pgNo");
	
	
		$msg	="s";
}


$arrGetFaqs		=	$objFaq->getLimit($from, COUNT, $con,"priority");		
$totalPages1		=	$objFaq->count($con);
$totalPages		=	ceil($totalPages1/COUNT);
 $paginationStr 	= $objFaq->getPageLinkNew($_SESSION['search']['pgNo'], $totalPages, $urlPgNo, PAGE_SIZE);

pageTitle("FAQ MANAGEMENT");
	$data_rightLink=rightSideLinks();

?>

<table width="95%" border="0"cellpadding="2" cellspacing="1" align="center" class="tbl_content">
<form name="frmsearch" action="" method="get">
 <tr height="35" valign="middle">
	
	
	
	<td align="right" >Faq&nbsp;</td><td>
	<input type="text" name="faq_question" class="textbox" style="width:180px" value="<?php echo $_SESSION['search']['faq_question']?>">
	<input type="hidden" name="flag" value="1" class="textbox" style="width:180px">
	</td><td><input type="image" src="../images/search.gif"></td><td><a href="javascript:void(0)" onclick="resetSearch()"><img src="../images/reset2.jpg" border="0" ></a></td><td width="50%"></td>
 </tr>
 
</form>
</table>

<?php  pageLinks($linkId,$msg);?>
<script language="javascript" type="text/javascript" src="../../scripts/ViewDivision.js"></script>
<script language="javascript" type="text/javascript" src="../scripts/xml_request.js"></script>

<DIV id=preview_div style="DISPLAY: none; Z-INDEX: 110; POSITION: absolute"></DIV>
 
<table width="95%" border="0" cellpadding="4" cellspacing="1" class="form_bg_content" align="center">
<form name="frmFaq" action="" method="post" >	
				<tr class="rowhead"> 
					<td width="33" align="left"  height="22"><strong>SL#</strong></td>
					<td width="8%" align="center"><strong>Priority</strong></td>
					<td width="50%" align="left" ><strong>FAQ</strong></td>
					<td width="20%" align="left" ><strong>Added Date </strong></td>
					<?php if($data_rightLink){ ?>
					<td align="center"  colspan="3" ><strong>Action</strong></td>
					<?php  } ?>
				</tr>
<?php	

	$i = 1;			
	if ($arrGetFaqs)
		foreach($arrGetFaqs as $key => $val){ 
			if($val['faq_id'] <> ""){
				
?>	
					<tr class="row_odd"> 
					  <td width="33" height="22" align="center" ><?php echo ((COUNT*$_SESSION['search']['pgNo'])-COUNT+$i)?><input name="faq_id[]" type="hidden" id="faq_id[]" value="<?php echo $val['faq_id']?>" size="1" maxlength="2"></td>
					  <td style="padding-left:5px" align="center"><input type="text"  name="priority[]"  style="width:25px; text-align:right" class="textbox" value="<?php echo $val['priority']?>"/></td>
					  <td  align="left" ><a href="#"  onmouseout="hidetrail()" onmouseover="ViewFaq(<?php echo $val["faq_id"]?>)" class="text" ><?php echo ($val['faq_question']) ? $val['faq_question'] : $val['question'];?></a></td>
					  <td  align="left" ><?php echo date('d-F-Y',strtotime($val['added_date']))?></td>
					 <?php if($data_rightLink){ ?>
					  <td  align="center" colspan="3"><?php rightSideLinksAction($data_rightLink,$val['faq_id'],$val['status']);?></td>
					  <?php  } ?>							
					</tr>
<?php
				
			}
			$i++;
}
?>		
			
			
						
											
		</table>
		<table border="0" cellpadding="0" cellspacing="0" align="center" width="95%" class="form_bg_content">
	 <tr >
	                 <td colspan="2"><input  type="image" src="../images/priority.gif" name="submit"  ></td><td align="right">Displaying <?php echo $slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages1 )?$slNo+COUNT-1:$totalPages1?> of <?php echo $totalPages1?>&nbsp;&nbsp;</td><td colspan="3"> <table cellpadding="0" cellspacing="0" align="right"><?php echo $paginationStr?></table></td>
	        </tr>
	</form>
	</table>
	
<?php

	include("../include/footer.php");
?>
<script language="javascript" type="text/javascript">
//............... View Customer .............................
function ViewFaq(faq_id)
{	showDiv("",'FAQ Details',400,300);	 
	http.open('get', 'ajaxCommon.php?action=ViewFaq&faq_id='+faq_id);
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
        location.href='list_faq.php?flag=1';
}
</script>
<style>
/* CSS Document */

 
BODY {
	PADDING-RIGHT: 0px; PADDING-LEFT: 0px; PADDING-BOTTOM: 0px; MARGIN: 0px; PADDING-TOP: 0px;
}

.heading{
background-color:#B66E8E;color:#FFCCFF;font-size:12px; font-family:Tahoma, Arial, Verdana;font-weight;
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
	FONT-SIZE: 1px; LEFT: 8px; WIDTH: 113px; POSITION: relative; TOP: 8px; HEIGHT: 7px; BACKGROUND-COLOR:#B66E8E;
}
.title_h2 {
	PADDING-RIGHT: 0px; PADDING-LEFT:8px; PADDING-BOTTOM: 0px; color: WIDTH: 200px; PADDING-TOP: 5px
}
.border_preview {
	BORDER : #B66E8E 1px solid;  Z-INDEX: 100; BACKGROUND: #fff;  POSITION: absolute; background-color:#F7EDF8;  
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
 font-family:Arial, Helvetica, sans-serif;color:#000000;
 }

</style>
<script language="javascript">


function paginagtionLink(pageNo){
	
               location.href='list_faq.php?pgNo='+pageNo;
}
</script>
