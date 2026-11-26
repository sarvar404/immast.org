<?php

include("../include/header.php");
include("../../class/speciality.php");

$objArticles			= new tblOp("publications");

$objDoctors			= new tblOp("doctors");


$uid 			= isset($_REQUEST['uid']) ? (int)$_REQUEST['uid'] : "";
$arrGetRow		= $objArticles->getRow("article_id = $uid");	
pageTitle("VIEW PUBLICATIONS");

?>
<script src="../../js/jquery.js" type="text/javascript"></script>
<form action="" method="post" name="pageContentManager" id="pageContentManager">
                                                  
                                <table width="95%" border="0" align="center" class="form_bg_content">
                                   <tr> 
                                    <td width="231" height="25" align="right" class="titletext"> Title</td>
                                    <td colspan="3" align="left" class="normaltext">:&nbsp;
                                    <b><?php echo $arrGetRow['title']?></b></td>
                                  </tr>
                               
                                  <tr> 
                                    <td width="231" height="25"  align="right" class="titletext" >Description </td>
                                    <td colspan="3" align="left" >:&nbsp;<?php echo $arrGetRow['title']?></td>
                                  </tr>
                                 
								                           
								
                                  
                                  <tr> 
                                    <td width="231" height="25"  align="right" class="titletext">Posted date
                                      Date </td>
                                    <td colspan="3" align="left" >:&nbsp;<?php echo date("M d,Y",strtotime($arrGetRow['posted_date_time']))?></td>
                                  </tr>
                                   
                                  
                                  <tr> 
                                    <td width="231" height="25"  align="right" class="titletext">Status</td>
                                    <td colspan="3" align="left" >:&nbsp;
                                    <?php echo ($arrGetRow['status']=="1" ? "Active" : "DeActive" )?>
                                     </td>
                                  </tr>
                                  <tr> 
                                    <td width="231" height="25"  align="right" class="titletext">Featured</td>
                                    <td colspan="3" align="left" >:&nbsp;
                                    <?php echo ($arrGetRow['featured']=="1" ? "Featured" : "Not Featured" )?>
                                     </td>
                                  </tr>
                                  <tr> 
                                    <td width="231" height="25"  align="right" class="titletext">Details</td>
                                    <td colspan="3" align="left" >:&nbsp;
                                    
                                     </td>
                                     <tr> 
                                   
                                    <td colspan="4" align="center" >
                                    <?php echo $arrGetRow['details']?>
                                     </td>
                                  </tr>
                                  <tr>
                                  <td colspan="4" align="center"><input type="button" name="Back" value="Back" onclick="location.href='list_articles.php'"></td>
                                  </tr>
                                 
                                </table>
                                              </form>
<?php
	include("../include/footer.php");
?>
<script>
function checkAppApproval(id){
       
        if(document.pageContentManager.doctorId.value==""){
                alert("Please Select a Doctor");
                document.pageContentManager.doctorId.focus();
                return false;
        }
        return true;
}
 var $JQ_Obj = jQuery.noConflict();
  
	$JQ_Obj(document).ready(function() {  //DIOABEL THE RUGHT CLICK BY MAHESH
        
      
    }); 
function filterDoctor(id){
       
        $JQ_Obj.ajax({
		type: "POST",
		url: "ajaxCommon.php",
		
		data: "specialityId="+id+"&action=DOCTORSLIST",
		cache: false,
		success: function(html){
			$JQ_Obj("#doctorsName").html(html);
		}
	});
}


</script>
