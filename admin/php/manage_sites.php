<?php
ob_start();
require_once("../include/header.php");
$objSites		= 	new sites();
$uid			= 	isset($_GET['uid']) ?	$_GET['uid'] 	: "";
$did			= 	isset($_GET['did']) ?	$_GET['did'] 	: "";
$pgNo			= 	isset($_GET["pgNo"])? 	$_GET["pgNo"] 	: 1;

define("COUNT", 10);
$from		= $pgNo * COUNT - COUNT;
$urlPgNo	= 	"<td><a href=manage_sites.php?pgNo={pgNo} class=pagelink >{pgTxt}</a></td>";

if($did){
	$objSites->delete("site_id=".$did);
	header("location:manage_sites.php?pgNo=$pgNo");
}
if(($statid<>"")&&($status<>"")){
	$status		=	($_GET['status']=='A') ? 'D' : 'A';	
	$objSites->updateField(array("status"=>$status),"site_id=".$statid);
	header("location:manage_sites.php?pgNo=$pgNo");
}

if($_POST['prio']=="true"){
	$ids		= $_POST["site_id"];
	$priority	= $_POST["priority"];
	$getsize	= count($_POST["site_id"]);
	for($i=0; $i<$getsize; $i++){
		if(number_format($priority[$i])){
			$objError	= $objSites->updateField(array("priority" => "$priority[$i]"), "site_id = '$ids[$i]'");
		}
	}
	header("location:manage_sites.php?pgNo=$pgNo");
}

if($_POST['frmAction']=="true"){
	if($uid == ""){
		$check		=	$objSites->fetchRowFields('site_id',"country='".$_POST['country']."' AND site_number='".$_POST['site_number']."'");
		if($check==""){
			$objError1	=	$objSites->insert($_POST);
			$msg 	= 	"Added Successfully.";
		}else
			$msg="Already Exists.";
	}else{
		$objError	= $objSites->update($_POST,"site_id='$uid'");
		if(!is_a($objError, "PEAR_Error")){
			header("Location:manage_sites.php?pgNo=$pgNo");
		}
	}
}
if($uid <> ""){
	$getData	=	$objSites->fetchFullRow("site_id='$uid'");
}
pageTitle("Manage Sites");

?>
<style type="text/css">
<!--
.style1 {
	font-size: 16px;
	font-weight: bold;
	font-family: Arial, Helvetica, sans-serif;
}
-->
</style>
<form name="addSite" method="post" action="" onsubmit="return check1()" enctype="multipart/form-data">
<input type="hidden" name="frmAction" value="true">
<table width="95%" border="0" align="center" cellpadding="1" cellspacing="1" class="form_bg_content">
	<tr> 
		<td height="15" colspan="4" align="center" class="errortext"><?php echo $msg?></td>
	</tr>	
	<tr>
		<td width="346" class="texthead" align="right" valign="middle" height="22"><span class="errortext">* </span> Country</td>
		<td class="normaltext" align="left" valign="middle" height="22" colspan="2">
		<select name="country" class="input" style="border:1px solid #666666;">
	  <option value="">Select Country</option>
		<option value="91" <?php echo ($getData['country']=="91") ? 'selected="selected"' : '';?>>India - 91</option>
		<option value="44" <?php echo ($getData['country']=="44") ? 'selected="selected"' : '';?>>UK - 44</option>
		<option value="45" <?php echo ($getData['country']=="45") ? 'selected="selected"' : '';?>>Denmark - 45</option>
	  </select>
		</td>
	</tr>
	<tr>
		<td width="346" class="texthead" align="right" valign="top" height="22"><span class="errortext">* </span> Site Number</td>
		<td class="normaltext" align="left" valign="middle" height="22" colspan="2"><input type="text" name="site_number" value="<?php echo $getData['site_number']?>"  class="textbox" style="width:250px;"></td>
	</tr>
	<tr>
		<td class="texthead" align="right" height="22" valign="top"><span class="errortext">* </span>Email Ids</td>
		<td class="normaltext" align="left" valign="middle" height="22" colspan="2"><textarea name="email_id" class="textbox" style="width:250px;height:50px;"><?php echo $getData['email_id']?></textarea>
	
		</td>
	</tr>
	
	<tr>
		<td width="346" class="normaltext" align="right" valign="middle" height="22"></td>
		<td width="333" height="22" align="center" valign="middle" class="normaltext"><input type="submit" name="submit" value="Add" class="button" style="width:123;height:28;" /><input type="reset" name="reset" value="Cancel" class="button" style="width:123;height:28;" /></td>
		<td width="244"></td>
	</tr>
</table>
</form>
<?php
	$con			=	"";
	$arrCategory	= 	$objSites->getLimit($from, COUNT,$con, "priority ASC");
	$totalPages1	= 	$objSites->count($con);
	$totalPages		= 	ceil($totalPages1/COUNT);
?>

<form action="" method="post" name="frm">
<input type="hidden" name="prio" value="true" />
   <table width="95%" border="0"cellpadding="2" cellspacing="1" align="center" class="form_bg_content">
		<tr height="19" class="rowhead">
			<td width="4%"><strong>SL#</strong></td>
			<td width="6%"><strong>Priority</strong></td>
			<td width="25%"><strong>Country</strong></td>
			<td width="20%"><strong>Site</strong></td>
			<td width="42%" nowrap="nowrap"><strong>Email Id</strong></td>
			<td colspan="3" align="center"><strong>Action</strong></td>
		</tr>
<?php
	if($arrCategory)
		foreach($arrCategory as $key=>$val){
			if($val['site_id'])	{				
		$active		=	'<a href="manage_sites.php?statid='.$val['site_id'].'&status='.$val['status'].'&pgNo='.$pgNo.'"><img src="../images/active.gif" width="16" height="16" border=0></a>';
		$deactive	=	'<a href="manage_sites.php?statid='.$val['site_id'].'&status='.$val['status'].'&pgNo='.$pgNo.'"><img src="../images/deactive.gif" width="16" height="16" border=0></a>';
		
?>

		<tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
			<td align="center"><?php echo ((COUNT*$pgNo)-COUNT+$key+1)?><input  name="site_id[]" align="right" type="hidden" value="<?php echo $val['site_id']?>" ></td>
			<td align="center"><input  name="priority[]" align="right" type="text" class="textbox" class="priority" value="<?php echo $val['priority']?>" style="width:20px;"></td>
			<td align="left"><?php if($val['country']==91) echo "India"; else if($val['country']==44) echo "UK"; else echo "Denmark";?></td>
			<td align="left"><?php echo $val['country'].'-'.$val['site_number']?></td>
			<td nowrap="nowrap" align="left"><?php echo $val['email_id'];?></td>
			<td width="4%" align="center"><a href="manage_sites.php?uid=<?php echo $val['site_id']?>"><img src="../images/b_edit.png" width="16" height="16" border="0"></a></td>
			<td width="4%" align="center"><a href="manage_sites.php?did=<?php echo $val['site_id']?>" onclick="return window.confirm('Do you want to delete this Record ?')"><img src="../images/b_drop.png" width="16" height="16" border="0"></a></td>
			<td width="5%" align="center"><?php echo ($val['status']=='A') ? $active : $deactive ?></td>
	      </tr>
<?php
		} 	
	}		
?>			
		<tr>
		  <td colspan="7" align="center"><input id="submit" type="submit" name="submit" value="Set priority" class="button" style="width:123;height:28;" ></td>
		  </tr>
	</table>
	
</form>
	<table border="0" cellspacing="1" cellpadding="1" align="center">
		<tr class="sidelink" align="center">
		  <?php echo ($totalPages > '1') ? $objSites->getPageLink($pgNo, $totalPages, $urlPgNo, COUNT, TBLOP_PAGE_STYLE_DEFAULT) : "" ?>
		</tr>
	</table>
<script>
function check1(f){
	var f = document.addSite;
	if(f.country.value==""){
		alert("Please select country");
		f.country.focus();
		return false;
	}
	if(f.site_number.value==""){
		alert("Please enter site number");
		f.site_number.focus();
		return false;
	}
	if(f.email_id.value==""){
		alert("Please enter email ids");
		f.email_id.focus();
		return false;
	}		
}

function MM_openBrWindow(theURL,winName,features) { 
	window.open(theURL, winName, features);
}
</script>

<?php
	include("../include/footer.php");
	ob_flush();
?>