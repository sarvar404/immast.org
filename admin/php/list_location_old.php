<?php
	header ("Expires: Mon, 26 Jul 1997 05:00:00 GMT");    // Date in the past
	header ("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");                                                  
	header ("Cache-Control: no-cache, must-revalidate");  // HTTP/1.1
	header("Cache-control: private");
	header ("Pragma: no-cache");  
	ob_start();
	require_once("../include/header.php");
	$objLocation	= new location();

	#..... Insert .....			
	if($add)	
	{
		$cond = "location_name = '".trim($_POST['location_name'])."' ";
		$res  = $objLocation -> getSingleField("location_name",$cond);
		
		if(!$res)
			$objLocation->insert($_POST);	
		else
			echo "<script>makeAlert('ARTEMIS HEALTH INSTITUTE', 'Location Name Already Added.')</script>";	
	}
	
	#...... Update...
	if($update)	
	{$objLocation->update($_POST,"location_id='$uid'");
	header("location:show_location.php");}
	
	#........ Delete ...
	if($did)	
	{$objLocation->delete("location_id='$did'");
	header("location:show_location.php");}
	
	#.... Status Change ..........	
	if(($statid<>"")&&($status<>""))
	{$status		=	($_GET['status']=='A') ? 'D' : 'A';	
	$objLocation->updateField(array("location_status"=>$status),"location_id=".$statid);
	header("location:show_location.php");}	
	
	
	define("COUNT", 25);
        $pgNo				= isset($_GET["pgNo"]) 	? $_GET["pgNo"] : 1;
        $from				= $pgNo * COUNT - COUNT;
        $urlPgNo			= "<td class=pagelink><a href=show_location.php?pgNo={pgNo}  class=pagelink>{pgTxt}</a></td>";
	
	
	
	$condition.="";
	$arrLocation		= $objLocation->getLimit($from, COUNT,$condition, "location_name");
	$totalPages		= $objLocation->count($condition,"location_name");
	$totalPages		= ceil($totalPages/COUNT);
	
	
	
	echo pageTitle("Location Manager");

 ?>
<br>
<table width="95%" border="0"cellpadding="3" align="center" cellspacing="1" class="tbl_content">
  <tr height="19" class="rowhead">
    <td width="5%"><strong>SL#</strong></td>
    <td width="75%"><strong>Location Name </strong></td>
    <td colspan="4" align="center"><strong>Action</strong></td>
  </tr>
  <?php
	if($arrLocation)
	$i=0;		
	foreach($arrLocation as $key=>$val){
	$i++;	
	$active  = '<a href="show_location.php?statid='.$val['location_id'].'&status='.$val['location_status'].'"><img src="../images/status_active.jpg" alt="Deactivate" width="16" height="16" border=0></a>';
	$deactive = '<a href="show_location.php?statid='.$val['location_id'].'&status='.$val['location_status'].'"><img src="../images/status_deactive.jpg" alt="Activate" width="16" height="16" border=0></a>';
if($uid<>$val['location_id'])	{				
?>
  <tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
    <td align="center"><?php echo ((COUNT*$pgNo)-COUNT+$i)?></td>
    <td><?php echo $val['location_name']?></td>
    <td width="5%" align="center"><a href="show_location.php?uid=<?php echo $val['location_id']?>"><img src="../images/b_edit.png" width="16" height="16" border="0" alt="Edit"></a></td>
    <td width="5%" align="center"><a href="show_location.php?did=<?php echo $val['location_id']?>" onclick="return window.confirm('Do you want to delete this record?')"><img src="../images/b_drop.png" width="16" height="16" border="0" alt="Delete"></a></td>
    <td width="5%" align="center"><?php echo ($val['location_status']=='A') ? $active : $deactive ?></td>
   </tr>
  <?php } else { ?>
  <tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
    <form name="frmUserManagerUpdate" action="" method="post"  onsubmit="return checkUser(this)">
      <td><?php echo $key+1?></td>
      <td><input name="location_name" type="text" id="location_name" class="textbox" style="width:100%" value="<?php echo $val['location_name']?>"></td>
      <td colspan="4" align="center"><input name="update" type="submit" class="button" id="update" value="Update"></td>
    </form>
  </tr>
  <?php	
  			}	
		}if($uid ==""){		?>
  <tr class="row_even" height="22">
    <form name="frmUserManagerAdd" action="" method="post" onsubmit="return checkUser(this)">
      <td align="center"><?php echo count($arrLocation)+1 ?></td>
      <td><input name="location_name" type="text" id="location_name" class="textbox" style="width:100%"></td>
      <td colspan="4" align="center"><input name="add" type="submit" class="button" id="add" value="Add"></td>
    </form>
  </tr>
  <?php } ?>
</table>
	<?php if($totalPages > 1){ ?>
	<table align="center"><tr><td>
	<?php echo $objLocation->getPageLink($pgNo, $totalPages, $urlPgNo, COUNT, TBLOP_PAGE_STYLE_DEFAULT)?>
	</td></tr></table>
	<?php } ?>	
<?php 
require_once("../include/footer.php");
ob_end_flush();
?>
<script>
function checkUser(objForm)
{
	if(! $('#location_name').val())
	{
		makeAlert('ARTEMIS HEALTH INSTITUTE', 'Enter Location Name');
		$('#location_name').focus();
		return false;
	}
	return true;
/*if(trimSpaces(objForm.location_name.value)=="")
{alert("Please Enter The location name");
objForm.location_name.focus();
return false;}*/

}	
</script>
