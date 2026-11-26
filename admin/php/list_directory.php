<?php
ob_start();  
require ("../include/header.php");

define("COUNT",125);
					$pgNo			=	isset($_GET["pgNo"]) 	? $_GET["pgNo"] : 1;
					$from			= 	$pgNo * COUNT - COUNT;
					$urlPgNo		= 	"<a href=list_directory.php?pgNo={pgNo} class=mainlink>{pgTxt}</a> ";
					$objEC			=	new tblOp("directory");
                                        $tbl_relation=new tblOp("related_directory");
					$A_Z	=	array('A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z');		
	
					
	if($_REQUEST['did'])
		$objError	= $objEC->delete("directory_id = '{$_REQUEST['did']}'");
                $tbl_relation->delete("parent_id='{$_REQUEST['did']}' OR directory_id='{$_REQUEST['did']}'");

	if($_REQUEST['sid'])
	{	$status		= ($_GET["status"] == "1") ? "0" : "1";
		$objError	= $objEC->updateField(array('status' => $status), "directory_id = '{$_REQUEST['sid']}'");
		$msg="u";
	}	

$pgNo	 = $_GET["pgNo"] ? $_GET["pgNo"] : 1;	 
$from			= 	$pgNo * COUNT - COUNT;
$urlPgNo		= 	"<td><a href=list_directory.php?pgNo={pgNo} class=pageLink>{pgTxt}</a> </td>";
$slNo =$from+1;

$con=1;
if($letter){
        $con="title  LIKE '".$letter."%'";

$arrGetAll		=	$objEC->getLimit($from, COUNT, $con,"title");		
$totalPages1		=	$objEC->count($con);
$totalPages		=	ceil($totalPages1/COUNT);
$paginationStr 	= $objEC->getPageLinkNew($pgNo, $totalPages, $urlPgNo, COUNT);

}
else
{
	$arrGetAll		=	$objEC->getLimit($from, COUNT, $con,"title");		
	$totalPages1		=	$objEC->count($con);
	$totalPages		=	ceil($totalPages1/COUNT);
	$paginationStr 	= $objEC->getPageLinkNew($pgNo, $totalPages, $urlPgNo, COUNT);	
	
}


pageTitle("CONDITIONS & TREATMENTS");
	$data_rightLink=rightSideLinks();
	$colspan=$data_rightLink ? "4" : "6";
	

?>
<script type="text/javascript" src="../scripts/ajax-dynamic-content.js"></script>
	<script type="text/javascript" src="../scripts/ajax.js"></script>
	<script type="text/javascript" src="../scripts/ajax-tooltip.js"></script>
	<link rel="stylesheet" href="../scripts/ajax-tooltip.css" media="screen" type="text/css">
	<?php $letterTbl	=	'<table width="95%" border="0"cellpadding="2" cellspacing="1" align="center" class="tbl_content"><tr>';    
	foreach($A_Z as $key=>$val)
	{	$data		=	($letter==$val)	? '<b class="pageLink" style="font-size:13px;color:#ff0000">'.$val.'</b>' : '<a href=list_directory.php?letter='.$val.' class="title_link" >'.$val.'</a>' ; 
		$letterTbl	.=	'<td width=15  align="center">'.$data.'</td>';
	}	
	$letterTbl	.=	'</table>';	
	echo $letterTbl;  ?>
<?php pageLinks($linkId,$msg,2);?>
<table width="100%" border="0" cellpadding="0" align="center" cellspacing="0" height="300"> 
  <tr><td valign="top" align="center">
 <table width="95%" border="0" cellpadding="2" align="center" cellspacing="1" class="form_bg_content">


										
									</tr>
									<tr class="rowhead"> 
										<td width="5%" align="left"   height="22"><strong>SL#</strong></td>
										<td width="80%" align="left"  ><strong> Title</strong></td>
										
										<?php if($data_rightLink){ ?>
										<td align="center"  colspan="4" ><strong>Action</strong></td>
										<?php  } ?>
									</tr>
<?php	
	$i = 1;	
	if($arrGetAll){		
	foreach($arrGetAll as $key=>$val)
	{	if($val['directory_id']<>"")
		{
?>	
									<tr height="2" <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
										<td height="22" align="center"><?php echo ((COUNT*$pgNo)-COUNT+$i)?></td>
										<td align="left" valign="top"><a href="javascript:void(0);"   class="text"><?php echo $val['title']?></a></td>
										<?php if($data_rightLink){ ?>
										<td align="center"><?php 

			rightSideLinksAction($data_rightLink,$val['directory_id'],$val['status'],$pgNo);?></td>	
			<?php  } ?>						
									</tr>
<?php
			$i++;
		}
	} 
	}
	else{
?>
<table width="96%" align="center" border="0">
  <tr>
    <td class="row_odd" align="center">No data found!</td>
  </tr>
</table><br />
<?php }?>
</table>

<?php
if($letter){
?>

 <table width="95%" border="0" cellpadding="2" align="center" cellspacing="1" class="form_bg_content">
 <input type="hidden" name="letter" value="<?php echo $letter?>">
	 <tr >
	                 <td colspan="2"></td>					 
					 <td align="right">Displaying <?php echo $slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages1 )?$slNo+COUNT-1:$totalPages1?> of <?php echo $totalPages1?>&nbsp;&nbsp;</td>					 
					 <td colspan="3"> 					 					 
					 <table cellpadding="0" cellspacing="0" align="right"><?php echo $paginationStr?></table>					 
					 </td>
	        </tr>
	
	</table>
<?php
}
else
{
	?>
	<table width="95%" border="0" cellpadding="2" align="center" cellspacing="1" class="form_bg_content">
	 <tr >
	                 <td colspan="2"></td>					 
					 <td align="right">Displaying <?php echo $slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages1 )?$slNo+COUNT-1:$totalPages1?> of <?php echo $totalPages1?>&nbsp;&nbsp;</td>					 
					 <td colspan="3"> 					 					 
					 <table cellpadding="0" cellspacing="0" align="right"><?php echo $paginationStr?></table>					 
					 </td>
	        </tr>
	
	</table>
	<?php
}
?>
</td>
	        </tr></table>
<?php
	include("../include/footer.php");
 ob_end_flush();
 
 
?>
<script language="javascript">


function paginagtionLink(pageNo){
	
               location.href='list_directory.php?pgNo='+pageNo;
}
</script>
