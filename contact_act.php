<?php 
ob_start();
session_start();
if($_POST)
{
$pname=$_POST['txt_name'];
$txt_phone=$_POST['txt_phone'];
$txt_email=$_POST['txt_email'];

$txt_message=$_POST['txt_message'];

$to="saiwebtel2@gmail.com";

$subject="Feedback:- Client";
$message='<html>
		       <head>

               <title>Enquiry</title>

               </head>

		<table width="80%" border="0"  bordercolor="red" align="center" cellpadding="2" cellspacing="2" bgcolor="#EEEEEE" >

	    

		  <tr valign="top" class="text"> 

		  <td valign="middle" style="font-family:Arial, Helvetica, sans-serif; font-size:10pt; font-weight:bold; color:#000000; padding-left:30px;  border:1px solid #999999;">Name:</td>

          <td style="width:50%; padding-left:20px;  border:1px solid #999999;"">'.$pname.'</td>

          </tr>

		  <tr valign="top" class="text"> 

          <td valign="middle" style="font-family:Arial, Helvetica, sans-serif; font-size:10pt; font-weight:bold; color:#000000; padding-left:30px;  border:1px solid #999999;">Phone:</td>

          <td style="width:50%; padding-left:20px;  border:1px solid #999999;"">'.$txt_phone.'</td>

          </tr>

		  <tr valign="top" class="text"> 

          <td valign="middle" style="font-family:Arial, Helvetica, sans-serif; font-size:10pt; font-weight:bold; color:#000000; padding-left:30px;  border:1px solid #999999;">Email:</td>

          <td style="width:50%; padding-left:20px;  border:1px solid #999999;"">'.$txt_email.'</td>

          </tr>
		  
		  
		   
		  
		  <tr valign="top" class="text"> 
          <td valign="middle" style="font-family:Arial, Helvetica, sans-serif; font-size:10pt; font-weight:bold; color:#000000; padding-left:30px;  border:1px solid #999999;">Query:</td>
          <td style="width:50%; padding-left:20px;  border:1px solid #999999;"">'.$txt_message.'</td>
          </tr>
</table>
</body>
</html>';

$headers .="MIME-Version: 1.0" . "\r\n";
$headers .="Content-type:text/html;charset=iso-8859-1" . "\r\n";
$headers .= 'From: <'.$txt_email.'>' . "\r\n";




 mail($to,$subject,$message,$headers);
 header("location:thankyou.php");

   

  
}
?>

