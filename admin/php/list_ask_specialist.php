<?php
require("../include/header.php");
$objAskSp		= new tblOp("ask_to_specialist");
$objAskRep		= new tblOp("ask_reports");




       // search start
             
        if($_REQUEST['flag']){
               unset($_SESSION['search']);
               $pgNo	 = $_GET["pgNo"] ? $_GET["pgNo"] : 1;
        }
                
         $_SESSION['search']['statusId']=$_REQUEST['statusId'] ? $_REQUEST['statusId'] : $_SESSION['search']['statusId'];
         $_SESSION['search']['app_date_time']=$_REQUEST['app_date_time'] ? $_REQUEST['app_date_time'] : $_SESSION['search']['app_date_time'];
       
             
        $_SESSION['search']['pgNo']=$pgNo ? $pgNo : $_SESSION['search']['pgNo'];
        	
        $condition=1;
	if($_SESSION['search']['statusId']){
	         $condition.=" and status='$statusId'";
	}
	if($_SESSION['search']['app_date_time']){
	        $searchDate= date("Y-m-d",strtotime($_SESSION['search']['app_date_time']));
	        $condition.=" and date_format(submit_date,'%Y-%m-%d')='$searchDate'";
	}
	// end search



$from		= 	$_SESSION['search']['pgNo'] * COUNT - COUNT;
$urlPgNo	= 	"<td><a href=list_ask_specialist.php?pgNo={pgNo} class=pagelink >{pgTxt}</a></td>";
$slNo =$from+1;

pageTitle("ASK TO SPECIALIST");



if($did){

	$objAskSp->delete("ask_id = ".$did);
	$objAskRep->delete("ask_id = ".$did);
	
}



	$arrData 	= 	$objAskSp->getLimit($from, COUNT,$condition,'ask_id DESC');	
	$totalPages1	= 	$objAskSp->count($condition); 
	$totalPages	= 	ceil($totalPages1/COUNT);
	 $paginationStr 	= $objAskSp->getPageLinkNew($_SESSION['search']['pgNo'], $totalPages, $urlPgNo, COUNT);
$data_rightLink=rightSideLinks();
	
?>
<table width="95%" border="0"cellpadding="2" cellspacing="1" align="center" class="tbl_content">
<form name="frmsearch" action="" method="POST">
 <tr height="35" valign="middle">
	<td align="right" >Status&nbsp;</td><td>
	<select name="statusId" id="statusId" class="textbox" style="width:120px" >
		<option value="" selected>Select Status</option>
		<option value="1" <?php echo ($_SESSION['search']['statusId']==1) ? "selected" : "" ?> >Pending</option>
		<option value="2" <?php echo ($_SESSION['search']['statusId']==2) ? "selected" : "" ?>>Replyed</option>
	</select>
	</td><td>Posted Date&nbsp;:&nbsp;
        <input type="text" name="app_date_time" id="app_date_time" class="textbox" value="<?php echo ($_SESSION['search']['app_date_time'] ? $_SESSION['search']['app_date_time'] : '')?>"/><a href="javascript:;" name="AnchorTo" id="AnchorTo" onClick="popUpCalendar(frmsearch.image1, document.getElementById('app_date_time'), 'dd-mm-yyyy')"><img src="../images/calendar.png" alt="Date Selector" name="image1" hspace="3" border="0" align="absmiddle" id="image1" onMouseOver="window.status='Pop up a calendar to select a date';return true" onMouseOut="window.status=''; return true;"></a>
       </td><td><input type="hidden" name="flag" value="1" class="textbox" style="width:180px"><input type="image" src="../images/search.gif"></td><td><a href="javascript:void(0)" onclick="resetSearch()"><img src="../images/reset2.jpg" border="0" ></a></td>
 </tr>
 </form>
</table>
<?php  pageLinks($linkId);?>
<script type="text/javascript" src="../scripts/ajax-dynamic-content.js"></script>
	<script type="text/javascript" src="../scripts/ajax.js"></script>
	<script type="text/javascript" src="../scripts/ajax-tooltip.js"></script>
	<link rel="stylesheet" href="../scripts/ajax-tooltip.css" media="screen" type="text/css">

<table width="100%" border="0" cellpadding="2" align="center" cellspacing="0" height="300"> 
  <tr><td valign="top" align="center">
   <table width="95%" border="0" cellpadding="2" align="center" cellspacing="1" class="form_bg_content">
		<tr height="22" class="rowhead">
		<td width="5%"  height="22"align="center">#SL</td>
		<td width="40%" height="22">Name</td>
		<td width="40%" height="22">Email</td>
		<?php if($data_rightLink){ ?>
		<td colspan="2" height="22" align="center">Action</td>
		<?php  } ?>
	</tr>
<?php
if($arrData){
foreach($arrData as $key => $val){
	if($val['ask_id'] <> ""){
?>
	<tr height="2" <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
		<td align="center"><?php echo ((COUNT*$_SESSION['search']['pgNo'])-COUNT+ ++$i)?></td>
		<td height="22" align="left"><a href="javascript:void(0);"  onmouseover="ajax_showTooltip('ajaxCommon.php?action=ViewAskSpecialist&ask_id=<?php echo $val['ask_id']?>',this);return false" onmouseout="ajax_hideTooltip()" class="text" style="text-decoration:underline"><?php echo $val['name']?></a></td>
		<td align="left" height="22">&nbsp;<?php echo $val['email']?></td>
		<?php if($data_rightLink){ ?>
		<td height="22" align="center"><?php rightSideLinksAction($data_rightLink,$val['ask_id'],$val['status']);?></td>
		<?php  } ?>
	</tr>
<?php
	}
}

?>

</table>
   <table width="95%" border="0" cellpadding="2" align="center" cellspacing="1" class="form_bg_content">
		 <tr>
	                 <td colspan="2"></td><td align="right">Displaying <?php echo $slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages1 )?$slNo+COUNT-1:$totalPages1?> of <?php echo $totalPages1?>&nbsp;&nbsp;</td><td colspan="3"> <table cellpadding="0" cellspacing="0" align="right"><?php echo $paginationStr?></table></td>
	        </tr></table>
	        <?php
	        }
else{
        echo '<tr height="22" class="row_even" align="center"><td colspan="5"><strong>No Records Found</strong></td></tr>';
}
?>
</td></tr>
	
	</table>	        
<script>

function submitStatus(id){
	document.frmsearch.submit();	
}
function resetSearch(){
        document.frmsearch.reset();
        location.href='list_ask_specialist.php?flag=1';
}



function paginagtionLink(pageNo){
	
               location.href='list_ask_specialist.php?pgNo='+pageNo;
}

</script>

<?php
require("../include/footer.php");
?>
