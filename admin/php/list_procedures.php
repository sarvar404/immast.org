<?php
require("../include/header.php");
$objProcedure	= new tblOp("remarkable_procudure");


$pgNo				= $_GET["pgNo"]	? $_GET["pgNo"] : 1;
$from				= $pgNo * COUNT - COUNT;
$urlPgNo = "<td><a href='javascript:void(0)' onclick='paginagtionLink({pgNo})' class=pagelink >{pgTxt}</a></td>";
$slNo =$from+1;
$condition=1;
if(isset($_GET["did"])){
	$objError		= $objProcedure->delete("procedure_id='$did'");
	header("location:list_news.php");
}

if($_GET["sid"]){
	 $status			= ($_GET["status"] == "1") ? "0" : "1";
	$objError		= $objProcedure->update(array('status' => $status), "procedure_id = '{$_GET["sid"]}'");
        $msg="s";
}



	
if($_POST){
	$procedure_id=	$_POST['procedure_id'];
	$count	=	count($_POST['procedure_id']);
	$prty	=	$_POST['priority'];
	for($i=0;$i < $count;$i++){
		$objProcedure->update(array("priority"=>$prty[$i]),"procedure_id=".$procedure_id[$i]);
	}
	$msg="p";
}

	$condition.="";
	$getAllNews		= $objProcedure->getLimit($from, COUNT,$condition, "priority");
	$totalPages1		= $objProcedure->count($condition,"priority");
	$totalPages		= ceil($totalPages1/COUNT);
	 $paginationStr 	= $objProcedure->getPageLinkNew($pgNo, $totalPages, $urlPgNo, PAGE_SIZE);


pageTitle("Remarkable Procedures");
	$data_rightLink=rightSideLinks();

?>
<?php pageLinks($linkId,$msg,2);
	
	if($getAllNews){
	?>
	
	<table border="0" cellpadding="3" cellspacing="1" align="center" width="95%" class="form_bg_content">
	<form name="formname" method="post" action="" enctype="multipart/form-data">
	<tr class="rowhead"> 
	<td width="4%" align="center" height="22" ><strong>SL#</strong></td>
	<td width="6%"  >Priority</td>
	<td width="70%" align="left" ><strong>Title </strong></td>
	<td width="25%" align="left"><strong>Posted Date</strong></td>
	<?php if($data_rightLink){ ?>
	<td colspan="4" align="center"><strong>Action</strong></td>
	<?php  } ?>
	</tr>
	<?php
	$i = 1;			
	foreach($getAllNews as $key => $val)
	{
		if($val['procedure_id']  <> "")
		{
			$featured		=	'<a href="list_news.php?featuredid='.$val['procedure_id'].'&featured='.$val['featured'].'&pgNo='.$pgNo.'"><img src="../images/applications.gif" width="16" height="16" border=0 alt="Featured"></a>';
		$nonfeatured	=	'<a href="list_news.php?featuredid='.$val['procedure_id'].'&featured='.$val['featured'].'&pgNo='.$pgNo.'"><img src="../images/applications2.png" width="16" height="16" border=0 alt="Non Featured"></a>';
			?>				 
			<tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>> 
			<td height="22" align="center" class="text"><?php echo ((COUNT*$pgNo)-COUNT+$i)?><input type="hidden" name="procedure_id[]" value="<?php echo $val['procedure_id']?>"></td>
			<td style="padding-left:5px" align="center"><input type="text"  name="priority[]"  style="width:25px; text-align:right" class="textbox" value="<?php echo $val['priority']?>"/></td>
			<td align="left" class="text"><?php echo substr($val['title'],0,40)?>...</td>
			<td align="left" class="text"><?php echo date("M d,Y",strtotime($val['news_date']))?></td>
			
			<?php if($data_rightLink){ ?>
			<td  align="center"><?php rightSideLinksAction($data_rightLink,$val['procedure_id'],$val['status'],"","","",$val['featured']);?></td>
			<?php  } ?>
			</tr>
	<?php
		$i++;
		}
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
	}
	
	if(!$totalPages && $sector_id){
			echo '<table border="0" cellpadding="3" cellspacing="1" align="center" width="96%" >
	<tr class="errortext"> <td align="center"><b>Sorry,There is no data found</b></td></tr></table>';
	}
	?>
	
	
		
<?php
	include("../include/footer.php");
?>
<script language="javascript">
function paginagtionLink(pageNo){
	 location.href='list_news.php?pgNo='+pageNo;
}
</script>
