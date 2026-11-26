<?php
	define("COUNT", 25);
	include("../include/header.php");
	
	$objHospital =  new hospitals('hospitalMaster');
	$objSpeciality = new tblOp("specialityMaster");
	$objLocation = new tblOp("locationMaster");
	
	
	/*************Starts - DELETE***************/
    if($did){
    	
    	$arrGetRow1 =	$objHospital->getSingleField("group_status","hospitalId ='$did'");
    	if($arrGetRow1['group_status']==1){
    		header("location:list_hospitals.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=Cannot be deleted since Group Hospital");
    	}
    	else{    	
			$arrGetRow =	$objHospital->getSingleField("image","hospitalId ='$did'");
			if($arrGetRow['image']){
				$path = DIR_ROOT."uploaded_files/hospitals/".$arrGetRow['image'];
				unlink($path);		
			}	
			$objHospital->delete("hospitalId=".$did);    	
			
			header("location:list_hospitals.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=".DELETED);
    	}
    }
	/**************Endss - DELETE***************/
	
	/*************Starts - UPDATE***************/
	if($_REQUEST['sid']){
		$status = ($_GET['status']=='1') ? '0' : '1';
		$objHospital->update(array("status"=>$status),"hospitalId=".$_REQUEST['sid']);
		//header("location:list_hospitals.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=".STATUS);
	}
	/**************Ends - UPDATE***************/
	
	
	/*************Starts - GROUP STATUS UPDATE***************/
	if($gid<>""){
		$objHospital->updateField(array("group_status"=>'0'),"");
		$objHospital->updateField(array("group_status"=>'1'),"hospitalId=".$gid);
		header("location:list_hospitals.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=Group ".STATUS);
	}
	/**************Ends -  GROUP STATUS UPDATE***************/
	
    if($_POST && $_POST['isPriority']){
		$ids	= $_POST["hospId"];
		$priority = $_POST["priority"];
		$getsize  = count($_POST["hospId"]);
		for($i=0; $i<$getsize; $i++){
			if(number_format($priority[$i])){
				$objError = $objHospital->updateField(array("priority" => "$priority[$i]"), "hospitalId = '$ids[$i]'");
			}		
		}
		header("location:list_hospitals.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=".UPDATED);
	}	

	if($_REQUEST['flag']){
               unset($_SESSION['search']);
               $pgNo	 = 1;
        }

    $_SESSION['search']['search_locationId']		= $_REQUEST['search_locationId'] ? $_REQUEST['search_locationId'] : $_SESSION['search']['search_locationId'];
    
    $_SESSION['search']['search_stateId']			= $_REQUEST['search_stateId'] ? $_REQUEST['search_stateId'] : $_SESSION['search']['search_stateId'];
                        
    $_SESSION['search']['search_countryId']		= $_REQUEST['search_countryId'] ? $_REQUEST['search_countryId'] : $_SESSION['search']['search_countryId'];
	
	$_SESSION['search']['speciality_id']	= $_REQUEST['speciality_id'] ? $_REQUEST['speciality_id'] : $_SESSION['search']['speciality_id'];
	
	$_SESSION['search']['hospital_name']	= $_REQUEST['hospital_name'] ? $_REQUEST['hospital_name'] :  $_SESSION['search']['hospital_name'];
	
	$_SESSION['search']['pgNo']=$pgNo ? $pgNo : $_SESSION['search']['pgNo'];
	
	//$pgNo	 = $_POST['sPgNo']?1:($_GET["pgNo"] ? $_GET["pgNo"] : 1);
	
	$from	 = $_SESSION['search']['pgNo'] * COUNT - COUNT;	
	$sid	 = $_GET["sid"] ? $_GET["sid"] : "";
	$lid	 = $_GET["lid"] ? $_GET["lid"] : "";
	$urlPgNo = "<td><a href='javascript:void(0)' onclick='paginagtionLink({pgNo})' class=pagelink >{pgTxt}</a></td>";
	$slNo =$from+1;
	
	
	$cond="1";
	
	
	if($_SESSION['search']['search_locationId']){
		$cond.=" and hm.locationId={$_SESSION['search']['search_locationId']}";	
	}
	else if($_SESSION['search']['search_stateId']){
		$locArr = $objLocation->getFields("locationId","parentId={$_SESSION['search']['search_stateId']}");
		$locationArr="";
		$con1="";
		if($locArr){
			for($i=0;$i<count($locArr);$i++){				
				$locationArr.=$locArr[$i]['locationId'];
				if($i<count($locArr)-1){
					$locationArr.=",";
				}
		
			}

			$cond.=" and hm.locationId in ($locationArr)";	
		}
		if($con1="")
			$cond.=" and 0";
	}
	else if($_SESSION['search']['search_countryId']){
		$stateArr = $objLocation->getFields("locationId","parentId={$_SESSION['search']['search_countryId']}");

		$locationArr="";
		$con1="";
		if($stateArr){
			for($j=0;$j<count($stateArr);$j++){				
				$locArr = $objLocation->getFields("locationId","parentId={$stateArr[$j]['locationId']}");

				if($locArr){
					$con1=1;
					for($i=0;$i<count($locArr);$i++){				
						$locationArr.=$locArr[$i]['locationId'].",";
						
		
					}

					
				}
			}
		
			$locationArr = substr($locationArr,0,strlen($locationArr)-1);

			if($con1==1)
				$cond.=" and hm.locationId in ($locationArr)";	
		}
		if($con1=="")
			$cond.=" and 0";
	}

	
	
	if($_SESSION['search']['speciality_id']){
		$cond.=" and hs.specialityId={$_SESSION['search']['speciality_id']}";	
	}
	
	if($_SESSION['search']['hospital_name']){
		$cond.=" and hm.hospitalName like '".$_SESSION['search']['hospital_name']."%'";	
	}
	
	if($_SESSION['role_id']!=1){	      
	   $cond.=" and hm.hospitalId={$_SESSION['hospitalId']}";     
	     
	}
	

	
    $arrHospital   	= $objHospital->get_hospital_details_listing($cond,$from,COUNT);
    $totalPages1 	= $objHospital->get_hospital_details_listing_count($cond);   
    $totalPages  	= ceil($totalPages1/COUNT);
    $paginationStr 	= $objHospital->getPageLinkNew($_SESSION['search']['pgNo'], $totalPages, $urlPgNo, PAGE_SIZE);
	       
	
	pageTitle("List Hospitals");
	$data_rightLink=rightSideLinks();
	
	
	if($msg)
	require_once("../../include/message_area.php");
	
?>
<script language="JavaScript" type="text/JavaScript" src="../scripts/jquery.js"></script>
<form name="frmsearch" action="" method="POST">

<table width="95%" border="0" cellpadding="2" cellspacing="1" align="center" class="tbl_content">
 <tr height="35" valign="middle">
	<td align="right" >Country&nbsp;</td><td>
	
	<select name="search_countryId"  id="search_countryId" class="textbox" style="width:120px" onchange="getState(this.value)">
		<option value="">Select Country</option>
		<?php echo $objLocation->getOptions("locationId","location",$_SESSION['search']['search_countryId'],"parentId=0 and isState='0'","location ASC");?>
	</select>
	
	
	</td>
	<td align="right" >State&nbsp;</td><td>
	<select name="search_stateId" <?php echo $_SESSION['search']['search_countryId']?"":"disabled"?>  id="search_stateId" class="textbox" style="width:120px" onchange="getLocation(this.value)">
		<option value="">Select State</option>
		<?php echo $objLocation->getOptions("locationId","location",$_SESSION['search']['search_stateId'],"parentId={$_SESSION['search']['search_countryId']}","location ASC");?>
	</select>
	</td>
	<td align="right" >Location&nbsp;</td><td>
	<input type="hidden" name="flag" value="1">
	<select name="search_locationId" <?php echo $_SESSION['search']['search_stateId']?"":"disabled"?> id="search_locationId" class="textbox" style="width:120px">
		<option value="">Select Location</option>
		<?php echo $objLocation->getOptions("locationId","location",$_SESSION['search']['search_locationId'],"parentId={$_SESSION['search']['search_stateId']}","location ASC");?>
	</select>
	</td><td>&nbsp;</td>
 </tr>
 
 <tr height="35" valign="middle">

	<td align="right" >Speciality&nbsp;</td><td>
	<div style="padding:0px;width:130px;overflow:hidden;">
	<select name="speciality_id" id="speciality_id" class="textbox" onBlur="this.className='textbox';" onMouseDown="this.className='ctrDropDownClick';" onChange="this.className='textbox';">
	<option value="">Select Speciality</option>
	<?php echo $objSpeciality->getOptions("specialityId","speciality",$_SESSION['search']['speciality_id'],"","speciality ASC");?>
	</select></div>
	</td>
	<td align="right" >Name&nbsp;</td><td>
	<input type="hidden" name="flag" value="1">
	<input type="text" name="hospital_name" id="hospital_name" class="textbox" style="width:160px" value="<?php echo $_SESSION['search']['hospital_name']?>">
	</td>
	
	
	<td><input type="image" src="../images/search.gif"></td><td><a href="javascript:void(0)" onclick="hospitalReset();"><img src="../images/reset2.jpg" border="0" ></a></td>
 </tr>	
 

</table>
</form>
<?php pageLinks($linkId);?>

<script>
function hospitalReset(){
	/*document.getElementById('hospital_name').value="";
	document.getElementById('speciality_id').value="";
	document.getElementById('locationId').value="";
	document.frmsearch.submit()*/
	 document.frmsearch.reset();
     location.href='list_hospitals.php?flag=1';

}
</script>

<table width="100%" border="0" cellpadding="2" align="center" cellspacing="0" height="300"> 
<form action="" method="post" name="frm">
  <tr><td valign="top" align="center">
   <table width="95%" border="0" cellpadding="2" align="center" cellspacing="1" class="form_bg_content">
		<tr height="22" class="rowhead">
			<td width="4%"><strong>Sl#</strong></td>
			<td width="6%"><strong>Priority</strong></td>
			<td width="28%"><strong>Name </strong></td>
			<td width="20%" nowrap="nowrap"><strong>Location</strong></td>
			<td width="20%" nowrap="nowrap"><strong>Phone</strong></td>
			<?php if($data_rightLink){ ?>
			<td width="22%" align="center"><strong>Action</strong></td>
			<?php  } ?>
		</tr>
<?php
	
	if($arrHospital){
	
	foreach($arrHospital as $key=>$val)
	{if($val['hospitalId'])					
	{
	
	         
?>

		<tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
			<td align="center"><?php echo ((COUNT*$_SESSION['search']['pgNo'])-COUNT+$key+1)?><input  name="hospId[]" align="right" type="hidden" value="<?php echo $val['hospitalId']?>" ></td>
			<td align="center"><input  name="priority[]" align="right" type="text" class="textbox" value="<?php echo $val['priority']?>" style="width:20px;"></td>
			<td><?php echo $val['hospitalName'];?></td>
			<td nowrap="nowrap" valign="top"><?php echo $val['location']?></td>
			<td nowrap="nowrap" valign="top"><?php echo $val['phone']?></td>
			<?php if($data_rightLink){ ?>
			<td align="center" valign="top">
			<?php 

			rightSideLinksAction($data_rightLink,$val['hospitalId'],$val['status'],$_SESSION['search']['pgNo']);
			?>
			
			</td>
			<?php  }?>
		   </tr>
<?php
		} 	
	}		
	}
	if($arrHospital){
?>			
		
		  <tr>
	                 <td colspan="2"><input  type="image" src="../images/priority.gif" name="submit"  ></td><td align="right">Displaying <?php echo $slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages1 )?$slNo+COUNT-1:$totalPages1?> of <?php echo $totalPages1?>&nbsp;&nbsp;</td><td colspan="3"> <table cellpadding="0" cellspacing="0" align="right"><?php echo $paginationStr?></table></td>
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
	
               location.href='list_hospitals.php?pgNo='+pageNo;
}
var $JQ_Obj = jQuery.noConflict();

function getState(id){

//STATE FILTERING
	if(id!=""){
			$JQ_Obj.ajax({
				url: "ajaxCommon.php",
				type:'POST',
				data: "action=STATE_COMBO&id=" + id,
				cache: false,
				success: function(html){	
					$JQ_Obj("#search_stateId").html(html);
					$JQ_Obj("#search_stateId").attr('disabled', false);		
				}
			})
	}else{
		$JQ_Obj("#search_stateId").attr('disabled', true);				
		$JQ_Obj("#search_stateId").val('');	
		$JQ_Obj("#search_locationId").attr('disabled', true);				
		$JQ_Obj("#search_locationId").val('');		
	}
}


function getLocation(id){

//STATE FILTERING
	if(id!=""){
			$JQ_Obj.ajax({
				url: "ajaxCommon.php",
				type:'POST',
				data: "action=LOCATION_COMBO&id=" + id,
				cache: false,
				success: function(html){	
					$JQ_Obj("#search_locationId").html(html);
					$JQ_Obj("#search_locationId").attr('disabled', false);		
				}
			})
	}else{
		$JQ_Obj("#search_locationId").attr('disabled', true);				
		$JQ_Obj("#search_locationId").val('');		
	}
}
</script>
