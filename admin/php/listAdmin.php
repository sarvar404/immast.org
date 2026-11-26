<?php
	header ("Expires: Mon, 26 Jul 1997 05:00:00 GMT");    // Date in the past
	header ("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");                                                  
	header ("Cache-Control: no-cache, must-revalidate");  // HTTP/1.1
	header ("Pragma: no-cache");  
	ob_start();
	require_once("../include/header.php");
	$objAdmin	=	new admin();

	#..... Insert .....			
	if($add)
	{	
		$cond = "username = '".trim($_POST['username'])."' ";
		$res  = $objAdmin -> getSingleField("username",$cond);
		
		if(!$res)
			$objAdmin->insert($_POST);
		else
			echo "<script>makeAlert('ARTEMIS HEALTH INSTITUTE', 'Username Already Added.')</script>";		
	}
	#...... Update...
	if($update)	
	{$objAdmin->update($_POST,"userid='$uid'");
	header("location:listAdmin.php");}
	
	#........ Delete ...
	if($did)	$objAdmin->delete("userid='$did'");
	
	#.... Status Change ..........	
	if(($statid<>"")&&($status<>""))
	{$status		=	($_GET['status']=='1') ? '0' : '1';	
	$objAdmin->updateField(array("userstatus"=>$status),"userid=".$statid);
	header("location:listAdmin.php");}	
	
	$arrAdmin	=	$objAdmin->fetchAllData();	
	echo pageTitle("User Manager");
	FourpageLinks("User Manager","listAdmin.php","Admin Links","add_adminLinks.php");
 ?>
<table width="95%" border="0"cellpadding="3" align="center" cellspacing="1" class="tbl_content">
  <tr height="19" class="rowhead">
    <td width="5%"><strong>SL#</strong></td>
    <td width="33%"><strong>User Name </strong></td>
    <td width="33%"><strong>Password</strong></td>
    <td colspan="4" align="center"><strong>Action</strong></td>
  </tr>
  <?php
		foreach($arrAdmin as $key=>$val){	
			$active		=	'<a href="listAdmin.php?statid='.$val['userid'].'&status='.$val['userstatus'].'"><img src="../images/status_active.jpg" alt="Deactivate" width="16" height="16" border=0></a>';
			$deactive	=	'<a href="listAdmin.php?statid='.$val['userid'].'&status='.$val['userstatus'].'"><img src="../images/status_deactive.jpg" alt="Activate" width="16" height="16" border=0></a>';
			if($uid<>$val['userid'])	{				
	?>
  <tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
    <td align="center"><?php echo $key+1?></td>
    <td><?php echo $val['username']?></td>
    <td><?php echo $val['userpassword']?></td>
    <td width="5%" align="center"><a href="listAdmin.php?uid=<?php echo $val['userid']?>"><img src="../images/b_edit.png" width="16" height="16" border="0" alt="Edit"></a></td>
   <?php if($val['userid'] <> 1) { ?>
    <td width="5%" align="center"><a href="listAdmin.php?did=<?php echo $val['userid']?>" onclick="return window.confirm('Do you want to delete this record?')"><img src="../images/b_drop.png" width="16" height="16" border="0" alt="Delete"></a></td>
    <td width="5%" align="center"><?php echo ($val['userstatus']=='1') ? $active : $deactive ?></td>
    <td width="5%" align="center"><a href="setRights.php?uid=<?php echo $val['userid']?>"><img src="../images/add.jpg" width="16" border="0" height="16" alt="Set Rights"></a></td>
	<?php } else {?><td colspan="3" class=row_even align="center">&nbsp;</td><?php } ?>
  </tr>
  <?php } else { ?>
  <tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
    <form name="frmUserManagerUpdate" action="" method="post"  onsubmit="return checkUser(this)">
      <td><?php echo $key+1?></td>
      <td><input name="username" type="text" id="username" class="textbox" style="width:100%" value="<?php echo $val['username']?>" onblur="isExistUsername()"></td>
      <td><input name="userpassword" type="text" id="userpassword" class="textbox" style="width:100%" value="<?php echo $val['userpassword']?>"></td>
      <td colspan="4" align="center"><input name="update" type="submit" class="button" id="update" value="Update"></td>
    </form>
  </tr>
  <?php	
  			}	
		}if($uid ==""){		?>
  <tr class="row_even" height="22">
    <form name="frmUserManagerAdd" action="" method="post" onsubmit="return checkUser(this)">
      <td align="center"><?php echo count($arrAdmin)+1 ?></td>
      <td><input name="username" type="text" id="username" class="textbox" style="width:100%" onblur="isExistUsername()"></td>
      <td><input name="userpassword" type="text" id="userpassword" class="textbox" style="width:100%"></td>
      <td colspan="4" align="center"><input name="add" type="submit" class="button" id="add" value="Add"></td>
    </form>
  </tr>
  <?php } ?>
</table>
<?php 
require_once("../include/footer.php");
ob_end_flush();
?>
<script>
	function isExistUsername()
	{
		var user_name =$('#username').val();
		$.ajax({
			type: "POST",
			url: "jquery_ajax.php",
			data: "task=USER_DUPLICATION&user_name="+user_name,
			cache: false,
			success: function(rs){
		
				if(rs==1){
					makeAlert('ARTEMIS HEALTH INSTITUTE', 'Username Already Exists.');
					$('#username').val('');
					$('#userpassword').val('')
					$('#username').focus();
					return false;
				}else{
					return true;
				}
			}
		});	
	}

	function checkUser(objForm)
	{	 

		var submit_flag=false;
	
		if(! $('#username').val())
		{
			makeAlert('ARTEMIS HEALTH INSTITUTE' , 'Enter Username');
			$('#username').focus();
			return false;
		}
		if(! $('#userpassword').val())
		{
			makeAlert('ARTEMIS HEALTH INSTITUTE' , 'Enter Password');
			$('#userpassword').focus();
			return false;
		}
		return true;
	
}	
</script>
