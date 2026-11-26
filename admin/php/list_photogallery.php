<?php
	define("COUNT", 25);
	include("../include/header.php");
	$objPhotoGallery =  new tblOp('photo_gallery');
	
    if($_REQUEST['did']){
    	$arrGetRow =	$objPhotoGallery->getSingleField("photo_thumb","photo_id ='{$_REQUEST['did']}'");
    	if($arrGetRow['photo_thumb']){
			$path = DIR_ROOT."uploaded_files/photogallery/".$arrGetRow['photo_thumb'];
			unlink($path);		
		}
		$arrGetRow =	$objPhotoGallery->getSingleField("photo_image","photo_id ='{$_REQUEST['did']}'");
    	if($arrGetRow['photo_image']){
			$path = DIR_ROOT."uploaded_files/photogallery/".$arrGetRow['photo_image'];
			unlink($path);		
		}		
    	$objPhotoGallery->delete("photo_id=".$_REQUEST['did']);    	
    	
    	header("location:list_photogallery.php?pgNo=$pgNo&lid=$lid&linkId=$linkId&msg=d");
    }
	
	if($_REQUEST['sid']){
		$status = ($_GET['status']=='1') ? '0' : '1';
		$objPhotoGallery->updateField(array("status"=>$status),"photo_id=".$_REQUEST['sid']);
		$msg="s";
	}
	
    if($_POST && $_POST['isPriority']){
		$ids	= $_POST["photo_id"];
		$priority = $_POST["priority"];
		$getsize  = count($_POST["photo_id"]);
		for($i=0; $i<$getsize; $i++){
			if(number_format($priority[$i])){
				$objError = $objPhotoGallery->updateField(array("priority" => "$priority[$i]"), "photo_id = '$ids[$i]'");
			}		
		}
	}	
	
	if($_REQUEST['flag']){
		unset($_SESSION['search']);
		$pgNo	 = $_GET["pgNo"] ? $_GET["pgNo"] : 1;
	}
	
	 	$_SESSION['search']['photo_search']=$_REQUEST['photo_search'] ? $_REQUEST['photo_search'] : $_SESSION['search']['photo_search'];
	 	
	$_SESSION['search']['searchHospitalId']=$_REQUEST['searchHospitalId'] ? $_REQUEST['searchHospitalId'] :  $_SESSION['search']['searchHospitalId']; 	
        
        $_SESSION['search']['pgNo']=$pgNo ? $pgNo : $_SESSION['search']['pgNo'];
        
		$cond=" 1  ";
	
		if($_SESSION['search']['photo_search']){
		
			$cond .=" AND photo_title LIKE '".$_SESSION['search']['photo_search']."%'";	
		}
		if($_SESSION['search']['searchHospitalId']){
		        $cond .=" AND hospitalId='{$_SESSION['search']['searchHospitalId']}'";
		}
	$pgNo	 = $_GET["pgNo"] ? $_GET["pgNo"] : 1;
	$from	 = $_SESSION['search']['pgNo'] * COUNT - COUNT;
	$sid	 = $_GET["sid"] ? $_GET["sid"] : "";
	$lid	 = $_GET["lid"] ? $_GET["lid"] : "";
	//$urlPgNo = "<td><a href='javascript:void(0)' onclick='paginagtionLink({pgNo})' class=pagelink >{pgTxt}</a></td>";
	$urlPgNo = "<td><a href=list_photogallery.php?pgNo={pgNo}&sid=$sid&linkId=$linkId class=pagelink >{pgTxt}</a></td>";
	$slNo =$from+1;
	
    $arrPhoto   	= $objPhotoGallery->getLimit($from, COUNT,$cond, "priority ASC");
    $totalPages1 	= $objPhotoGallery->count($cond);   
    $totalPages  	= ceil($totalPages1/COUNT);
    $paginationStr 	= $objPhotoGallery->getPageLinkNew($_SESSION['search']['pgNo'], $totalPages, $urlPgNo, PAGE_SIZE);
	       
	//print_r($arrPhoto);
	pageTitle("Photo Gallery");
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
	<select name="searchHospitalId" id="searchHospitalId" class="textbox" class="textbox" onBlur="this.className='textbox';" onMouseDown="this.className='ctrDropDownClick';" onChange="this.className='textbox';">
		<option value="">Select</option>
		<?php echo $hospitalData?>
	</select>
	</div>
	</td>-->
				<td align="left" width="50%">Title&nbsp;<!--</td><td>-->
				<input type="text" name="photo_search" id="photo_search" class="textbox" style="width:250px" value="<?php echo $_REQUEST['photo_search']?>">
				</td>
				<td align="left" width="5%">
				<input type="image" src="../images/search.gif"></td>
				<td width="5%"><a href="javascript:void(0)" onclick="photoReset();">
				<img src="../images/reset2.jpg" border="0" ></a></td><td width="40%">&nbsp;</td><td>&nbsp;</td>
			</tr>
			</form>
		</table>



<?php pageLinks($linkId,$msg);?>
<script>
	function photoReset(){
		//document.getElementById('photo_search').value="";
		//document.frmspecialitysearch.submit();
		document.frmspecialitysearch.reset();
        location.href='list_photogallery.php?flag=1';
	}
	</script>
<script language="javascript" type="text/javascript" src="../scripts/ViewImage.js"></script>
<link href="../scripts/ViewImage.css" rel="stylesheet" type="text/css">
<DIV id=preview_div style="DISPLAY: none; Z-INDEX: 110; POSITION: absolute"></DIV>	


<table width="100%" border="0" cellpadding="2" align="center" cellspacing="0" height="300"> 
<form action="" method="post" name="frm">
  <tr><td valign="top" align="center">
   <table width="95%" border="0" cellpadding="2" align="center" cellspacing="1" class="form_bg_content">
		<tr height="22" class="rowhead">
			<td width="5%" align="center"><strong>Sl#</strong></td>
			<td width="5%" align="center"><strong>Priority</strong></td>
			<td width="40%"><strong>Title</strong></td>
			<td width="10%" nowrap="nowrap" align="center"><strong>Thumb</strong></td>
			<td width="10%" nowrap="nowrap" align="center"><strong>Image</strong></td> 
			<td width="15%" nowrap="nowrap" align="center"><strong>Posted Date</strong></td>
			<?php if($data_rightLink){ ?>
			<td  align="center"><strong>Action</strong></td>
			<?php  } ?>
		</tr>
<?php
	
	if($arrPhoto){
	
	foreach($arrPhoto as $key=>$val)
	{if($val['photo_id'])					
	{        
		

?>
		<tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
			<td align="center"><?php echo ((COUNT*$_SESSION['search']['pgNo'])-COUNT+$key+1)?><input name="photo_id[]" id="photo_id[]" align="right" type="hidden" value="<?php echo $val['photo_id']?>" ></td>
			<td align="center"><input  name="priority[]" align="center" type="text" class="textbox" value="<?php echo $val['priority']?>" style="width:20px;"></td>
			<td><?php echo $val['photo_title'];?></td>
			<td nowrap="nowrap" align="center">
		<?php
			if($val['photo_thumb'])
		{	list($getWidthImg, $getHeightImg, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/photogallery/".$val['photo_thumb']);
			?>
			<a href="javascript:void(0);" onmouseover="showtrail('<?php echo SITE_ROOT?>uploaded_files/photogallery/<?php echo $val['photo_thumb']?>','<?php echo $val['photo_title1']?>',<?php echo $getWidthImg?>,<?php echo $getHeightImg?>)" onmouseout="hidetrail();" class="item_nav" style="font-size:12px">Thumb</a>
			
			<?php } else {?>
			<img src="../images/error.gif"/>
			<?php }?>
			</td>
			<td nowrap="nowrap" align="center">
			<?php
			if($val['photo_image'])
		{	list($getWidthImg, $getHeightImg, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/photogallery/".$val['photo_image']);
			?>
			<a href="javascript:void(0);" onmouseover="showtrail('<?php echo SITE_ROOT?>uploaded_files/photogallery/<?php echo $val['photo_image']?>','<?php echo $val['photo_title1']?>',<?php echo $getWidthImg?>,<?php echo $getHeightImg?>)" onmouseout="hidetrail();" class="item_nav" style="font-size:12px">Image</a>
			
			<?php } else {?>
			<img src="../images/error.gif"/>
			<?php }?>
			</td>
			<td nowrap="nowrap" align="center"><?php echo date("d M Y",strtotime($val['posted_date']));?></td>
			<?php if($data_rightLink){ ?>
			<td align="center">
			<?php 

			rightSideLinksAction($data_rightLink,$val['photo_id'],$val['status'],$_SESSION['search']['pgNo']);?>
			
			</td>
			<?php  } ?>
		   </tr>
<?php
		} 	
	}		
	}
	if($arrPhoto){
?>			
		
		  <tr class="">
	                 <td colspan="2" align="center">
	                     <input type="image" src="../images/priority.gif" name="submit">
	                 </td>
	                 
	                 <td align="right" colspan="4">Displaying <?php echo $slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages1 )?$slNo+COUNT-1:$totalPages1?> of <?php echo $totalPages1?>&nbsp;&nbsp;
	                 </td>
	                 <td colspan="3"> 
	                 <table cellpadding="0" cellspacing="0" align="right"><?php echo $paginationStr?>
	                 </table>
	                 </td>
	        </tr>
<?php
}
else{
?>
<tr>
	                 <td colspan="7" align="center"><strong>No records found</strong></td>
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
	
               location.href='list_photogallery.php?pgNo='+pageNo;
}
function MM_openBrWindow(theURL,winName,features){ 
		window.open(theURL,winName,features);
}

</script>
