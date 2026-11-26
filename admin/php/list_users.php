<?php
	define("COUNT", 25);
	include("../include/header.php");
	include("../../class/users.php");
	$objUsers =  new users('admin');	
	$objRoles = new tblOp("roleMaster");
	
	
	/*************Starts - DELETE***************/
    if($_REQUEST['did']){    	
    	
    	$objUsers->delete("userid=".$_REQUEST['did']);    	
    	
    	header("location:list_users.php?pgNo=$pgNo&lid=$lid&linkId=$linkId&msg=d");
    }
	/**************Endss - DELETE***************/
	
	/*************Starts - UPDATE***************/
	if($_REQUEST['sid']){
	        $sid=$_REQUEST['sid'];
		$status = ($_GET['status']=='1') ? '0' : '1';
		$objUsers->updateField(array("userstatus"=>$status),"userid=".$sid);
		$msg="s";
	}
	/**************Ends - UPDATE***************/
 
	if($_REQUEST['flag']){
               unset($_SESSION['search']);
               $pgNo	 = 1;
        }
        
	$_SESSION['search']['role_id']	= $_REQUEST['role_id'] ? $_REQUEST['role_id'] : $_SESSION['search']['role_id'];
	
	$_SESSION['search']['name']		= $_REQUEST['name'] ? $_REQUEST['name'] :  $_SESSION['search']['name'];
	
	$_SESSION['search']['pgNo']=$pgNo ? $pgNo : $_SESSION['search']['pgNo'];
	

	$from	 = $_SESSION['search']['pgNo'] * COUNT - COUNT;
	$sid	 = $_GET["sid"] ? $_GET["sid"] : "";
	$lid	 = $_GET["lid"] ? $_GET["lid"] : "";
	$urlPgNo = "<td><a href='javascript:void(0)' onclick='paginagtionLink({pgNo})' class=pagelink >{pgTxt}</a></td>";
	$slNo =$from+1;
	
	
	$cond=1;
	if($_SESSION['search']['role_id']){
		$cond.=" and um.role_id={$_SESSION['search']['role_id']}";	
	}
	
	if($_SESSION['search']['name']){
		$cond.=" and um.name like '".$_SESSION['search']['name']."%'";	
	}
	
    $arrUsers   	= $objUsers->get_user_listing($cond,$from,COUNT);
    $totalPages1 	= $objUsers->get_user_listing_count($cond);   
    $totalPages  	= ceil($totalPages1/COUNT);
    $paginationStr 	= $objUsers->getPageLinkNew($_SESSION['search']['pgNo'], $totalPages, $urlPgNo, PAGE_SIZE);
	       
	
	pageTitle("List Users");
	$data_rightLink=rightSideLinks();
	
	$msg = $_REQUEST['msg']
	
	
?>

<table width="95%" border="0"cellpadding="2" cellspacing="1" align="center" class="tbl_content">
<form name="frmsearch" action="" method="POST">
 <tr height="35" valign="middle">
	<!--<td align="right" >Location&nbsp;</td><td>
	<select name="role_id" id="role_id" class="textbox" style="width:120px">
		<option value="">Select Location</option>
		<?php //$objLocation->getOptions("role_id","location",$_REQUEST['role_id'],"","location ASC");?>
	</select>
	</td>-->
	
	<td align="right" >Name&nbsp;</td><td>
	<input type="hidden" name="flag" value="1">
	<input type="text" name="name" id="name" class="textbox" style="width:160px" value="<?php echo $_SESSION['search']['name']?>">
	</td>
	<td align="right" >Role&nbsp;</td><td>
	<select name="role_id" id="role_id" class="textbox" style="width:120px">
	<option value="">Select Role</option>
	<?php echo $objRoles->getOptions("role_id","role",$_SESSION['search']['role_id'],"","role ASC");?>
	</select>
	</td>
	<td align="right"><input type="image" src="../images/search.gif"></td><td><a href="javascript:void(0)" onclick="hospitalReset();"><img src="../images/reset2.jpg" border="0" ></a></td>
 </tr>
 
</form>
</table>

<?php pageLinks($linkId,$msg,2);?>

<script>
function hospitalReset(){
	 document.frmsearch.reset();
     location.href='list_users.php?flag=1';

}
</script>

<table width="100%" border="0" cellpadding="2" align="center" cellspacing="0" height="300"> 
<form action="" method="post" name="frm">


  <tr><td valign="top" align="center">
   <table width="95%" border="0" cellpadding="2" align="center" cellspacing="1" class="form_bg_content">
		<tr height="22" class="rowhead">
			<td width="4%" ><strong>Sl#</strong></td>
			<td width="30%"><strong>Name </strong></td>
			<td width="28%" nowrap="nowrap"><strong>Username</strong></td>
			<td width="28%" nowrap="nowrap"><strong>Role</strong></td>
			<?php if($data_rightLink){ ?>
			<td  align="center"><strong>Action</strong></td>
			<?php  } ?>
		</tr>
<?php
	
	if($arrUsers){
	
	foreach($arrUsers as $key=>$val)
	{
	
	         
?>

		<tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
			<td align="center"><?php echo ((COUNT*$_SESSION['search']['pgNo'])-COUNT+$key+1)?><input  name="userid[]" align="right" type="hidden" value="<?php echo $val['userid']?>" ></td>
			
			<td><?php echo $val['name'];?></td>
			<td nowrap="nowrap"><?php echo $val['username']?></td>
			<td nowrap="nowrap"><?php echo $val['role']?></td>
			<?php if($data_rightLink){ ?>
			<td align="center">
			<?php 

			rightSideLinksAction($data_rightLink,$val['userid'],$val['userstatus'],$_SESSION['search']['pgNo'],"","","","",$val['role_id']);?>
			
			</td>
			<?php  } ?>
		   </tr>
<?php
		 	
	}		
	}
	if($arrUsers){
?>			
		
		  <tr>
	                 <td colspan="2">&nbsp;</td><td align="right">Displaying <?php echo $slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages1 )?$slNo+COUNT-1:$totalPages1?> of <?php echo $totalPages1?>&nbsp;&nbsp;</td><td colspan="3"> <table border="0" cellpadding="0" cellspacing="0" align="right"><?php echo $paginationStr?></table></td>
	        </tr>
<?php
}
else{
?>
<tr>
	                 <td colspan="6" align="center">No records found!</td>
	        </tr>
<?php
}
?>	        
	</table><input type="hidden" name="isPriority"  id="isPriority" value="1">
	</td></tr>
	
	</form>
	</table>
	

	
	
	
<?php
	require_once("../include/footer.php");
	ob_end_flush();
?>
<script language="javascript">


function paginagtionLink(pageNo){
               location.href='list_users.php?pgNo='+pageNo;
}
</script>
