<?php
	
	include("../include/header.php");
	$objGroups	= new tblOp('groups');
	$objGroupmembers = new tblOp('group_members');
	
    if($did){   	
		$arrGetid	= $objGroupmembers->getAll("group_id = '$did'");
		//print_r($arrGetid);exit;
		if(count($arrGetid) == "0")
		{
			$objError	= $objGroups->delete("group_id = '$did'");
			$msg = DELETED;
		} else 
		{
			$msg 	= "Group members exists. Deletion denied for the selected group.";
		}
		header("location:list_groups.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=".$msg);
    }
	if(($sid<>"")&&($status<>"")){
		$status = ($_GET['status']=='1') ? '0' : '1';
		$objGroups->updateField(array("group_status"=>$status),"group_id=".$sid);
		header("location:list_groups.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId");
	}
	
	if($_POST && $_POST['isAdd']){
		$cond = "group_name = '".trim($_POST['group_name'])."' ";
		$res  = $objGroups -> getSingleField("group_name",$cond);
		
		if(!$res){
			$objGroups->insert(array("group_name"=>$_POST['group_name'],"group_date"=>date('Y-m-d')));	
			header("location:list_groups.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=".ADDED);
		}	
		else{
			header("location:list_groups.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=Groupname Already Exists");
			
		}	
	}
	
	if($_POST && $_POST['isEdit'])	
	{
		$cond = "group_name = '".trim($_POST['group_name'])."' and group_id !=$uid";
		$res  = $objGroups -> getSingleField("group_name",$cond);
		
		if(!$res){
			$objGroups->update($_POST,"group_id=$uid");	
				header("location:list_groups.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=Updated Successfully");
		}	
		else{
				header("location:list_groups.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=Groupname Already Exists");	
		}		
	}
	
	
	$pgNo	 = $_GET["pgNo"] ? $_GET["pgNo"] : 1;
	$from	 = $pgNo * COUNT - COUNT;
	$sid	 = $_GET["sid"] ? $_GET["sid"] : "";
	$lid	 = $_GET["lid"] ? $_GET["lid"] : "";
	$urlPgNo = "<td><a href='javascript:void(0)' onclick='paginagtionLink({pgNo})' class=pagelink >{pgTxt}</a></td>";
	$slNo =$from+1;
	
	$cond =1;
    $arrGroups   	= $objGroups->getLimit($from,COUNT,$cond,"group_name");
    $totalPages1 	= $objGroups->count($cond);   
    $totalPages  	= ceil($totalPages1/COUNT);
    $paginationStr 	= $objHospital->getPageLinkNew($pgNo, $totalPages, $urlPgNo, PAGE_SIZE);
	       
	
	pageTitle("NEWSLETTER GROUPS");
	$data_rightLink=rightSideLinks();
	
	
	if($msg)
	require_once("../../include/message_area.php");
	
?>

<?php pageLinks1($linkId);?>
<table width="100%" border="0" cellpadding="2" align="center" cellspacing="0" height="300"> 
  <tr><td valign="top" align="center">
   <table width="95%" border="0" cellpadding="2" align="center" cellspacing="1" class="form_bg_content">
		<tr height="22" class="rowhead">
			<td width="4%"><strong>Sl#</strong></td>
			<td width="85%" colspan=3 nowrap="nowrap"><strong>Group Name</strong></td>			
			<td  align="center" ><strong>Action</strong></td>
		</tr>
<?php
	
	if($arrGroups){
	
	foreach($arrGroups as $key=>$val)
	{
	
	         
?>

	
		  <?php 
	if($uid<>$val['group_id'])	{				
?>
  <tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
    <td align="center"><?php echo ((COUNT*$pgNo)-COUNT+$key+1)?></td>
    <td colspan=3><?php echo $val['group_name']?></td>
    <td  align="center"><?php 
			rightSideLinksAction1($data_rightLink,$val['group_id'],$val['group_status'],$pgNo);?>
	</td>
   </tr>
  <?php } else { ?>
  <tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
    <form name="frmUserManagerUpdate" action="" method="post"  onsubmit="return checkGroupName(this)">
      <td>&nbsp;</td>
      <td colspan=3><input name="group_name" type="text" id="group_name" class="textbox" style="width:100%" value="<?php echo $val['group_name']?>"></td>
      <td colspan="4" align="center"><input type="image" src="../images/save2.jpg" id="add" value="Add"></td>
      <input type="hidden" name="isEdit" id="isEdit" value="1">
      
    </form>
  </tr>
  <?php	
  			}		   

		 	
	}	
	}
	if($uid ==""){		?>
  <tr class="row_even" height="22"><td colspan="5" ><table width="100%" border="0" cellpadding="2" align="center" cellspacing="0" id="div_newsletterGroup" style="display:none"> <tr>
    <form name="frmUserManagerAdd" action="" method="post" onsubmit="return checkGroupName(this)">
      <td align="center">&nbsp;</td>
      <td colspan="3"><input name="group_name" type="text" id="group_name" class="textbox" style="width:50%"></td>
      <td  align="center"><input type="image" src="../images/save2.jpg" id="add" value="Add"></td>
      <input type="hidden" name="isAdd" id="isAdd" value="1"></tr></td></table>
    </form>
  </tr>
  <?php }
		
	
	if($arrGroups){
?>			
		
		  <tr>
	                 <td colspan="2"></td><td align="right">Displaying <?php echo $slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages1 )?$slNo+COUNT-1:$totalPages1?> of <?php echo $totalPages1?>&nbsp;&nbsp;</td><td colspan="3"> <table cellpadding="0" cellspacing="0" align="right"><?php echo $paginationStr?></table></td>
	        </tr>
<?php
}
else{
?>
<tr>
	                 <td colspan="6" align="center"><b>No records found</b></td>
	        </tr>
<?php
}
?>	        
	</table>
	</td></tr>
	
	</table>
	

	
	
	
<?php
	require_once("../include/footer.php");
	ob_end_flush();
?>
<script language="javascript">

function paginagtionLink(pageNo){
	location.href='list_groups.php?pgNo='+pageNo+'&lid=<?php echo $lid?>&sid=<?php echo $sid?>&linkId=<?php echo $linkId?>';
}

</script>



<script>
function checkGroupName(objForm)
{
	
	if(document.getElementById('group_name').value=="")
	{
		alert('Enter Group Name');
		document.getElementById('group_name').focus();
		return false;
	}
	return true;

}
function funshowpanel(){
       document.getElementById('div_newsletterGroup').style.display="";
       document.getElementById('group_name').focus();
       
}	
</script>
