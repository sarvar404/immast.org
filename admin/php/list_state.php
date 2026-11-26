<?php
	
	include("../include/header.php");
	$objLocation = new tblOp("locationMaster");
	

	/*************Starts - DELETE***************/
    if($_REQUEST['did']){   	
    	$res = $objLocation->getSingleField("locationId","parentId=".$_REQUEST['did']);
    	
    	if($res){
	    	header("location:list_state.php?pgNo=$pgNo&lid=$lid&linkId=$linkId&msg=Error - Cannot be Deleted. Record is being used somewhere.");
    		exit;
    	}
    	else{
	    	$objLocation->delete("locationId=".$_REQUEST['did']);    	    	
   	    	header("location:list_state.php?pgNo=$pgNo&lid=$lid&linkId=$linkId&msg=d");
   	    	exit;
    	}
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

			$objLocation->insert(array("location"=>$_POST['location_name'],"createdDate"=>date('Y-m-d H:i:s'),"createdBy"=>$_SESSION['userid'],"parentId"=>$_POST['h_country_id'],"isState"=>'1'));	
			header("location:list_state.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=".ADDED);
		}	
		else{
			header("location:list_state.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=Error - Location Already Exists");
			
		}	
	}
	
	#...... Update...
	if($_POST && $_POST['isEdit'])	
	{		
	
		$cond = "location = '".trim($_POST['location_name'])."' and locationId!=$uid";
		$res  = $objLocation -> getSingleField("location",$cond);
		
		if(!$res){
			$objLocation->update(array("location"=>$_POST['location_name']),"locationId=$uid");	
				header("location:list_state.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=".UPDATED);
		}	
		else{
				header("location:list_state.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=Error - Location Already Exists");	
		}		
	}

	if($_REQUEST['flag']){
               unset($_SESSION['search']);
               $pgNo	 = 1;
    }
        
        
	$_SESSION['search']['search_country_id']		= $_REQUEST['search_country_id'] ? $_REQUEST['search_country_id'] :  $_SESSION['search']['search_country_id'];
	
	$_SESSION['search']['pgNo']=$pgNo ? $pgNo : $_SESSION['search']['pgNo'];
	

	$from	 = $_SESSION['search']['pgNo'] * COUNT - COUNT;
	$sid	 = $_GET["sid"] ? $_GET["sid"] : "";
	$lid	 = $_GET["lid"] ? $_GET["lid"] : "";
	$urlPgNo = "<td><a href='javascript:void(0)' onclick='paginagtionLink({pgNo})' class=pagelink >{pgTxt}</a></td>";
	$slNo =$from+1;
	
	
	$cond="isState='1'";

	if($_SESSION['search']['search_country_id']){
		$cond.=" and parentId = ".$_SESSION['search']['search_country_id']."";	
	}
	
	

    $arrLocation   	= $objLocation->getLimit($from,COUNT,$cond,"location");
    $totalPages1 	= $objLocation->count($cond);   
    $totalPages  	= ceil($totalPages1/COUNT);
    $paginationStr 	= $objHospital->getPageLinkNew($_SESSION['search']['pgNo'], $totalPages, $urlPgNo, PAGE_SIZE);
	       
	
	pageTitle("List State");
	$data_rightLink=rightSideLinks();
	
	
	
	
?>
<script>
function countryReset(){
	 document.frmsearch.reset();
     location.href='list_state.php?flag=1';

}
</script>
<table width="95%" border="0"cellpadding="2" cellspacing="1" align="center" class="tbl_content">
<form name="frmsearch" action="" method="POST">
 <tr height="35" valign="middle">
	<td align="right" >Country&nbsp;</td><td>
	<input type="hidden" name="flag" value="1">
	<select name="search_country_id" id="search_country_id" class="textbox">
		<option value="">Select Country</option>
		<?php echo $objLocation->getOptions("locationId","location",$_SESSION['search']['search_country_id'],"parentId=0 and status='1'","location ASC");?>
	</select>
	
	</td><td><input type="image" src="../images/search.gif"></td><td><a href="javascript:void(0)" onclick="countryReset();"><img src="../images/reset2.jpg" border="0" ></a></td>
 </tr>
 </form>
</table>

<?php pageLinks1($linkId,$msg);?>


<table width="100%" border="0" cellpadding="2" align="center" cellspacing="0" height="300"> 
  <tr><td valign="top" align="center">
   <table width="95%" border="0" cellpadding="2" align="center" cellspacing="1" class="form_bg_content">
		<tr height="22" class="rowhead">
			<td width="4%"><strong>Sl#</strong></td>
			<td width="85%" colspan=3 nowrap="nowrap"><strong>State</strong></td>			
			<td  align="center" ><strong>Action</strong></td>
		</tr>
<?php
	
	if($arrLocation){
	
	foreach((array)$arrLocation as $key=>$val)
	{
	
	         
?>


		  <?php 
	if($uid<>$val['locationId'])	{				
?>
  <tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
    <td align="center"><?php echo ((COUNT*$_SESSION['search']['pgNo'])-COUNT+$key+1)?></td>
    <td colspan=3><?php echo $val['location']?></td>
    <td  align="center"><?php 

			rightSideLinksAction1($data_rightLink,$val['locationId'],$val['status'],$_SESSION['search']['pgNo'],$_REQUEST['state_locationId']);?></td>
   </tr>
  <?php } else { ?>
  <tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
    <form name="frmUserManagerUpdate" action="" method="post"  onsubmit="return checkLocationName(this)">
      <td>&nbsp;</td>
      <td colspan=3><input name="location_name" type="text" id="location_name" class="textbox" style="width:100%" value="<?php echo $val['location']?>"></td>
      <td colspan="4" align="center"><input type="image" src="../images/save2.jpg" id="add" value="Add"></td>
      <input type="hidden" name="isEdit" id="isEdit" value="1">
      
    </form>
  </tr>
  <?php	
  			}		   

		 	
	}	
	}
	if($uid ==""){		?>
  <tr class="row_even" height="22"><td colspan="5" ><table width="100%" border="0" cellpadding="2" align="center" cellspacing="0" id="div_location" style="display:none"> <tr>
    <form name="frmUserManagerAdd" action="" method="post" onsubmit="return checkLocationName(this)">
      <td align="center">&nbsp;</td>
      <td colspan="3"><input name="location_name" type="text" id="location_name" class="textbox" style="width:500px"></td>
      <td  align="center"><input type="image" src="../images/save2.jpg" id="add" value="Add"></td>
      <input type="hidden" name="isAdd" id="isAdd" value="1">
      <input type="hidden" name="h_country_id" id="h_country_id" value="">

    </form></tr></td></table>
  </tr>
  <?php }
		
	
	if($arrLocation){
?>			
		
		  <tr>
	                 <td colspan="2"></td><td align="right">Displaying <?php echo $slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages1 )?$slNo+COUNT-1:$totalPages1?> of <?php echo $totalPages1?>&nbsp;&nbsp;</td><td colspan="3"> <table cellpadding="0" cellspacing="0" align="right"><?php echo $paginationStr?></table></td>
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
	</table>
	</td></tr>
	
	</table>
	

	
	
	
<?php
	require_once("../include/footer.php");
	ob_end_flush();
?>
<script language="javascript">


function paginagtionLink(pageNo){
               location.href='list_state.php?pgNo='+pageNo+'&state_locationId=<?php echo $_REQUEST['state_locationId']?>&lid=<?php echo $lid?>&sid=<?php echo $sid?>&linkId=<?php echo $linkId?>';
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
	
	if(document.getElementById('search_country_id').value=="")
	{
		alert('Select Country');
		document.getElementById('search_country_id').focus();
		return false;
	}
	document.getElementById("h_country_id").value=document.getElementById("search_country_id").value;
	return true;

}
function funshowpanel(){
       document.getElementById('div_location').style.display="";
       document.getElementById('location_name').focus();
}	
</script>
