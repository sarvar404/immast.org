<?php
	header ("Expires: Mon, 26 Jul 1997 05:00:00 GMT");    // Date in the past
	header ("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");                                                  
	//header ("Cache-Control: no-cache, must-revalidate");  // HTTP/1.1
	header("Cache-control: private");
	header ("Pragma: no-cache");  
	ob_start();
	require_once("../include/header.php");	
	$objLinks	=	new adminlinks();
	
	#..... Insert .....			
	if($add)
	{	
		$cond = "al_text = '".trim($_POST['al_text'])."' ";
		$res  = $objLinks -> getSingleField("al_text",$cond);
		
		if(!$res)
			$objLinks->insert($_POST);
		else
			echo "<script>makeAlert('ARTEMIS HEALTH INSTITUTE', 'Admin Link Already Added.')</script>";
	}	
	
		#...... Update...
		if($update)	
		{$objLinks->update($_POST,"al_id=".$uid);
		header("location:add_adminLinks.php");}
	
	#.............. Delete.........................
	if($did)	$objLinks->delete("al_id=".$did);
	
		#.... Status Change ..........	
		if(($statid<>"")&&($status<>""))
		{$status		=	($_GET['status']=='A') ? 'D' : 'A';	
		$objLinks->updateField(array("al_status"=>$status),"al_id=".$statid);
		header("location:add_adminLinks.php");}
	
	
	$arrLinks	=	$objLinks->fetchAllData("","al_priority");
	echo pageTitle("Admin Links");
	FourpageLinks("User Manager","listAdmin.php","Admin Links","add_adminLinks.php");	
?>
<table width="95%" align="center" border="0" cellpadding="4" cellspacing="1" class="tbl_content">
  <tr class="rowhead">
    <td width="5%"><strong>SL#</strong></td>
    <td width="5%"><strong>Priority</strong></td>
    <td width="40%"><strong>Link Text </strong></td>
    <td width="35%"><strong>Link Url </strong></td>
    <td colspan="4" align="center"><strong>Action</strong></td>
  </tr>
  <?php
  	if($arrLinks)
	foreach($arrLinks as $key=>$val)
	{	
	$active		=	'<a href="add_adminLinks.php?statid='.$val['al_id'].'&status='.$val['al_status'].'"><img src="../images/status_active.jpg" width="16" height="16" border=0></a>';
	$deactive	=	'<a href="add_adminLinks.php?statid='.$val['al_id'].'&status='.$val['al_status'].'"><img src="../images/status_deactive.jpg" width="16" height="16" border=0></a>';
		
		if($uid<>$val['al_id']){
	?>
  <tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?> >
    <td align="center"><?php echo $key+1?></td>
    <td align="center"><?php echo $val['al_priority']?></td>
    <td><?php echo $val['al_text']?></td>
    <td><?php echo $val['al_url']?></td>
    <td width="5%" align="center"><a href="add_adminLinks.php?uid=<?php echo $val['al_id']?>"><img src="../images/b_edit.png" width="16" height="16" border="0"></a></td>
    <td width="5%" align="center"><a href="add_adminLinks.php?did=<?php echo $val['al_id']?>" onclick="return window.confirm('Are You Sure to delete this record....?')"><img src="../images/b_drop.png" width="16" height="16" border="0"></a></td>
    <td width="5%" align="center"><?php echo ($val['al_status']=='A') ? $active : $deactive ?></td>
  </tr>
  <?php } else { ?>
  <tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?> >
    <td>&nbsp;</td>
    <form name="frmLinksUpdate" action="" method="post"  onsubmit="return checkLink(this)">
      <td><input type="text" name="al_priority" class="textbox" style="width:100%;text-align:center" value="<?php echo $val['al_priority']?>"  /></td>
      <td><input name="al_text" type="text" id="al_text" class="textbox" style="width:100%" value="<?php echo $val['al_text']?>"></td>
      <td><input name="al_url" type="text" id="al_url" class="textbox" style="width:100%" value="<?php echo $val['al_url']?>"></td>
      <td colspan="4"><input name="update" type="submit" class="button" id="update" value="Update"></td>
    </form>
  </tr>
  <?php	
	}	
	}
	if($uid==""){
			?>
  <tr class="hl_row">
    <td align="center">&nbsp;</td>
    <form name="frmLinksAdd" action="" method="post" onsubmit="return checkLink(this)">
      <td align="center"><input type="text" name="al_priority" class="textbox" style="width:100%; text-align:center"    /></td>
      <td><input name="al_text" type="text" id="al_text" class="textbox" style="width:100%"></td>
      <td><input name="al_url" type="text" id="al_url" class="textbox" style="width:100%"></td>
      <td colspan="4"><input name="add" type="submit" class="button" id="add" value="Add"></td>
    </form>
  </tr>
  <?php
	}
	?>
</table>
<?php 
require_once("../include/footer.php");
ob_end_flush();
?>
<script>
function checkLink(objForm)
{	 
	if(! $('#al_text').val())
	{
		makeAlert('ARTEMIS HEALTH INSTITUTE', 'Enter Link Text');
		$('#al_text').focus();
		return false;
	}
	if(! $('#al_url').val())
	{
		makeAlert('ARTEMIS HEALTH INSTITUTE', 'Enter Link Url');
		$('#al_url').focus();
		return false;
	}
	return true;
	
		/*if(trimSpaces(objForm.al_text.value)=="")
		{alert("Please Enter The Link text");
		objForm.al_text.focus();
		return false;}
		if(trimSpaces(objForm.al_url.value)=="")
		{alert("Please Enter The URL");
		objForm.al_url.focus();
		return false;}*/
}	
</script>
