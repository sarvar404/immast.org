<?php

require_once("../include/header.php");
include_once("../../include/config.php");
    $objJobs	= 	new tblOp("enquiry");
	$objEnq	= 	new tblOp("enquiry");

    $enquiry = $objEnq->getAll();
    // print_r($enquiry);
    // die;

	$objJC		=	new  tblOp("job_category");		

	define("COUNT",125);

    $pgNo	 = $_GET["pgNo"] ? $_GET["pgNo"] : 1;

    $_SESSION['search']['pgNo']=$pgNo ? $pgNo : $_SESSION['search']['pgNo'];

	//$from			= $pgNo * COUNT - COUNT;

	$from	 = $_SESSION['search']['pgNo'] * COUNT - COUNT;

	$sid	 = $_GET["sid"] ? $_GET["sid"] : "";

	$lid	 = $_GET["lid"] ? $_GET["lid"] : "";

	$type			= ($_GET['type']) ? $_GET['type'] : 0;

	$slNo =$from+1;

	$urlPgNo = "<td><a href=list_listJobs.php?pgNo={pgNo}&sid=$sid&linkId=$linkId class=pagelink >{pgTxt}</a></td>";



	if($_REQUEST['flag']){

		unset($_SESSION['search']);

		$pgNo	 = $_GET["pgNo"] ? $_GET["pgNo"] : 1;

	}
	$uri = SITE_ROOT . $_SERVER["REQUEST_URI"];
	if(isset($_GET['del_id'])){
		$id = $_GET['del_id'];
		$old_uri = base64_decode($_GET['old_uri']);
		$qur = "DELETE FROM `enquiry` WHERE id='$id'";
		$del = mysqli_query($connection, $qur);
		if($del){
			$_GET['del_id'];
			print("<script>window.location.href='".$old_uri."';</script>");
		}
}


if ($did){

	// $objError	= $objJobs->delete("job_id = '$did'");

}


$job_id = $_GET['id'];
if ($job_id && isset($_GET["status"])){

	$status		= ($_GET["status"] == "A") ? "C" : "A";

	// $objError	= $objJobs->updateField(array('job_status' => $status), "job_id = '$job_id'");

}



if($_POST && $_POST['isPriority']){

		$ids	= $_POST["job_id"];

		$priority = $_POST["priority"];

		$getsize  = count($_POST["job_id"]);

		for($i=0; $i<$getsize; $i++){

			if(number_format($priority[$i])){

				$objError = $objJobs->updateField(array("priority" => "$priority[$i]"), "job_id = '$ids[$i]'");

			}		

		}

		

		//header("location:list_photogallery.php?lid=$lid&sid=$sid&linkId=$linkId");

		//exit;

	}

if($type){

	//$condition="job_category='$type' and job_status='A'";
	$condition="job_category='$type'";

}else{

	//$condition="job_status='A'";
	$condition="";

}



$arrGetAll		= $objJobs->getLimit($from, COUNT, $condition, "priority ASC");


$totalPages		= $objJobs->count($condition, "job_posted_date DESC");

$totalPages		= ceil($totalPages/COUNT);

$paginationStr 	= $objJobs->getPageLinkNew($_SESSION['search']['pgNo'], $totalPages, $urlPgNo, PAGE_SIZE);



 pageTitle("User Enquiry");

 $data_rightLink=rightSideLinks();	



?>

	<table width="95%" border="0" cellpadding="2" cellspacing="1" align="center" class="tbl_content">		
		<input type="hidden" name="flag" value="1" class="textbox" style="width:180px">

			<tr height="35" valign="middle">

				<!-- <td>Category</td> -->

				 <td>
				 <a href="https://immast.org/admin/php/excel_userEnquiry.php" style="border: 1px solid black; textdecoration:none;padding:2px;">Export in Excel</a>
					<!-- <form name="f1"  action="" method="post">

						<select name="job_category" class="textbox" onchange="location.href='list_listJobs.php?pgNo=<?php echo $pgNo?>&lid=<?php echo $lid?>&linkId=<?php echo $linkId?>&type='+this.value">

							<option value="">View All</option>

							<?php echo $objJC->getOptions("jc_id","jc_name",$type,"jc_status = '1'");?>

						</select>

					</form> -->

				 </td>

			</tr>

		</table>







<?php #pageLinks($linkId,$msg);?>



<table width="95%" border="0" cellpadding="2" cellspacing="0" align="center">

<tr> 

	<td valign="top" class="normaltext" align="center">

	<form action="" method="post" name="frm">

		<table width="100%" border="0" cellpadding="0" cellspacing="0">

			<tr>

				<td width="100%" class="normaltext" align="left" valign="middle" height="22">

			<table width="100%" border="0" cellpadding="1" cellspacing="1"  bgcolor="#FFFFFF" class="tbl_content">

			<tr class="rowhead"> 

				<td width="33" align="left"   height="22"><strong>SL#</strong></td>

				<td width="5%" align="center"><strong>Name</strong></td>

				<td align="left"   height="22">&nbsp;<strong>Email</strong></td>

				<td align="left"  >&nbsp;<strong>Mobile</strong></td>
				<td align="left"  >&nbsp;<strong>Specialty</strong></td>
				<td align="left"  >&nbsp;<strong>Course</strong></td>
				<td align="left"  >&nbsp;<strong>City</strong></td>
				<td align="left"  >&nbsp;<strong>State</strong></td>

				<!--<td align="left"  >&nbsp;<strong>Job Vacancy</strong></td>-->

				<td align="left"  >&nbsp;<strong>Date</strong></td>

				<?php if($data_rightLink){ ?>																																	

				<td align="center"  colspan="3" ><strong>Action</strong></td>

				<?php }?>

			  </tr>			   			

				<?php	

				$i=1;		

			//	if ($arrGetAll){
			

				foreach($enquiry as $val){

				if($val['id'] <> ""){ 

				?>		

				<tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>> 

				<td width="33" height="22" align="center" class="normaltext"><?php echo ((COUNT*$pgNo)-COUNT+$i)?><input name="job_id[]" type="hidden" id="job_id[]" value="<?php echo $val['job_id']?>" size="1" maxlength="2"></td>

				<!-- <td align="center"><input  name="priority[]" align="center" type="text" class="textbox" value="<?php #echo $val['priority']?>" style="width:20px;"></td> -->

				<td align="left" class="normaltext">&nbsp;<?php echo $val['name']?></td>
				<td align="left" class="normaltext">&nbsp;<?php echo $val['email']?></td>

				<td  align="left" class="normaltext">&nbsp;<?php echo $val['phone']?></td>
				<td  align="left" class="normaltext">&nbsp;<?php echo $val['specialty']?></td>
				<td  align="left" class="normaltext">&nbsp;<?php echo $val['query']?></td>
				<td  align="left" class="normaltext">&nbsp;<?php echo $val['city']?></td>
				<td  align="left" class="normaltext">&nbsp;<?php echo $val['state']?></td>

				<td  align="left" class="normaltext">&nbsp;<?php echo date("M d, Y", strtotime($val['created_at']))?></td>

				<?php if($data_rightLink){ ?>										  										  										  

				<!-- <td width="5%" align="center"><a href="editJob.php?uid=<?php echo $val['job_id']?>&pgNo=<?php echo $pgNo?>&amp;type=<?php echo $type?>"><img src="../images/b_edit.png" alt="Edit"border="0"></a></td> -->

				<!-- <td width="5%" align="center"><a href="#list_listJobs.php?pgNo=<?php echo $pgNo?>&amp;did=<?php echo $val['job_id']?>&amp;type=<?php echo $type?>"><img src="../images/b_drop.png" alt="Delete" border="0"></a></td> -->

				<td width="5%" align="center" valign="middle"><a href="#list_listJobs.php?id=<?php echo $val['job_id']?>&amp;status=<?php echo $val['job_status']?>&amp;type=<?php echo $type?>&pgNo=<?php echo $pgNo?>">

				<a href="<?= $uri ?>&del_id=<?php echo $val['id'] ?>&old_uri=<?= base64_encode($uri) ?>" onclick="return confirm('Confirm for deleting.');"><img src="https://www.yashodahospital.org/admin/images/cross.gif" alt="" /></a>

				</a>

				</td>							

				<?php }?>

			</tr>

			<?php

			}

			$i++;

			}

			//}
			//else{

			?>

			<!--tr><td colspan="8" align="center">No Record Found !</td></tr-->

			<?php

			//}

				//if($totalPages){

			?>			

					

					  <tr class="" style="display:none;">

								 <td colspan="2" align="center">
								 <input type="hidden" name="isPriority"  id="isPriority" value="1">
								 <input type="image" src="../images/priority.gif" name="submit"></td>
								 <td align="right" colspan="4">Displaying <?php echo $slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages )?$slNo+COUNT-1:$totalPages?> of <?php echo $totalPages?>&nbsp;&nbsp;</td><td colspan="3"> 
								 <table cellpadding="0" cellspacing="0" align="right"><?php echo $paginationStr?></table></td>

						</tr>

			<?php

			//}

			?>

		 </table>



             </td>

	</tr>

	</table>

	</form>

        </td>

	</tr>

	</table>

<?php

	include("../include/footer.php");

?>



<script type="text/javascript">

function paginagtionLink(pageNo){

	location.href='list_listJobs.php?pgNo='+pageNo;

}

function MM_openBrWindow(theURL,winName,features){ 

	window.open(theURL,winName,features);

}

</script>

