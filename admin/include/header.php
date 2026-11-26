<?php
	error_reporting(0);
	ob_start();
	session_start();
	
	$linkId = $_REQUEST['linkId']	;
	$letter = $_REQUEST['letter']	;
	$uid = $_GET['uid'];
	$delImage1 = $_GET['delImage1'];	
	$delImage2 = $_GET['delImage2'];
	$did = $_GET['did'];	$pgNo  = $_GET['pgNo'];	
	

	define("COUNT", 20);

	

	if($_REQUEST['linkId'])

	        $_SESSION['linkId']=$_REQUEST['linkId'];

	

     

       

        if($_REQUEST['hospitalId']){

               $_SESSION['hospitalId']=$_REQUEST['hospitalId'];

        }  

	

	    

	if($_SESSION['userid']=="")	header("Location: ../index.php?loginStatus=error");

	

	

	require_once("../include/mscFunctions.php");

	require_once("../../include/config.php");

	require_once("../../class/tblOp.php");

	require_once("../../class/userRights.php");

	require_once("../../class/hospitals.php");

	include (DIR_ROOT."admin/nbeditor/fckeditor.php"); 

		

	$obj_sectionMaster	 =	new tblOp('sectionMaster');

	$objHospital= new hospitals("hospitalMaster");

	$objUserRights= new userRights("userRights");

	

	

	if($_SESSION['role_id']==1){	      

	        

	        

	        $array_sectionMaster =	$obj_sectionMaster->getAll("status='1'","priority,section ASC");

	        $ddHospital=$objHospital->getOptions("hospitalId","hospitalName",$sid,"status='1'","priority,hospitalName ASC");

	        

	     

	}

	else{

	

	        if(!$_SESSION['hospitalId']){

	                $assigned_hospitalTile=$objHospital->getAssignedHospitals("h.status='1' and ur.userId='{$_SESSION['userid']}'","h.priority,h.hospitalName ASC");

	                

	               

	                $data_hospitalTile['hospitalName']= $assigned_hospitalTile[0]['hospitalName'];

	                $data_hospitalTile['color']= $assigned_hospitalTile[0]['color'];

	                $data_hospitalTile['hospitalId']=$assigned_hospitalTile[0]['hospitalId'];

	                $_SESSION['hospitalId']= $data_hospitalTile['hospitalId'];

	                

	        } 

	        else{

	                 $data_hospitalTile=$objHospital->getSingleField("hospitalName,color,hospitalId","hospitalId='{$_SESSION['hospitalId']}'");

	        }

	       $array_sectionMaster =	$objUserRights->getAssignedLinks("s.status='1' and ur.userId='{$_SESSION['userid']}' and ur.hospitalId='{$_SESSION['hospitalId']}'","s.priority,s.section ASC"); 

	       $ddHospital=$objHospital->assignedHospitals("hospitalId","hospitalName",$_SESSION['hospitalId'],"h.status='1' and ur.userId='{$_SESSION['userid']}'","priority,hospitalName ASC");	       

	}

	

	$_SESSION['hospitalTitle']=$data_hospitalTile['hospitalName'];

	

	 
	

	

?>



<html xmlns="http://www.w3.org/1999/xhtml">

	<head>

		<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<?php 
$_queryTitle = "SELECT * FROM bannerManagement WHERE status='1'";
$_recQuery = mysqli_query($obj_sectionMaster->connect(), $_queryTitle);
$_fecQuery = mysqli_fetch_array($_recQuery);
if($_fecQuery['bannerTitle'])
{
	$title = $_fecQuery['bannerTitle'];
?>
		<title><?php echo $title;?></title>
<?php } else {?>
<title>Demo></title>
<?php }?>
		<?php
if($_fecQuery['fav_icon'])
{
	$favIcon = SITE_ROOT."uploaded_files/banners/".$_fecQuery['fav_icon'];
	?>
<link rel="shortcut icon" href="<?=$favIcon?>" type="image/png" width="16" height="16">
	<?php
}
else
{
?>
<link rel="shortcut icon" href="saiwebtel.png" type="image/x-icon">
<?php	
}
?>
		<link href="../scripts/popcalendar.css" rel="stylesheet" type="text/css"> 

		<link href="../css/admin.css" rel="stylesheet" type="text/css" />

		<script src="../scripts/jquery.js" type="text/javascript"></script>

		<script type="text/JavaScript" src="../scripts/popcalendar.js"></script>
		


	</head>

<body bgcolor="#2A7BBA">



<table width="96%" align="center" border="0" cellpadding="0" cellspacing="0" bgcolor="#000000" class="blue-border">

<tr>

	<td align="center" valign="middle" style="border-bottom:1px dotted #E6E6E6;">

	<table width="100%" align="center" border="0" cellpadding="2" cellspacing="1">

	<tr>
<?php
$_queryLogo = "SELECT * FROM bannerManagement WHERE status='1'";
$_recLogo = mysqli_query($obj_sectionMaster->connect(), $_queryLogo);
$_fetchLogo = mysqli_fetch_array($_recLogo);
if($_fetchLogo['banner_image'])
{
	$logo = SITE_ROOT."uploaded_files/banners/".$_fetchLogo['banner_image'];
?>
		<td align="left"><img src="<?=$logo?>" width="279" height="63" bgcolor="#FFFFFFF"></td>
<?php
}
else
{
	?>
	<td align="left"><img src="../images/logo.png" bgcolor="#FFFFFFF"></td>
	<?php
}
?>
		<td valign="middle" align="right" style="font-size:20px;font-weight:bold; font-family:Arial;">

				<b>ADMINISTRATIVE CONSOLE&nbsp;</b>

			</td>

		</tr>

	</table> 

		</td>

	</tr>

	<tr>

  		<td align="center" valign="top" height="100">

  			

  			<table width="100%" border="0" align="center" cellpadding="0" cellspacing="0">
    			<tr>
					<td>
						<table width="100%" align="center" border="0" cellpadding="0" cellspacing="0">
							<tr>
								<td valign="top" width="20%">
									<table width="95%" border="0" cellspacing="1" cellpadding="1" align="center" >
										<tr>
											<td width="2%" >&nbsp;</td>
											<td width="90%">&nbsp;</td>
											<td width="5%">&nbsp;</td>
										</tr>
										<tr>
                						<td colspan="3" height="2"></td>

              						</tr>

										<?php	if($array_sectionMaster)

												{

													foreach($array_sectionMaster as $key => $val)

													{        

										?>

													<tr>

														<td><img src="../images/ico-stat.gif" hspace="5"/></td>

														<td class="border_clss" valign="middle" nowrap="nowrap">

									<a href="<?php echo $val['urlPrefix'].'_'.$val['page_url'];?>?linkId=<?php echo $val['sectionId']?>&activityId=1&flag=1" class="item_nav"><?php echo $val['section']?></a>

														</td>

														<td></td>

													</tr>

													<tr>

														<td colspan="3" height="2"></td>

													</tr>
										<?php
													}
												}
										?>

              						<tr>
               							<td><img src="../images/ico-stat.gif" hspace="5"/></td>
                						<td valign="middle" class="border_clss"><a href="changePassword.php" class="item_nav">Change Password</a></td>
                						<td></td>
              						</tr>

									<tr>
												<td><img src="../images/ico-stat.gif" hspace="5" /></td>
												<td valign="middle" class="border_clss"><a href="manage_indicators.php" class="item_nav">Manage Indicators</a></td>
												<td></td>
											</tr>
									 <tr>

										<td colspan="3" height="2"></td>

									 </tr>

									<tr>

										<td><img src="../images/ico-stat.gif" hspace="5"/></td>

										<td valign="middle" class="border_clss"><a href="https://immast.org/admin/php/list_userEnquiry.php?pgNo=1" class="item_nav">User Enquiry</a></td>

										<td></td>

									</tr>
									<tr>

										<td><img src="../images/ico-stat.gif" hspace="5"/></td>

										<td valign="middle" class="border_clss"><a href="adminLogout.php" class="item_nav">Logout</a></td>

										<td></td>

									</tr>

              						<tr>

                						<td colspan="3" height="2"></td>

              						</tr>			  

        						</table>

        					</td>

          					<td bgcolor="#FFFFFF" style="border-left:1px solid #E6E6E6;" height="490" valign="top">

