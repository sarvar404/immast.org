<?php
	
	include("../include/header.php");
	$objNewspaper	= new tblOp('news_media');
	
	
    if($did){   	
		
		$objError	= $objNewspaper->delete("media_id = '$did'");
		
		header("location:list_newspaper.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=".$msg);
    }
	if($sid){
		$status = ($_GET['status']=='1') ? '0' : '1';
		$objNewspaper->updateField(array("status"=>$status),"media_id=".$sid);
		
	}
	
	if($_POST && $_POST['isAdd']){
		$cond = "media_name = '".trim($_POST['media_name'])."' ";
		$res  = $objNewspaper -> getSingleField("media_name",$cond);
		
		if(!$res){
			$objNewspaper->insert(array("media_name"=>$_POST['media_name'],"group_date"=>date('Y-m-d')));	
			header("location:list_newspaper.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=".ADDED);
		}	
		else{
			header("location:list_newspaper.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=Groupname Already Exists");
			
		}	
	}
	
	if($_POST && $_POST['isEdit'])	
	{
		$cond = "media_name = '".trim($_POST['media_name'])."' and media_id !=$uid";
		$res  = $objNewspaper -> getSingleField("media_name",$cond);
		
		if(!$res){
			$objNewspaper->update($_POST,"media_id=$uid");	
				header("location:list_newspaper.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=Updated Successfully");
		}	
		else{
				header("location:list_newspaper.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=Groupname Already Exists");	
		}		
	}
	
	$pgNo	 = $_GET["pgNo"] ? $_GET["pgNo"] : 1;
	$from	 = $pgNo * COUNT - COUNT;
	$sid	 = $_GET["sid"] ? $_GET["sid"] : "";
	$lid	 = $_GET["lid"] ? $_GET["lid"] : "";
	$urlPgNo = "<td><a href='javascript:void(0)' onclick='paginagtionLink({pgNo})' class=pagelink >{pgTxt}</a></td>";
	$slNo =$from+1;
	
	$cond =1;
    $arrGroups   	= $objNewspaper->getLimit($from,COUNT,$cond,"media_name");
    $totalPages1 	= $objNewspaper->count($cond);   
    $totalPages  	= ceil($totalPages1/COUNT);
    $paginationStr 	= $objHospital->getPageLinkNew($pgNo, $totalPages, $urlPgNo, PAGE_SIZE);
	       
	
	pageTitle("NEWSPAPER MANAGEMENT");
	$data_rightLink=rightSideLinks();
	
	
	if($msg)
	require_once("../../include/message_area.php");
	$colspan=$data_rightLink ? "3" : "5";
?>

<?php pageLinks1($linkId);?>


<table width="100%" border="0" cellpadding="2" align="center" cellspacing="0" height="300"> 
  <tr><td valign="top" align="center">
   <table width="95%" border="0" cellpadding="2" align="center" cellspacing="1" class="form_bg_content">
		<tr height="22" class="rowhead">
			<td width="4%"><strong>Sl#</strong></td>
			<td width="85%" colspan="<?php echo $colspan?>" nowrap="nowrap"><strong>Newspaper</strong></td>			<?php if($data_rightLink){ ?>
			<td  align="center" ><strong>Action</strong></td>
			<?php  } ?>
		</tr>
<?php
	
	if($arrGroups){
	
	foreach($arrGroups as $key=>$val)
	{
	
	         
?>

	
		  <?php 
	if($uid<>$val['media_id'])	{				
?>
  <tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
    <td align="center"><?php echo ((COUNT*$pgNo)-COUNT+$key+1)?></td>
    <td colspan="<?php echo $colspan?>"><?php echo $val['media_name']?></td>
    <?php if($data_rightLink){ ?>
    <td  align="center"><?php 
			rightSideLinksAction1($data_rightLink,$val['media_id'],$val['status'],$pgNo);?>
	</td>
	<?php  } ?>
   </tr>
  <?php } else { ?>
  <tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
    <form name="frmUserManagerUpdate" action="" method="post"  onsubmit="return checkGroupName(this)">
      <td>&nbsp;</td>
      <td colspan=3><input name="media_name" type="text" id="media_name" class="textbox" style="width:100%" value="<?php echo $val['media_name']?>"></td>
      <td colspan="4" align="center"><input type="image" src="../images/save2.jpg" id="add" value="Add"></td>
      <input type="hidden" name="isEdit" id="isEdit" value="1">
      
    </form>
  </tr>
  <?php	
  			}		   

		 	
	}	
	}
	if($uid ==""){		?>
  <tr class="row_even" height="22">
  <td colspan="5" ><table width="100%" border="0" cellpadding="2" align="center" cellspacing="0" id="div_newsPaper" style="display:none"> <tr>
    <form name="frmUserManagerAdd" action="" method="post" onsubmit="return checkGroupName(this)">
      <td align="center">&nbsp;</td>
      <td colspan="3"><input name="media_name" type="text" id="media_name" class="textbox" style="width:500px"></td>
      <td  align="center"><input type="image" src="../images/save2.jpg" id="add" value="Add"></td>
      <input type="hidden" name="isAdd" id="isAdd" value="1">
    </form></tr></td></table>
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
	location.href='list_newspaper.php?pgNo='+pageNo+'&lid=<?php echo $lid?>&sid=<?php echo $sid?>&linkId=<?php echo $linkId?>';
}

</script>



<script>
function checkGroupName(objForm)
{
	
	if(document.getElementById('media_name').value=="")
	{
		alert('Enter Group Name');
		document.getElementById('media_name').focus();
		return false;
	}
	return true;

}	
function funshowpanel(){
       document.getElementById('div_newsPaper').style.display="";
       document.getElementById('media_name').focus();
}
</script>
