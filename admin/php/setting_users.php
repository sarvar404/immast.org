<?php

	include("../include/header.php");
	include("../../class/users.php");

	//include("../../class/userRights.php");
	$objUsers 			= new users('admin');
	$objActivityMaster 	= new tblOp("sectionMaster");
	$objUsersSettings 	= new tblOp('userRights');
	$objHospital	 	= new hospitals('hospitalMaster');

	$uid= $_GET['uid'];
	
    if($_POST && ($_POST['Submit_x'] || $_POST['Submit_y'] )){
    	$objUsersSettings->delete("userid=$uid");
		$userSettArr = $_POST['activity'];

		foreach($userSettArr as $key=>$val){			
			for($j=0;$j<count($val);$j++){
				
				if($uid && $key && $val[$j]){
				
					$objUsersSettings->insert(array("userId"=>$uid,"sectionId"=>$key,"activityId"=>$val[$j],"hospitalId"=>""));
				}	
			}		
		}
		header("location:list_users.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=k");
		
	}	

	$_REQUEST['edit_hospitalId'] = $_REQUEST['edit_hospitalId']?$_REQUEST['edit_hospitalId']:$_SESSION['hospitalId'];
	
    $name = $objUsers->getSingleField("name","userid=$uid");
    
    $res= $objActivityMaster->getFields("sectionId,section","status='1'","priority,section");
   // print_r($res);
	pageTitle("User Settings - ".$name['name']);
	pageLinks($linkId);	
	
	if($_REQUEST['m']=='a')
	{
	 $msg = "Successfully Added";
	}
	
	if($msg)
		require_once("../../include/message_area.php");
	
	
	if($_SESSION['role_id']==1){	      
	        
	        $ddHospital=$objHospital->getOptions("hospitalId","hospitalName",$_REQUEST['edit_hospitalId'],"status='1'","priority,hospitalName ASC");
	        
	     
	}
	else{
	        $ddHospital=$objHospital->assignedHospitals("hospitalId","hospitalName",$_REQUEST['edit_hospitalId'],"h.status='1' and ur.userId='{$_SESSION['userid']}'","priority,hospitalName ASC");
	       
	}
?>


<script src="../scripts/jquery.js" type="text/javascript"></script>
<!--<link rel="stylesheet" href="../css/screen.css" />-->
<link rel="stylesheet" href="../css/jquery.treeview.css" />
<script src="../scripts/jquery.treeview.js" type="text/javascript"></script>

<form action="" method="post" name="frm">
<table width="95%" border="0" cellpadding="2" cellspacing="1" align="center" style="margin-top:10px;" class="form_bg_content">

		 <!--<tr>
            <td align="left" valign="middle" height="10" class="form_bg_content_hidden_items" colspan="2">Hospital:&nbsp;&nbsp;
		         <div style="padding:0px;width:190px;overflow:hidden;">
				 
				 <select name="edit_hospitalId" id="edit_hospitalId" class="textbox"  onchange="hospUserRights(this.value)"  onBlur="this.className='textbox';" onMouseDown="this.className='ctrDropDownClick';" onChange="this.className='textbox';">
					<?php //echo $ddHospital?>
				</select> </div>            
             </td>
          </tr>-->   
          <tr>       
          	<td colspan=2>&nbsp;</td>
          </tr>	
		<tr>
		<?php
		$count=0;
		foreach((array)$res as $val){
			if($count==2){
			$count=0;
		?>
			</tr>
			
			<tr>
				<td>&nbsp;</td>
			</tr>
			
			<tr>
		<?php		
			}
			//$loopRes = $objUsers->getUserSettings("ur.userid=$uid and ur.sectionId={$val['sectionId']} and ur.hospitalId=".$_REQUEST['edit_hospitalId'],"sar.sectionId={$val['sectionId']}");
	
	$loopRes = $objUsers->getUserSettings("ur.userid=$uid and ur.sectionId={$val['sectionId']}","sar.sectionId={$val['sectionId']}");		
			
		?>
			 <script>
			  $(document).ready(function(){
				$("#example<?php echo $val['sectionId']?>").treeview();
			  });
			  </script>
			
				<td style="padding-left:5px" width="34%" valign="top">
					<ul  id="example<?php echo $val['sectionId']?>" class="filetree">
						<li class="closed"><!--<input type='checkbox' name="section<?php echo $val['sectionId']?>" id="section<?php echo $val['sectionId']?>">-->
						<div id="secDiv<?php echo $val['sectionId']?>"><b><?php echo $val['section']?></b></div>
						
					<?php if($loopRes){ ?>	
					<ul>	
						<li >
						<a href="javascript:void(0)" onclick="selectSub('<?php echo $val['sectionId']?>',1)"><span class="text">Check All</span></a>&nbsp;
						<a href="javascript:void(0)" onclick="selectSub('<?php echo $val['sectionId']?>',0)"><span class="text">Clear All</span></a>
						</li>
					</ul>	
					<?php }?>
						
						
				
		<?php						
				
				$checkFlag=0;
				
				foreach((array)$loopRes as $row){
					if($row['userid']){
						$checkFlag=1;
					}
					if($row['activity']){
					
				?>
					<ul>
						<li ><input type='checkbox' <?php echo $row['userid']?"checked":''?> name="activity[<?php echo $val['sectionId']?>][]" id="activity[]" value="<?php echo $row['activityId']?>"><?php echo $row['activity']?></li>
					</ul>

					
					
					
					
				<?php
				}
				}
				if(!$loopRes){
				?>	
					<ul>
						<li >No Links specified for this Section</li>
					</ul>
				<?php	
				}
				if($checkFlag){
				?>
				<script>
					//document.getElementById('<?php echo "section".$val['sectionId']?>').checked=true;			
					
					var vdivVal = document.getElementById('secDiv<?php echo $val['sectionId']?>').innerHTML;
					document.getElementById('secDiv<?php echo $val['sectionId']?>').innerHTML = "<font color='red'>"+vdivVal+"</font>";
				</script>
				<?php
				}
				
		?>		
				</li>
			</ul>	
				</td>	
			
						
			
		<?php
		$count++;
		}
		?>
		
		
		<tr>
                    <td colspan="3" align="center">
			<input type="image"  src="../images/save2.jpg" name="Submit"  />&nbsp;&nbsp;
                        <a href="javascript:history.go(-1)" ><img src="../images/cancel.jpg" border="0"></a>
                     </td>
		</tr>
</table>		
</form>
	<script>
function selectSub(id,flag){
	var chk;
	chk=document.getElementsByName('activity['+id+'][]');		
		if (flag==1){			
			for (i =0;i<chk.length;i++){				
				chk[i].checked=true;
			} 
		}
		else{
			for (i =0;i<chk.length;i++){
				chk[i].checked=false;
			} 
		}
}
	
function hospUserRights(hospId){
	document.frm.submit();
}	
</script>
	
	
<?php
	require_once("../include/footer.php");
	ob_end_flush();
?>
