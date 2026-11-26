<?php
	
	include("../include/header.php");
	$objLocation = new tblOp("locationMaster");
	define("COUNT",25);

	/*************Starts - DELETE***************/
    if($_REQUEST['did']){    	
    	$objLocation->delete("locationId=".$_REQUEST['did']);    	
    	header("location:list_location.php?pgNo=$pgNo&lid=$lid&linkId=$linkId&msg=d");
    }
	/**************Endss - DELETE***************/
	
	/*************Starts - UPDATE***************/
	if($_REQUEST['sid']){	
		
		$status = ($_GET['status']=='1') ? '0' : '1';
		$objLocation->updateField(array("status"=>$status),"locationId=".$_REQUEST['sid']);
		$msg="s";
	}
	/**************Ends - UPDATE***************/
	
	if($_POST && $_POST['isAdd']){
		$cond = "location = '".trim($_POST['location_name'])."' ";
		$res  = $objLocation -> getSingleField("location",$cond);
		
		
		if(!$res){
			$objLocation->insert(array("location"=>$_POST['location_name'],"createdDate"=>date('Y-m-d H:i:s'),"createdBy"=>$_SESSION['userid'],"parentId"=>$_REQUEST['h_stateId']));	
			header("location:list_location.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=".ADDED);
		}	
		else{
			header("location:list_location.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=Error - Location Already Exists");
			
		}	
	}
	
	#...... Update...
	if($_POST && $_POST['isEdit'])	
	{
		
		$objLocation->update(array("location"=>$_POST['location_name']),"locationId=$uid");
		$cond = "location = '".trim($_POST['location_name'])."' and locationId!=$uid";
		$res  = $objLocation -> getSingleField("location",$cond);
		
		if(!$res){
			$objLocation->update(array("location"=>$_POST['location_name'],"parentId"=>$_REQUEST['h_stateId']),"locationId=$uid");	
				header("location:list_location.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=".UPDATED);
		}	
		else{
				header("location:list_location.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=Error - Location Already Exists");	
		}		
	}



	if($_REQUEST['flag']){
               unset($_SESSION['search']);
               $pgNo	 = 1;
        }
     
      
        
    $_SESSION['search']['search_countryId']		= $_REQUEST['h_countryId']?$_REQUEST['h_countryId']:($_REQUEST['search_countryId'] ? $_REQUEST['search_countryId'] :  $_SESSION['search']['search_countryId']);    
    
	$_SESSION['search']['search_stateId']		= $_REQUEST['h_stateId']?$_REQUEST['h_stateId']:($_REQUEST['search_stateId'] ? $_REQUEST['search_stateId'] :  $_SESSION['search']['search_stateId']);
	
	$_SESSION['search']['pgNo']=$pgNo ? $pgNo : $_SESSION['search']['pgNo'];
	
	if($uid){
		$stateIdArr 	= $objLocation->getSingleField("parentId","locationId=$uid");
		$countryIdArr 	= $objLocation->getSingleField("parentId","locationId={$stateIdArr['parentId']}");

		$_SESSION['search']['search_countryId'] = $countryIdArr['parentId'];
		$_SESSION['search']['search_stateId'] 	= $stateIdArr['parentId'];
	}	


	$from	 = $_SESSION['search']['pgNo'] * COUNT - COUNT;
	$sid	 = $_GET["sid"] ? $_GET["sid"] : "";
	$lid	 = $_GET["lid"] ? $_GET["lid"] : "";
	$urlPgNo = "<td><a href='javascript:void(0)' onclick='paginagtionLink({pgNo})' class=pagelink >{pgTxt}</a></td>";
	$slNo =$from+1;
	
	
	$cond="parentId!=0 and isState!='1'";
	if($_SESSION['search']['search_stateId']){
		$cond.=" and parentId={$_SESSION['search']['search_stateId']}";	
	}

    $arrLocation   	= $objLocation->getLimit($from,COUNT,$cond,"location");
    $totalPages1 	= $objLocation->count($cond);   
    $totalPages  	= ceil($totalPages1/COUNT);
    $paginationStr 	= $objHospital->getPageLinkNew($_SESSION['search']['pgNo'], $totalPages, $urlPgNo, PAGE_SIZE);
	       
	
	pageTitle("List Location");
	$data_rightLink=rightSideLinks();
	
	
	
	
	
?>
<script language="JavaScript" type="text/JavaScript" src="../scripts/jquery.js"></script>

<table width="95%" border="0"cellpadding="2" cellspacing="1" align="center" class="tbl_content">
<form name="frmsearch" action="" method="POST">
 <tr height="35" valign="middle">
 	<td align="right" >Country&nbsp;</td><td>
	<input type="hidden" name="flag" value="1">
	<select name="search_countryId"  id="search_countryId" class="textbox" style="width:120px" onchange="getState(this.value)">
		<option value="">Select Country</option>
		<?php echo $objLocation->getOptions("locationId","location",$_SESSION['search']['search_countryId'],"parentId=0 and isState='0' and status='1'","location ASC");?>
	</select>
	</td>
	<td align="right" >State&nbsp;</td>
	<td>

	<select name="search_stateId" id="search_stateId" <?php echo $_SESSION['search']['search_stateId']?"":"disabled"?>  class="textbox" style="width:120px">
		<option value="">Select State</option>
		<?php echo $objLocation->getOptions("locationId","location",$_SESSION['search']['search_stateId'],"parentId='{$_SESSION['search']['search_countryId']}' and status='1'","location ASC");?>
	</select>

	</td>
	</td><td><input type="image" src="../images/search.gif"></td><td><a href="javascript:void(0)" onclick="locationReset();"><img src="../images/reset2.jpg" border="0" ></a></td><td width="80%"></td>
	
 </tr>
 </form>
</table>

<?php pageLinks1($linkId,$msg);?>


<table width="100%" border="0" cellpadding="2" align="center" cellspacing="0" height="300"> 
  <tr><td valign="top" align="center">
   <table width="95%" border="0" cellpadding="2" align="center" cellspacing="1" class="form_bg_content">
		<tr height="22" class="rowhead">
			<td width="4%"><strong>Sl#</strong></td>
			<td width="85%"  nowrap="nowrap"><strong>Location</strong></td>			
			<?php if($data_rightLink){ ?>
			<td  align="center" ><strong>Action</strong></td>
			<?php  } ?>
		</tr>
<?php
	
	if($arrLocation){
	
	foreach($arrLocation as $key=>$val)
	{
	
	         
?>

	<!--	<tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
			<td align="center"><?php echo ((COUNT*$pgNo)-COUNT+$key+1)?><input  name="locationId[]" align="right" type="hidden" value="<?php echo $val['locationId']?>" ></td>
			
			<td nowrap="nowrap" colspan=3><?php echo $val['location']?></td>
			
			<td align="center" >
			<?php 

			rightSideLinksAction($data_rightLink,$val['locationId'],$val['status'],$pgNo);?>
			
			</td>
		   </tr> -->
		  <?php 
	if($uid<>$val['locationId'])	{				
?>
  <tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
    <td align="center"><?php echo ((COUNT*$_SESSION['search']['pgNo'])-COUNT+$key+1)?></td>
    <td ><?php echo $val['location']?></td>
    <?php if($data_rightLink){ ?>
    <td  align="center"><?php 

			rightSideLinksAction1($data_rightLink,$val['locationId'],$val['status'],$_SESSION['search']['pgNo'],$_REQUEST['state_locationId']);?></td>
			<?php  } ?>
   </tr>
  <?php } else { ?>
  <tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
    <form name="frmUserManagerUpdate" action="" method="post"  onsubmit="return checkLocationName(this)">
      <td></td>
      <td ><input name="location_name" type="text" id="location_name" class="textbox" style="width:100%" value="<?php echo $val['location']?>"></td>
      <td  align="center"><input type="image" src="../images/save2.jpg" id="add" value="Add"></td>
      <input type="hidden" name="isEdit" id="isEdit" value="1">
      <input type="hidden" name="h_stateId" id="h_stateId" value="<?php echo $_SESSION['search']['search_stateId']?>">
      <input type="hidden" name="h_countryId" id="h_countryId" value="<?php echo $_SESSION['search']['search_countryId']?>">

      
    </form>
  </tr>
  <?php	
  			}		   

		 	
	}	
	}
	if($uid ==""){		?>
  <tr class="row_even" height="22"><td colspan="3" ><table width="100%" border="0" cellpadding="2" align="center" cellspacing="0" id="div_location" style="display:none"> <tr>
    <form name="frmUserManagerAdd" action="" method="post" onsubmit="return checkLocationName(this)">
     <td></td>
      <td ><input name="location_name" type="text" id="location_name" class="textbox" style="width:500px"></td>
      <td  align="center"><input type="image" src="../images/save2.jpg" id="add" value="Add"></td>
      <input type="hidden" name="isAdd" id="isAdd" value="1">
      <input type="hidden" name="h_stateId" id="h_stateId" value="<?php echo $_SESSION['search']['search_stateId']?>">
      <input type="hidden" name="h_countryId" id="h_countryId" value="<?php echo $_SESSION['search']['search_countryId']?>">
    </td></tr></form></table>
  </tr>
  <?php }
		
	
	if($arrLocation){
?>			
		
		  <tr>
	               <td></td><td align="right" >Displaying <?php echo $slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages1 )?$slNo+COUNT-1:$totalPages1?> of <?php echo $totalPages1?>&nbsp;&nbsp;</td><td > <table cellpadding="0" cellspacing="0" align="right"><?php echo $paginationStr?></table></td>
	        </tr>
<?php
}
else{
?>
<tr>
	                 <td colspan="3" align="center">No records found!</td>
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
               location.href='list_location.php?pgNo='+pageNo+'&state_locationId=<?php echo $_REQUEST['state_locationId']?>&lid=<?php echo $lid?>&sid=<?php echo $sid?>&linkId=<?php echo $linkId?>';
}


function submitState(id){
	document.frmsearch.submit();	
}
</script>



<script>
function checkLocationName(objForm)
{
	
	if(document.getElementById('location_name').value=="")
	{
		alert('Enter Location Name');
		document.getElementById('location_name').focus();
		return false;
	}
	

	if($JQ_Obj("#search_stateId").val()=="" || $JQ_Obj("#search_stateId").attr("disabled"))
	{
		alert('Select a State');		
		document.getElementById('search_stateId').focus();
		return false;
	}
	
	document.getElementById("h_countryId").value=document.getElementById("search_countryId").value;
	document.getElementById("h_stateId").value=document.getElementById("search_stateId").value;
	
	
	return true;

}
function funshowpanel(){
       document.getElementById('div_location').style.display="";
       document.getElementById('location_name').focus();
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
	}
}

function locationReset(){
	 document.frmsearch.reset();
     location.href='list_location.php?flag=1';
}
</script>
