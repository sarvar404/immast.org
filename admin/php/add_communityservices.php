<?php
	ob_start();
	session_start();
	require_once("../include/header.php");
	
	require_once("../../class/files.php");
	
	$obj_fck1           = new FCKeditor('details');	
	$objtitle	    = new tblop('community_services');
	$objHospitalMaster = new tblOp('hospitalMaster');
	 $hospitalId=$_SESSION['hospitalId'];
	
	$arrImgType	= array(".pdf");
	$strPath	= "uploaded_files/community_services/";

 	
	if($_POST)
	{
	  $_POST['added_date'] = date("Y-m-d");
	        $_POST["hospitalId"] = $_REQUEST["edit_hospitalId"]?$_REQUEST["edit_hospitalId"]:$_SESSION['hospitalId'];	
		$_POST['details'] = addslashes($_POST['details']);
		
		if($uid=='')
	  	{
	    	
	    	$objError1 = $objtitle->getSingleField('title',"id='".$_POST['title']."'");
	    	if($objError1 <>"")
	    	{
              $msg = '<span class="errortext"><img src="../pdf_files/error.gif" style="padding-top:3px;" />&nbsp;title Already Exist</span>';
            }
            else
            {
            
				$objError = $objtitle->insert($_POST);	
				$newId	= $objtitle->insertId();
	      		
               		if($_FILES['pdf_file'])
		  				$objError = $objtitle->uploadWithSave("pdf_file",$_FILES['pdf_file'],$strPath,"file_".$newId,"id='$newId'",$arrImgType);
		  				
		      

	      $msg = 'a';
	    	}
      	}else{			
      	
			$objError = $objtitle->update($_POST, 'id='.$uid);
			$newId    = $uid;

			if($_FILES['pdf_file'])
				$objError = $objtitle->uploadWithSave("pdf_file",$_FILES['pdf_file'],$strPath,"file_".$newId,"id='$newId'",$arrImgType);
				
		
			
				//$msg = '<span class="errortext"><img src="../images/tick.gif" width="21" height="20" />&nbsp;'.UPDATED.'</span>';
				//header("location:list_title.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=".UPDATED);
				
				//header("location:list_title.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId");
				header("location:list_communityservices.php?msg=u");
					
	  }
    	
    }
	  
	 if($pdid <> ""){
		 $name     = $arrGetRow['pdf_file'];
		 $path     = "../../uploaded_files/community_services/".$name;
		 $objError = $objtitle->updateField(array('pdf_file' => ''),"id ='$pdid'");
		 if($objError){ 
		 	header("Location:add_communityservices.php?uid=$pdid&msg=Photo deleted successfully");
		 }
		 else{
		 	header("Location:add_communityservices.php?uid=$pdid&msg=Error! cannot be deleted");
		 }
	}
	 if($hpdid <> ""){
		 $name     = $arrGetRow['headerImage'];
		 $path     = "../../uploaded_files/community_services/".$name;
		 $objError = $objtitle->updateField(array('headerImage' => ''),"id ='$hpdid'");
		 if($objError){ 
		 	header("Location:add_communityservices.php?uid=$hpdid&msg=Photo deleted successfully");
		 }
		 else{
		 	header("Location:add_communityservices.php?uid=$hpdid&msg=Error! cannot be deleted");
		 }
	}
	
	if($_REQUEST['uid'])
	{
          $getData    = $objtitle->getRow("id=".$_REQUEST['uid']);
	    $hospitalId=$getData['hospitalId']; 
        }
	
	$page_title = ($uid)?"Edit Community Services":"Add Community Services";
	pageTitle($page_title);
	pageLinks($linkId,$msg,2);
	
	
	if($_SESSION['role_id']==1){
	      
	  
	        $ddHospital=$objHospital->getOptions("hospitalId","hospitalName",$hospitalId,"status='1' and group_status='0'","priority,hospitalName ASC");
	        
	     
	}
	else{
	
	      
	        $ddHospital=$objHospital->assignedHospitals("hospitalId","hospitalName",$hospitalId,"h.group_status='0' and h.status='1' and ur.userId='{$_SESSION['userid']}'","priority,hospitalName ASC");
	       
	}	

?>
<script language="javascript" type="text/javascript" src="../scripts/ViewImage.js"></script>
<link href="../scripts/ViewImage.css" rel="stylesheet" type="text/css">
<DIV id=preview_div style="DISPLAY: none; Z-INDEX: 110; POSITION: absolute"></DIV>	

<form action="" method="post" enctype="multipart/form-data" name="frmAddPG" onSubmit="return validatetitle()">
  <table width="95%" class="form_bg_content" align="center" cellpadding="3" cellspacing="1">
    <tr>
        <td height="20"></td>
    </tr>	
    <tr>
		<td align="right" width="5%">&nbsp;</td>
		<td align="left" width="25%">Title<?php echo ASTRIK; ?></td>
		<td><input name="title" style="width:350px;" type="text" class="input" value="<?php echo $getData['title']?>" style="width:350px;"/></td>
    </tr>
   <!--<tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Hospital</td>
      <td>
       <div style="padding:0px;width:130px;overflow:hidden;">
      <select name="edit_hospitalId" id="hospitalId" class="textbox" onBlur="this.className='textbox';" onMouseDown="this.className='ctrDropDownClick';" onChange="this.className='textbox';">
          <option value="">Select</option>
          <?php echo $ddHospital?>
      </select>
      </div>
      </td>
    </tr>-->
    
     <tr>
     	<td align="right">&nbsp;</td>
      	<td align="left">Pdf File</td>
      	<td>
      		<input name="pdf_file" type="file" class="input" style="width:250px;"/>
<?php 		if($getData['pdf_file']){?>
			
				<a href="<?php echo SITE_ROOT?>uploaded_files/community_services/<?php echo $getData['pdf_file']?>" target="_blank" /><?php echo $getData['pdf_file']?></a>
				<!--<a href="javascript:MM_openBrWindow('showPhoto.php?d_id=<?php echo $uid;?>&type=1','','resizable=no,width=200,height=200, scrollbars=yes, left=600, top=400, screenX=250, screenY=100')"><img src="../images/view.png" border="0" />-->
				</a>
				&nbsp;&nbsp;&nbsp;
				<a href="javascript:void(0)" onclick="deletePhoto(<?php echo $uid;?>)"><img src="../images/b_drop.png" border="0" /></a>
<?php
	}
?>
      </td>
    </tr>
   
    <tr>
		<td colspan="3" align="center">
			<!--<input type="submit" name="Submit" value="<?php echo ($uid ? 'Save' : 'Add');?>"  class="button" />&nbsp;&nbsp;
			<input type="button" name="Cancel" value="Cancel" class="button" onclick="javascript:location.href='list_title.php'" />-->
			<input type="image"  src="../images/save2.jpg" name="Submit"/>&nbsp;&nbsp;
      <a href="javascript:void(0)" onclick="document.frmAddPG.reset()"><img src="../images/reset2.jpg" border="0"></a>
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
	function deletePhoto(val)
	{
		r=confirm('Are you sure to delete');
		if(r==true) 
		{
			location.href="add_communityservices.php?pdid="+val;
		} else return void(0);
	}
	function deleteHeader(val)
	{
		r=confirm('Are you sure to delete');
		if(r==true) 
		{
			location.href="add_communityservices.php?hpdid="+val;
		} else return void(0);
	}

function validatetitle()
{
	var f	= document.frmAddPG;
	if(f.title.value == "")
	{
		alert("Enter title");
		f.title.focus();
		return false;
	}
	/*if(f.hospitalId.value == "")
	{
		alert("Select a Hospital");
		f.hospitalId.focus();
		return false;
	}*/
	
	<?php
	if($getData['pdf_file']==""){
	?>
	if(f.pdf_file.value == "")
	{
		alert("Upload a Image");
		f.pdf_file.focus();
		return false;
	}
	<?php
	}
	?>
}

function MM_openBrWindow(theURL,winName,features) { 
  window.open(theURL, winName, features);}
  
  document.frmAddPG.title.focus();
</script> 
