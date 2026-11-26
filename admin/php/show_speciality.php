<?php
	header ("Expires: Mon, 26 Jul 1997 05:00:00 GMT");    // Date in the past
	header ("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");                                                  
	header ("Cache-Control: no-cache, must-revalidate");  // HTTP/1.1
	header ("Pragma: no-cache");  
	ob_start();
	require_once("../include/header.php");
	$objSpeciality	= new speciality();

	#..... Insert .....			
	if($add)
	{	
		$cond = "speciality_name = '".trim($_POST['speciality_name'])."' ";
		$res  = $objSpeciality  -> getSingleField("speciality_name",$cond);
		
		if(!$res)
			$objSpeciality->insert($_POST);
		else
			echo "<script>makeAlert('ARTEMIS HEALTH INSTITUTE', 'Speciality Name Already Added.')</script>";
		
	}	
	
	#...... Update...
	if($update)	
	{$objSpeciality->update($_POST,"speciality_id='$uid'");
	header("location:show_speciality.php");}
	
	#........ Delete ...
	if($did)	
	{$objSpeciality->delete("speciality_id='$did'");
	header("location:show_speciality.php");}
	
	#.... Status Change ..........	
	if(($statid<>"")&&($status<>""))
	{$status = ($_GET['status']=='A') ? 'D' : 'A';	
	$objSpeciality->updateField(array("speciality_status"=>$status),"speciality_id=".$statid);
	header("location:show_speciality.php");}	
	
	
	define("COUNT",20);
        $pgNo				= isset($_GET["pgNo"]) 	? $_GET["pgNo"] : 1;
        $from				= $pgNo * COUNT - COUNT;
        $urlPgNo			= "<td class=pagelink><a href=show_speciality.php?pgNo={pgNo}  class=pagelink>{pgTxt}</a></td>";
	$condition.="";
	$arrSpeciality		= $objSpeciality->getLimit($from, COUNT,$condition, "speciality_name");
	$totalPages		= $objSpeciality->count($condition,"speciality_name");
	$totalPages		= ceil($totalPages/COUNT);
	
	
	
	echo pageTitle("Speciality Manager");

 ?>
<br>
<table width="95%" border="0"cellpadding="3" align="center" cellspacing="1" class="tbl_content">
  <tr height="19" class="rowhead">
    <td width="5%"><strong>SL#</strong></td>
    <td width="75%"><strong>Speciality Name </strong></td>
    <td colspan="4" align="center"><strong>Action</strong></td>
  </tr>
<?php
	if($arrSpeciality)
	        $i=0;		
	foreach($arrSpeciality as $key=>$val){	
	        $i++;
	  $active  = '<a href="show_speciality.php?statid='.$val['speciality_id'].'&status='.$val['speciality_status'].'"><img src="../images/status_active.jpg" alt="Deactivate" width="16" height="16" border=0></a>';
	  $deactive = '<a href="show_speciality.php?statid='.$val['speciality_id'].'&status='.$val['speciality_status'].'"><img src="../images/status_deactive.jpg" alt="Activate" width="16" height="16" border=0></a>';
	 if($uid<>$val['speciality_id']){				
?>
  <tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
    <td align="center"><?php echo ((COUNT*$pgNo)-COUNT+$i)?></td>
    <td><?php echo $val['speciality_name']?></td>
    <td width="5%" align="center"><a href="show_speciality.php?uid=<?php echo $val['speciality_id']?>"><img src="../images/b_edit.png" width="16" height="16" border="0" alt="Edit"></a></td>
    <td width="5%" align="center"><a href="show_speciality.php?did=<?php echo $val['speciality_id']?>" onclick="return window.confirm('Do you want to delete this record?')"><img src="../images/b_drop.png" width="16" height="16" border="0" alt="Delete"></a></td>
    <td width="5%" align="center"><?php echo ($val['speciality_status']=='A') ? $active : $deactive ?></td>
   </tr>
<?php } else { ?>
  <tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
    <form name="frmUserManagerUpdate" action="" method="post"  onsubmit="return checkUser(this)">
      <td><?php echo $key+1?></td>
      <td><input name="speciality_name" type="text" id="speciality_name" class="textbox" style="width:100%" value="<?php echo $val['speciality_name']?>"></td>
      <td colspan="4" align="center"><input name="update" type="submit" class="button" id="update" value="Update"></td>
    </form>
  </tr>
<?php	
 	 }
	}if($uid ==""){		
?>
  <tr class="row_even" height="22">
    <form name="frmUserManagerAdd" action="" method="post" onsubmit="return checkUser(this)">
      <td align="center"><?php echo count($arrSpeciality)+1 ?></td>
      <td><input name="speciality_name" type="text" id="speciality_name" class="textbox" style="width:100%"></td>
      <td colspan="4" align="center"><input name="add" type="submit" class="button" id="add" value="Add"></td>
    </form>
  </tr>
  <?php } ?>
</table>
<?php if($totalPages > 1){ ?>
	<table align="center"><tr><td>
	<?php echo $objSpeciality->getPageLink($pgNo, $totalPages, $urlPgNo, COUNT, TBLOP_PAGE_STYLE_DEFAULT)?>
	</td></tr></table>
	<?php } ?>	
<?php 
require_once("../include/footer.php");
ob_end_flush();
?>
<script>
	
function checkUser(objForm)
{
	if(! $('#speciality_name').val())
	{
		makeAlert('ARTEMIS HEALTH INSTITUTE', 'Enter Speciality Name');
		$('#speciality_name').focus();
		return false;
	}
	//r=isExistName()
	
	//if(r)
		return true;
}
function isExistName()
{
	var speciality_name =$('#speciality_name').val();
		alert(speciality_name);
		$.ajax({
			type: "POST",
			url: "jquery_ajax.php",
			data: "task=SPECIALITY_NAME_DUPLICATION&speciality_name="+speciality_name,
			cache: false,
			success: function(rs){
				if(rs==1){
					makeAlert('ARTEMIS HEALTH INSTITUTE', 'Speciality Name Already Exists.');
					$('#speciality_name').val('');
					$('#speciality_name').focus();
					return false;
				}else{
					return true;
				}
			}
		});
		return true;
}
</script>
