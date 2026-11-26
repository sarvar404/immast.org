<?php

	include("../include/header.php");
	include("../../class/doctors.php");
	
	$objDoctors =  new doctors('doctors');
	$objSpeciality = new tblOp("specialityMaster");
	$objHospital = new hospitals("hospitalMaster"); 
	$objUserRights = new hospitals("userRights"); 
	
	
	if($_REQUEST['did'])
	        {$objDoctors->delete("doctor_id=".$_REQUEST['did']);
	        header("location:list_doctors.php?pgNo=$pgNo&lid=$lid&linkId=$linkId&msg=d");}

	if($_REQUEST['sid'])
	{       $status = ($_GET['status']=='1') ? '0' : '1';	
	$objDoctors->updateField(array("status"=>$status),"doctor_id=".$_REQUEST['sid']);
	$msg="s";
	//header("location:list_doctors.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId");
	}
	if($_REQUEST['fid']){
				//$objNewsEvents->update(array("featured"=>'N'),"");
				$featured		=	($_GET['featured']=='1') ? '0' : '1';	
				$objDoctors->updateField(array("featured"=>$featured),"doctor_id=".$_REQUEST['fid']);
}
		
	        if($_POST)
	        {$ids	= $_POST["doctor_id"];
	        $priority = $_POST["priority"];
	        $getsize  = count($_POST["doctor_id"]);
	        for($i=0; $i<$getsize; $i++)
	        {if(number_format($priority[$i]))
	        {$objError = $objDoctors->updateField(array("priority" => "$priority[$i]"), "doctor_id = '$ids[$i]'");}}
	        header("location:list_doctors.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId");}	

       if($_REQUEST['hpid']){
                $hpid=$_REQUEST['hpid'];
	        $homefeatured		= 	($_REQUEST['home'] == "1") ? "0" : "1";
	        //$objError	= 	$objDoctors->updatefield(array('home' => '0'));
	        $objError	= 	$objDoctors->updatefield(array('home' => $homefeatured), "doctor_id = '$hpid'");
	header("Location:list_doctors.php?pgNo=$pgNo");
	if(!is_a($objError,"PEAR_Error"))
	
		$msg	=	"Status updated successfully";
}
       
       // search start
             
        if($_REQUEST['flag']){
               unset($_SESSION['search']);
               $pgNo	 = $_GET["pgNo"] ? $_GET["pgNo"] : 1;
        }
                
        $_SESSION['search']['specialityId']=$_REQUEST['specialityId'] ? $_REQUEST['specialityId'] : $_SESSION['search']['specialityId'];
       
        $_SESSION['search']['first_name']=$_REQUEST['first_name'] ? $_REQUEST['first_name'] :  $_SESSION['search']['first_name'];
        
        $_SESSION['search']['searchHospitalId']=$_REQUEST['searchHospitalId'] ? $_REQUEST['searchHospitalId'] :  $_SESSION['search']['searchHospitalId'];
             
        $_SESSION['search']['pgNo']=$pgNo ? $pgNo : $_SESSION['search']['pgNo'];
        	
	$con=1;
	
	if($_SESSION['search']['specialityId']){
	       $con.=" and specialityId='{$_SESSION['search']['specialityId']}'"; 
	}
	if($_SESSION['search']['first_name']){
	         $con.=" and (first_name like '{$_SESSION['search']['first_name']}%' or last_name like '{$_SESSION['search']['first_name']}%')"; 
	}
	if($_SESSION['search']['searchHospitalId']){
	        $con.=" and hospitalId='{$_SESSION['search']['searchHospitalId']}'";
	}
	
	

	
	$from	 = $_SESSION['search']['pgNo'] * COUNT - COUNT;
	$sid	 = $_GET["sid"] ? $_GET["sid"] : "";
	$lid	 = $_GET["lid"] ? $_GET["lid"] : "";
	$urlPgNo = "<td><a href=list_doctors.php?pgNo={pgNo}&sid=$sid&linkId=$linkId class=pagelink >{pgTxt}</a></td>";
	$slNo 	 =	$from+1;
	
	
	/*if($_SESSION['role_id']!=1){
	   $con.=" and hospitalId='{$_SESSION['searchHospitalId']}'";
	}
	*/
	
	
	        $arrDoctor   = $objDoctors->getLimit($from, COUNT,$con, "priority ASC");
	        $totalPages1 = $objDoctors->count($con);
	        $totalPages  = ceil($totalPages1/COUNT);
	        $paginationStr 	= $objDoctors->getPageLinkNew($_SESSION['search']['pgNo'], $totalPages, $urlPgNo, PAGE_SIZE);
	       
	
	pageTitle("List Doctor");
	$data_rightLink=rightSideLinks();
	
	
	
	
?>

<table width="95%" border="0"cellpadding="2" cellspacing="1" align="center" class="tbl_content">
<form name="frmsearch" action="" method="get">
 <tr height="35" valign="middle">
	
	<?php
	 if($_SESSION['role_id']==1){
	        $hospitalData=$objHospital->getOptions("hospitalId","hospitalName",$_SESSION['search']['searchHospitalId'],"status='1' and group_status='0'","priority,hospitalName ASC");
	 }
	 else{
	        $hospitalData=$objHospital->assignedHospitals("hospitalId","hospitalName",$_SESSION['search']['searchHospitalId'],"h.status='1' and ur.userId='{$_SESSION['userid']}'","priority,hospitalName ASC");
	 }
           
	?>
	<!--<td align="right" >Hospital&nbsp;</td><td>
	<div style="padding:0px;width:130px;overflow:hidden;">
	<select name="searchHospitalId" id="searchHospitalId" class="textbox"  onBlur="this.className='textbox';" onMouseDown="this.className='ctrDropDownClick';" onChange="this.className='textbox';">
		<option value="">Select</option>
		<?php echo $hospitalData?>
	</select></div>
	</td>-->
	<td align="right" >Speciality&nbsp;</td><td>
	<div style="padding:0px;width:130px;overflow:hidden;">
	<select name="specialityId" id="speciality_id" class="textbox" onBlur="this.className='textbox';" onMouseDown="this.className='ctrDropDownClick';" onChange="this.className='textbox';">
	<option value="">Select speciality</option>
	<?php echo $objSpeciality->getOptions("specialityId","speciality",$_SESSION['search']['specialityId'],"","speciality ASC");?>
	</select>
	</div>
	</td>
	<td align="right" >Name&nbsp;</td><td>
	<input type="text" name="first_name" class="textbox" style="width:180px" value="<?php echo $_SESSION['search']['first_name']?>">
	<input type="hidden" name="flag" value="1" class="textbox" style="width:180px">
	</td><td><input type="image" src="../images/search.gif"></td><td><a href="javascript:void(0)" onclick="resetSearch()"><img src="../images/reset2.jpg" border="0" ></a></td>
 </tr>
 
</form>
</table>

<?php pageLinks($linkId,$msg,2);?>



<table width="100%" border="0" cellpadding="2" align="center" cellspacing="0"> 
<form action="" method="post" name="frm">
  <tr><td valign="top" align="center">
   <table width="95%" border="0" cellpadding="3" align="center" cellspacing="1" class="form_bg_content">
		<tr height="22" class="rowhead">
			<td width="4%"><strong>SL#</strong></td>
			<td width="6%"><strong>Priority</strong></td>
			<td width="50%"><strong>Name </strong></td>
			<!--<td width="20%" nowrap="nowrap"><strong>User Name</strong></td>-->
			<?php if($data_rightLink){ ?>
			<td  align="center"><strong>Action</strong></td>
			<?php  } ?>
		</tr>
<?php
	
	if($arrDoctor){
	
	foreach($arrDoctor as $key=>$val)
	{if($val['doctor_id'])					
	{
	
	         
?>

		<tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
			<td align="center"><?php echo ((COUNT*$_SESSION['search']['pgNo'])-COUNT+$key+1)?><input  name="doctor_id[]" align="right" type="hidden" value="<?php echo $val['doctor_id']?>" ></td>
			<td align="center"><input  name="priority[]" align="right" type="text" class="textbox" value="<?php echo $val['priority']?>" style="width:20px;"></td>
			<td><?php echo $val['first_name'].' '.$val['last_name'];?></td>
			<!--<td nowrap="nowrap"><?php echo $val['doctor_username']?></td>-->
			<?php if($data_rightLink){ ?>
			<td align="center">
			<?php rightSideLinksAction($data_rightLink,$val['doctor_id'],$val['status'],"","","",$val['featured'],"","",$val['home']);?>
			
			</td>
			<?php  } ?>
		   </tr>
<?php
		} 	
	}		
?>			
		
		
	</table>
	</td></tr>
	<tr>
	        <td><table width="95%" border="0" cellpadding="3" align="center" cellspacing="0" class="form_bg_content">
		 <tr >
	                 <td colspan="2"><input  type="image" src="../images/priority.gif" name="submit"  ></td><td align="right">Displaying <?php echo $slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages1 )?$slNo+COUNT-1:$totalPages1?> of <?php echo $totalPages1?>&nbsp;&nbsp;</td><td colspan="3"> <table cellpadding="0" cellspacing="0" align="right"><?php echo $paginationStr?></table></td>
	        </tr></table></td>
	</tr>
	
	</form>
	</table>
	<?php
	
	}
	else{
	
	?>
	<tr height="22" class="row_even" align="center"><td colspan="5"><strong>No Records Found</strong></td></tr>
	<?php
	}
	?>

</td>
	        </tr></table>	
	
	
<?php
	require_once("../include/footer.php");
	ob_end_flush();
?>
<script language="javascript">
function paginagtionLink(pageNo){
               location.href='list_doctors.php?pgNo='+pageNo;
}
function resetSearch(){
        document.frmsearch.reset();
        location.href='list_doctors.php?flag=1';
}
</script>
