<?php
require("../include/header.php");

$objCS		= new tblOp("community_services");
$objDoctor = new tblOp("doctors");
$objSpeciality = new tblOp("specialityMaster");
$getAllDoctors =$objDoctor->getAll("status='1'","first_name,priority","");

$cond=1;
if (isset($_GET["did"])){
	$objError		= $objCS->delete("id='$did'");
	header("location:list_communityservices.php?msg=d");
}

if ($_GET["sid"]){
	$status			= ($_GET["status"] == "1") ? "0" : "1";
	$objError		= $objCS->update(array('status' => $status), "id = '{$_GET["sid"]}'");
	$msg="s";
}

if($_REQUEST['fid']){
				//$objCS->update(array("featured"=>'N'),"");
				  $fid=$_REQUEST['fid'];
	        $allfeatured		= 	($_REQUEST['featured'] == "1") ? "0" : "1";
	       
	        $objError	= 	$objCS->updatefield(array('featured' => $allfeatured), "id = '$fid'");
				header("Location:list_communityservices.php?pgNo=$pgNo&msg=f");
	if(!is_a($objError,"PEAR_Error"))
	
		$msg	=	"f";
}

$msg = $_REQUEST['msg'];
	
if($_POST){
	$id=	$_POST['id'];
	$id=1;
	$count	=	count($_POST['id']);
	$prty	=	$_POST['priority'];
	for($i=0;$i < $count;$i++){
		$objCS->update(array("priority"=>$prty[$i]),"id=".$id[$i]);
	}
	header("location:list_communityservices.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId");
}

if($_REQUEST['flag']){
               unset($_SESSION['search']);
               $pgNo	 = 1;
}

$_SESSION['search']['searchHospitalId']=$_REQUEST['searchHospitalId'] ? $_REQUEST['searchHospitalId'] :  $_SESSION['search']['searchHospitalId'];
		
		$_SESSION['search']['specialityId']=$_REQUEST['specialityId'] ? $_REQUEST['specialityId'] :  $_SESSION['search']['specialityId'];
             
        $_SESSION['search']['pgNo']=$pgNo ? $pgNo : $_SESSION['search']['pgNo'];
        
        $from	 = $_SESSION['search']['pgNo'] * COUNT - COUNT;
	$sid	 = $_GET["sid"] ? $_GET["sid"] : "";
	$lid	 = $_GET["lid"] ? $_GET["lid"] : "";
	$urlPgNo = "<td><a href='javascript:void(0)' onclick='paginagtionLink({pgNo})' class=pagelink >{pgTxt}</a></td>";
	$slNo =$from+1;
	
	
	$cond=1;
	if($_SESSION['search']['searchHospitalId']){
		$cond.=" and hospitalId={$_SESSION['search']['searchHospitalId']}";	
	}
	
	if($_SESSION['search']['specialityId']){
		$cond.=" and specialityId=".$_SESSION['search']['specialityId'];	
	}


	
	$getAllcommunity_services		= $objCS->getLimit($from, COUNT,$cond, "title");
	$totalPages1		= $objCS->count($cond,"priority");
	$totalPages		= ceil($totalPages1/COUNT);
	 $paginationStr 	= $objCS->getPageLinkNew($_SESSION['search']['pgNo'], $totalPages, $urlPgNo, PAGE_SIZE);


pageTitle("List Community Services");

	$data_rightLink=rightSideLinks();



?>


<?php
$linkId=2;
	pageLinks($linkId,$msg);
	$colspan=$data_rightLink ? "3" : "5";
	if($getAllcommunity_services){
	?>
	
	<table border="0" cellpadding="3" cellspacing="1" align="center" width="95%" class="form_bg_content">
	<form name="formname" method="post" action="" enctype="multipart/form-data">
	<tr class="rowhead"> 
	<td width="4%" align="center" height="22" ><strong>SL#</strong></td>
	
	<td width="20%" align="left" ><strong>Title </strong></td>
	<td width="45%" align="left"><strong>Pdf File</strong></td>
	<td width="45%" align="left"><strong>Added On</strong></td>
	<?php if($data_rightLink){ ?>
	<td colspan="4" align="center"><strong>Action</strong></td>
	<?php  } ?>
	</tr>
	<?php
	$i = 1;			
	foreach($getAllcommunity_services as $key => $val)
	{
		if($val['id']  <> "")
		{
			$featured		=	'<a href="list_communityservices.php?featuredid='.$val['id'].'&featured='.$val['featured'].'&pgNo='.$pgNo.'"><img src="../images/applications.gif" width="16" height="16" border=0 alt="Featured"></a>';
		$nonfeatured	=	'<a href="list_communityservices.php?featuredid='.$val['id'].'&featured='.$val['featured'].'&pgNo='.$pgNo.'"><img src="../images/applications2.png" width="16" height="16" border=0 alt="Non Featured"></a>';
			?>				 
			<tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>> 
			<td height="22" align="center" class="text"><?php echo ((COUNT*$_SESSION['search']['pgNo'])-COUNT+$i)?><input type="hidden" name="id[]" value="<?php echo $val['id']?>"></td>
						<td align="left" class="text"><?php echo $val['title']?></td>
			
			<td align="left" class="text"><?php echo $val['pdf_file']?></td>
				<td align="left" class="text"><?php echo date("d-M-Y",strtotime($val['added_date']))?></td>
			
			<?php if($data_rightLink){ ?>
			<td  align="center"><?php rightSideLinksAction($data_rightLink,$val['id'],$val['status'],"","","");?></td>
			<?php  } ?>
			</tr>
	<?php
		$i++;
		}
	}
	?>
	
	</table> 			 
	<table border="0" cellpadding="0" cellspacing="0" align="center" width="95%" class="form_bg_content">
	 <tr >
	                 <td colspan="2"><input  type="image" src="../images/priority.gif" name="submit"  ></td><td align="right">Displaying <?php echo $slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages1 )?$slNo+COUNT-1:$totalPages1?> of <?php echo $totalPages1?>&nbsp;&nbsp;</td><td colspan="3"> <table cellpadding="0" cellspacing="0" align="right"><?php echo $paginationStr?></table></td>
	        </tr>
	</form>
	</table>
	
	
	
	<?php
	}
	
	if(!$totalPages){
			echo '<table border="0" cellpadding="3" cellspacing="1" align="center" width="96%" >
	<tr class="errortext"> <td align="center"><b>Sorry,There is no data found</b></td></tr></table>';
	}
	?>
	
	
		
<?php
	include("../include/footer.php");
?>
<script language="javascript">
function paginagtionLink(pageNo){
	 location.href='list_communityservices.php?pgNo='+pageNo;
}
function hospitalReset(){
	document.frmsearch.reset();
        location.href='list_communityservices.php?flag=1';

}
</script>
