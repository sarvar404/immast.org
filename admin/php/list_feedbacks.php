<?php
require("../include/header.php");
$objFeedbacks		= new tblOp("feedbacks_user");
if($did){	
			$objFeedbacks->delete("feedback_id = ".$did);
			$msg="d";
}
if($_REQUEST['flag']){
		unset($_SESSION['search']);
		$pgNo	 = $_GET["pgNo"] ? $_GET["pgNo"] : 1;
}
        $_SESSION['search']['pgNo']=$pgNo ? $pgNo : $_SESSION['search']['pgNo'];
		$condition="1";

		$from		= 	$_SESSION['search']['pgNo'] * COUNT - COUNT;
		$urlPgNo	= 	"<td><a href=list_feedbacks.php?pgNo={pgNo} class=pagelink >{pgTxt}</a></td>";
		$slNo =$from+1;
		
		
	
	$arrData 	= 	$objFeedbacks->getLimit($from, COUNT,$condition,'feedback_id DESC');	
	$totalPages1	= 	$objFeedbacks->count($condition); 
	$totalPages	= 	ceil($totalPages1/COUNT);
	$paginationStr 	= $objFeedbacks->getPageLinkNew($_SESSION['search']['pgNo'], $totalPages, $urlPgNo,COUNT);

	pageTitle("User feedbacks");
	$data_rightLink=rightSideLinks();
	
?>
	
<?php
pageLinks($linkId,$msg,2);
if($arrData<>""){

?>
<table width="95%" border="0" cellspacing="1" align="center" cellpadding="1" class="form_bg_content">
	<tr class="rowhead" height="22">
		<td width="5%"  height="22"align="center"><b>#SL</b></td>
		<td width="25%" height="22"><b>First Name</b></td>
		<td width="15%" height="22"><b>Last Name</b></td>
		<td width="20%" height="22"><b>Email</b></td>
		<td width="20%" height="22"><b>Phone</b></td>
		<td width="20%" height="22"><b>Posted Date</b></td>
		<?php if($data_rightLink){ ?>
		<td colspan="2" height="22" align="center"><b>Action</b></td>
		<?php  } ?>
	</tr>
<?php

foreach($arrData as $key => $val){
	if($val['feedback_id'] <> ""){
?>
	<tr height="2" <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
		<td align="center"><?php echo ((COUNT*$_SESSION['search']['pgNo'])-COUNT+ ++$i)?></td>
		<td  height="22" align="left">&nbsp;<?php echo $val['first_name']?></td>
		<td  height="22" align="left">&nbsp;<?php echo $val['last_name']?></td>
		<td  height="22" align="left">&nbsp;<?php echo $val['email']?></td>
		<td  height="22" align="left">&nbsp;<?php echo $val['phone']?></td>
		<td align="left" height="22">&nbsp;<?php echo date("M d,Y",strtotime($val['posted_date']))?></td>
		<?php if($data_rightLink){ ?>
		<td  height="22" align="center"><?php rightSideLinksAction($data_rightLink,$val['feedback_id'],$val['status']);?></td>
		<?php  } ?>
	</tr>
<?php
	}
}
?>

</table>
 <table width="95%" border="0" cellpadding="2" align="center" cellspacing="1" class="form_bg_content">
	 <tr >
	                 <td align="right" colspan="4">Displaying <?php echo $slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages1 )?$slNo+COUNT-1:$totalPages1?> of <?php echo $totalPages1?>&nbsp;&nbsp;</td><td width="15%"> <table cellpadding="0" cellspacing="0" align="right" ><?php echo $paginationStr?></table></td>
	        </tr>
	
	</table>

<?php }
else{?>
<table width="95%" border="0" cellspacing="1" align="center" cellpadding="1" class="form_bg_content">
	<tr><td align="center" class="errortext">No Data Found</td></tr></table>
	<?php } ?>


<?php
require("../include/footer.php");
ob_end_flush();
?>
<script language="javascript">
	function paginagtionLink(pageNo){
		location.href='list_feedbacks.php?pgNo='+pageNo;
	}
</script>
</script>
