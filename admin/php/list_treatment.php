<?php
	include("../include/header.php");
	$objTreatment	= new tblOp('treatmentMaster');
	
	if($_REQUEST['did'])
	{
		$objTreatment->delete("treatmentId=".$_REQUEST['did']);
	    header("location:list_treatment.php?pgNo=$pgNo&lid=$lid&linkId=$linkId&msg=d");
	}
	if($_REQUEST['sid'])
	{
		$status = ($_GET['status']=='1') ? '0' : '1';	
		$objTreatment->updateField(array("status"=>$status),"treatmentId=".$_REQUEST['sid']);
		$msg="s";
	}
	
	if($_REQUEST['flag']){
		unset($_SESSION['search']);
		$pgNo	 = $_GET["pgNo"] ? $_GET["pgNo"] : 1;
	}
	
	 	$_SESSION['search']['treatment_search']=$_REQUEST['treatment_search'] ? $_REQUEST['treatment_search'] : $_SESSION['search']['treatment_search'];
        
        $_SESSION['search']['pgNo']=$pgNo ? $pgNo : $_SESSION['search']['pgNo'];
        
		$con =1;
	
		if($_SESSION['search']['treatment_search']){
		//$_GET["pgNo"]=1;
			$con .=" AND treatment LIKE '".$_SESSION['search']['treatment_search']."%'";	
		}

	define("COUNT", 25);
	//$pgNo	 = $_GET["pgNo"] ? $_GET["pgNo"] : 1;
	$from	 = $_SESSION['search']['pgNo'] * COUNT - COUNT;
	$sid	 = $_GET["sid"] ? $_GET["sid"] : "";
	$lid	 = $_GET["lid"] ? $_GET["lid"] : "";
	$urlPgNo = "<td><a href=list_treatment.php?pgNo={pgNo}&sid=$sid&linkId=$linkId class=pagelink >{pgTxt}</a></td>";
	$slNo    = $from+1;
	
    $arrTreatment = $objTreatment->getLimit($from, COUNT,$con, "treatment ASC");
    $totalPages1   = $objTreatment->count($con);
    $totalPages    = ceil($totalPages1/COUNT);
    $paginationStr = $objTreatment->getPageLinkNew($_SESSION['search']['pgNo'], $totalPages, $urlPgNo, PAGE_SIZE);
	       
	pageTitle("List Treatment");
	$data_rightLink=rightSideLinks();
	
	
?>
		<table width="95%" border="0"cellpadding="2" cellspacing="1" align="center" class="tbl_content">
		<form name="frmspecialitysearch" action="" method="GET">
		<input type="hidden" name="flag" value="1" class="textbox" style="width:180px">
			<tr height="35" valign="middle">
				<td align="left" width="37%">Treatment&nbsp;
				<input type="text" name="treatment_search" id="treatment_search" class="textbox" style="width:180px" value="<?php echo $_REQUEST['treatment_search']?>"></td>
				<td width="10%" align="left"><input type="image" src="../images/search.gif"></td><td width="10%"><a href="javascript:void(0)" onclick="treatmentReset();"><img src="../images/reset2.jpg" border="0" ></a></td>
				<td>&nbsp;</td><td>&nbsp;</td>
			</tr>
			</form>
		</table>
	

	<?php pageLinks($linkId,$msg);
	$colspan=$data_rightLink ? "3" : "5";
	?>
	<script>
	function treatmentReset(){
		//document.getElementById('treatment_search').value="";
		//document.frmspecialitysearch.submit()
		document.frmspecialitysearch.reset();
        location.href='list_treatment.php?flag=1';

	}
	</script>
	
		<table width="100%" border="0" cellpadding="2" align="center" cellspacing="0" height="300"> 
		<form action="" method="post" name="frm">
 			<tr>
 				<td valign="top" align="center">
   					<table width="95%" border="0" cellpadding="2" align="center" cellspacing="1" class="form_bg_content">
						<tr height="22" class="rowhead">
							<td width="5%"><strong>SL#</strong></td>
							<td width="85%" colspan="<?php echo $colspan?>"><strong>Treatment </strong></td>
							<?php if($data_rightLink){ ?>
							<td  align="center"><strong>Action</strong></td>
							<?php  } ?>
						</tr>
<?php
	
	
	if($arrTreatment)
	{
	foreach($arrTreatment as $key=>$val)
	{
		if($val['treatmentId'])					
		{         
?>
						<tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
							<td align="center"><?php echo ((COUNT*$_SESSION['search']['pgNo'])-COUNT+$key+1)?><input  name="treatmentId[]" align="right" type="hidden" value="<?php echo $val['treatmentId']?>" ></td>
							<td colspan="<?php echo $colspan?>"><?php echo $val['treatment'];?></td>
							<?php if($data_rightLink){ ?>
							<td align="center">
							<?php rightSideLinksAction($data_rightLink,$val['treatmentId'],$val['status'],$_SESSION['search']['pgNo']);?>
							</td>
							<?php  } ?>
						</tr>
<?php
		} 	
	}		
?>			
					  	<tr>
							<td colspan="2">
								&nbsp;
							</td>
							<td align="right">Displaying <?php echo $slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages1 )?$slNo+COUNT-1:$totalPages1?> of <?php echo $totalPages1?>&nbsp;&nbsp;
							</td>
							<td colspan="3"> 
								<table cellpadding="0" cellspacing="0" align="right"><?php echo $paginationStr?></table>
							</td>
						</tr>
						<?php } else {?>
						<tr height="22" class="row_even" align="center"><td colspan="5"><strong>No Records Found</strong></td></tr>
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
		location.href='list_treatment.php?pgNo='+pageNo;
	}
</script>















