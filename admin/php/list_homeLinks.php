<?php 
include("../include/header.php");
include("../../class/links.php");

define("COUNT", 25);
$objLinks 			= new tblOp('home_sections');
$lid				= isset($_GET["lid"]) ? $_GET["lid"] : "";
$did				= isset($_GET["did"]) ? $_GET["did"] : "";
if ($_REQUEST['did']){
	$objError	= $objLinks->delete("home_id='{$_REQUEST['did']}'");
	$msg	= "Link deleted successfully";	
}
if($_POST){
	$ids		= $_POST["home_id"];
	$priority	= $_POST["priority"];
	$getsize	= count($_POST["home_id"]);
	for($i=0; $i<$getsize; $i++){
		if(number_format($priority[$i])){
			$objError	= $objLinks->updateField(array("priority" => "$priority[$i]"), "home_id = '$ids[$i]'");
		}
	}
	$msg		= "p";
}

if ($_REQUEST['sid']){
	$status		= ($_GET["status"] == 1) ? 0 : 1;
	$objError	= $objLinks->updateField(array('status' => $status), "home_id = '{$_REQUEST['sid']}'");
	$msg		= "s";
}

	if($_REQUEST['flag']){
		   unset($_SESSION['search']);
		   $pgNo	 = 1;
	}
	
	$_SESSION['search']['pgNo']=$pgNo ? $pgNo : $_SESSION['search']['pgNo'];
	
	$from	 = $_SESSION['search']['pgNo'] * COUNT - COUNT;
	$sid	 = $_GET["sid"] ? $_GET["sid"] : "";
	$lid	 = $_GET["lid"] ? $_GET["lid"] : "";
	$urlPgNo = "<td><a href='javascript:void(0)' onclick='paginagtionLink({pgNo})' class=pagelink >{pgTxt}</a></td>";
	$slNo =$from+1;
	

    $arrGetMenu	= $objLinks->getLimit($from,COUNT,"" , "priority");	
    $totalPages1 	= $objLinks->count("");	
    $totalPages  	= ceil($totalPages1/COUNT);
    $paginationStr 	= $objHospital->getPageLinkNew($_SESSION['search']['pgNo'], $totalPages, $urlPgNo, PAGE_SIZE);

	pageTitle("List Home Links");
	$data_rightLink=rightSideLinks();
	

?>
<?php pageLinks($linkId,$msg);?>
<script language="javascript" type="text/javascript" src="../scripts/ViewImage.js"></script>
<link href="../../scripts/ViewImage.css" rel="stylesheet" type="text/css">
<DIV id=preview_div style="DISPLAY: none; Z-INDEX: 110; POSITION: absolute"></DIV>
<table width="100%" border="0" cellpadding="2" align="center" cellspacing="0" height="300"> 
<form action="" method="post" name="frm">
  <tr><td valign="top" align="center">
   <table width="95%" border="0" cellpadding="2" align="center" cellspacing="1" class="form_bg_content">
		<tr height="22" class="rowhead">
			<td width="4%"><strong>Sl#</strong></td>
			<td width="6%"><strong>Priority</strong></td>
			<td width="60%"><strong>Title</strong></td>
			<td width="20%"><strong>Image </strong></td>
			<?php if($data_rightLink){ ?>
			<td  align="center"><strong>Action</strong></td>
			<?php  } ?>
		</tr>
<?php
	
	if($arrGetMenu){
	
	foreach($arrGetMenu as $key=>$val)
	{
	
	         
?>

		<tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
			<td align="center"><?php echo ((COUNT*$_SESSION['search']['pgNo'])-COUNT+$key+1)?><input  name="home_id[]" align="right" type="hidden" value="<?php echo $val['home_id']?>" ></td>		
			<td align="center"><input  name="priority[]" align="right" type="text" class="textbox" value="<?php echo $val['priority']?>" style="width:20px;"></td>	
			<td><?php echo $val['title'];?></td>
			<td align="center" nowrap="nowrap">
			<?php 		if($val['image']){
				list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/home/".$val['image']);

?>
				<a href="#" onmouseover="showtrail('<?php echo SITE_ROOT?>uploaded_files/home/<?php echo $val['image']?>','<?php echo $val['title']?>',<?php echo $ImgWidth?>,<?php echo $ImgHeight?>)" onmouseout="hidetrail();"><img src="../images/view.png" border="0" /></a>				
				</a>				
<?php
	}
?>
			
			</td>
			<?php if($data_rightLink){ ?>
			<td align="center">
			<?php 

			rightSideLinksAction($data_rightLink,$val['home_id'],$val['status'],$_SESSION['search']['pgNo']);?>
			
			</td>
			<?php  } ?>
		   </tr>
<?php
		 	
	}		
	}
	if($arrGetMenu){
?>			
		
		  <tr>
	                 <td colspan="2"><input  type="image" src="../images/priority.gif" name="submit"  ></td><td align="right">Displaying <?php echo $slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages1 )?$slNo+COUNT-1:$totalPages1?> of <?php echo $totalPages1?>&nbsp;&nbsp;</td><td colspan="3"> <table cellpadding="0" cellspacing="0" align="right"><?php echo $paginationStr?></table></td>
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
	

<script>
function paginagtionLink(pageNo){
	
               location.href='list_links.php?pgNo='+pageNo;
}
</script>

<?php
	include("../include/footer.php");
?>
