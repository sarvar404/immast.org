<?php
/***************************************************************************
	//Company	       	: <netBios Technologies>
	//Site 				: craftivf.com
	//Page 	         	: Register Details.
	//Created By     	: Jasmin S
	//Created On    	: 30-oct-2009
	
*****************************************************************************/

require("../include/header.php");
$objContact		= new tblOp("patientMaster");


if($_REQUEST['flag']){
		unset($_SESSION['search']);
		$pgNo	 = $_GET["pgNo"] ? $_GET["pgNo"] : 1;
}
	
	$_SESSION['search']['name']=$_REQUEST['name'] ? $_REQUEST['name'] : $_SESSION['search']['name'];
        
        $_SESSION['search']['pgNo']=$pgNo ? $pgNo : $_SESSION['search']['pgNo'];
        $_SESSION['search']['searchHospitalId']=$_REQUEST['searchHospitalId'] ? $_REQUEST['searchHospitalId'] :  $_SESSION['search']['searchHospitalId'];
        
		if($_SESSION['search']['searchHospitalId']){
		       $condition=" 1 AND hospitalId='{$_SESSION['search']['searchHospitalId']}' ";	
	        }       
		$condition=" 1 AND hospitalId='{$_SESSION['hospitalId']}' ";
	
		if($_SESSION['search']['name']){
		//$_GET["pgNo"]=1;
			$condition .=" AND name LIKE '".$_SESSION['search']['name']."%'";	
		}



$from		= 	$_SESSION['search']['pgNo'] * COUNT - COUNT;
$urlPgNo = "<td><a href='javascript:void(0)' onclick='paginagtionLink({pgNo})' class=pagelink >{pgTxt}</a></td>";
$slNo =$from+1;

#..Delete..#

if($did)	
	$objContact->delete("userId = ".$did);
	
	
if ($_REQUEST['sid']){
	$status			= ($_GET["status"] == "1") ? "0" : "1";
	$objError		= $objContact->update(array('status' => $status), "userId = '{$_REQUEST['sid']}'");
}	
	
	
	
	
	$arrData 	= 	$objContact->getLimit($from, COUNT,$condition,'userId DESC');	
	$totalPages1	= 	$objContact->count($condition); 
	$totalPages	= 	ceil($totalPages1/COUNT);
	 $paginationStr 	= $objContact->getPageLinkNew($_SESSION['search']['pgNo'], $totalPages, $urlPgNo,COUNT);

	pageTitle("PATIENT MASTER");
	$data_rightLink=rightSideLinks();
	
?>
	<table width="95%" border="0" cellpadding="2" cellspacing="1" align="center" class="tbl_content">
		<form name="frmspecialitysearch" action="" method="GET">
		<input type="hidden" name="flag" value="1" class="textbox" style="width:180px">
			<tr height="35" valign="middle">
				
				<?php
				 /*if($_SESSION['role_id']==1){
						$hospitalData=$objHospital->getOptions("hospitalId","hospitalName",$_SESSION['search']['searchHospitalId'],"status='1'","priority,hospitalName ASC");
				 }
				 else{
						$hospitalData=$objHospital->assignedHospitals("hospitalId","hospitalName",$_SESSION['search']['searchHospitalId'],"h.status='1' and ur.userId='{$_SESSION['userid']}'","priority,hospitalName ASC");
				 }
				*/	   
				?>
				<!--<td align="right" >Hospital&nbsp;</td><td>
					<div style="padding:0px;width:130px;overflow:hidden;">
					<select name="searchHospitalId" id="hospitalId" class="textbox" onBlur="this.className='textbox';" onMouseDown="this.className='ctrDropDownClick';" onChange="this.className='textbox';">
						<option value="">Select</option>
						<?php echo $hospitalData?>
					</select>
					</div>
				</td>-->
				<td align="left" width="50%">Name&nbsp;<!--</td><td>-->
				<input type="text" name="name" id="photo_search" class="textbox" style="width:250px" value="<?php echo $_REQUEST['photo_search']?>">
				</td>
				<td align="left" width="5%">
				<input type="image" src="../images/search.gif"></td>
				<td width="5%"><a href="javascript:void(0)" onclick="resetSearch();">
				<img src="../images/reset2.jpg" border="0" ></a></td><td>&nbsp;</td>
			</tr>
			</form>
		</table>
<?php
pageLinks($linkId);
if($arrData<>""){

?>
<table width="95%" border="0" cellspacing="1" align="center" cellpadding="1" class="form_bg_content">
	<tr class="rowhead" height="22">
		<td width="6%"  height="22"align="center">#SL</td>
		<td width="25%" height="22">Name</td>
		
		<td width="34%" height="22">Email</td>
		<?php if($data_rightLink){ ?>
		<td colspan="2" height="22" align="center">Action</td>
		<?php  } ?>
	</tr>
<?php

foreach($arrData as $key => $val){
	if($val['userId'] <> ""){
?>
	<tr height="2" <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
		<td align="center"><?php echo ((COUNT*$_SESSION['search']['pgNo'])-COUNT+ ++$i)?></td>
		<td width="25%" height="22" align="left">&nbsp;<?php echo $val['name']?></td>
		
		<td align="left" height="22">&nbsp;<?php echo $val['email']?></td>
		<?php if($data_rightLink){ ?>
		<td width="18%" height="22" align="center"><?php rightSideLinksAction($data_rightLink,$val['userId'],$val['status']);?></td>
		<?php  } ?>
	</tr>
<?php
	}
}
?>

</table>
 <table width="95%" border="0" cellpadding="2" align="center" cellspacing="1" class="form_bg_content">
	 <tr >
	                 <td colspan="2"></td><td align="right">Displaying <?php echo $slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages1 )?$slNo+COUNT-1:$totalPages1?> of <?php echo $totalPages1?>&nbsp;&nbsp;</td><td colspan="3"> <table cellpadding="0" cellspacing="0" align="right"><?php echo $paginationStr?></table></td>
	        </tr>
	
	</table>

<?php }
else{?>
<table width="95%" border="0" cellspacing="1" align="center" cellpadding="1" class="form_bg_content">
	<tr><td align="center" class="errortext">No Data Found</td></tr></table>
	<?php } ?>


<?php
require("../include/footer.php");
?>
<script>
function resetSearch(){
        document.frmspecialitysearch.reset();
        location.href='list_patient.php?flag=1';
}
function paginagtionLink(pageNo){
	
               location.href='list_patient.php?pgNo='+pageNo;
}
</script>
