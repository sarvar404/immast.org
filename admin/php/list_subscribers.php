<?php
	include("../include/header.php");
	include("../../class/subscribers.php");    
	$objSubscribers	= new subscribers('subscribers');
	$objGroupmembers	= new tblOp('group_members');
	$objGroups = new tblOp('groups');
	//define("COUNT", 2);
	//$pgNo	 = $_GET["pgNo"] ? $_GET["pgNo"] : 1;
	//$from	 = $pgNo * COUNT - COUNT;
	//$sid	 = $_GET["sid"] ? $_GET["sid"] : "";
	//$lid	 = $_GET["lid"] ? $_GET["lid"] : "";
	//$urlPgNo = "<td><a href=list_subscribers.php?pgNo={pgNo}&sid=$sid&linkId=$linkId class=pagelink >{pgTxt}</a></td>";
	//$slNo    = $from+1;
	
	if($did)
	{
		$objSubscribers->delete("subs_id=".$did);
    	header("location:list_subscribers.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId");
	}
	if(($sid<>"")&&($status<>""))
	{
		$status = ($_GET['status']=='1') ? '0' : '1';	
		$objSubscribers->updateField(array("subs_status"=>$status),"subs_id=".$sid);
		header("location:list_subscribers.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId");
	}
	
	if ($_POST["frmAction"] == 'addCopy'){
		$getSize		= count($_POST["movecopy"]);
		$gmId			= $_POST["movecopy"];
		//print_r($gmId);
		$groupId		= $_POST['copy_id'];
		for($i=0;$i<$getSize;$i++){
			//$arrGetRowss	= $objGroupmembers->getRow("gm_id = '{$gmId[$i]}'");
			$objError1 = $objGroupmembers->getSingleField('gm_id',"group_id='".$groupId."' and subs_id='".$gmId[$i]."'");
			//exit;
			if($objError1 <>"")
	    	{
              $msg = 'The data you entered already exists!';
            }
            else
            {
		        $msg="";
				$objError		= $objGroupmembers->insert(array("group_id" => $groupId, "subs_id" => $gmId[$i],"gm_date"=>date('Y-m-d')));
			}
		}
		 header("location:list_subscribers.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=$msg");
	}

if ($_POST["frmAction"] == 'addMove'){
	$getSize		= count($_POST["movecopy"]);
	$gmId			= $_POST["movecopy"];
	//print_r($gmId);
	//echo '<br>';
	$groupId		= $_POST['move_id'];
	for($i=0;$i<$getSize;$i++){
		$arrGetRowss	= $objGroupmembers->getRow("subs_id = '{$gmId[$i]}'");
		$objError		= $objGroupmembers->update(array("group_id" => $groupId), "gm_id='{$arrGetRowss['gm_id']}'");
	}
	 header("location:list_subscribers.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId");
}
	
	if ($_POST["update"]){
		$objError	= $objSubscribers->updateField(array('subs_name' => $_POST['subs_name'], 'subs_email' => $_POST['subs_email']), "subs_id = '$uid'");
		if($objError){
			 header("location:list_subscribers.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId");
		}
	}
	
	if($_REQUEST['flag']){
		unset($_SESSION['search']);
		$pgNo	 = $_GET["pgNo"] ? $_GET["pgNo"] : 1;
	}
	
	 	$_SESSION['search']['subs_name']=$_REQUEST['ser_subs_name'] ? $_REQUEST['ser_subs_name'] : $_SESSION['search']['subs_name'];
	 	$_SESSION['search']['subs_email']=$_REQUEST['ser_subs_email'] ? $_REQUEST['ser_subs_email'] : $_SESSION['search']['subs_email'];
	 	$_SESSION['search']['group_id']=$_REQUEST['ser_group_id'] ? $_REQUEST['ser_group_id'] : $_SESSION['search']['group_id'];
        
        $_SESSION['search']['pgNo']=$pgNo ? $pgNo : $_SESSION['search']['pgNo'];
        
		$con =1;
	
		if($_SESSION['search']['subs_name']){
			$con .=" AND s.subs_name LIKE '".$_SESSION['search']['subs_name']."%'";	
		}
		if($_SESSION['search']['subs_email']){
			$con .=" AND s.subs_email LIKE '".$_SESSION['search']['subs_email']."%'";	
		}
		if($_SESSION['search']['group_id']){
			$con .=" AND gm.group_id ='".$_SESSION['search']['group_id']."'";		
		}
	//echo $con;
    define("COUNT", 5);
	//$pgNo	 = $_GET["pgNo"] ? $_GET["pgNo"] : 1;
	$from	 = $_SESSION['search']['pgNo'] * COUNT - COUNT;
	$sid	 = $_GET["sid"] ? $_GET["sid"] : "";
	$lid	 = $_GET["lid"] ? $_GET["lid"] : "";
	$urlPgNo = "<td><a href=list_subscribers.php?pgNo={pgNo}&sid=$sid&linkId=$linkId class=pagelink >{pgTxt}</a></td>";
	$slNo    = $from+1;
	
    $arrSubscribers = $objSubscribers->subscribers_details($from, COUNT,$con);
    $totalPages1    = $objSubscribers->subscribers_details_count($con);
    $totalPages     = ceil($totalPages1/COUNT);
    $paginationStr  = $objSubscribers->getPageLinkNew($_SESSION['search']['pgNo'], $totalPages, $urlPgNo, PAGE_SIZE);
	       
	pageTitle("List Subscribers");
	$data_rightLink=rightSideLinks();
	
	
	
?>
<form name="frmsearch" action="" method="GET">

<table width="95%" border="0"cellpadding="2" cellspacing="1" align="center" class="tbl_content">
	<tr height="35" valign="middle">
		<td align="right" >Name&nbsp;</td>
		<td>
			<input type="text" name="ser_subs_name" id="ser_subs_name" class="textbox" style="width:160px" value="<?php echo $ser_subs_name;?>">
		</td>
		<td align="right" >Email&nbsp;</td><td>
			<input type="text" name="ser_subs_email" id="ser_subs_email" class="textbox" style="width:160px" value="<?php echo $ser_subs_email;?>">
		</td>
		<td align="right" >Group&nbsp;</td>
		<td>
			<select name="ser_group_id" id="ser_group_id" class="textbox" style="width:120px">
				<option value="">Select Group</option>
				<?php echo $objGroups->getOptions("group_id","group_name",$ser_group_id,"","group_name ASC");?>
			</select>
		</td>
		<td>
		<input type="hidden" name="flag" value="1" class="textbox" style="width:180px">
			<input type="image" src="../images/search.gif"></td><td><a href="javascript:void(0)" onclick="subscriberReset();"><img src="../images/reset2.jpg" border="0"></a>
		</td>
 </tr>
</table>
</form>
	

	<?php 
	if($msg)
		require_once("../../include/message_area.php");	
	pageLinks($linkId);?>
	<script>
	function subscriberReset(){
		//document.getElementById('subs_name').value="";
		//document.getElementById('subs_email').value="";
		//document.getElementById('group_id').value="";
		//document.frmsearch.submit();
		document.frmsearch.reset();
        location.href='list_subscribers.php?flag=1';
	}
	</script>
	<form action="" method="post" name="frm">
	<input type="hidden" name="frmAction" value="">
		<table width="100%" border="0" cellpadding="2" align="center" cellspacing="0" height="300"> 
 			<tr>
 				<td valign="top" align="center">
   					<table width="95%" border="0" cellpadding="2" align="center" cellspacing="1" class="form_bg_content">
						<tr height="22" class="rowhead">
							<td width="5%"><strong>SL#</strong></td>
							<td width="5%"><strong>&nbsp;</strong></td>
							<td width="35%" colspan="3"><strong>Subscriber Name</strong></td>
							<td width="40%" colspan="3"><strong>Email Address</strong></td>
							<td  align="center"><strong>Action</strong></td>
						</tr>
<?php
	$i=1;
	if($arrSubscribers)
	{
				foreach($arrSubscribers as $key => $val){
					if($val['subs_id'] <> ""){
						if ($uid == $val['subs_id']){
?>
							<tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>		
								<!--<form name="addGroups" action="" method="post"  onSubmit="return checkGroups();">-->
									<td align="center"><?php echo ((COUNT*$_SESSION['search']['pgNo'])-COUNT+$key+1)?><input  name="subs_id[]" align="right" type="hidden" value="<?php echo $val['subs_id']?>" ></td>
									<td align="center"><input type="checkbox" name="movecopy[]" value="<?php echo $val['subs_id']?>"></td>
												<td colspan="3"><input type="text" name="subs_name" size="17" class="textbox" value="<?php echo $val['subs_name']?>"></td>
												<td colspan="3"><input type="text" name="subs_email" size="17" class="textbox" value="<?php echo $val['subs_email']?>"></td>
												<td align="center" colspan=""><input type="image" src="../images/save2.jpg" id="add" name="update" value="update"></td>
											<!--</form>-->
										</tr>	
<?php
			} else { 					
?>	
                                <tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>		
                                	<td align="center">
                                		<?php echo ((COUNT*$_SESSION['search']['pgNo'])-COUNT+$i)?><input type="hidden" name="subs_id[]" size="1" maxlength="2" value="<?php echo $val['subs_id']?>">
                                	</td>
                                	<td align="center"><input type="checkbox" name="movecopy[]" value="<?php echo $val['subs_id']?>"></td>
                                    <td colspan="3"><?php echo $val['subs_name'];?></td>
                                     <td colspan="3"><?php echo $val['subs_email'];?></td>
							<td align="center">
							<?php rightSideLinksAction($data_rightLink,$val['subs_id'],$val['subs_status'],$_SESSION['search']['pgNo']);?>
							</td>							
						</tr>
<?php
			}
		}
		$i++;
	}
?>
							
							<td width="5%">&nbsp;
								
							</td>
							<td align="right" width="75" colspan="6">Displaying <?php echo $slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages1 )?$slNo+COUNT-1:$totalPages1?> of <?php echo $totalPages1?>&nbsp;&nbsp;
							</td>
							<td colspan="3"> 
								<table cellpadding="0" cellspacing="0" align="right"><?php echo $paginationStr?></table>
							</td>
						</tr>
						
						<tr height="25"><td colspan="9">&nbsp;</td></tr>
						<tr> 
															<td height="20" align="right" colspan="5"  class=""><input type="hidden" name="subsCnt" value="<?php echo count($arrGetAll)?>"><b>With selected copy to</b></td>
															<td height="20" align="center"><select name="copy_id" class="textbox">
																	<option value="">Select a group</option>
																	<?php echo $objGroups->getOptions("group_id", "group_name", NULL, "group_status = '1'");?>
																</select></td>
															<td height="20" align="left"><input type="button" name="copy" value="Copy" class="button" style="width:55;height:18" onClick="return copySubs()"></td>
														  </tr>
														<tr style="display:none;"> 
															<td height="20" align="right" colspan="5"  class="titletext"><b>With selected move to</b> </td>
															<td height="20" align="center"><select name="move_id" class="textbox">
																	<option value="">Select a group</option>
																	<?php echo $objGroups->getOptions("group_id", "group_name", NULL, "group_status = '1'");?>
																</select></td>
															<td height="20" align="left"><input type="button" name="move" value="Move" class="button" style="width:55;height:18" onClick="return moveSubs()"></td>
														  </tr>
					  	
					  	
					  	<tr>
						
						
						
						
						
						
						
						
<?php } else {?>
						<tr height="22" class="row_even" align="center"><td colspan="9"><strong>No Records Found</strong></td></tr>
<?php } ?>					
					</table>
				</td>
			</tr>
		</table>
	</form>

<?php
	require_once("../include/footer.php");
	ob_end_flush();
?>
<script language="javascript">
	function paginagtionLink(pageNo){
		location.href='list_subscribers.php?pgNo='+pageNo;
	}
	
	function copySubs(){
		var checkedYes	= false;
		var chk;
		chk=document.getElementsByName('movecopy[]');		
				
		for (i =0;i<chk.length;i++){				
			if(chk[i].checked)
				checkedYes	= true;
		} 
		if(checkedYes == false ){
			alert("Please select a subscriber");
			return false;
		}
	
	 	document.frm.copy_id.value = trimSpaces(document.frm.copy_id.value);
	   	if(document.frm.copy_id.value==""){
	   		alert("Please select a group");
			document.frm.copy_id.focus();
			return false;	
	   	}
		document.frm.frmAction.value="addCopy";
		document.frm.submit();
	}
function moveSubs(){
	var checkedYes	= false;
		var chk;
		chk=document.getElementsByName('movecopy[]');		
				
		for (i =0;i<chk.length;i++){				
			if(chk[i].checked)
				checkedYes	= true;
		} 
		if(checkedYes == false ){
			alert("Please select a subscriber");
			return false;
		}


   document.frm.move_id.value = trimSpaces(document.frm.move_id.value);
   if(document.frm.move_id.value==""){
   		alert("Please select a group");
		document.frm.move_id.focus();
		return false;	
   }
   document.frm.frmAction.value="addMove";
   document.frm.submit();
}

function trimSpaces(stringValue) {
	// Checks the first occurance of spaces and removes them
	for(i = 0; i < stringValue.length; i++) {
		if(stringValue.charAt(i) != " ") {
			break;
		}
	}
	if(i > 0) {
		stringValue = stringValue.substring(i);
	}
	
	// Checks the last occurance of spaces and removes them
	strLength = stringValue.length - 1;
	for(i = strLength; i >= 0; i--) {
		if(stringValue.charAt(i) != " ") {
			break;
		}
	}
	if(i < strLength) {
		stringValue = stringValue.substring(0, i + 1);
	}
	
	// Returns the string after removing leading and trailing spaces.
	return stringValue;
}

</script>

<?php 
	function rightSideLinksCustomAction($arrayData,$id,$status,$pgNo=""){
	                 
		foreach($arrayData as $val){
		    $arrayId[]=$val['activityId'];
		    $arrayImage[$val['activityId']]=$val['linkImage'];
		    $arrayUrl[$val['activityId']]=$val['linkUrl'];
		}
	           
        if(in_array('3',$arrayId)){
            $image=$arrayImage['3'];
            $url=$arrayUrl['3']."?did=".$id."&pgNo=".$pgNo;
            echo  '<a href="'.$url.'" onclick="return window.confirm(\'Do you want to delete this Record ?\')"><img src="../images/'.$image.'" border="0"></a>&nbsp;&nbsp;&nbsp;&nbsp;';
            
        }
        
        if(in_array('4',$arrayId)){
             $image=$arrayImage['4'];
            $url=$arrayUrl['3']."?uid=".$id."&pgNo=".$pgNo;
            echo  '<a href="'.$url.'"><img src="../images/'.$image.'" border="0"></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
        }
        if(in_array('5',$arrayId)){
            $image=$arrayImage['5'];
            $url=$arrayUrl['5']."?sid=".$id."&status=".$status."&pgNo=".$pgNo;
          
           $active   = '<a href="'.$url.'"><img src="../images/active.gif" width="16" height="16" border=0></a>';
      $deactive  = '<a href="'.$url.'"><img src="../images/deactive.gif" width="16" height="16" border=0></a>';
            echo ($status=='1') ? $active : $deactive ;
        }
        
		if(in_array('7',$arrayId)){
			$image=$arrayImage['7'];
			$url=$arrayUrl['7']."?uid=".$id;
			echo  '&nbsp;&nbsp;&nbsp;&nbsp;<a href="'.$url.'"><img src="../images/'.$image.'" border="0"></a>';
		}
	                               
	}
?>













