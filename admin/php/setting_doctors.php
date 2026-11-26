<?php
	ob_start();
	session_start();
	require_once("../include/header.php");
	require_once("../../class/Spreadsheet_Excel_Reader.php");
	require_once("../../class/doctors.php");
	require_once("../../class/files.php");
	$data = new Spreadsheet_Excel_Reader();

	$objDoctors    = new doctors("doctors");
	$objhospital    = new tblOp("hospitalMaster");
	$objDocHospitals = new tblOp("doctor_hospitals");
	$objDocopd = new tblOp("doctor_opd");
	$objDoc = new tblOp("doctors");
	$objFiles				= new files();
	$arrImgType	= array(".xls",".XLS");
	$strPath	= "../../uploaded_files/opdschedule/";
	$doctor_id = $_REQUEST['uid'];
	//$arrayHospitals=array();
	//echo $doctor_id;
 //	$pgNo = $_SESSION['search']['pgNo'] = ($_REQUEST['pgNo'])?$_REQUEST['pgNo']:(($_SESSION['search']['pgNo'])?$_SESSION['search']['pgNo']:1);
 $hospitalId = $_REQUEST['hospital_id'];
 
	if($_POST)
	{
		
		if($id=='')
	  	{
	    	$_POST['doctor_id'] = $doctor_id;
	    	$hospitalId = $_POST['hospital_id'];
	    	if($_FILES['opd_file']['tmp_name'] != "" && strlen($_FILES['opd_file']['tmp_name']) > 0) {
		
		$objError		= $objFiles->checkFileType($_FILES['opd_file']['name'], $_FILES['opd_file']['size'], array(".xls",".XLS"));
		$time = time();
   		srand ((double) microtime() * 1000000); //to generate random no. between 0 and 100
    	$randval = rand();
    	$time .= rand(0,100);
		$ExlFile 		= "opd".$time.".xls";
			$chkUpload  = move_uploaded_file($_FILES['opd_file']['tmp_name'], "../../uploaded_files/opdschedule/$ExlFile"); 
			//chmod("../../uploaded_files/opdschedule/$ExlFile",0777);
			if(!$chkUpload){ 
				$errorMessage = "<tr align='center' bgcolor='#FFFFFF'><td class='errortext'>Error in uploading files</td></tr>";
				$chk			=	'';
			}
		}else{
			$errorMessage = "<tr align='center' bgcolor='#FFFFFF'><td class='errortext'>Error in uploading files.Select excel files for uploading.</td></tr>";
			$chk	=	'';
		}
	$data->setOutputEncoding('CP1251');
	$data->read($strPath.$ExlFile);
  	$startRow = 2; 
	$cols = $data->sheets[0]['numCols'];
 	$rows = $data->sheets[0]['numRows'];
	$cells = $data->sheets[0]['cells'];
  
  
  
  	for ($row = $startRow;$row <=$rows;$row++) {
	    $day    = ''; 
		$morning      = '';
		$evening      = '';
		
  		$day 	  =	addslashes($cells[$row][1]); 
  		$morning	  =	addslashes($cells[$row][2]);
		   $evening =addslashes($cells[$row][3]);
			$objError	= 	"INSERT INTO doctor_opd(doctor_id,hospitalId,opd_file,day,morning,evening)VALUES($doctor_id,$hospitalId,'$ExlFile','$day','$morning','$evening')";
	 		$sql		=	mysqli_query($objError);
			$opd_id     =   mysqli_insert_id(); 
     }
	}
	header("Location:setting_doctors.php?uid=$doctor_id&msg=Added successfully");

$num				= 10;
$arrAttach			= array();
for($a=1; $a<=$num; $a++){
	array_push($arrAttach,$a); 
}

				}
 
	 if($pidid <> ""){
		 $name1    = $arrGetRow['opd_file'];
		 $path     = "../../uploaded_files/opdschedule/".$name1;
		 $objError = $objDocopd->updateField(array('opd_file' => ''),"doctor_opd_id ='$pidid'");
		 if($objError){ 
		 	header("Location:setting_doctors.php?uid=$pidid&msg=File deleted successfully");
		 }
		 else{
		 	header("Location:setting_doctors.php?uid=$pidid&msg=Error! cannot be deleted");
		 }
	}
	if($_REQUEST['uid'])
	{
          $getData    = $objDocHospitals->getRow("doctor_id=".$_REQUEST['uid']);
          	
          $getDochosp = $objDoctors->getDoctorHospitals($_REQUEST['uid']);
           
	     
    }
   $hid = $_POST['hospital_id'];
	if($_REQUEST['uid'] && $hid)
	{
	  $cond = "doctor_id ='$uid' AND hospitalId='$hid'";
	  $getDet = $objDocopd->getRow($cond);
	} 
	$page_title = "Add OPD Schedule";
	pageTitle($page_title);
	pageLinks($linkId);	

?>
<script language="javascript" type="text/javascript" src="../scripts/ViewImage.js"></script>
<link href="../scripts/ViewImage.css" rel="stylesheet" type="text/css">
<DIV id=preview_div style="DISPLAY: none; Z-INDEX: 110; POSITION: absolute"></DIV>	


  <table width="95%" class="form_bg_content" align="center" cellpadding="1" cellspacing="1">
  <form action="" method="post" enctype="multipart/form-data" name="frmAddPG" onSubmit="return checkform()">
  
  	<tr>
    	<td colspan="3" align="center" height="8" class="errortext"><?php echo $msg; ?></td>
    </tr>
  
    <tr>
		<td align="right" width="5%">&nbsp;</td>
		<td align="left">Secondary Hospitals:</td>
	  <td  valign="top">
	   <?php
	  
	   if($getDochosp){?>
	  <div id="sectionDiv">
	  <select name="hospital_id" class="textbox" id="hospital_id" onchange="" >
		
		<?phpforeach($getDochosp as $key => $val){?>
		<option value="<?php echo $val['hospitalId']?>"><?php echo $val['hospitalName']?></option>
		<?php}?>
      </select>
	  </div>
	   <?php}else{
	   
	   ?>
	   <p class="errortext">No Secondary hospital Selected
	   </p>
	     <?php}?>
	     	  </td>
    </tr>
 
  <tr>
  <td colspan="3" class=""></td>
  </tr>
     
     <tr>
     	<td align="right">&nbsp;</td>
      	<td align="left">File:<?php echo ASTRIK;?></td>
      	<td>
      		<input name="opd_file" type="file" class="input" style="width:250px;"/>
<?php 		if($getData['opd_file']){
				list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/opdschedule/".$getData['opd_file']);

?>
				<a href="<?php echo SITE_ROOT?>uploaded_files/opdschedule/<?php echo $getData['opd_file']?>"><img src="../images/view.png" border="0" /></a>
				<!--<a href="javascript:MM_openBrWindow('showPhoto.php?d_id=<?php echo $uid;?>&type=1','','resizable=no,width=200,height=200, scrollbars=yes, left=600, top=400, screenX=250, screenY=100')"><img src="../images/view.png" border="0" />-->
				</a>
				&nbsp;&nbsp;&nbsp;
				<a href="javascript:void(0)" onclick="deleteImage(<?php echo $uid;?>)"><img src="../images/b_drop.png" border="0" /></a>
<?php
	}
?>
      </td>
    </tr>
    
	<tr>
    	<td height="10" colspan="3">&nbsp;</td>
    </tr>    
    <tr>
		<td colspan="3" align="center">
			<!--<input type="submit" name="Submit" value="<?php echo ($uid ? 'Save' : 'Add');?>"  class="button" />&nbsp;&nbsp;
			<input type="button" name="Cancel" value="Cancel" class="button" onclick="javascript:location.href='list_speciality.php'" />-->
			<input type="image"  src="../images/save2.jpg" name="Submit"/>&nbsp;&nbsp;
      <a href="javascript:void(0)" onclick="document.frmAddPG.reset()"><img src="../images/reset2.jpg" border="0"></a>
		</td>
    </tr>
    <tr>
      <td height="10" colspan="3"></td>
    </tr>
    </form>
    <tr>
      <td height="10" colspan="3">
      
      </td>
    </tr>
  </table>
  <br>
  <br>
  <?phpif($_REQUEST['uid'] ){
  	
    $getDetails = $objDocopd->getAll("doctor_id=".$uid);
    
  ?>
<table border="0" class="form_bg_content" align="center" width="95%" cellpadding="2" cellspacing="2">
     
 
  <tr class="row_odd">
  <td>Days</td>
  <td> Morning </td>
  <td>Evening</td>
  </tr>
  
 
<?php
if($getDetails){
foreach($getDetails as $vkey){
?>
 
  <tr>
    <td><?php echo $vkey['day']?></td>
    <td><?php echo $vkey['morning']?></td>
    <td><?php echo $vkey['evening']?></td>
    </tr>
 <?php
 }
 }
 ?>   
      </table>
<?php}?>
<?php
	require_once("../include/footer.php");
	ob_end_flush();
?>

<script language="javascript">
function  checkform(){

var arrFileExt= new Array();
arrFileExt = ["xls","XLS"];
<?phpif($getDochosp){?>

	if(document.frmAddPG.hospital_id.value=="")
	{
	  alert("Please select a hospital");
	  document.frmAddPG.hospital_id.focus();
	  return false;
	}
	<?php}?>
	
	if(document.frmAddPG.opd_file.value==""){
			alert("Please upload Excel file.");
			document.frmAddPG.opd_file.focus();
			return false;
	}
	else{
		return uploadFileCheck(document.frmAddPG.opd_file.value,arrFileExt);
	}
}
function uploadFileCheck(fileValue,fileExtArr){

	var fileFlagImg = 0;
	var fileExtImg  = fileValue.split('.');
	for(i=0;i<fileExtArr.length;i++)
	{
		if(fileExtImg[fileExtImg.length-1]==fileExtArr[i])
		{
			fileFlagImg=1;
			break;
		}
	}
	if(fileFlagImg==0)
	{
		alert('Please Upload File With Extensions - [ '+fileExtArr+' ]');
		return false;
	}
}

</script>
