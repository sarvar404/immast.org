<?php
	include("../include/header.php");
	include("../../class/banners.php");
	
	$objBanner 		= new banners('bannerManagement');
	$objHospital 	= new hospitals("hospitalMaster");
	
	define("COUNT",10);
	$pgNo				= 	isset($_GET["pgNo"]) ? $_GET["pgNo"] : 1;
	$from				= 	$pgNo * COUNT - COUNT;
	
	
	/*************Starts - DELETE***************/
    if($_REQUEST['did']){
        $did=$_REQUEST['did'];    	
    	$arrGetRow =	$objBanner->getSingleField("banner_image","bannerId ='$did'");
    	if($arrGetRow['banner_image']){
			$path = DIR_ROOT."uploaded_files/banners/".$arrGetRow['banner_image'];
			unlink($path);		
		}	
    	$objBanner->delete("bannerId=".$did);    	
    	
    	header("location:list_logo.php?pgNo=$pgNo&lid=$lid&linkId=$linkId&msg=d");
    }
	/**************Endss - DELETE***************/
	
	/*************Starts - UPDATE***************/
	if($_REQUEST['sid']){
		$status = ($_GET['status']=='1') ? '0' : '1';       
		$objBanner->updateField(array("status"=>$status),"bannerId=".$_REQUEST['sid']);
		$msg="s";
		
	}
	/**************Ends - UPDATE***************/
    if($_POST && $_POST['isPriority']){
    
		$ids		= $_POST["bannerId"];
		$priority 	= $_POST["priority"];
		$getsize  	= count($_POST["bannerId"]);
		for($i=0; $i<$getsize; $i++){
			if(number_format($priority[$i])){
				$objError = $objBanner->updateField(array("priority" => "$priority[$i]"), "bannerId = '$ids[$i]'");
			}		
		}
		header("location:list_logo.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=Priority ".UPDATED);
	}	

	if($_REQUEST['flag']){
               unset($_SESSION['search']);
               $pgNo	 = 1;
               $msg="";
        }
        $_SESSION['search']['searchHospitalId']=1;

				
		$_SESSION['search']['bannerTitle']=$_REQUEST['bannerTitle'] ? $_REQUEST['bannerTitle'] :  $_SESSION['search']['bannerTitle'];
             
        $_SESSION['search']['pgNo']=$pgNo ? $pgNo : $_SESSION['search']['pgNo'];

	
	$from	 = $_SESSION['search']['pgNo'] * COUNT - COUNT;
	$sid	 = $_GET["sid"] ? $_GET["sid"] : "";
	$lid	 = $_GET["lid"] ? $_GET["lid"] : "";
	$urlPgNo = "<td><a href='javascript:void(0)' onclick='paginagtionLink({pgNo})' class=pagelink >{pgTxt}</a></td>";
	$slNo =$from+1;
	
	
	$cond=1;
		
	if($_SESSION['search']['bannerTitle']){
		$cond.=" and bannerTitle like '".$_SESSION['search']['bannerTitle']."%'";	
	}
	
	//echo "Here= ".$cond;
	
    $arrBanner   	= $objBanner->getLimit($from, COUNT," $cond ","priority ASC");
    
   // print_r($arrBanner);
  
    $totalPages1 	= $objBanner->count($cond);   
    $totalPages  	= ceil($totalPages1/COUNT);
    $paginationStr 	= $objBanner->getPageLinkNew($_SESSION['search']['pgNo'], $totalPages, $urlPgNo, PAGE_SIZE);
	       
	
	pageTitle("List Settings");
	$data_rightLink=rightSideLinks();
	
	
	
	
message($msg);
?>
<script language="javascript" type="text/javascript" src="../scripts/ViewImage.js"></script>
<link href="../../scripts/ViewImage.css" rel="stylesheet" type="text/css">
<DIV id=preview_div style="DISPLAY: none; Z-INDEX: 110; POSITION: absolute"></DIV>	



<table width="95%" border="0"cellpadding="2" cellspacing="1" align="center" class="tbl_content">
<!--form name="frmsearch" action="" method="POST">
 <tr height="35" valign="middle">
 	<td align="right" >Title&nbsp;</td><td>
		<input type="text" name="bannerTitle" id="bannerTitle" class="textbox" style="width:160px" value="<?php echo $_SESSION['search']['bannerTitle']?>">
	</td>
	<input type="hidden" name="flag" value="1" >
	<td><input type="image" src="../images/search.gif"></td><td><a href="javascript:void(0)" onclick="hospitalReset();"><img src="../images/reset2.jpg" border="0" ></a></td><td width="80%"></td>
 </tr>
 
</form-->
</table>

<?php pageLinks($msg);?>

<script>
function hospitalReset(){
	document.frmsearch.reset();
    location.href='list_banners.php?flag=1';

}
</script>

<table width="100%" border="0" cellpadding="2" align="center" cellspacing="0" height="300"> 
<form action="" method="post" name="frm">
  <tr><td valign="top" align="center">
   <table width="95%" border="0" cellpadding="2" align="center" cellspacing="1" class="form_bg_content">
		<tr height="22" class="rowhead">
			<td width="4%"><strong>Sl#</strong></td>
			<!--td width="6%"><strong>Priority</strong></td-->
			<td width="60%"><strong>Title</strong></td>
			<td width="15%" align="center"><strong>Image </strong></td>
			<?php if($data_rightLink){ ?>
			<td  align="center"><strong>Action</strong></td>
			<?php  } ?>
		</tr>
<?php
	//print_r($arrBanner);
	if($arrBanner){
	
	foreach($arrBanner as $key=>$val)
	{
	
	         
?>

		<tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
			<td align="center"><?php echo ((COUNT*$_SESSION['search']['pgNo'])-COUNT+$key+1)?><input  name="bannerId[]" align="right" type="hidden" value="<?php echo $val['bannerId']?>" ></td>		
			<!--td align="center"><input  name="priority[]" align="right" type="text" class="textbox" value="<?php echo $val['priority']?>" style="width:20px;"></td-->	
			<td><?php echo $val['bannerTitle'];?></td>
			<td align="center" nowrap="nowrap">
			<?php 		if($val['banner_image']){
				list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/banners/".$val['banner_image']);

?>
				<a href="#" onmouseover="showtrail('<?php echo SITE_ROOT?>uploaded_files/banners/<?php echo $val['banner_image']?>','<?php echo $val['image_title']?>',<?php echo $ImgWidth?>,<?php echo $ImgHeight?>)" onmouseout="hidetrail();"><img src="<?php echo SITE_ROOT?>uploaded_files/banners/<?php echo $val['banner_image']?>" border="0" height="22" width="65" /></a>				
				</a>				
<?php
	}
?>
			
			</td>
			<?php if($data_rightLink){ ?>
			<td align="center">
			<?php 

			rightSideLinksAction($data_rightLink,$val['bannerId'],$val['status'],$_SESSION['search']['pgNo']);?>
			
			</td>
			<?php  } ?>
		   </tr>
<?php
		 	
	}		
	}
	if($arrBanner){
?>			
		
		  <tr>
	                 <td colspan="2">
					 <!--input  type="image" src="../images/priority.gif" name="submit"  ></td-->
					 <td align="right">Displaying <?php echo $slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages1 )?$slNo+COUNT-1:$totalPages1?> of <?php echo $totalPages1?>&nbsp;&nbsp;</td><td colspan="3"> <table cellpadding="0" cellspacing="0" align="right"><?php echo $paginationStr?></table></td>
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
	
               location.href='list_banners.php?pgNo='+pageNo;
}
</script>
