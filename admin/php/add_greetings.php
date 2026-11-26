<?php
	ob_start();
	session_start();
	require_once("../include/header.php");
	require_once("../../class/files.php");
	
	$obj_fck1           = new FCKeditor('greetings_details');	
	$objGreetings	= new tblOp('greetings');
	
	$arrImgType	= array(".jpg", ".gif", ".png",".JPG", ".GIF", ".PNG");
	$strPath	= "uploaded_files/greetings/";
 //	$pgNo = $_SESSION['search']['pgNo'] = ($_REQUEST['pgNo'])?$_REQUEST['pgNo']:(($_SESSION['search']['pgNo'])?$_SESSION['search']['pgNo']:1);
 	
	if($_POST)
	{
		$_POST['greetings_details'] = addslashes($_POST['greetings_details']);
		$_POST['createdDate']= date('Y-m-d H:i:s');
		if($uid=='')
	  	{
	    	$objError1 = $objGreetings->getSingleField('greetings_title',"greetings_title='".$_POST['greetings_title']."'");
	    	if($objError1 <>"")
	    	{
              $msg = '<span class="errortext"><img src="../images/error.gif" style="padding-top:3px;" />&nbsp;Greetings Already Exist</span>';
            }
            else
            {
				$objError = $objGreetings->insert($_POST);	
				$newId	= $objGreetings->insertId();
	      		if($objError){
               		if($_FILES['image'])
		  				$objError = $objGreetings->uploadWithSave("image",$_FILES['image'],$strPath,"image_".$newId,"greetings_id='$newId'",$arrImgType);
		  		if($_FILES['img_orginal'])
		  				$objError = $objGreetings->uploadWithSave("img_orginal",$_FILES['img_orginal'],$strPath,"img_".$newId,"greetings_id='$newId'",$arrImgType);		
		  				}

	      $msg = '<span class="errortext"><img src="../images/tick.gif" width="21" height="20" />&nbsp;'.ADDED.'</span>';
	    	}
      	}else{			
			$objError = $objGreetings->update($_POST, 'greetings_id='.$uid);
			$newId    = $uid;

			if($_FILES['image'])
				$objError = $objGreetings->uploadWithSave("image",$_FILES['image'],$strPath,"image_".$newId,"greetings_id='$newId'",$arrImgType);
				if($_FILES['img_orginal'])
		  				$objError = $objGreetings->uploadWithSave("img_orginal",$_FILES['img_orginal'],$strPath,"img_".$newId,"greetings_id='$newId'",$arrImgType);	
			
				//$msg = '<span class="errortext"><img src="../images/tick.gif" width="21" height="20" />&nbsp;'.UPDATED.'</span>';
				//header("location:list_speciality.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=".UPDATED);
				
				//header("location:list_speciality.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId");
				//header("location:list_speciality.php");
				header("location:list_greetings.php?msg=u");
					
	  }
    	
    }
	  
	 if($pdid <> ""){
		 $name     = $arrGetRow['image'];
		 
		 $path     = "../../uploaded_files/greetings/".$name;
		 $objError = $objGreetings->updateField(array('image' => ''),"greetings_id ='$pdid'");
		 if($objError){ 
		 	header("Location:add_greetings.php?uid=$pdid&msg=Photo deleted successfully");
		 }
		 else{
		 	header("Location:add_greetings.php?uid=$pdid&msg=Error! cannot be deleted");
		 }
	}
	 if($pidid <> ""){
		 $name1    = $arrGetRow['img_orginal'];
		 $path     = "../../uploaded_files/greetings/".$name1;
		 $objError = $objGreetings->updateField(array('img_orginal' => ''),"greetings_id ='$pidid'");
		 if($objError){ 
		 	header("Location:add_greetings.php?uid=$pidid&msg=Photo deleted successfully");
		 }
		 else{
		 	header("Location:add_greetings.php?uid=$pidid&msg=Error! cannot be deleted");
		 }
	}
	if($_REQUEST['uid'])
	{
          $getData    = $objGreetings->getRow("greetings_id=".$_REQUEST['uid']);
	    
    }
	
	$page_title = ($uid)?"Edit Greetings":"Add Greetings";
	pageTitle($page_title);
	pageLinks($linkId);	

?>
<script language="javascript" type="text/javascript" src="../scripts/ViewImage.js"></script>
<link href="../scripts/ViewImage.css" rel="stylesheet" type="text/css">
<DIV id=preview_div style="DISPLAY: none; Z-INDEX: 110; POSITION: absolute"></DIV>	


  <table width="95%" class="form_bg_content" align="center" cellpadding="1" cellspacing="1">
  <form action="" method="post" enctype="multipart/form-data" name="frmAddPG" onSubmit="return validateGreetings()">
  	<tr>
    	<td colspan="3" align="center" height="8"><?php echo $msg; ?></td>
    </tr>
    <tr>
		<td align="right" width="5%">&nbsp;</td>
		<td align="left" width="25%">Greetings Title<?php echo ASTRIK; ?></td>
		<td><input name="greetings_title" style="width:350px;" type="text" class="input" value="<?php echo $getData['greetings_title']?>" style="width:350px;"/></td>
    </tr>
  
     <tr>
     	<td align="right">&nbsp;</td>
      	<td align="left">Thumbnail<?php echo ASTRIK; ?></td>
      	<td>
      		<input name="image" type="file" class="input" style="width:250px;"/>
<?php 		if($getData['image']){
				list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/greetings/".$getData['image']);

?>
				<a href="#" onmouseover="showtrail('<?php echo SITE_ROOT?>uploaded_files/greetings/<?php echo $getData['image']?>','<?php echo $getData['image_title']?>',<?php echo $ImgWidth?>,<?php echo $ImgHeight?>)" onmouseout="hidetrail();"><img src="../images/view.png" border="0" /></a>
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
     	<td align="right">&nbsp;</td>
      	<td align="left">Image<?php echo ASTRIK; ?></td>
      	<td>
      		<input name="img_orginal" type="file" class="input" style="width:250px;"/>
<?php 		if($getData['img_orginal']){
				list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/greetings/".$getData['img_orginal']);

?>
				<a href="#" onmouseover="showtrail('<?php echo SITE_ROOT?>uploaded_files/greetings/<?php echo $getData['img_orginal']?>','<?php echo $getData['iimg_orginal']?>',<?php echo $ImgWidth?>,<?php echo $ImgHeight?>)" onmouseout="hidetrail();"><img src="../images/view.png" border="0" /></a>
				<!--<a href="javascript:MM_openBrWindow('showPhoto.php?d_id=<?php echo $uid;?>&type=1','','resizable=no,width=200,height=200, scrollbars=yes, left=600, top=400, screenX=250, screenY=100')"><img src="../images/view.png" border="0" />-->
				</a>
				&nbsp;&nbsp;&nbsp;
				<a href="javascript:void(0)" onclick="deleteImage(<?php echo $uid;?>)"><img src="../images/b_drop.png" border="0" /></a>
<?php
	}
?>
      </td>
    </tr>
     <!--<tr>
	 	<td align="right"></td>
      	<td align="left" colspan="2"></br>Greeting Template</td>
    </tr>
    <tr>
      	<td colspan="3" align="center">
<?php
		$obj_fck1->Value	= $getData['greetings_details'];
		$obj_fck1->Width	= "80%";  
		$obj_fck1->Height	= 150;  
		$obj_fck1->Create();
?>      </td>
    </tr>-->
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
  </table>


<?php
	require_once("../include/footer.php");
	ob_end_flush();
?>

<script language="javascript">
window.onLoad=document.frmAddPG.greetings_title.focus();
var arrFileExtImage= new Array();

arrFileExtImage=["gif", "jpg", "png", "GIF", "JPG","PNG","jpeg"];
fileFlag=0;
fileFlagImg=0;
var arrFileExtImage1= new Array();

arrFileExtImage1=["gif", "jpg", "png", "GIF", "JPG","PNG","jpeg"];
fileFlag1=0;
fileFlagImg1=0;
	function deletePhoto(val)
	{
		r=confirm('Are you sure to delete');
		if(r==true) 
		{
			location.href="add_greetings.php?pdid="+val;
		} else return void(0);
	}
function deleteImage(val)
	{
		r=confirm('Are you sure to delete');
		if(r==true) 
		{
			location.href="add_greetings.php?pidid="+val;
		} else return void(0);
	}
function validateGreetings()
{
	var f	= document.frmAddPG;
	if(f.greetings_title.value == "")
	{
		alert("Enter Title");
		f.greetings_title.focus();
		return false;
	}
	
<?phpif($getData['image']==''){?>
	if(f.image.disabled!=true)
	{
		if(f.image.value==""){
			alert("Please Upload Icon.");
			f.image.focus();
			return false;
		}
		<?php}?>
		else{
	  		fileExtImg=f.image.value.split('.');
		
				for(i=0;i<arrFileExtImage.length;i++)
				{
					if(fileExtImg[fileExtImg.length-1]==arrFileExtImage[i])
					{
						fileFlagImg=1;
						break;
					}
				}
				if(fileFlagImg==0)
				{
					alert('Please Upload  Icon With Extensions .jpg, .gif, .png');
					return false;
				}
	  }
	}	
	if(f.img_orginal.disabled!=true)
	{
		if(f.img_orginal.value==""){
			alert("Please Upload Image.");
			f.img_orginal.focus();
			return false;
		}else{
	  		fileExtImg1=f.img_orginal.value.split('.');
		
				for(i=0;i<arrFileExtImage1.length;i++)
				{
					if(fileExtImg1[fileExtImg1.length-1]==arrFileExtImage1[i])
					{
						fileFlagImg1=1;
						break;
					}
				}
				if(fileFlagImg1==0)
				{
					alert('Please Upload  Image With Extensions .jpg, .gif, .png');
					return false;
				}
	  }
	}

}

function MM_openBrWindow(theURL,winName,features) { 
  window.open(theURL, winName, features);}

document.fAddPG.greetings_title.focus();

</script> 
