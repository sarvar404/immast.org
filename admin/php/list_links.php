<?php 
include("../include/header.php");
include("../../class/links.php");

define("COUNT", 25);
$objLinks 			= new links('links');
$objLinksContents 			= new links('pagecontents');
$lid				= isset($_GET["lid"]) ? $_GET["lid"] : "";
$did				= isset($_GET["did"]) ? $_GET["did"] : "";
$link_parent_id= $_REQUEST['link_parent_id'] ? $_REQUEST['link_parent_id'] : 0;
if ($_REQUEST['did']){
	$objError	= $objLinks->delete("link_id='{$_REQUEST['did']}'");
	$objError	= $objLinksContents->delete("link_id='{$_REQUEST['did']}'");
	$msg	= "d";	
}
if($_POST){
	$ids		= $_POST["link_id"];
	$priority	= $_POST["link_priority"];
	$getsize	= count($_POST["link_id"]);
	for($i=0; $i<$getsize; $i++){
		if(number_format($priority[$i])){
			$objError	= $objLinks->updateField(array("link_priority" => "$priority[$i]"), "link_id = '$ids[$i]'");
		}
		$msg		= "p";
	}
}

if ($_REQUEST['sid']){
	$status		= ($_GET["status"] == 1) ? 0 : 1;
	$objError	= $objLinks->updateField(array('link_status' => $status), "link_id = '{$_REQUEST['sid']}'");
	$msg		= "s";
}

	if($_REQUEST['flag']){
		   unset($_SESSION['search']);
		   $pgNo	 = 1;
	}
	//$_SESSION['search']['pgNo']=1;
	 $_SESSION['search']['pgNo']=$pgNo ? $pgNo : $_SESSION['search']['pgNo'];
	
	$from	 = $_SESSION['search']['pgNo'] * COUNT - COUNT;
	$sid	 = $_GET["sid"] ? $_GET["sid"] : "";
	$lid	 = $_GET["lid"] ? $_GET["lid"] : "";
	$urlPgNo = "<td><a href='javascript:void(0)' onclick='paginagtionLink({pgNo})' class=pagelink >{pgTxt}</a></td>";
	$slNo =$from+1;
	

	$arrGetMenu	= $objLinks->getLimit($from,COUNT,"link_parent_id = '$link_parent_id' " , "link_priority");	
    $totalPages1 	= $objLinks->count("link_parent_id = '$link_parent_id'");	
    $totalPages  	= ceil($totalPages1/COUNT);
    $paginationStr 	= $objHospital->getPageLinkNew($_SESSION['search']['pgNo'], $totalPages, $urlPgNo, PAGE_SIZE);

	pageTitle("");
	$data_rightLink=rightSideLinks();
	

?>
	<!--<table width="95%" border="0" cellpadding="2" cellspacing="1" align="center" class="tbl_content">
		<form name="frmspecialitysearch" action="" method="GET">
		<input type="hidden" name="flag" value="1" class="textbox" style="width:180px">
			<tr height="35" valign="middle">

	<td align="right" >Main Links&nbsp;</td><td>
	<select name="link_parent_id" id="link_parent_id" class="textbox" style="width:120px" onchange="callPage(this.value)"><option value="">Select a main link</option>
		<?php echo $objLinks->getOptions("link_id","link_text",$_REQUEST['link_parent_id'],"link_parent_id='0' AND link_status='1' ");?>
	</select>
	</td>
				
				<td align="left" width="5%">
				</td>
				<td width="5%"></td><td>&nbsp;</td><td align="left" width="50%">
				</td>
			</tr>
			</form>
		</table>-->
<?php pageLinks($link_id,$msg,$cc);?>
<br/>
<table width="94%" border="0" cellspacing="0" cellpadding="0" align="center"><tbody><tr> <td valign="middle" align="left"><a href="list_links.php?linkId=13&amp;activityId=1&amp;flag=1" class="sidelink"><img src="../images/list.gif" border="0"></a></td><td align="center" width="90%"></td></tr></tbody></table>
<table width="95%" border="0" align="center" cellspacing="0" cellpadding="0">
<tr><form name="form1" method="post" action="" enctype="multipart/form-data">
<td valign="top">
		<table width="100%" border="0" align="center" cellpadding="0" cellspacing="0">
		<tr><td colspan="2" valign="top" align="center" height="430">
				<table width="100%" border="0" cellpadding="0" cellspacing="0">					
				<tr><td valign="top"  align="center">
						<table width="100%" border="0" cellpadding="0" cellspacing="0">
						<tr><td width="100%" align="left" valign="middle">
								<table cellpadding="1" cellspacing="1" border="0" width="100%" class="tbl_content">
								<tr class="rowhead"> 
								<td width="66" height="22" align="center"><strong>Sl#</strong></td>
								<td width="742" align="left"><strong>Priority - Link name </strong></td>
								<td align="center" colspan="4"><strong>Action</strong></td>
								</tr>
								<?php
								 $i = 1;
								 //$newId		= isset($_GET['id']) ? $_GET['id'] : "0";
								
								 //$arrGetMenu	= $objLinks->getAll("link_parent_id = '0'" , "link_priority");	
								 foreach((array)$arrGetMenu as $key => $val)
								 {									
								?>
								<tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?> >
								<td><?php echo $i+($_SESSION['search']['pgNo']*COUNT)-COUNT?><input  name="link_id[]" align="right" type="hidden" value="<?php echo $val['link_id']?>" class="inputtext"></td>
								
								
								<td align="left"><input  name="link_priority[]" align="right" type="text" style="width:15px" class="textbox" maxlength="2" value="<?php echo $val['link_priority']?>">
								&nbsp;<?php echo $val['link_text']?></td>
								
								<td>
								<?php 
					
								rightSideLinksAction($data_rightLink,$val['link_id'],$val['link_status'],$_SESSION['search']['pgNo'],($val['link_page']=='Y'?1:""),(($val['link_id']==1 || $val['link_id']==2 || $val['link_id']==3 || $val['link_id']==4 || $val['link_id']==5) ?1:"" ));
								?>
								</td>
								</tr>
								
								
							  <?php
								$arrSubLinks	= $objLinks->getAll("link_parent_id = '{$val['link_id']}'", "link_priority, link_parent_id");
								if($arrSubLinks)
								{	$j			= 1;
									foreach($arrSubLinks as $key => $val)
									{
								?>
								<tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>> 
								<td align="right"><?php echo $i+($_SESSION['search']['pgNo']*COUNT)-COUNT.".".$j?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
								<input name="link_id[]" align="right" type="hidden" value="<?php echo $val['link_id']?>"></td>
								<td align="left" class="links">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
								<input align="right" name="link_priority[]" type="text" style="width:15px; height:99%" maxlength="2" class="textbox"  value="<?php echo $val['link_priority']?>">
								&nbsp;<?php echo $val['link_text']?></td>
								<td>
								<?php 
					
								rightSideLinksAction($data_rightLink,$val['link_id'],$val['link_status'],$_SESSION['search']['pgNo'],($val['link_page']=='Y'?1:""));
								?>
								</td>
								</tr>
								<?php
								$arrNextLinks	= $objLinks->getAll("link_parent_id = '{$val['link_id']}'", "link_priority, link_parent_id");
								if($arrNextLinks)
								{	$k		= 1;
									foreach($arrNextLinks as $key => $val)
									{
								?>
								<tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>> 
								<td align="right">
								<?php echo $i+($_SESSION['search']['pgNo']*COUNT)-COUNT.".".$j.".".$k?>
								<input  name="link_id[]" align="right" type="hidden" value="<?php echo $val['link_id']?>"></td>
								<td align="left" class="links">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
								<input align="right" name="link_priority[]" type="text" style="width:15px" maxlength="2" class="textbox" value="<?php echo $val['link_priority']?>">
								&nbsp;
								<?php echo $val['link_text']?>
								</td>
								<td>
								<?php 
					
								rightSideLinksAction($data_rightLink,$val['link_id'],$val['link_status'],$_SESSION['search']['pgNo'],($val['link_page']=='Y'?1:""));
								
								?>
								</td>
								</tr>
								<?php
								$arrNexttLinks	= $objLinks->getAll("link_parent_id = '{$val['link_id']}'", "link_priority, link_parent_id");
								if($arrNexttLinks)
								{	$l		= 1;
									foreach($arrNexttLinks as $key => $val)
									{
								?>
								<tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>> 
								<td align="right">
								<?php echo $i.".".$j.".".$k.".".$l?>
								<input name="link_id[]" align="right" type="hidden" value="<?php echo $val['link_id']?>"></td>
								<td align="left" class="links">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
								<input align="right" name="link_priority[]" type="text" style="width:15px" maxlength="2" class="textbox" value="<?php echo $val['link_priority']?>">
								&nbsp;
								<?php echo $val['link_text']?>
								</td>
								
								
								<td>
								<?php 
					
								rightSideLinksAction($data_rightLink,$val['link_id'],$val['link_status'],$_SESSION['search']['pgNo'],($val['link_page']=='Y'?1:""));
								?>
								</td>
								</tr>
								
								
								
								<?php
								$arrNexttLinks	= $objLinks->getAll("link_parent_id = '{$val['link_id']}'", "link_priority, link_parent_id");
								if($arrNexttLinks)
								{	$m = 1;
									foreach($arrNexttLinks as $key => $val)
									{
								?>
								<tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?> > 
								<td align="right">
								<?php echo $i.".".$j.".".$k.".".$l.".".$m?>
								<input name="link_id[]" align="right" type="hidden" value="<?php echo $val['link_id']?>"></td>
								<td align="left" class="links">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
								<input align="right" name="link_priority[]" type="text" style="width:15px" maxlength="2" class="textbox" value="<?php echo $val['link_priority']?>">
								&nbsp;
								<?php echo $val['link_text']?>
								</td>
								
								
								<td>
								<?php 
					             rightSideLinksAction($data_rightLink,$val['link_id'],$val['link_status'],$_SESSION['search']['pgNo'],($val['link_page']=='Y'?1:""));
								?>
								</td>
								</tr>
	                             <?php
								                            $m++;
															}
														}
		                                                $l++;
															}
														}
														$k++;
													}
												}
												$j++;
											}
										}
									
								$i++;
								}
								?>
								<!--<tr class="hl_row" valign="middle">
								<td height="30" align="center" colspan="6"> <input  type="image" src="../images/priority.gif" name="submit"></td>
								</tr>-->
								<?php if($arrGetMenu){?>
								 <tr>
								 	<td colspan="6">
								 		<table width="100%" cellpadding="2" cellspacing="1" align="center" class="tbl_content">
								 			<tr>
												 <td colspan="2"><input  type="image" src="../images/priority.gif" name="submit"  ></td><td align="right">Displaying <?php echo $slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages1 )?$slNo+COUNT-1:$totalPages1?> of <?php echo $totalPages1?>&nbsp;&nbsp;</td><td colspan="3"> <table cellpadding="0" cellspacing="0" align="right"><?php echo $paginationStr?></table></td>
											</tr>	 	
										</table>	
									</td>	
								</tr>
								<?php } ?>
								
								</table>
						</td>
						</tr>
						</table>
				</td>
				</tr>
				</table>
		</td>
		</tr>
		</table>
</td></form>
</tr>
</table>
<br /><br />
<script>
function paginagtionLink(pageNo){
	
               location.href='list_links.php?pgNo='+pageNo;
}
function callPage(pid){

         location.href='list_links.php?link_parent_id='+pid;
}
</script>

<?php
	include("../include/footer.php");
?>
