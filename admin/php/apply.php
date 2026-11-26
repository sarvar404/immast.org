<?php 
session_start();
include("include/header.php");

$jid 		=	isset($_GET['jid']) ? $_GET['jid'] : "";

$linkid		=	isset($_REQUEST['linkid']) ? (int)$_REQUEST['linkid']	:"10";

$id     	=	isset($_REQUEST['id']) ? (int)$_REQUEST['id']	:"";

$getLink	=	$objLinks->getRow("link_id='6'");

$objContent 	= 	new tblOp('pagecontents');

$objFooter  	= 	new tblOp("quick_access");

$pgContent  	= 	$objContent->getRow("link_id='$linkid'");

$objJob   	= 	new tblOp("jobs");

$objJobCat   	=	new tblOp("job_category");

$objLinks	= 	new tblOp('links');

$field="link_parent_id";

$where="link_id=".$linkid;

$getid    = $objLinks->getSingleField($field,$where,"");

$parent_id=$getid['link_parent_id'];

$getall = $objLinks->getAll("link_parent_id='$parent_id'");

$pgContent = $objContent->getRow("link_id='$linkid'");

$linkheading = $objLinks->getSingleField("link_text","link_id=".$parent_id,"");

$fetchData = $objJob->getSingleField("job_position","job_id=".$jid,"");





//include('include/banner_area.php');

$m=$_REQUEST['msg'];

if($m == '1')

$msg	= 	"Your have successfully Applied for this job. We will get back to soon. Thank you.";

if($m == 2)

$msg	= 	"Mail could not send !";

?>
<!--ui datepicker-->
<link rel="stylesheet" href="//code.jquery.com/ui/1.11.2/themes/smoothness/jquery-ui.css">
<script src="//code.jquery.com/jquery-1.10.2.js"></script>
<script src="//code.jquery.com/ui/1.11.2/jquery-ui.js"></script>
<script>
  $(function() {
    $( "#app_date" ).datepicker({
      changeMonth: true,
      changeYear: true,
	  minDate:0
    });
  });
</script>
  <!--slider section ends here -->
  <div class="clear"></div>
  <!--about section starts here -->
  <section class="about-area-content">  
  <div class="container-middle">    
  <div class="breadcrum">      
  <ul>        
  <li><a href="<?php echo SITE_ROOT?>">Home</a></li>        
  <li>&raquo;</li>        
  <li><strong><a href="http://www.jghdelhi.net/career/listing/1">Career</a></strong></li>
  <li><a href="#"><strong><?php echo $fetchData['job_position'] ?> - Apply for this job</strong></a></li>      
  </ul>    </div>    
  <div class="clear"></div>       
  <!--left -->    	
  <?php include("include/left_panel.php");?>        
  <!--left ends here -->         
  <!--right area -->        
  <div class="about-right-container">      
  <h2><?php echo $fetchData['job_position'] ?> - Apply for this job
        <div class="clear"></div></h2>
  
  <form name="applyForm" action="<?php echo SITE_ROOT?>applyAction.php" method="POST" enctype="multipart/form-data" onsubmit="return validateForm(this)">
  <input type="hidden" name="job_id" id="job_id" value="<?php echo $jid?>"/>
  <table width="100%" cellspacing="1" cellpadding="3" class="appointmnt" border="0" align="left">                <tbody>               
  
  <tr>                  
  <td width="23%" height="35" align="left" class="text">Name <span class="red-t">*</span></td> 
  <td width="77%" height="35" align="left">&nbsp;                   
  <input type="text" class="input-appointment" value="" x-moz-errormessage="Please enter your name" required="" name="employee_name" id="employee_name"></td>                
  </tr>                 
  
  <tr>                  
  <td width="23%" height="35" align="left" class="text">Address <span class="red-t">*</span></td>                  
  <td width="77%" height="35" align="left">
  <input type="text" class="input-appointment" value="" x-moz-errormessage="Please enter your email" required="" id="employee_address" name="employee_address"></td>                
  </tr>  


<tr>                  
  <td width="23%" height="35" align="left" class="text">Email <span class="red-t">*</span></td>                  
  <td width="77%" height="35" align="left">
  <input type="text" class="input-appointment" value="" x-moz-errormessage="Please enter your email" required="" id="email" name="employee_email"></td>                
  </tr>  

<tr>                  
  <td width="23%" height="35" align="left" class="text">Phone/Mobile <span class="red-t">*</span></td>                  
  <td width="77%" height="35" align="left">
  <input type="text" class="input-appointment" value="" x-moz-errormessage="Please enter your email" required="" id="phone" name="employee_phone"></td>                
  </tr> 

<tr>                  
  <td width="23%" height="35" align="left" class="text">Skills <span class="red-t">*</span></td>                  
  <td width="77%" height="35" align="left">
  <input type="text" class="input-appointment" value="" x-moz-errormessage="Please enter your email" required="" id="resume_text" name="resume_text"></td>                
  </tr> 

<tr>                  
  <td width="23%" height="35" align="left" class="text">Resume <span class="red-t">*</span></td>                  
  <td width="77%" height="35" align="left">
  <input type="file" name="resume_file" class="input-appointment" id="resume">
  <b>(.doc) &nbsp; (.pdf)</b>
  
  </td>                
  </tr> 

<tr>                  
  <td width="23%" height="35" align="left" class="text"></td>                  
  <td width="77%" height="35" align="left">
  <img src="captcha.php"></td>                
  </tr>  


<tr>                  
  <td width="23%" height="35" align="left" class="text"></td>                  
  <td width="77%" height="35" align="left">
  Enter the string as seen in the image above</td>                
  </tr> 

<tr>                  
  <td width="23%" height="35" align="left" class="text"></td>                  
  <td width="77%" height="35" align="left">
  <input name="vercode" id="thecode" type="text"  class="input-appointment"/></td>                
  </tr>   
               
           
                <tr>  
                <td height="5" colspan="2" align="left" valign="top"></td>
        </tr>
           
              <tr>  
                <td width="23%" height="35" align="left" valign="top">&nbsp;</td>
                  <td width="77%" valign="top" align="left" ><input type="submit" name="button" id="button" class="submit-btn" value="Submit" /></td>
                
                
            
              
               
    </tr>
                
           
           
           
           
           
              
              </tbody>
             
                        
  </table>  </form>
 <?php /*?> <p><?php	  
  if($pgContent['link_contents']!=''){			
  echo stripslashes($pgContent['link_contents']);		
  } else {		?>		Coming Soon.....!		
  <?php		}		?>      
  </p>   <?php */?>         
  <div class="clear"></div>    
  </div>        
  <!--right area ends here -->       
    <div class="clear"></div>   
  </div>  
  <div class="clear"></div></section>
  <!--about section ends here -->
  <?php include("include/footer.php");?>
  </body>  </html>  
  <script>

function validateForm(){

	if(document.applyForm.first_name.value == ""){

		alert("Enter First name");

		document.applyForm.first_name.focus();

		return false;

	}

	if(document.applyForm.address.value==""){

            alert("Please Enter Address");

            document.applyForm.address.focus();

            return false;

    }

     if(document.applyForm.email.value==""){

            alert("Please Enter Email");

            document.applyForm.email.focus();

            return false;

    }

    if(document.applyForm.phone.value==""){

            alert("Please Enter Phone");

            document.applyForm.phone.focus();

            return false;

    }

    if(document.applyForm.resume_text.value==""){

            alert("Please Enter Skill");

            document.applyForm.resume_text.focus();

            return false;

    }

}

</script>
  
  