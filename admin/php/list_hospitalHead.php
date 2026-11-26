<?php
	define("COUNT", 25);
	include("../include/header.php");
	include("../../class/hospital_head.php");
	
	$objhospital_head 		= new hospital_head('hospital_head');
	$objHospital 	= new hospitals("hospitalMaster");
	
	
	/*************Starts - DELETE***************/
    if($_REQUEST['did']){
    	
    	$arrGetRow =	$objhospital_head->getSingleField("image","head_id ='{$_REQUEST['did']}'");
    	if($arrGetRow['image']){
			$path = DIR_ROOT."uploaded_files/banners/".$arrGetRow['image'];
			unlink($path);		
		}	
    	$objhospital_head->delete("head_id=".$_REQUEST['did']);    	
    	
    	header("location:list_hospitalHead.php?pgNo=$pgNo&lid=$lid&linkId=$linkId&msg=d");
    }
	/**************Endss - DELETE***************/
	
	/*************Starts - UPDATE***************/
	if($_REQUEST['sid']){
		$status = ($_GET['status']=='1') ? '0' : '1';
		$objhospital_head->updateField(array("status"=>$status),"head_id=".$_REQUEST['sid']);
		$msg="s";
	}
	/**************Ends - UPDATE***************/
    if($_POST && $_POST['isPriority']){
    
		$ids		= $_POST["head_id"];
		$priority 	= $_POST["priority"];
		$getsize  	= count($_POST["head_id"]);
		for($i=0; $i<$getsize; $i++){
			if(number_format($priority[$i])){
				$objError = $objhospital_head->updateField(array("priority" => "$priority[$i]"), "head_id = '$ids[$i]'");
			}		
		}
		header("location:list_hospitalHead.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=Priority ".UPDATED);
	}	

	if($_REQUEST['flag']){
               unset($_SESSION['search']);
               $pgNo	 = 1;
               $msg="";
        }

		$_SESSION['search']['searchHospitalId']=$_REQUEST['searchHospitalId'] ? $_REQUEST['searchHospitalId'] :  $_SESSION['search']['searchHospitalId'];
		
	
             
        $_SESSION['search']['pgNo']=$pgNo ? $pgNo : $_SESSION['search']['pgNo'];

	
	$from	 = $_SESSION['search']['pgNo'] * COUNT - COUNT;
	$sid	 = $_GET["sid"] ? $_GET["sid"] : "";
	$lid	 = $_GET["lid"] ? $_GET["lid"] : "";
	$urlPgNo = "<td><a href='javascript:void(0)' onclick='paginagtionLink({pgNo})' class=pagelink >{pgTxt}</a></td>";
	$slNo =$from+1;
	
	
	$cond=1;
	if($_SESSION['search']['searchHospitalId']){
		$cond.=" and h.hospitalId={$_SESSION['search']['searchHospitalId']}";	
	}
	
	
	
	
	
    $arrBanner   	= $objhospital_head->getAllJoint($cond);
   
         
	
	pageTitle("List Hospital Heads");
	$data_rightLink=rightSideLinks();
	
	
	

?>
<script language="javascript" type="text/javascript" src="../scripts/ViewImage.js"></script>
<link href="../../scripts/ViewImage.css" rel="stylesheet" type="text/css">
<DIV id=preview_div style="DISPLAY: none; Z-INDEX: 110; POSITION: absolute"></DIV>	



<table width="95%" border="0"cellpadding="2" cellspacing="1" align="center" class="tbl_content">
<form name="frmsearch" action="" method="POST">
 <tr height="35" valign="middle">
 	
	<?php
	 if($_SESSION['role_id']==1){
	        $hospitalData=$objHospital->getOptions("hospitalId","hospitalName",$_SESSION['search']['searchHospitalId'],"status='1' and group_status='0'","priority,hospitalName ASC");
	 }
	 else{
	        $hospitalData=$objHospital->assignedHospitals("hospitalId","hospitalName",$_SESSION['search']['searchHospitalId'],"h.group_status='0' and h.status='1' and ur.userId='{$_SESSION['userid']}'","priority,hospitalName ASC");
	 }
           
	?>
	<td align="right" >Hospital&nbsp;</td><td>
	<div style="padding:0px;width:130px;overflow:hidden;">
	<select name="searchHospitalId" id="searchHospitalId" class="textbox" onBlur="this.className='textbox';" onMouseDown="this.className='ctrDropDownClick';" onChange="this.className='textbox';">
		
		<option value="">Select </option>
		<?php echo $hospitalData?>
	</select>
	</div>
	</td>
	<input type="hidden" name="flag" value="1" >
	<td><input type="image" src="../images/search.gif"></td><td><a href="javascript:void(0)" onclick="hospitalReset();"><img src="../images/reset2.jpg" border="0" ></a></td><td width="80%"></td>
 </tr>
 
</form>
</table>

<?php pageLinks($linkId,$msg);?>

<script>
function hospitalReset(){
	document.frmsearch.reset();
    location.href='list_hospitalHead.php?flag=1';

}
</script>

<table width="100%" border="0" cellpadding="2" align="center" cellspacing="0" height="300"> 
<form action="" method="post" name="frm">
  <tr><td valign="top" align="center">
   <table width="95%" border="0" cellpadding="2" align="center" cellspacing="1" class="form_bg_content">
		<tr height="22" class="rowhead">
			<td width="4%"><strong>Sl#</strong></td>
			
			<td width="60%"><strong>Title</strong></td>
			<td width="60%"><strong>Designation</strong></td>
			
			<?php if($data_rightLink){ ?>
			<td  align="center"><strong>Action</strong></td>
			<?php  } ?>
		</tr>
<?php
	
	if($arrBanner){
	
	foreach($arrBanner as $key=>$val)
	{
	
	         
?>

		<tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
			<td align="center"><?php echo ((COUNT*$_SESSION['search']['pgNo'])-COUNT+$key+1)?><input  name="head_id[]" align="right" type="hidden" value="<?php echo $val['head_id']?>" ></td>		
			
			<td><?php echo $val['name'];?></td>
			<td><?php echo $val['designation'];?></td>
			
			<?php if($data_rightLink){ ?>
			<td align="center">
			<?php 

			rightSideLinksAction($data_rightLink,$val['head_id'],$val['status'],$_SESSION['search']['pgNo']);?>
			
			</td>
			<?php  } ?>
		   </tr>
<?php
		 	
	}		
	}
	if($arrBanner){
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
	
               location.href='list_hospitalHead.php?pgNo='+pageNo;
}
</script>
