<?php
	ob_start();
	session_start();
	require_once("../include/header.php");
	$objGroups			= new tblOp('groups');
	$objSubscribers		= new tblOp('subscribers');
	$objGroupmembers	= new tblOp('group_members');
	$num				= 10;
	$arrAttach			= array();
	for($a=1; $a<=$num; $a++){
		array_push($arrAttach,$a); 
	}
	if($_POST)
	{
		$dte		=  date('Y-m-d');
    	$getSize	= $_POST['numrep'];
		$getGroup	= $_POST['group_id'];
		$getName	= $_POST['subs_name'];
		$getEmail	= $_POST['subs_email'];
		for($i=0;$i<$getSize;$i++)
		{
			if($getName[$i]!="" && $getEmail[$i]!="")
			{
				$objError= $objSubscribers->insert(array('subs_name'=> $getName[$i], 'subs_email' => $getEmail[$i],'subs_date' => $dte));
				if($objError){
					$newId			= $objSubscribers->insertId();
					$objError		= $objGroupmembers->insert(array('group_id' => $getGroup, 'subs_id' => $newId,'gm_date' => $dte));
				}
			}	
		}
		$msg = '<span class="errortext"><img src="../images/tick.gif" width="21" height="20" />&nbsp;'.ADDED.'</span>';
    }
	pageTitle("Add Subscribers");
	pageLinks($linkId);	

?>
<form action="" method="post" name="frmAddPG" onSubmit="return validateSubscribers()">
  <table width="95%" class="form_bg_content" align="center" cellpadding="1" cellspacing="1">
  	<tr>
    	<td colspan="3" align="center" height="8"><?php echo $msg; ?></td>
    </tr>
    <tr>
				<td width="234"  align="right" valign="middle" height="22">Select a group&nbsp;&nbsp;</td>
				<td width="202" height="22" colspan="2" align="left" valign="middle" >
					<select name="group_id" id="group_id" class="textbox" style="width:180px">
						<option value="">Select a group</option>
						<?php echo $objGroups->getOptions("group_id", "group_name", $gid, "group_status = '1'", "group_name");?>
					</select>
				</td>
			</tr>
			<tr>
				<td width="234"  align="right" valign="middle" height="22">Select number of subscribers to add&nbsp;&nbsp;</td>
				<td width="202" height="22" colspan="2" align="left" valign="middle">
					<select name="numrep" id="numrep" class="textbox" style="width:180px"  onChange="checkReciepts(<?php echo $arrAttach?>);">
						<option value="">Select number</option>
<?php
foreach($arrAttach as $val){
?>
						<option value="<?php echo $val?>"><?php echo $val?></option>
<?php
}
?>										
					</select>
				</td>
			</tr>
			<tr>
				<td  colspan="3">
					<table width="100%" border="0" cellpadding="1" cellspacing="1" >
						<tr class="rowhead"> 
							<td align="center"  height="22"><strong>SL#</strong></td>
							<td align="center" ><strong>Name</strong></td>
							<td align="center" ><strong>Email address</strong></td>
						  </tr>
							<tr>
								<td width="33" height="22" align="center" valign="top" class="normaltext"><div align="center" id="my_div1"></td>
								<td width="853" align="left" valign="top"><div align="center" id="my_div2"></td>
								<td width="853" align="left" valign="top"><div align="center" id="my_div3"></td>
							</tr>	
							<tr>
								<td height="10" colspan="3">&nbsp;</td>
								</td>
							</tr>	
							<tr>
								<td width="100%" height="22" align="center" colspan="3">
								<input type="image"  src="../images/save2.jpg" name="Submit"/>&nbsp;&nbsp;
      <a href="javascript:void(0)" onclick="javascript:location.href='list_subscribers.php?flag=1'"><img src="../images/cancel.jpg" border="0"></a>
								</td>
							</tr>	
    
    
    <tr>
      <td height="10" colspan="3"></td>
    </tr>
  </table>
</form>

<?php
	require_once("../include/footer.php");
	ob_end_flush();
?>

<script language="javascript">
	
function validateSubscribers()
{
	var f	= document.frmAddPG;
	if(f.group_id.value == "")
	{
		alert("Select Group");
		f.group_id.focus();
		return false;
	}
	if(f.numrep.value == "")
	{
		alert("Select no. of subscribers");
		f.numrep.focus();
		return false;
	}
}
function checkReciepts(arrAttach)
{
	  my_div1.innerHTML = "";
	  my_div2.innerHTML = "";
	  my_div3.innerHTML = "";
	  sel 				= document.frmAddPG.numrep.selectedIndex;
      selval 			= document.frmAddPG.numrep.options[sel].value;
	 for(i=1; i<=selval; i++)
	   {
			my_div1.innerHTML = my_div1.innerHTML +"<input type=text name=count[] value="+i+" class=input style=width:20px readonly><br>";
			my_div2.innerHTML = my_div2.innerHTML +"<input type=text name=subs_name[] class=input style=width:325px><br>";
			my_div3.innerHTML = my_div3.innerHTML +"<input type=text name=subs_email[] class=input style=width:325px><br>";
			
			my_div1.innerHTML = my_div1.innerHTML +"<br>";
			my_div2.innerHTML = my_div2.innerHTML +"<br>";
			my_div3.innerHTML = my_div3.innerHTML +"<br>";
	   }
}
function MM_openBrWindow(theURL,winName,features) { 
  window.open(theURL, winName, features);}
</script> 
