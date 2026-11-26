<?php
include("../include/header.php");

	
	$objApp			= new tblOp("seek_appoinment");
	$msg			= "";
	$did			= isset($_GET["did"]) ? $_GET["did"] : "";
	$id				= isset($_GET["id"]) ? $_GET["id"] : "";
	$status			= isset($_GET["status"]) ? $_GET["status"] : "1";


	// search start
             
        if($_REQUEST['flag']){
               unset($_SESSION['search']);
               $pgNo	 = $_GET["pgNo"] ? $_GET["pgNo"] : 1;
        }
                
     //$_SESSION['search']['searchHospitalId']=1;  
    //$_SESSION['search']['searchHospitalId']=$_REQUEST['searchHospitalId'] ? $_REQUEST['searchHospitalId'] :  $_SESSION['search']['searchHospitalId'];
    //$_SESSION['search']['app_date_time']=$_REQUEST['app_date_time'] ? $_REQUEST['app_date_time'] : $_SESSION['search']['app_date_time'];
    //$_SESSION['search']['status']=$_REQUEST['status'] ? $_REQUEST['status'] : $_SESSION['search']['status'];
       
             
        $_SESSION['search']['pgNo']=$pgNo ? $pgNo : $_SESSION['search']['pgNo'];        	
        $condition=1;
	if($_SESSION['search']['app_date_time']){
	        $searchDate= date("Y-m-d",strtotime($_SESSION['search']['app_date_time']));
	        $condition.=" and date_format(submit_date,'%Y-%m-%d')='$searchDate'";
	}
	/*
	if($_SESSION['search']['searchHospitalId']){
	      $dataLocation= $objHospital->getSingleField("locationId","hospitalId='{$_SESSION['search']['searchHospitalId']}'") ;
	      $condition.=" and hospitalId='{$_SESSION['search']['searchHospitalId']}'";
	}
	*/
	if($_SESSION['search']['status']){
	      $condition.=" and status='{$_SESSION['search']['status']}'";
	}
	
	// end search
	
	
	$from			= $_SESSION['search']['pgNo'] * COUNT - COUNT;
	$urlPgNo = "<td><a href='javascript:void(0)' onclick='paginagtionLink({pgNo})' class=pagelink >{pgTxt}</a></td>";
	$slNo =$from+1;
	if ($did){
		$objError	= $objApp->delete("booking_id = '$did'");
	}
	//echo $condition;
	//$arrGetRow		 	= $objApp->getAll($condition, "submit_date DESC");	
	$arrGetRow		 	= $objApp->getLimit($from, COUNT, $condition, "submit_date DESC");	
	
	$totalPages1			= $objApp->count($condition);
	$totalPages			= ceil($totalPages1/COUNT);
	$paginationStr 	= $objApp->getPageLinkNew($_SESSION['search']['pgNo'], $totalPages, $urlPgNo, COUNT);
	
	if(!$arrGetRow)
		$msg="There is no appointments against the date ".date("M d, Y",strtotime($date));
	
	
	pageTitle("SEEK APPOINMENT");
	$data_rightLink=rightSideLinks();	
	
?>
 <script language="javascript" type="text/javascript" src="../scripts/popcalendar.js"></script>
	<link href="../scripts/popcalendar.css" rel="stylesheet" type="text/css">

															
<table width="95%" border="0"cellpadding="2" cellspacing="1" align="center" class="tbl_content">
<form name="frmsearch" action="" method="GET">
 <tr height="35" valign="middle">
		<?php
	 if($_SESSION['role_id']==1){
	        $hospitalData=$objHospital->getOptions("hospitalId","hospitalName",$_SESSION['search']['searchHospitalId'],"status='1'","priority,hospitalName ASC");
	 }
	 else{
	        $hospitalData=$objHospital->assignedHospitals("hospitalId","hospitalName",$_SESSION['search']['searchHospitalId'],"h.status='1' and ur.userId='{$_SESSION['userid']}'","priority,hospitalName ASC");
	 }
           
	?>	
	<td>Posted Date&nbsp;:&nbsp;
        <input type="text" name="app_date_time" id="app_date_time" class="textbox" style="width:100px" value="<?php echo ($_SESSION['search']['app_date_time'] ? $_SESSION['search']['app_date_time'] : '')?>"/><a href="javascript:;" name="AnchorTo" id="AnchorTo" onClick="popUpCalendar(frmsearch.image1, document.getElementById('app_date_time'), 'dd-mm-yyyy')"><img src="../images/calendar.png" alt="Date Selector" name="image1" hspace="3" border="0" align="absmiddle" id="image1" onMouseOver="window.status='Pop up a calendar to select a date';return true" onMouseOut="window.status=''; return true;"></a>
       </td><td align="right" >Status&nbsp;</td><td>
	<select name="status" id="status" class="textbox" style="width:120px" >
		<option value="" selected>Select Status</option>
		<option value="1" <?php echo ($_SESSION['search']['status']==1) ? "selected" : "" ?> >Pending</option>
		<option value="2" <?php echo ($_SESSION['search']['status']==2) ? "selected" : "" ?>>Approved</option>
		<option value="3" <?php echo ($_SESSION['search']['status']==3) ? "selected" : "" ?>>Cancelled</option>
	</select>
	</td><td><input type="hidden" name="flag" value="1" class="textbox" ><input type="image" src="../images/search.gif"></td><td><a href="javascript:void(0)" onclick="resetSearch()"><img src="../images/reset2.jpg" border="0" ></a></td>
 </tr>
 </form>
</table>


<?php pageLinks($linkId);?>
<table width="100%" border="0" cellpadding="2" align="center" cellspacing="0" height="300"> 
<tr>
<td valign="top" align="center">
	<form action="" method="post" name="frm">
	<table width="95%" border="0" cellpadding="2" align="center" cellspacing="1" class="form_bg_content">
		<tr height="22" class="rowhead">
		<td width="5%" align="left" class="subhead" ><strong>SL#</strong></td>
		<td width="15%" height="22" align="center" class="subhead"><strong>Name</strong></td>
		<td width="20%" align="center"   class="subhead"><strong>Telephone</strong></td>
		<td width="20%" class="subhead" align="center"><strong>Submit. Date</strong></td>
		<td width="20%" class="subhead" align="center"><strong>App. Date</strong></td>
		<td width="30%" class="subhead" align="center"><strong>Purpose</strong></td>
		<?php if($data_rightLink){ ?>
		<td align="center" class="subhead" colspan="2"><strong>Action</strong></td>
		<?php  } ?>
		</tr>
		<?php	
			$i = 1;			
			if($arrGetRow){
			foreach($arrGetRow as $key => $val){
			if($val['booking_id'] <> ""){
			if (!$uid == $val['booking_id']){
		?>
							<tr  height="23"<?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
									<td width="5%" height="18" align="center" valign="top" class="normaltext"><?php echo ((COUNT*$_SESSION['search']['pgNo'])-COUNT+$i)?></td>
									<td width="15%"  height="23" align="left" valign="top">&nbsp;<?php echo $val['patient_name']?></td>
									<td width="20%"  valign="top" align="center">&nbsp;<?php echo $val['phone']?></td>
									<td width="20%" valign="top" align="center"><?php echo date("d-M-Y",strtotime($val['submit_date']))?></td>
									<td width="20%" valign="top" align="center"><?php echo date("d-M-Y",strtotime($val['app_date_time']))?></td>
									<td width="30%"  valign="top" align="center">&nbsp;<?php echo $val['purpose']?></td>
									<?php if($data_rightLink){ ?>
									<td align="center"><?php rightSideLinksAction($data_rightLink,$val['booking_id'],$val['status']);?></td>
									<?php  } ?>
							</tr>	
							<?php
			}
	
		}
	$i++;
	}
?>
<tr>
							<td colspan="2">
								&nbsp;
							</td>
							<td align="right">Displaying <?php echo $slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages1 )?$slNo+COUNT-1:$totalPages1?> of <?php echo $totalPages1?>&nbsp;&nbsp;
							</td>
							<td colspan="3"> 
								<table cellpadding="0" cellspacing="0" align="right"><?php echo $paginationStr?></table>
							</td>
						</tr>
						<?php } else {?>
						<tr height="22" class="row_even" align="center"><td colspan="7"><strong>No Records Found</strong></td></tr>
<?php } ?>	
	</table>
	</form>
</td>
</table>
<br />
<script>
function resetSearch(){
        document.frmsearch.reset();
        location.href='list_appointments.php?flag=1';
}

function paginagtionLink(pageNo){
	
               location.href='list_appointments.php?pgNo='+pageNo;
}

</script>
<?php	include("../include/footer.php");?>
