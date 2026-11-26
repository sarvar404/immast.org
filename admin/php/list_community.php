<?php
	include("../include/header.php");
	
	$objCommunity	= new tblop('community');
	
	
	if($_REQUEST['did']){
		$objCommunity->delete("communityId=".$_REQUEST['did']);
	    header("location:list_community.php?pgNo=$pgNo&lid=$lid&linkId=$linkId&msg=d");
	}
	if($_REQUEST['sid']){
		$status = ($_GET['status']=='1') ? '0' : '1';	
		$objCommunity->updateField(array("status"=>$status),"communityId=".$_REQUEST['sid']);
		$msg="s";
		//header("location:list_community.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId");
	}
	if($_REQUEST['fid']){
		$featured = ($_GET['featured']=='1') ? '0' : '1';	
		$objCommunity->updateField(array("featured"=>$featured),"communityId=".$_REQUEST['fid']);
		$msg="s";
		//header("location:list_community.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId");
	}
	if($_REQUEST['flag']){
		unset($_SESSION['search']);
		$pgNo	 = $_GET["pgNo"] ? $_GET["pgNo"] : 1;
		$msg="";
	}
	
	 	$_SESSION['search']['searchHospitalId']=$_REQUEST['searchHospitalId'] ? $_REQUEST['searchHospitalId'] :  $_SESSION['search']['searchHospitalId'];
        
        $_SESSION['search']['pgNo']=$pgNo ? $pgNo : $_SESSION['search']['pgNo'];
        
		$con =1;
	       $from	 = $_SESSION['search']['pgNo'] * COUNT - COUNT;
	$sid	 = $_GET["sid"] ? $_GET["sid"] : "";
	$lid	 = $_GET["lid"] ? $_GET["lid"] : "";
	$urlPgNo = "<td><a href='javascript:void(0)' onclick='paginagtionLink({pgNo})' class=pagelink >{pgTxt}</a></td>";
	$slNo =$from+1;
	
		
	
	if($_SESSION['search']['searchHospitalId']){
	        $con.=" and hospitalId='{$_SESSION['search']['searchHospitalId']}'";
	}
	
    $arrtitle = $objCommunity->getLimit($from, COUNT,$con, "title ASC");
   $totalPages1		= $objCommunity->count($cond,"title");
	$totalPages		= ceil($totalPages1/COUNT);
	 $paginationStr 	= $objCommunity->getPageLinkNew($_SESSION['search']['pgNo'], $totalPages, $urlPgNo, PAGE_SIZE);
	       
	pageTitle("List Health Tips");
	$data_rightLink=rightSideLinks();
	
	
	
?>
<table width="95%" border="0" cellpadding="2" cellspacing="1" align="center" class="tbl_content">
		<form name="frmtitlesearch" action="" method="GET">
		<input type="hidden" name="flag" value="1" class="textbox" style="width:180px">
			<tr height="35" valign="middle">
				<td align="left">Title</td>
				<td><input type="text" name="title" id="title" class="input"/></td>
				<td align="left" width="5%">
				<input type="image" src="../images/search.gif"></td>
				<td width="5%"><a href="javascript:void(0)" onclick="titleReset();">
				<img src="../images/reset2.jpg" border="0" ></a></td><td width="40%">&nbsp;</td><td>&nbsp;</td>
			</tr>
			</form>
		</table>
	

	<?php 
	
	pageLinks($linkId,$msg,2);
	$colspan=$data_rightLink ? "3" : "5";
	
	?>
	<script>
	function titleReset(){
		//document.getElementById('title_search').value="";
		//document.getElementById('pgNo').value="1";
		//document.frmtitlesearch.submit()
		document.frmtitlesearch.reset();
        location.href='list_community.php?flag=1';

	}
	</script>
	
		<table width="100%" border="0" cellpadding="2" align="center" cellspacing="0" height="300"> 
 			<form action="" method="post" name="frm">
 			<input type="hidden" name="pgNo" id="pgNo" class="textbox" style="width:250px" value="1">
 			<tr>
 				<td valign="top" align="center">
   					<table width="95%" border="0" cellpadding="2" align="center" cellspacing="1" class="form_bg_content">
						<tr height="22" class="rowhead">
							<td width="5%"><strong>SL#</strong></td>
							<td width="85%" colspan="<?php echo $colspan?>"><strong>title </strong></td>
							<?php if($data_rightLink){ ?>
							<td  align="center"><strong>Action</strong></td>
							<?php  } ?>

						</tr>
<?php
	if($arrtitle)
	{
	foreach($arrtitle as $key=>$val)
	{
		if($val['communityId'])					
		{         
?>
						<tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
							<td align="center"><?php echo ((COUNT*$_SESSION['search']['pgNo'])-COUNT+$key+1)?><input  name="communityId[]" align="right" type="hidden" value="<?php echo $val['communityId']?>" ></td>
							<td colspan="<?php echo $colspan?>"><?php echo $val['title'];?></td>
							<?php if($data_rightLink){ ?>
							<td align="center">
							<?php rightSideLinksAction($data_rightLink,$val['communityId'],$val['status'],$_SESSION['search']['pgNo'],"","",$val['featured']);?>
							</td><?php  } ?>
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
		location.href='list_community.php?pgNo='+pageNo;
	}
</script>















