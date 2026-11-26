<?php

require_once("../include/header.php");

    $objJobs    =   new tblOp("jobs");
    $objJC      =   new tblOp("job_category");      

$title              = "Job";
$uid                = isset($_GET["uid"])   ? $_GET["uid"] : "";
$type               = @$_GET['type']   ? $_GET['type'] : "";
$pgNo           = isset($_GET["pgNo"])  ? $_GET["pgNo"] : 1;

if (isset($_POST["frmAction"]) == "submit")
{
    
    $_POST['job_last_date']=date('Y-m-d',strtotime($_POST['job_last_date']));
    
    // --- NEW PDF UPLOAD LOGIC ---
    if (isset($_FILES['job_pdf']) && $_FILES['job_pdf']['error'] == 0) {
        // Define where to save the file
        $upload_dir = "../admin/uploads/pdfs/"; 
        
        // Create folder if it doesn't exist
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true); 
        }

        // Keep the EXACT original file name
        $file_name = basename($_FILES["job_pdf"]["name"]);
        $target_file = $upload_dir . $file_name;

        // Move the file from temporary storage to your folder
        if (move_uploaded_file($_FILES["job_pdf"]["tmp_name"], $target_file)) {
            // Save the exact path into the $_POST array so your update() function catches it
            $_POST['job_pdf'] = "/admin/uploads/pdfs/" . $file_name; 
        }
    }
    // --- END PDF UPLOAD LOGIC ---

    $objError       = $objJobs->update($_POST," job_id='{$uid}'");
    if(!is_a($objError, "PEAR_Error"))
    {
        header("Location:list_listJobs.php?type=$type&pgNo=".$pgNo);
    }

}

$arrGetCurrent  = $objJobs->getRow("job_id = '$uid'");

 pageTitle("Edit Job");
 pageLinks($linkId);    
?>

<table width="95%" border="0" align="center" cellspacing="0" cellpadding="0">
    <tr>
    
        <td valign="top" class="normaltext">
            <table width="100%" border="0" align="center" cellpadding="0" cellspacing="5">
                    <tr> 
                                <td colspan="4"></td>
                            </tr>
                            <tr> 
                                <td valign="top" class="normaltext" align="center">
                                    <table width="100%" border="0" cellpadding="0" cellspacing="0" class="">
                                        <tr>
                                            <td width="100%" align="left" valign="middle" height="22">
                                            <!-- Added enctype="multipart/form-data" -->
                                            <form action="" method="post" name="f1" enctype="multipart/form-data" onSubmit="return checkAddJob()">
                                            <input type="hidden" name="job_id" value="<?php echo $uid?>" />
                                            <table width="100%" border="0" align="center" class="form_bg_content">
                                              <tr><td>&nbsp;</td></tr>
                                            <tr><td width="100%" height="35" align="center" valign="middle" colspan="4">Fields marked with a <font color="#FF0000">*</font> are mandatory</td>
                                        </tr>
                                            <tr>
                                              <td width="40%" height="25" align="right" class="titletext">Select a Category <font color="#FF0000">*</font> </td>
                                              <td colspan="3" align="left" class="normaltext">
                                               
                                               <select name="job_category" class="input">
                                               <option value="">Select Category</option>
                                               <?php echo $objJC->getOptions("jc_id","jc_name",$arrGetCurrent['job_category'],"jc_status = '1'");?>  
                                              </select></td>
                                              </tr>
                                            <tr>
                                              <td  height="25" align="right" >Department <font color="#FF0000">*</font></td>
                                                <td colspan="3" align="left">
                                                <input name="job_code" type="text" class="input" id="job_code" value="<?php echo $arrGetCurrent['job_code']?>" ></td>
                                            </tr>                            
                                            <tr>
                                              <td  height="25" align="right">Job Position <font color="#FF0000">*</font></td>
                                                <td  colspan="3" align="left" class="normaltext">
                                                <input name="job_position" type="text" class="input" id="job_position" value="<?php echo $arrGetCurrent['job_position']?>">                             </td>
                                          </tr>
                                          <tr>
                                              <td height="25" align="right">Salary <font color="#FF0000">*</font></td>
                                                <td colspan="3" align="left" class="normaltext">
                                                <input name="job_salary" type="text" class="input" id="job_salary" value="<?php echo $arrGetCurrent['job_salary']?>">                               </td>
                                          </tr>
                                          <!--<tr>
                                              <td height="25" align="right">Number of Vacancy <font color="#FF0000">*</font></td>
                                                <td colspan="3" align="left" class="normaltext">
                                                <input name="job_vacancy" type="text" class="input" id="job_vacancy" value="<?php echo $arrGetCurrent['job_vacancy']?>">                                </td>
                                          </tr>-->
                                          
                                          <!-- FIELD FOR PDF UPLOAD (WITH CURRENT FILE LINK) -->
                                          <tr>
                                              <td height="25" align="right">Upload New Job PDF</td>
                                              <td colspan="3" align="left" class="normaltext">
                                                  <input name="job_pdf" type="file" class="input" id="job_pdf" accept="application/pdf">
                                                  <?php if(!empty($arrGetCurrent['job_pdf'])): ?>
                                                      <br><small><a href="../<?php echo $arrGetCurrent['job_pdf']; ?>" target="_blank" style="color: blue;">View Current PDF</a></small>
                                                  <?php endif; ?>
                                              </td>
                                          </tr>
                                          
                                           <tr>
                                              <td height="25" align="right">Other Information</td>
                                                <td colspan="3" align="left" class="normaltext">
                                                <input name="job_other_information" type="text" class="input" id="job_other_information" value="<?php echo $arrGetCurrent['job_other_information']?>">                              </td>
                                          </tr>
                                          
                                          

                                          <tr>
                                              <td height="25" align="right" >Last Date <font color="#FF0000">*</font></td>
                                                <td colspan="3" align="left" class="normaltext"><input name="job_last_date" type="text" id="job_last_date" size="30" class="input" value="<?php echo ($arrGetCurrent['job_last_date'] == '') ? '' : date('d-m-Y',strtotime($arrGetCurrent['job_last_date']))?>" readonly/><a href="javascript:;" name="AnchorTo" id="AnchorTo" onclick="popUpCalendar(f1.image1, document.getElementById('job_last_date'), 'dd-mm-yyyy')"><img src="../images/calendar.png" alt="Date Selector" name="image1" hspace="3" border="0" align="absmiddle" id="image1" onmouseover="window.status='Pop up a calendar to select a date';return true" onmouseout="window.status='';return true;" /></a><a class="links" href="javascript:ClearTextField(document.getElementById('job_last_date'));">Clear</a></td>
                                              </tr>
                                          <tr>
                                            <td height="25" align="right" valign="top" class="titletext">Required Qualification</td>
                                            <td colspan="3" align="left" class="normaltext"><textarea name="job_desc"  style="height:70px;"class="input" id="job_desc"><?php echo $arrGetCurrent['job_desc']?></textarea></td>
                                            </tr>                            
                                          <tr>
                                            <td colspan="4" align="center" valign="top"><font class="normaltext">
                                              <input name="frmAction" type="hidden" value="">
                                            </font></td>
                                          </tr>
                                          
                                              <tr>
                                                <td COLSPAN="5" ALIGN="CENTER">
                                                    <input type="submit" name="Submit" value="Save" class="button">
                                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
                                                  <input name="Reset" type="reset" class="button" id="Reset"  value="Cancel" onClick="location.href='list_listJobs.php?type=<?php echo $type?>'">                                 </td>
                                              </tr>
                                              <tr><td>&nbsp;</td></tr>
                                            </table>
                                            </form>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table><br />
<?php
    include("../include/footer.php");
?>