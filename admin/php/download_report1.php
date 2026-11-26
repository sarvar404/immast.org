<?php


ob_start();

require_once("../include/mscFunctions.php");
require_once("../../include/config.php");
require_once("../../class/tblOp.php");
$objDoctor  	= new tblOp('doctors');
$objSpeciality 	= new tblOp("specialityMaster");
mysqli_connect("localhost","saiwebte_jghClU","jghClU@!@#$");
mysqli_select_db("saiwebte_jgh_client_db");
function getCurrentStatus($booking_id) {
    
	  $query = "select * from quote_to_remarks where booking_id = '".$booking_id."' order by qremark_id desc limit 1";
	  $sql = @mysqli_query($query); 
	  if(@mysqli_num_rows($sql) > 0) {
	  
	     $rec = @mysqli_fetch_array($sql);
		 return  getStatusName($rec["qmid"]);
	  } else {
	  
	     return "Fresh";
	  }  
	 
   }
   
   function getStatusName($id) {

  $query = "select * from quote_master where qmid='".$id."'";
  $sql = @mysqli_query($query);
  $rec = @mysqli_fetch_array($sql);
  
  return  ucfirst($rec["status_name"]);
}
	
$name = $_GET['name'];
$app_scheduled_date  =$_GET['app_scheduled_date'];
$app_scheduled_todate = $_GET['app_scheduled_todate'];
$date_range=$_GET['date_range'];
$status=$_GET['status'];

if($app_scheduled_date && $app_scheduled_todate){
	$date_form =  date('Y-m-d',strtotime($app_scheduled_date));
	$date_to =  date('Y-m-d',strtotime($app_scheduled_todate));
	$condition .= " date(submit_date)>='".$date_form."' && date(submit_date)<='".$date_to."'";
}
elseif($app_scheduled_date){
	$searchDate= date("Y-m-d",strtotime($app_scheduled_date));
	$condition.=" and date_format(submit_date,'%Y-%m-%d')='$searchDate'";
}
elseif($app_scheduled_todate){
	$searchtoDate= date("Y-m-d",strtotime($app_scheduled_todate));
	$condition.=" and date_format(submit_date,'%Y-%m-%d')='$searchtoDate'";
}
if($status){
	$condition.=" and status='{$status}'";
	$status = $status;
	$status_count			= $objApp->count($condition);
}
if($name){
	$condition.=" and patient_name='{$name}'";
}
if($date_range)
{
	if($date_range==7){
		$curr_date =  date('d-M-Y');
		$last7days = date("d-M-Y",strtotime(date("d-M-Y", strtotime($curr_date)) . " -7 day"));
		$condition .= "date(submit_date)>='".date("Y-m-d",strtotime($last7days))."'";
	}
	if($date_range==30){
		$curr_date =  date('d-M-Y');
		$last30days = date("d-M-Y",strtotime(date("d-M-Y", strtotime($curr_date)) . " -30 day"));
		$condition .= "date(submit_date)>='".date("Y-m-d",strtotime($last30days))."'";
	}
	if($date_range==90){
		$curr_date =  date('d-M-Y');
		$last90days = date("d-M-Y",strtotime(date("d-M-Y", strtotime($curr_date)) . " -90 day"));
		$condition .= "date(submit_date)>='".date("Y-m-d",strtotime($last90days))."'";
	}
}
if($app_scheduled_date || $app_scheduled_todate || $app_scheduled_date || $app_scheduled_todate || $status || $name || $date_range)
{

$query = mysqli_query("select * from  seek_appoinment where $condition order by booking_id desc "); 
}
else
{

$query = mysqli_query("select * from  seek_appoinment  order by booking_id desc"); 

}
 $html_string='<table border="1">';
	 $html_string.='<tr style="font-size:14px;">
	 	<td colspan="10" align="center" style="font-size:18px;"><b>Appointment List</b></td>';
	
	$html_string.='<tr style="font-size:14px;">
      <td><b>SL#</b></td>
		<td><b>Patient Name</b></td>
		<td><b>Speciality</b></td>
		<td><b>Doctor</b></td>
		<td><b>Mobile Number</b></td> 
	   <td><b>Email</b></td>
	   <td><b>Appointment Date</b></td>
	   
	   <td><b>Appointment Status</b></td>
	   <td><b>Purpose</b></td>
	   
	   <td><b>Status</b></td>
	  <td><b>Posted Date Time</b></td>'; 

	 $i=1;
   while($dataArray = mysqli_fetch_array($query)){
	
	if((($dataArray['app_date_time'])!='0000-00-00') && (($dataArray['app_date_time'])!='1970-01-01'))
	{
	$app_date_time = date('d M Y',strtotime($dataArray['app_date_time']));
	}else{
	$app_date_time = "---";
	}	
	
	$posted_date = $dataArray['submit_date'];
	$posted_date_time = date('d M Y',strtotime($posted_date));
	
	$docId = $dataArray['doctorId'];
	$speciality = $dataArray['specialityId'];
	
	$Doctor = $objDoctor->getSingleField("CONCAT_WS(' ',first_name,last_name) AS doctor,enquiry_email",
		"doctor_id='$docId'");
	$Speciality = $objSpeciality->getSingleField("speciality","specialityId='$speciality'");
	
	
	if($dataArray['status']==1)
	{
	$status =  "Pending";
	}
	else if($dataArray['status']==2)
	{
	$status ="Approved";
	}
	else if($dataArray['status']==3)
	{
	$status= "Cancelled";
	}
	
	
	$newSatus = getCurrentStatus($dataArray['booking_id']);
	
	$html_string.='<tr>
			<td>'.$i.'</td> 
			 
			<td>'.$dataArray["patient_name"].'</td>
			<td>'.$Speciality[0].'</td>
			<td>'.$Doctor[0].'</td>
			<td>'.$dataArray["mobile"].'</td>
			<td>'.$dataArray["email"].'</td>
			<td>'.$app_date_time.'</td>
			
			<td>'.$status.'</td>
			<td>'.$dataArray["purpose"].'</td>
			
			<td>'.$newSatus.'</td>
			
			<td>'.$posted_date_time.'</td>
		 
			
	';
      $html_string.='</tr>';
    $i++;
	}
     
       $html_string.='</table>';
       $xlsfile = "apppiontment.xls";
        header('Content-type: application/vnd.ms-excel');
       header("Content-Disposition: attachment; filename=$xlsfile");
       print  $html_string;




?>