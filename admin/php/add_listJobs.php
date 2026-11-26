<?php
require_once("../include/header.php");

    $objJobs    =   new tblop("jobs");
    $objJC      =   new tblop("job_category");  

if(isset($_POST["frmAction"]) == "submit"){
    $_POST['job_last_date']=date('Y-m-d',strtotime($_POST['job_last_date']));
    $_POST['job_posted_date']=date('Y-m-d');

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
            // Save the exact path into the $_POST array so your insert() function catches it
            $_POST['job_pdf'] = "/admin/uploads/pdfs/" . $file_name; 
        }
    }
    // --- END PDF UPLOAD LOGIC ---

    $objError   =   $objJobs->insert($_POST);
    $newId      =   $objJobs->insertId();
    if(!is_a($objError, "PEAR_Error")){
        $msg = "Job Inserted successfully";
    }
}

    pageTitle("Careers - Add Job"); 
    pageLinks($linkId);
    $data_rightLink=rightSideLinks();
?>

<br />
<table width="95%" border="0" cellpadding="0" cellspacing="0" align="center">
                            
                            <tr> 
                                <td valign="top"  align="center">
                                    <table width="100%" border="0" cellpadding="0" cellspacing="0">                                     
                                        <tr>
                                            <td width="100%"  align="center" valign="middle" height="22">
                                            <form action="" method="post" name="f1" enctype="multipart/form-data" onSubmit="return checkAddJob()">
                                                <table width="100%" border="0" align="center" class="form_bg_content">
                                                    <tr><td>&nbsp;</td></tr>
                                                    <tr><td width="100%" height="35" align="center" valign="middle" colspan="4">Fields marked with a <font color="#FF0000">*</font> are mandatory</td>
                                                    <tr>
                                                        <td height="25" width="40%" align="right">Select a Category <font color="#FF0000">*</font> </td>
                                                        <td colspan="3" align="left" >
                                                        <select name="job_category" class="input">
                                                        <option value="">Select Category</option>
                                                        <?php echo $objJC->getOptions("jc_id","jc_name",$job_category,"jc_status = '1'")?>
                                                        </select>                                                       </td>
                                                    </tr>
                                                    
                                                    <tr>
                                                        <td  height="25" align="right">Department<font color="#FF0000">*</font> </td>
                                                        <td  colspan="3" align="left"><input name="job_code" type="text" class="input" id="job_code" value=""></td>
                                                    </tr>
                                                    <tr>
                                                        <td  height="25" align="right">Job Position <font color="#FF0000">*</font> </td>
                                                        <td  colspan="3" align="left"><input name="job_position" type="text" class="input" id="job_position" value=""></td>
                                                    </tr>
                                                    
                                                    <tr>
                                                        <td  height="25" align="right">Salary<font color="#FF0000">*</font> </td>
                                                        <td  colspan="3" align="left"><input name="job_salary" type="text" class="input" id="job_salary" value=""></td>
                                                    </tr>
                                                    <!--<tr>
                                                        <td  height="25" align="right">Number of Vacancy <font color="#FF0000">*</font> </td>
                                                        <td  colspan="3" align="left"><input name="job_vacancy" type="text" class="input" id="job_vacancy" value=""></td>
                                                    </tr>-->
                                                    
                                                    <!-- FIELD FOR PDF UPLOAD -->
                                                    <tr>
                                                        <td height="25" align="right">Upload Job PDF</td>
                                                        <td colspan="3" align="left">
                                                            <input name="job_pdf" type="file" class="input" id="job_pdf" accept="application/pdf">
                                                        </td>
                                                    </tr>
                                                    
                                                    <tr>
                                                        <td  height="25" align="right">Other Information</td>
                                                        <td  colspan="3" align="left"><input name="job_other_information" type="text" class="input" id="job_other_information" value=""></td>
                                                    </tr>
                                                    
                                                    <tr>
                                                        <td  height="25" align="right">Last Date <font color="#FF0000">*</font></td>
                                                        <td><input name="job_last_date" type="text" id="job_last_date" size="30" class="input" readonly/>
                                                        <a href="javascript:;" name="AnchorTo" id="AnchorTo" onclick="popUpCalendar(f1.image1, document.getElementById('job_last_date'), 'dd-mm-yyyy')"><img src="../images/calendar.png" alt="Date Selector" name="image1" hspace="3" border="0" align="absmiddle" id="image1" onmouseover="window.status='Pop up a calendar to select a date';return true" onmouseout="window.status='';return true;"></a><a class="links" href="javascript:ClearTextField(document.getElementById('job_last_date'));">Clear</a></td>
                                                    </tr>
                                                    <tr>
                                                        <td  align="right" valign="top">Required Qualification</td>
                                                        <td colspan="3" align="left"><textarea name="job_desc"  class="input" style="height:70px;" id="job_desc"></textarea></td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="4" align="center" valign="top"><font class="normaltext"><input name="frmAction" type="hidden" value=""></font></td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td colspan="4" align="left">
                                                        <input type="submit" name="Submit" value="Add" class="button">
                                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                        <input name="Reset" type="reset" class="button" id="Reset"  value="Cancel" onClick="location.href='list_listJobs.php'">                                                     
                                                        </td>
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
                        <br />
<?php   include("../include/footer.php");   ?>