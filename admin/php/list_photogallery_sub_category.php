<?php
	
	include("../include/header.php");	require_once("../../class/files.php");
	$objPhotoParentGalleryCat =  new tblOp('photo_gallery_category');
	
	$objPhotoGalleryCat = new tblOp("photo_gallery_sub_category");		$arrImgType			= array(".jpg", ".gif", ".png",".pdf",".doc",".txt");$strPath			= "uploaded_files/photocategory";
	define("COUNT",25);

	/*************Starts - DELETE***************/
    if($_REQUEST['did']){    	
    	$objPhotoGalleryCat->delete("id=".$_REQUEST['did']);    	
    	header("location:list_photogallery_sub_category.php?pgNo=$pgNo&lid=$lid&linkId=$linkId&msg=d");
    }
	/**************Endss - DELETE***************/
	
	/*************Starts - UPDATE***************/
	if($_REQUEST['sid']){	
		
		$status = ($_GET['status']=='1') ? '0' : '1';
		$objPhotoGalleryCat->updateField(array("status"=>$status),"id=".$_REQUEST['sid']);
		$msg="s";
	}		/**************---START CODE FOR PRIORITY---************************/		if($_POST)							{							$id=	$_POST['id'];							$count	=	count($_POST['id']);							$prty	=	$_POST['priority'];							for($i=0;$i < $count;$i++){								
	$ObjErr = $objPhotoGalleryCat->update(array("priority"=>$prty[$i]),"id='$id[$i]'");					
	if(is_a($ObjErr, "PEAR_Error"))								{								header("location:list_photogallery_sub_category.php?m=1");							}						}					}
	/**************Ends - UPDATE***************/
	
	
	$uid = $_GET['uid'];
	if($_POST && $_POST['isAdd']){
		$cond = "title = '".trim($_POST['location_name'])."' ";
		$res  = $objPhotoGalleryCat -> getSingleField("title",$cond);
		
		
		if(!$res){
			$objPhotoGalleryCat->insert(array("title"=>$_POST['location_name'],"parent_id"=>$_POST['parent_id'],"descriptions"=>$_POST['descriptions'],"priority"=>$_POST['priority'],"parentId"=>$_REQUEST['h_stateId']));
			
			    $newId = $objPhotoGalleryCat->insertId();
			    
			    $objError = $objPhotoGalleryCat->uploadWithSave("thumb_image", $_FILES['thumb_image'],$strPath, "thumb_".$newId,"id='$newId'", $arrImgType);
			    
			header("location:list_photogallery_sub_category.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=".ADDED);
		}	
		else{
			header("location:list_photogallery_sub_category.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=Error - Location Already Exists");
			
		}	
	}
	
	
	
	#...... Update...
	if($_POST && $_POST['isEdit'])	
	{
		
		$objPhotoGalleryCat->update(array("location"=>$_POST['location_name']),"id=$uid");
		$cond = "location = '".trim($_POST['location_name'])."' and id!=$uid";
		$res  = $objPhotoGalleryCat -> getSingleField("location",$cond);
		$objError	=	$objPhotoGalleryCat->uploadWithSave("thumb_image", $_FILES['thumb_image'],$strPath, "thumb_".$uid,"id='$uid'", $arrImgType);
		if(!$res){
			$objPhotoGalleryCat->update(array("title"=>$_POST['location_name'],"parent_id"=>$_REQUEST['parent_id'], "priority"=>$_POST['priority'], "descriptions"=>$_POST['descriptions']),"id=$uid");	
				header("location:list_photogallery_sub_category.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=".UPDATED);
		}	
		else{
				header("location:list_photogallery_sub_category.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=Error - Location Already Exists");	
		}		
	}



	if($_REQUEST['flag']){
               unset($_SESSION['search']);
               $pgNo	 = 1;
        }
     
      
        
    $_SESSION['search']['search_countryId']		= $_REQUEST['h_countryId']?$_REQUEST['h_countryId']:($_REQUEST['search_countryId'] ? $_REQUEST['search_countryId'] :  $_SESSION['search']['search_countryId']);    
    
	$_SESSION['search']['search_stateId']		= $_REQUEST['h_stateId']?$_REQUEST['h_stateId']:($_REQUEST['search_stateId'] ? $_REQUEST['search_stateId'] :  $_SESSION['search']['search_stateId']);
	
	$_SESSION['search']['pgNo']=$pgNo ? $pgNo : $_SESSION['search']['pgNo'];
	$selctid='';
	if($uid){
		$stateIdArr 	= $objPhotoGalleryCat->getSingleField("parent_id","id=$uid");
		//$countryIdArr 	= $objPhotoGalleryCat->getSingleField("parentId","id={$stateIdArr['parentId']}");

		//$_SESSION['search']['search_countryId'] = $countryIdArr['parentId'];
		//$_SESSION['search']['search_stateId'] 	= $stateIdArr['parentId'];
		
		$selctid=$stateIdArr['parent_id'];
	}	


	$from	 = $_SESSION['search']['pgNo'] * COUNT - COUNT;
	$sid	 = $_GET["sid"] ? $_GET["sid"] : "";
	$lid	 = $_GET["lid"] ? $_GET["lid"] : "";
	$urlPgNo = "<td><a href='javascript:void(0)' onclick='paginagtionLink({pgNo})' class=pagelink >{pgTxt}</a></td>";
	$slNo =$from+1;
	
	
	//$cond="parentId!=0 and isState!='1'";
	if($_SESSION['search']['search_stateId']){
		$cond.=" and parentId={$_SESSION['search']['search_stateId']}";	
	}

    $arrLocation   	= $objPhotoGalleryCat->getLimit($from,COUNT,$cond,"title");
    $totalPages1 	= $objPhotoGalleryCat->count($cond);   
    $totalPages  	= ceil($totalPages1/COUNT);
    $paginationStr 	= $objHospital->getPageLinkNew($_SESSION['search']['pgNo'], $totalPages, $urlPgNo, PAGE_SIZE);
	       
	
	pageTitle("List Category");
	$data_rightLink=rightSideLinks();
	
	
	
	
	$cat_options=$objPhotoParentGalleryCat->getListBox('id','title',$selctid,"status='1'");
?>
<script language="JavaScript" type="text/JavaScript" src="../scripts/jquery.js"></script>

<table width="95%" border="0"cellpadding="2" cellspacing="1" align="center" class="tbl_content">
<form name="frmsearch" action="" method="POST">
 <tr height="35" valign="middle">
 	<td align="right" >Category&nbsp;</td><td>
	<input name="category" id="category" class="input"/>
	</td>
	

	</td>
	</td><td><input type="image" src="../images/search.gif"></td><td><a href="javascript:void(0)" onclick="locationReset();"><img src="../images/reset2.jpg" border="0" ></a></td><td width="80%"></td>
	
 </tr>
 </form>
</table>

<?php //pageLinks1($linkId,$msg);?>

<table width="94%" border="0" cellspacing="0" cellpadding="0" align="center"><tbody><tr> <td valign="middle" align="left"><a href="javascript:void(0)" onclick="funshowpanel()" class="sidelink"><img src="../images/add2.jpg" border="0"></a></td></tr></tbody></table>
<table width="100%" border="0" cellpadding="2" align="center" cellspacing="0" height="300"> 
  <tr><td valign="top" align="center">
   <table width="95%" border="0" cellpadding="2" align="center" cellspacing="1" class="form_bg_content">
		<tr height="22" class="rowhead">
			<td width="4%"><strong>Sl#</strong></td>			
			<td width="4%" class="rowhead" ><strong>Priority</strong></td>
			<td width="50%"  nowrap="nowrap"><strong>Category</strong></td>						
			<?php //if($data_rightLink){ ?>
			<td  align="center" ><strong>Action</strong></td>
			<?php  //} ?>
		</tr>
<?php
	
	if($arrLocation){
	
	foreach($arrLocation as $key=>$val)
	{
	
	         
?>

		  <?php 
	if($uid<>$val['id'])	{				
?>
  <tr>
    <td align="center"><?php echo ((COUNT*$_SESSION['search']['pgNo'])-COUNT+$key+1)?><input  name="id[]" align="right" type="hidden" value="<?php echo $val['id']?>" ></td>
    <td style="padding-left:5px" align="center"><input type="text"  name="priority[]"  style="width:25px; text-align:right" class="textbox" value="<?php echo $val['priority']?>"/></td>
    <td><?php echo $val['title']?></td>
    <?php //if($data_rightLink){ ?>
	<td align="center">&nbsp;&nbsp;<a href="list_photogallery_sub_category.php?uid=<?php echo $val['id'] ?>&amp;pgNo=1"><img src="../images/pencil.png" border="0"></a>&nbsp;&nbsp;&nbsp;
	<?php
	if($val['status']==0)
	{
	?>
	<a href="list_photogallery_sub_category.php?sid=<?php echo $val['id'] ?>&amp;status=0&amp;pgNo=1"><img src="../images/deactive.gif" width="16" height="16" border="0" alt="Deactivate" title="Deactivate"></a>
	<?php
	}else
	{
	?>
	<a href="list_photogallery_sub_category.php?sid=<?php echo $val['id'] ?>&amp;status=1&amp;pgNo=1"><img src="../images/active.gif" width="16" height="16" border="0" alt="Deactivate" title="Deactivate"></a>
	<?php
	}
	?>
	&nbsp;&nbsp;&nbsp;&nbsp;<a href="list_photogallery_sub_category.php?did=<?php echo $val['id']; ?>&amp;pgNo=1" onclick="return window.confirm('Do you want to delete this Record ?')"><img src="../images/cross.gif" border="0" alt="Delete" title="Delete"></a>&nbsp;&nbsp;</td>
    <!--<td  align="center"><?php 

			//rightSideLinksAction1($data_rightLink,$val['id'],$val['status'],$_SESSION['search']['pgNo'],$_REQUEST['state_id']);?></td>-->
			<?php // } ?>
   </tr>
  <?php } else { ?>
  <tr>
    <form name="frmUserManagerUpdate" action="" method="post"  onsubmit="return checkLocationName(this)" enctype="multipart/form-data">    
      <td></td><td></td>
      <td >	  
      <input name="location_name" type="text" id="location_name" class="textbox" style="width:100%" value="<?php echo $val['title']?>">
      <br/>	
      <br>
      <textarea name = "descriptions" style="width:550px;height:100px;"><?php echo $val['descriptions']?></textarea>
      <br/>	 
      <input type="file" class="textbox" name="thumb_image" style="width:250px;" value="">
      
      &nbsp;&nbsp;<?php	 if($val['thumb_image']) { list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/photocategory/".$val['thumb_image']); ?>		<a href="#" onMouseOver="showtrail('<?php echo SITE_ROOT?>uploaded_files/photocategory/<?php echo $val['thumb_image']?>','<?php echo $val['thumb_image']?>',<?php echo $ImgWidth?>,<?php echo $ImgHeight?>)" onMouseOut="hidetrail();">		
      
      <img src="../images/view.png" width="16" height="16" border="0"></a>&nbsp;<!--a href="javascript:void(0)" onclick="deletePhoto(<?php echo $uid;?>)">		<img src="../images/b_drop.png" border="0" /></a--><?php	 } ?>	  </td>	 
      <br>
<td><select id="parent_id" name="parent_id" class="textbox">
				<option value="">Select</option>
				<?php echo $cat_options?>
			</select></td>	  
			<td>
			    <input type="text" class="textbox" name="priority" style="width:50px;" value="<?=$val['priority']?>">
			</td>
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
  <tr  height="22"><td colspan="3" ><table width="100%" border="0" cellpadding="2" align="center" cellspacing="0" id="div_location" style="display:none"> <tr>
    <form name="frmUserManagerAdd" action="" method="post" onsubmit="return checkLocationName(this)" enctype="multipart/form-data"><td></td>
     
      <td >	  <input name="location_name" type="text" id="location_name" class="textbox" style="width:500px"><br>	
       <br>
	   <select id="parent_id" name="parent_id" class="textbox">
				<option value="">Select</option>
				<?php echo $cat_options?>
			</select>
	<br>	
<br>	
<textarea name="descriptions" style="width: 557px; height: 85px;" placeholder="descriptions"></textarea>
<br>
<br>
<input type ="number" name="priority" placeholde="Priority">
<br>
<br>
	  <input type="file" class="textbox" name="thumb_image" style="width:250px;" value="">&nbsp;&nbsp;	  </td><br>	 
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
	               <td></td><td>				   <!--input  type="image" src="../images/priority.gif" name="submit"  --></td>				   <td align="right" >Displaying <?php echo $slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages1 )?$slNo+COUNT-1:$totalPages1?> of <?php echo $totalPages1?>&nbsp;&nbsp;</td>				   <td > <table cellpadding="0" cellspacing="0" align="right"><?php echo $paginationStr?></table></td>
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
               location.href='list_photogallery_sub_category.php?pgNo='+pageNo+'&state_id=<?php echo $_REQUEST['state_id']?>&lid=<?php echo $lid?>&sid=<?php echo $sid?>&linkId=<?php echo $linkId?>';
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
     location.href='list_photogallery_sub_category.php?flag=1';
}
</script>
