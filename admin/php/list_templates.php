<?php
	include("../include/header.php");
	$objTemplates	= new tblOp('templates');
	
	if($did)
	{
		$objTemplates->delete("template_id=".$did);
	    header("location:list_templates.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId");
	}
	if(($sid<>"")&&($status<>""))
	{
		$status = ($_GET['status']=='1') ? '0' : '1';	
		$objTemplates->updateField(array("status"=>$status),"template_id=".$sid);
		header("location:list_templates.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId");
	}
	
	if($_REQUEST['flag']){
		unset($_SESSION['search']);
		$pgNo	 = $_GET["pgNo"] ? $_GET["pgNo"] : 1;
	}
	
	 	$_SESSION['search']['template_search']=$_REQUEST['template_search'] ? $_REQUEST['template_search'] : $_SESSION['search']['template_search'];
        
        $_SESSION['search']['pgNo']=$pgNo ? $pgNo : $_SESSION['search']['pgNo'];
        
		$con = "1 and template_id!= '0'";
	
		if($_SESSION['search']['template_search']){
			$con .=" AND template_name LIKE '".$_SESSION['search']['template_search']."%'";	
		}
	
	define("COUNT", 25);
	//$pgNo	 = $_GET["pgNo"] ? $_GET["pgNo"] : 1;
	$from	 = $_SESSION['search']['pgNo'] * COUNT - COUNT;
	$sid	 = $_GET["sid"] ? $_GET["sid"] : "";
	$lid	 = $_GET["lid"] ? $_GET["lid"] : "";
	$urlPgNo = "<td><a href=list_templates.php?pgNo={pgNo}&sid=$sid&linkId=$linkId class=pagelink >{pgTxt}</a></td>";
	$slNo    = $from+1;
	
    $arrTemplates  = $objTemplates->getLimit($from, COUNT,$con, "template_name ASC");
    $totalPages1   = $objTemplates->count($con);
    $totalPages    = ceil($totalPages1/COUNT);
    $paginationStr = $objTemplates->getPageLinkNew($_SESSION['search']['pgNo'], $totalPages, $urlPgNo, PAGE_SIZE);
	       
	pageTitle("List Templates");
	$data_rightLink=rightSideLinks();
	
	if($msg)
		require_once("../../include/message_area.php");	
?>
	
		<table width="95%" border="0"cellpadding="2" cellspacing="1" align="center" class="tbl_content">
			<form name="frmtemplatesearch" action="" method="GET">
	<input type="hidden" name="flag" value="1" class="textbox" style="width:180px">
			
			<tr height="35" valign="middle">
				<td align="left" width="45%">Template Name&nbsp;
				<input type="text" name="template_search" id="template_search" class="textbox" style="width:180px" value="<?php echo $_REQUEST['template_search']?>"></td>
				<td width="10%" align="left"><input type="image" src="../images/search.gif"></td><td width="10%"><a href="javascript:void(0)" onclick="treatmentReset();"><img src="../images/reset2.jpg" border="0" ></a></td>
				<td>&nbsp;</td><td>&nbsp;</td>
			</tr>
			</form>
		</table>
	

	<?php pageLinks($linkId);?>
	<script>
	function treatmentReset(){
		//document.getElementById('template_search').value="";
		//document.frmtemplatesearch.submit()
		document.frmtemplatesearch.reset();
        location.href='list_templates.php?flag=1';

	}
	</script>
	
		<table width="100%" border="0" cellpadding="2" align="center" cellspacing="0" height="300"> 
 			<form action="" method="post" name="frm">
 			<tr>
 				<td valign="top" align="center">
   					<table width="95%" border="0" cellpadding="2" align="center" cellspacing="1" class="form_bg_content">
						<tr height="22" class="rowhead">
							<td width="5%"><strong>SL#</strong></td>
							<td width="85%" ><strong>Template Name</strong></td>
							<?php if($data_rightLink){ ?>
							<td  align="center"><strong>Action</strong></td>
							<?php  } ?>
						</tr>
<?php
	if($arrTemplates)
	{
	foreach($arrTemplates as $key=>$val)
	{
		if($val['template_id'])					
		{         
?>
						<tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
							<td align="center"><?php echo ((COUNT*$_SESSION['search']['pgNo'])-COUNT+$key+1)?><input  name="template_id[]" align="right" type="hidden" value="<?php echo $val['template_id']?>" ></td>
							<td ><?php echo $val['template_name'];?></td>
							<?php if($data_rightLink){ ?>
							<td align="center">
							<?php rightSideLinksAction($data_rightLink,$val['template_id'],$val['status'],$_SESSION['search']['pgNo']);?>
							</td>
							<?php  } ?>
						</tr>
<?php
		} 	
	}
		
?>			
					  	<tr>
							<td >
								&nbsp;
							</td>
							<td align="right">Displaying <?php echo $slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages1 )?$slNo+COUNT-1:$totalPages1?> of <?php echo $totalPages1?>&nbsp;&nbsp;
							</td>
							<td > 
								<table cellpadding="0" cellspacing="0" align="right"><?php echo $paginationStr?></table>
							</td>
						</tr>
					
					<?php } else {?>
						<tr height="22" class="row_even" align="center"><td colspan="3"><strong>No Records Found</strong></td></tr>
<?php } ?>
					</table>
				</td>
			</tr>
			</form>
		</table>
	

<?php
	require_once("../include/footer.php");
	ob_end_flush();
?>
<script language="javascript">
	function paginagtionLink(pageNo){
		location.href='list_templates.php?pgNo='+pageNo;
	}
</script>















