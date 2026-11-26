<?php
	ob_start();
	session_start();
	require_once("../include/header.php");
	require_once("../../class/speciality.php");
	require_once("../../class/files.php");
		


	$obj_fck1           = new FCKeditor('description');	
	$objProduct	    = new tblOp('products');
	$objcategory  = new tblOp('category');
		
	$arrImgType	= array(".jpg", ".gif", ".png",".JPG", ".GIF", ".PNG");
	$strPath	= "uploaded_files/product/";
 //	$pgNo = $_SESSION['search']['pgNo'] = ($_REQUEST['pgNo'])?$_REQUEST['pgNo']:(($_SESSION['search']['pgNo'])?$_SESSION['search']['pgNo']:1);
 	
	if($_POST)
	{
		$_POST['description'] = addslashes($_POST['description']);
		
		if($uid=='')
	  	{
	    	$objError1 = $objProduct->getSingleField('short_url',"short_url='".$_POST['short_url']."'");
	    	if($objError1 <>"")
	    	{
              $msg = '<span class="errortext"><img src="../images/error.gif" style="padding-top:3px;" />&nbsp;Product Already Exist</span>';
            }
            else
            {
				$objError = $objProduct->insert($_POST);	
				$newId	= $objProduct->insertId();
	      		if($objError){
               if($_FILES['image1'])
		  				$objError = $objProduct->uploadWithSave("image1",$_FILES['image1'],$strPath,"image1_".time(),"id='$newId'",$arrImgType);
		  				
		       if($_FILES['image2'])
		  				$objError = $objProduct->uploadWithSave("image2",$_FILES['image2'],$strPath,"image2_".time(),"id='$newId'",$arrImgType);				
             	
				 if($_FILES['image3'])
		  				$objError = $objProduct->uploadWithSave("image3",$_FILES['image3'],$strPath,"image3_".time(),"id='$newId'",$arrImgType);				
             	
				 if($_FILES['image4'])
		  				$objError = $objProduct->uploadWithSave("image4",$_FILES['image4'],$strPath,"image4_".time(),"id='$newId'",$arrImgType);				
             	}

	      $msg = 'a';
	    	}
      	}else{			
			$objError = $objProduct->update($_POST, 'id='.$uid);
			$newId    = $uid;

			if($_FILES['image1'])
		  				$objError = $objProduct->uploadWithSave("image1",$_FILES['image1'],$strPath,"image1_".time(),"id='$newId'",$arrImgType);
		  				
		       if($_FILES['image2'])
		  				$objError = $objProduct->uploadWithSave("image2",$_FILES['image2'],$strPath,"image2_".time(),"id='$newId'",$arrImgType);				
             	
				 if($_FILES['image3'])
		  				$objError = $objProduct->uploadWithSave("image3",$_FILES['image3'],$strPath,"image3_".time(),"id='$newId'",$arrImgType);				
             	
				 if($_FILES['image4'])
		  				$objError = $objProduct->uploadWithSave("image4",$_FILES['image4'],$strPath,"image4_".time(),"id='$newId'",$arrImgType);				
             	
				header("location:list_product.php?msg=u");
					
	  }
    	
    }
	  $pdid = $_GET['pdid'];
	 if($pdid <> ""){
		 $name     = $arrGetRow['image1'];
		 $path     = "../../uploaded_files/product/".$name;
		 $objError = $objProduct->updateField(array('image1' => ''),"id ='$pdid'");
		 if($objError){ 
		 	header("Location:add_product.php?uid=$pdid&msg=Photo deleted successfully");
		 }
		 else{
		 	header("Location:add_product.php?uid=$pdid&msg=Error! cannot be deleted");
		 }
	}		$hpdid = $_GET['hpdid'];
	 if($hpdid <> ""){
		 $name     = $arrGetRow['image2'];
		 $path     = "../../uploaded_files/pr/".$name;
		 $objError = $objProduct->updateField(array('image2' => ''),"id ='$hpdid'");
		 if($objError){ 
		 	header("Location:add_product.php?uid=$hpdid&msg=Photo deleted successfully");
		 }
		 else{
		 	header("Location:add_product.php?uid=$hpdid&msg=Error! cannot be deleted");
		 }
	}
	
	if($_REQUEST['uid'])
	{
          $getData    = $objProduct->getRow("id=".$_REQUEST['uid']);
		  
	    
    }
	
	$page_title = ($uid)?"Edit Product":"Add Product";
	pageTitle($page_title);
	pageLinks($linkId,$msg,2);	

?>
<script language="javascript" type="text/javascript" src="../scripts/ViewImage.js"></script>
<link href="../scripts/ViewImage.css" rel="stylesheet" type="text/css">
<DIV id=preview_div style="DISPLAY: none; Z-INDEX: 110; POSITION: absolute"></DIV>	

<form action="" method="post" enctype="multipart/form-data" name="frmAddPG" onSubmit="return validateProduct()">
  <table width="95%" class="form_bg_content" align="center" cellpadding="1" cellspacing="1">
  	
    <tr>
		<td align="right" width="5%">&nbsp;</td>
		<td align="left" width="25%">Name<?php echo ASTRIK; ?></td>
		<td><input name="name" style="width:350px;" type="text" class="input" value="<?php echo $getData['name']?>" style="width:350px;"/></td>
    </tr>
   <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Category<?php echo ASTRIK; ?></td>
      <td><select name="category_id" class="textbox" style="width:250px">
          <option value="">[Select Category]</option>		
          <?php echo $objcategory->getOptions("category_id","category_name",$getData['category_id'],"status='1'","category_name ASC");?>
      </select></td>
    </tr>
	  <tr>
		<td align="right" width="5%">&nbsp;</td>
		<td align="left" width="25%">Price</td>
		<td><input name="price" style="width:350px;" type="text" class="input" value="<?php echo $getData['price']?>" style="width:350px;"/></td>
    </tr>
<tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left" valign="top">Page title  </td>
      <td><textarea name="meta_title" class="textbox" style="width:350px; height:40px"><?php echo $getData['meta_title']?></textarea></td>
    </tr> 
<tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left" valign="top">Meta Keywords  </td>
      <td><textarea name="meta_tags" class="textbox" style="width:350px; height:40px"><?php echo $getData['meta_tags']?></textarea></td>
    </tr> 
<tr>
      <td align="right" width="5%" valign="top">&nbsp;</td>
      <td align="left" valign="top">Meta Description  </td>
      <td><textarea name="meta_description" class="textbox" style="width:350px; height:40px"><?php echo $getData['meta_description']?></textarea></td>
    </tr> 
  <tr>
     	<td align="right">&nbsp;</td>
      	<td align="left">Image 1</td>
      	<td>
      		<input name="image1" type="file" class="input" style="width:250px;"/>
<?php 		if($getData['image1']){
				list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/product/".$getData['image1']);

?>
				<a href="#" onmouseover="showtrail('<?php echo SITE_ROOT?>uploaded_files/product/<?php echo $getData['image1'] ?>','<?php echo $getData['image_title'] ?>',<?php echo $ImgWidth ?>,<?php echo $ImgHeight ?>)" onmouseout="hidetrail();"><img src="../images/view.png" border="0" /></a>
				
				&nbsp;&nbsp;&nbsp;
				<a href="javascript:void(0)" onclick="deleteHeader(<?php echo $uid; ?>)"><img src="../images/b_drop.png" border="0" /></a>
<?php
	}
?>
      </td>
 </tr>
    
     <tr>
     	<td align="right">&nbsp;</td>
      	<td align="left">Image 2</td>
      	<td>
      		<input name="image2" type="file" class="input" style="width:250px;"/>
			<?php 		if($getData['image2']){
							list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/product/".$getData['image2']);

			?>
				<a href="#" onmouseover="showtrail('<?php echo SITE_ROOT ?>uploaded_files/product/<?php echo $getData['image2'] ?>','<?php echo $getData['image_title']?>',<?php echo $ImgWidth ?>,<?php echo $ImgHeight ?>)" onmouseout="hidetrail();"><img src="../images/view.png" border="0" /></a>
				
				</a>
				&nbsp;&nbsp;&nbsp;
				<a href="javascript:void(0)" onclick="deletePhoto(<?php echo $uid; ?>)"><img src="../images/b_drop.png" border="0" /></a>
<?php
	}
?>
      </td>
    </tr>
	
	 <tr>
     	<td align="right">&nbsp;</td>
      	<td align="left">Image 3</td>
      	<td>
      		<input name="image3" type="file" class="input" style="width:250px;"/> 
			<?php 		if($getData['image4']){
							list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/product/".$getData['image3']);

			?>
				<a href="#" onmouseover="showtrail('<?php echo SITE_ROOT ?>uploaded_files/product/<?php echo $getData['image3'] ?>','<?php echo $getData['image_title']?>',<?php echo $ImgWidth ?>,<?php echo $ImgHeight ?>)" onmouseout="hidetrail();"><img src="../images/view.png" border="0" /></a>
				
				</a>
				&nbsp;&nbsp;&nbsp;
				<a href="javascript:void(0)" onclick="deletePhoto(<?php echo $uid; ?>)"><img src="../images/b_drop.png" border="0" /></a>
<?php
	}
?>
      </td>
    </tr>
	
	 <tr>
     	<td align="right">&nbsp;</td>
      	<td align="left">Image 4</td>
      	<td>
      		<input name="image4" type="file" class="input" style="width:250px;"/>
			<?php 		if($getData['image4']){
							list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/product/".$getData['image4']);

			?>
				<a href="#" onmouseover="showtrail('<?php echo SITE_ROOT ?>uploaded_files/product/<?php echo $getData['image3'] ?>','<?php echo $getData['image_title']?>',<?php echo $ImgWidth ?>,<?php echo $ImgHeight ?>)" onmouseout="hidetrail();"><img src="../images/view.png" border="0" /></a>
				
				</a>
				&nbsp;&nbsp;&nbsp;
				<a href="javascript:void(0)" onclick="deletePhoto(<?php echo $uid; ?>)"><img src="../images/b_drop.png" border="0" /></a>
<?php
	}
?>
      </td>
    </tr>
	
	 <tr>
		<td align="right" width="5%">&nbsp;</td>
		<td align="left" width="25%">Short Description</td>
		<td>
		<textarea name="short_description"><?php echo $getData['short_description'] ?></textarea>
		</td>
    </tr>
	
	 <tr>
		<td align="right" width="5%">&nbsp;</td>
		<td align="left" width="25%">Short Url<?php echo ASTRIK; ?></td>
		<td><input name="short_url" style="width:350px;" type="text" class="input" value="<?php echo $getData['short_url'] ?>" style="width:350px;"/></td>
    </tr>
    
   
    
     <tr>
	 	<td align="right"></td>
      	<td align="left" colspan="2"></br>Details</td>
    </tr>
    <tr>
      	<td colspan="3" align="center">
<?php
		$obj_fck1->Value	= str_replace('<x>','',stripslashes($getData['description']));
		$obj_fck1->Width	= "100%";  
		$obj_fck1->Height	= 350;  
		$obj_fck1->Create();
?>      </td>
    </tr>
	<tr>
    	<td height="10" colspan="3">&nbsp;</td>
    </tr>    
    <tr>
		<td colspan="3" align="center">
			<!--<input type="submit" name="Submit" value="<?php echo ($uid ? 'Save' : 'Add'); ?>"  class="button" />&nbsp;&nbsp;
			<input type="button" name="Cancel" value="Cancel" class="button" onclick="javascript:location.href='list_product.php'" />-->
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
			location.href="add_product.php?pdid="+val;
		} else return void(0);
	}
	function deleteHeader(val)
	{
		r=confirm('Are you sure to delete');
		if(r==true) 
		{
			location.href="add_product.php?hpdid="+val;
		} else return void(0);
	}

function validateProduct()
{
	var f	= document.frmAddPG;
	if(f.product.value == "")
	{
		alert("Enter Product");
		f.product.focus();
		return false;
	}
	if(f.productTypeId.value == "")
	{
		alert("Select Product Type");
		f.productTypeId.focus();
		return false;
	}
	<?php
	if($getData['headerImage']==""){
	?>
	if(f.headerImage.value == "")
	{
		alert("Select Header Image");
		f.headerImage.focus();
		return false;
	}
	<?php
	}
	?>
}

function MM_openBrWindow(theURL,winName,features) { 
  window.open(theURL, winName, features);}
  
  document.frmAddPG.product.focus();
</script> 
