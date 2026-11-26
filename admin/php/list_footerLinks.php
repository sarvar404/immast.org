<?php
	define("COUNT",25);
	include("../include/header.php");
	include("../../class/quick_access.php");
	
	$objQAccess =  new quick_access('quick_access');
	
	if($_POST && $_POST['isPriority']){
	/*	$ids	= $_POST["link_id"];
		$priority = $_POST["priority"];
		$getsize  = count($_POST["link_id"]);
		for($i=0; $i<$getsize; $i++){
			if(number_format($priority[$i])){
				$objError = $objHospital->updateField(array("priority" => "$priority[$i]"), "link_id = '$ids[$i]'");
			}		
		}
		header("location:list_hospitals.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=".UPDATED);
	*/	
	}
	
	$pgNo	 = $_POST['sPgNo']?1:($_GET["pgNo"] ? $_GET["pgNo"] : 1);
	$from	 = $pgNo * COUNT - COUNT;
	$sid	 = $_GET["sid"] ? $_GET["sid"] : "";
	$lid	 = $_GET["lid"] ? $_GET["lid"] : "";
	$urlPgNo = "<td><a href='javascript:void(0)' onclick='paginagtionLink({pgNo})' class=pagelink >{pgTxt}</a></td>";
	$slNo =$from+1;
	
	
	$cond="type='1' ";

	
    
    $arrQAccessList   	= $objQAccess->getQAccess_list($cond,$from,COUNT);
    $totalPages1 	= $objQAccess->getQAccess_list_count($cond);   
    $totalPages  	= ceil($totalPages1/COUNT);
    $paginationStr 	= $objQAccess->getPageLinkNew($pgNo, $totalPages, $urlPgNo, PAGE_SIZE);
	       
	pageTitle("FOOTER QUICK ACCESS");
	pageLinks($linkId);
	$data_rightLink=rightSideLinks();
	
	
	if($msg)
	require_once("../../include/message_area.php");
	
?>

<form action="" method="post" name="frm">
<table width="100%" border="0" cellpadding="2" align="center" cellspacing="0" height="300"> 
  <tr><td valign="top" align="center">
   <table width="95%" border="0" cellpadding="2" align="center" cellspacing="1" class="form_bg_content">
		<tr height="22" class="rowhead">
			<td width="4%"><strong>Sl#</strong></td>			
			<td width="76%"><strong>Link </strong></td>
			
		</tr>
<?php
	
	if($arrQAccessList){
	
	foreach($arrQAccessList as $key=>$val)
	{
	
	         
?>

		<tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
			<td align="center"><?php echo ((COUNT*$pgNo)-COUNT+$key+1)?><input  name="link_id[]" align="right" type="hidden" value="<?php echo $val['link_id']?>" ></td>
	
			<td><?php echo $val['link_text'];?></td>
			
		   </tr>
<?php
		 	
	}		
	}
	if($arrQAccessList1){
?>			
		
		  <tr>
	                 <td align="right"></td><td colspan="2" align="right">Displaying <?php echo $slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages1 )?$slNo+COUNT-1:$totalPages1?> of <?php echo $totalPages1?>&nbsp;&nbsp; <table cellpadding="0" cellspacing="0" align="right"><?php echo $paginationStr?></table></td>
	        </tr>
<?php
}

?>
	        
	</table>
	</td></tr>
	
	</table>
	<input type="hidden" name="isPriority"  id="isPriority" value="1">
</form>
	
	
	
<?php
	require_once("../include/footer.php");
	ob_end_flush();
?>
<script language="javascript">


function paginagtionLink(pageNo){
	
               location.href='list_footerLinks.php?pgNo='+pageNo;
}
</script>
