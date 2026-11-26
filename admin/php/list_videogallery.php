<?php

	define("COUNT", 25);
	include("../include/header.php");
	$objVideo =  new tblOp('video');
  $objCategory = new tblOp('category');	
    if($did){
    	$arrGetRow =	$objVideo->getSingleField("photo","id ='$did'");
    	if($arrGetRow['photo']){
			$path = DIR_ROOT."uploaded_files/videogallery/".$arrGetRow['photo'];
			unlink($path);		
		}
		$arrGetRow =	$objVideo->getSingleField("video_upload","id ='$did'");
    	if($arrGetRow['video_upload']){
			$path = DIR_ROOT."uploaded_files/videogallery/".$arrGetRow['video_upload'];
			unlink($path);		
		}
			
    	$objVideo->delete("id=".$did);    	
    	
    	header("location:list_videogallery.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=".DELETED);
    }
          if($_REQUEST['fid']){
				
				$featured		=	($_GET['featured']=='1') ? '0' : '1';	
				$objVideo->updateField(array("featured"=>$featured)," id=".$_REQUEST['fid']);
        }
    
	
	if($_REQUEST['sid']){
	        $sid=$_REQUEST['sid'];
		$status = ($_GET['status']=='1') ? '0' : '1';
		$objVideo->updateField(array("status"=>$status),"id=".$sid);
		header("location:list_videogallery.php?pgNo=$pgNo&linkId=$linkId&msg=s");
		exit;
	}
	if($_REQUEST['hpid']){
                $hpid=$_REQUEST['hpid'];
	        $homefeatured		= 	($_REQUEST['home'] == "1") ? "0" : "1";
	        $objError	= 	$objVideo->updatefield(array('home' => '0'));
	        $objError	= 	$objVideo->updatefield(array('home' => $homefeatured), "id = '$hpid'");
	header("Location:list_videogallery.php?pgNo=$pgNo");
	if(!is_a($objError,"PEAR_Error"))
	
		$msg	=	"Status updated successfully";
}
	
    if($_POST && $_POST['isPriority']){
		$ids	= $_POST["id"];
		$priority = $_POST["priority"];
		$getsize  = count($_POST["id"]);
		for($i=0; $i<$getsize; $i++){
			if(number_format($priority[$i])){
				$objError = $objVideo->updateField(array("priority" => "$priority[$i]"), "id = '$ids[$i]'");
			}		
		}
		//header("location:list_videogallery.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=".UPDATED);
	}	
	
	if($_REQUEST['flag']){
		unset($_SESSION['search']);
		$pgNo	 = $_GET["pgNo"] ? $_GET["pgNo"] : 1;
	}
	
	 	$_SESSION['search']['video_search']=$_REQUEST['video_search'] ? $_REQUEST['video_search'] : $_SESSION['search']['video_search'];
	 	$_SESSION['search']['category_id_search']=$_REQUEST['category_id_search'] ? $_REQUEST['category_id_search'] : $_SESSION['search']['category_id_search'];
	 		$_SESSION['search']['keyword_search']=$_REQUEST['keyword_search'] ? $_REQUEST['keyword_search'] : $_SESSION['search']['keyword_search'];
	 		$_SESSION['search']['from_date']=$_REQUEST['from_date'] ? $_REQUEST['from_date'] : $_SESSION['search']['from_date'];
	 	$_SESSION['search']['to_date']=$_REQUEST['to_date'] ? $_REQUEST['to_date'] : $_SESSION['search']['to_date'];
	 	$_SESSION['search']['searchHospitalId']=$_REQUEST['searchHospitalId'] ? $_REQUEST['searchHospitalId'] :  $_SESSION['search']['searchHospitalId'];
	 	
        
        $_SESSION['search']['pgNo']=$pgNo ? $pgNo : $_SESSION['search']['pgNo'];
        
		$cond=" 1 ";
	
		if($_SESSION['search']['searchHospitalId']){
		   $cond.=" AND hospitalId='{$_SESSION['searchHospitalId']}' "; 
		}
		
		if($_SESSION['search']['video_search']){
			$cond .=" AND title LIKE '".$_SESSION['search']['video_search']."%'";	
		}
		if($_SESSION['search']['category_id_search']){
			$cond .=" AND category_id = ".$_SESSION['search']['category_id_search'];	
		}
		if($_SESSION['search']['keyword_search']){
			$cond .=" AND keyword LIKE '%".$_SESSION['search']['keyword_search']."%'";	
		}
		if($_SESSION['search']['from_date']){
		
			$searchDate= date("Y-m-d",strtotime($_SESSION['search']['from_date']));
	        $cond.=" and date_format(news_date,'%Y-%m-%d')>='$searchDate'";
		}
		if($_SESSION['search']['to_date']){
			$toDate= date("Y-m-d",strtotime($_SESSION['search']['to_date']));
	        $cond.=" and date_format(news_date,'%Y-%m-%d')<='$toDate'";
		}
	//echo $cond;
	//$pgNo	 = $_GET["pgNo"] ? $_GET["pgNo"] : 1;
	$from	 = $_SESSION['search']['pgNo'] * COUNT - COUNT;
	$sid	 = $_GET["sid"] ? $_GET["sid"] : "";
	$lid	 = $_GET["lid"] ? $_GET["lid"] : "";
	//$urlPgNo = "<td><a href='javascript:void(0)' onclick='paginagtionLink({pgNo})' class=pagelink >{pgTxt}</a></td>";
	$urlPgNo = "<td><a href=list_videogallery.php?pgNo={pgNo}&sid=$sid&linkId=$linkId class=pagelink >{pgTxt}</a></td>";
	$slNo =$from+1;
	
    $arrVideo   	= $objVideo->getLimit($from, COUNT,$cond, "priority ASC");
   
    $totalPages1 	= $objVideo->count($cond);   
    $totalPages  	= ceil($totalPages1/COUNT);
    $paginationStr 	= $objVideo->getPageLinkNew($_SESSION['search']['pgNo'], $totalPages, $urlPgNo, PAGE_SIZE);
	       
	//print_r($arrVideo);
	pageTitle("Video Gallery");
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
			<!--<td align="right" >Hospital&nbsp;</td>
	<td>
	 <div style="padding:0px;width:130px;overflow:hidden;">
	<select name="searchHospitalId" id="searchHospitalId" class="textbox" onBlur="this.className='textbox';" onMouseDown="this.className='ctrDropDownClick';" onChange="this.className='textbox';">
		<option value="">Select</option>
		<?php echo $hospitalData?>
	</select>
	</div>
	</td>-->
	
				
				
				<td align="left" >Video Name&nbsp;<!--</td><td>-->
				
				</td>
				<td colspan="4"><input type="text" name="video_search" id="video_search" class="textbox" style="width:250px" value="<?php echo $_REQUEST['video_search']?>"></td>
				<!--<td align="left" >
				<input type="image" src="../images/search.gif"></td>
				<td ><a href="javascript:void(0)" onclick="videoReset();">
				<img src="../images/reset2.jpg" border="0" ></a></td>--><td>&nbsp;</td>
			</tr>
			<tr style="display:none;">
			<td align="right" >Category</td>
			<td><select name="category_id_search" class="textbox">
		<option value="">Select a Category</option>
		<?php echo $objCategory->getOptions("category_id","category_name",$_REQUEST['category_id_search'],"status='1'","category_name ASC");?></td>
			<td>Keyword&nbsp;
			
			</td>
			<td><input type="text" name="keyword_search" id="keyword_search" class="textbox" style="width:250px" value="<?php echo $_REQUEST['keyword_search']?>"></td>
			<!--<td align="left" >
				<input type="image" src="../images/search.gif"></td>
				<td ><a href="javascript:void(0)" onclick="videoReset();">
				<img src="../images/reset2.jpg" border="0" ></a></td>-->
				<td>&nbsp;</td>
			</tr>
			<tr>
			<td align="right" >From Date</td>
			<td> <input type="text" name="from_date" id="from_date" class="textbox" value="<?php echo ($_SESSION['search']['from_date'] ? $_SESSION['search']['from_date'] : '')?>"/><a href="javascript:;" name="AnchorTo" id="AnchorTo" onClick="popUpCalendar(frmspecialitysearch.image1, document.getElementById('from_date'), 'dd-mm-yyyy')"><img src="../images/calendar.png" alt="Date Selector" name="image1" hspace="3" border="0" align="absmiddle" id="image1" onMouseOver="window.status='Pop up a calendar to select a date';return true" onMouseOut="window.status=''; return true;"></a></td>
			<td>To Date&nbsp;
			
			</td>
			<td><input type="text" name="to_date" id="to_date" class="textbox" value="<?php echo ($_SESSION['search']['to_date'] ? $_SESSION['search']['to_date'] : '')?>"/><a href="javascript:;" name="AnchorTo" id="AnchorTo" onClick="popUpCalendar(frmspecialitysearch.image2, document.getElementById('to_date'), 'dd-mm-yyyy')"><img src="../images/calendar.png" alt="Date Selector" name="image2" hspace="3" border="0" align="absmiddle" id="image2" onMouseOver="window.status='Pop up a calendar to select a date';return true" onMouseOut="window.status=''; return true;"></td>
			<!--<td align="left" >
				<input type="image" src="../images/search.gif"></td>
				<td ><a href="javascript:void(0)" onclick="videoReset();">
				<img src="../images/reset2.jpg" border="0" ></a></td>-->
				<td>&nbsp;</td>
				
			</tr>
			<tr>
			<td colspan="2"></td>
			<td align="left" >
			
				<input type="image" src="../images/search.gif"></td>
				<td ><a href="javascript:void(0)" onclick="videoReset();">
				<img src="../images/reset2.jpg" border="0" ></a></td>
			</tr>
			
			</form>
		</table>



<?php pageLinks($linkId,$msg);?>
<script>
	function videoReset(){
		//document.getElementById('video_search').value="";
		//document.frmspecialitysearch.submit();
		document.frmspecialitysearch.reset();
        location.href='list_videogallery.php?flag=1';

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
			<td width="40%"><strong>Video Name</strong></td>
			<!--td width="10%" nowrap="nowrap" align="center"><strong>Category</strong></td>
			<td width="10%" nowrap="nowrap" align="center"><strong>Video Icon</strong></td-->
			<td width="10%" nowrap="nowrap" align="center"><strong>Video File</strong></td> 
			<td width="15%" nowrap="nowrap" align="center"><strong>Posted Date</strong></td>
			<?php if($data_rightLink){ ?>
			<td  align="center"><strong>Action</strong></td>
			<?php  } ?>
		</tr>
<?php
	
	if($arrVideo){
	
	foreach($arrVideo as $key=>$val)
	{if($val['id'])					
	{        
		

?>
		<tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
			<td align="center"><?php echo ((COUNT*$_SESSION['search']['pgNo'])-COUNT+$key+1)?><input  name="id[]" align="right" type="hidden" value="<?php echo $val['id']?>" ></td>
			<td align="center"><input  name="priority[]" align="center" type="text" class="textbox" value="<?php echo $val['priority']?>" style="width:20px;"></td>
			<td><?php echo $val['title'];?></td>
			<!--td>
			<?php $category = $objCategory->getRow("category_id=".$val['category_id']);
			echo $category['category_name'];
			?>
			</td>
			<td nowrap="nowrap" align="center">
			<?php
			if($val['photo'])
		{	list($getWidthImg, $getHeightImg, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/videogallery/".$val['photo']);
			?>
			<a href="javascript:void(0);" onmouseover="showtrail('<?php echo SITE_ROOT?>uploaded_files/videogallery/<?php echo $val['photo']?>','<?php echo $val['photo_title']?>',<?php echo $getWidthImg?>,<?php echo $getHeightImg?>)" onmouseout="hidetrail();" class="item_nav" style="font-size:12px">Thumb</a>
			
			<?php } else {?>
			<img src="../images/error.gif"/>
			<?php }?>
			</td-->
			<td nowrap="nowrap" align="center">
			<?php
			if($val['video_upload']<>"")
			{
			
			?>
				<a href="javaScript:MM_openBrWindow('showVideo.php?vid=<?php echo $val['id']?>','','resizable=no, width=500, height=500, status=0, scrollbars=no,top=125,left=120')" class="item_nav" style="font-size:12px">Play</a>
			<?php
			} 
			else
			{
			?>
				<img src="../images/error.gif"/>
			<?php } ?>	
			</td>
			<td nowrap="nowrap" align="center"><?php echo date("d M Y",strtotime($val['news_date']));?></td>
			<?php if($data_rightLink){ ?>
			<td align="center">
			<?php 

			rightSideLinksAction($data_rightLink,$val['id'],$val['status'],$_SESSION['search']['pgNo'],"","",$val['featured'],"","",$val['home']);?>
			
			</td>
			<?php  } ?>
		   </tr>
<?php
		} 	
	}		
	}
	if($arrVideo){
?>			
		
		  <tr class="">
	                 <td colspan="2" align="center"><input  type="image" src="../images/priority.gif" name="submit"  ></td><td align="right" colspan="4">Displaying <?php echo $slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages1 )?$slNo+COUNT-1:$totalPages1?> of <?php echo $totalPages1?>&nbsp;&nbsp;</td><td colspan="3"> <table cellpadding="0" cellspacing="0" align="right"><?php echo $paginationStr?></table></td>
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
	
               location.href='list_videogallery.php?pgNo='+pageNo;
}
function MM_openBrWindow(theURL,winName,features){ 
		window.open(theURL,winName,features);
}

</script>
