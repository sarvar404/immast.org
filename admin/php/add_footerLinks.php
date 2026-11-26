<?php
	include("../include/header.php");
	include("../../class/quick_access.php");
	
	$objQAccess 		=  new quick_access('quick_access');
	$objLinkContent	 	= new tblOp('pagecontents');
	$objLinks		 	= new tblOp('links');
//	$objHospital	 	= new tblOp('hospitalMaster');
	
	$objEditor->BasePath = "../FCKeditor/";

	if($_POST && $_POST['added_links_id']){

		$objQAccess->delete("type='1'");
		$linksListArr = $_POST['added_links_id'];
		for($i=0;$i<count($linksListArr);$i++){
			if($linksListArr[$i]){
			        $dataLink=$objLinks->getRow("link_id='{$linksListArr[$i]}'","link_id,link_parent_id");
			        if($dataLink){
			        
			                if(in_array($dataLink['link_parent_id'],array('1','2','3','5'))){
			                         $pid=$dataLink['link_parent_id'];
			                          $sid=$dataLink['link_parent_id'];
			                 }
			                 else{
			                        $dataMainLink=$objLinks->getRow("link_id='{$dataLink['link_parent_id']}'","link_id,link_parent_id");
			                        
			                         if($dataMainLink){
			                         
			                                if(in_array($dataMainLink['link_parent_id'],array('1','2','3','5'))){
			                                         $pid=$dataMainLink['link_id'];
			                                          $sid=$dataMainLink['link_id'];
			                                 }
			                                 else{
			                                         $pid=$dataMainLink['link_parent_id'];
			                                         $sid=$dataMainLink['link_id'];
			                                 }
			                         }
			                
			                }
			                
			        }
				$objQAccess->insert(array("type"=>'1',"link_id"=>$linksListArr[$i],"pid"=>$pid,"sid"=>$sid));
			 }	        
		
		}		
		
		$msg="Footer Links ".UPDATED;
	
	}	

	/*if($uid)
		$_REQUEST['link_id'] = $objQAccess->getTopParent($uid);*/
	
	
	pageTitle(($uid?"Edit":"Add")." Footer Links");
	pageLinks($linkId);
	
	if($msg)
	require_once("../../include/message_area.php");
?>

<form name="frmSwap" method="post" action="" onsubmit="return checkAllinList();">

 <table width="94%" border="0" align="center" cellpadding="1" cellspacing="0" class="tbl_content">
    <tr>
      <td colspan="3"><br /><br />
        <table border="0" align="center" width="100%" cellpadding="2" cellspacing="0" class="tbl_content_add">
          <tr class="ver" valign="top">
            <td colspan="2" rowspan="3"><table border="0" align="center" cellpadding="2" cellspacing="0" class="tbl_content_add" >
                <tr class="ver" valign="top">
                  <td align="center"><select name="link_id" class="textbox" onChange="mainLinkChanged()">
                  		<option value="">Select Main Link</option>
                      <?php echo $objLinks->getOptions("link_id","link_text",$_REQUEST['link_id'],"link_parent_id='0' ")?>
                    </select>
                  </td>
                </tr>
                <tr class="ver" valign="top">
                  <td>&nbsp;</td>
                </tr>
                <td><div align="left" id="mainNewsId">
                      <select  name="list_links_id[]" id="list_links_id[]" multiple="multiple"  class="textbox" style="width:250px;height:200px">
                                       <?php
                        if($_REQUEST['link_id']){
                        
                                switch($_REQUEST['link_id']){
                                        case '1':
                                        
                                                $subList =  $objQAccess->getSublist("link_parent_id='".$_REQUEST['link_id']."' ");
                                               if($subList){
                                                         foreach((array)$subList as $subListRow ){
                                                                $secondSubLinks=$objQAccess->getSublist("link_parent_id='".$subListRow['link_id']."' ");
                                                                
                                                                if($secondSubLinks){
                                                                  ?>
                                                                   <optgroup label="<?php echo $subListRow['link_text']?>">
                                                                   <?php      
                                                                    foreach($secondSubLinks as $secondSub){
                                                                       $thirdSubLinks=$objQAccess->getSublist("link_parent_id='".$secondSub['link_id']."' "); 
                                                                       if($thirdSubLinks){
                                                                        ?>
                                                                         <optgroup label="&nbsp;<?php echo $secondSub['link_text']?>">
                                                                         <?php
                                                                             foreach($thirdSubLinks as $thirdVal){
                                                                             ?>
                                                                             <option value="<?php echo $thirdVal['link_id']?>">&nbsp;&nbsp;<?php echo $thirdVal['link_text']?></option>				
                                                                             
                                                                             <?php
                                                                             
                                                                             }  
                                                                         
                                                                         ?>
                                                                         
                                                                         </optgroup>
                                                                        <?php        
                                                                       } 
                                                                       else{
                                                                        ?>
                                                                         <option value="<?php echo $secondSub['link_id']?>">&nbsp;&nbsp;<?php echo $secondSub['link_text']?></option>				
                                                                         <?php
                                                                       
                                                                       }
                                                                    } 
                                                                    ?>
                                                                     </optgroup>
                                                                    <?php   
                                                                } 
                                                                else{
                                                                ?>
                                                                       <option value="<?php echo $subListRow['link_id']?>">&nbsp;&nbsp;<?php echo $subListRow['link_text']?></option>				
                                                                <?php    
                                                                } 
                                                                   
                                                         
                                                         }
                                               }           
                                        
                                        break;
                                        
                                        
                                         case '2':
                                        
                                                $subList =  $objQAccess->getSublist("link_parent_id='".$_REQUEST['link_id']."' ");
                                               if($subList){
                                                         foreach((array)$subList as $subListRow ){
                                                                $secondSubLinks=$objQAccess->getSublist("link_parent_id='".$subListRow['link_id']."' ");
                                                                
                                                                if($secondSubLinks){
                                                                  ?>
                                                                   <optgroup label="<?php echo $subListRow['link_text']?>">
                                                                   <?php      
                                                                    foreach($secondSubLinks as $secondSub){
                                                                      ?>
                                                                       <option value="<?php echo $secondSub['link_id']?>">&nbsp;&nbsp;<?php echo $secondSub['link_text']?></option>			
                                                                   <?php
                                                                    } 
                                                                    ?>
                                                                     </optgroup>
                                                                    <?php   
                                                                } 
                                                                else{
                                                                ?>
                                                                       <option value="<?php echo $subListRow['link_id']?>">&nbsp;&nbsp;<?php echo $subListRow['link_text']?></option>				
                                                                <?php    
                                                                } 
                                                                   
                                                         
                                                         }
                                               }           
                                        
                                        break;
                                        
										case '3':
                                        
                                                $subList =  $objQAccess->getSublist("link_parent_id='".$_REQUEST['link_id']."' ");
                                               if($subList){
                                                         foreach((array)$subList as $subListRow ){
                                                               
                                                                ?>
                                                                       <option value="<?php echo $subListRow['link_id']?>">&nbsp;&nbsp;<?php echo $subListRow['link_text']?></option>				
                                                                <?php    
                                                              
                                                                   
                                                         
                                                         }
                                               }           
                                        
                                        break;
                                        
                                        
                                         case '5':
                                        
                                                $subList =  $objQAccess->getSublist("link_parent_id='".$_REQUEST['link_id']."' ");
                                               if($subList){
                                                         foreach((array)$subList as $subListRow ){
                                                               
                                                                ?>
                                                                       <option value="<?php echo $subListRow['link_id']?>">&nbsp;&nbsp;<?php echo $subListRow['link_text']?></option>				
                                                                <?php    
                                                              
                                                                   
                                                         
                                                         }
                                               }           
                                        
                                        break;
                                        
                                }
                         }
                        
                        ?>
                      </select>
                    </div></td>
                </tr>
              </table></td>
            <td valign="middle">&nbsp;</td>
            <td>&nbsp;</td>
            <td colspan="2" rowspan="3" align="center"><table border="0" align="center" cellpadding="2" cellspacing="0" class="tbl_content_add">
                <tr class="ver" valign="top">
                  <td align="center"><!--<select name="region_id" class="textbox" onChange="document.frmSwap.submit()">
                  <option>1111</option>
                      <?php//=$objCategory->getOptions("category_id","category",$region_id,"status='1' AND parent_id='2'")?>
                    </select>-->&nbsp;
                  </td>
                </tr>
                <tr class="ver" valign="top">
                  <td colspan="2" valign="middle">&nbsp;</td>
                </tr>
                <tr class="ver" valign="top">
                  <td align="center"><div id="regNewsId">
                      <select  name="added_links_id[]" id="added_links_id[]"  multiple="multiple" class="textbox"  style="width:250px;height:200px">
                      	
                        <?php
    	                  $addedLinksList =  $objQAccess->getQuickAccessAddedLinks("type='1'");
    	                 foreach((array)$addedLinksList as $addedList){
    	                 ?>
    	                 
    	                 <option value="<?php echo $addedList['link_id']?>"><?php echo $addedList['link_text']?></option>
    	                 
    	                 <?php
    	                 }
                        ?>
                        
                        
                      </select>
                    </div></td>
                </tr>
              </table></td>
          </tr>
          <tr class="ver" valign="top">
            <td valign="middle">&nbsp;</td>
            <td>&nbsp;</td>
          </tr>
          <tr class="ver" valign="top">
            <td colspan="2" valign="top"><div align="center"> <br />
                <input  type="button" onClick="swapMainCategory('list_links_id[]','added_links_id[]')" name="add" value="  Add &raquo;"   class="button" />
                <br /><br />
                <input  type="button"  name="remove" value="&laquo; Remove" onClick="swapRegCategory('added_links_id[]','list_links_id[]')"  class="button" />
                <br />
              </div></td>
          </tr>
        </table></td>
    </tr>
    <tr>
      <td colspan="3" align="center">&nbsp;</td>
    </tr>
    
    
    <tr>
      <td colspan="3" align="center">
      <input type="image"  src="../images/save2.jpg" name="Submit"  tabindex="13" />&nbsp;&nbsp;   
      

     </td>
    </tr>
  </table>
</form>
<script language="javascript">
					
function checkAllinList(){
	if(document.frmSwap.elements["added_links_id[]"].length == 0){
		alert('Please add atleast one link to the list');
		return false;
	}
	else{
		for(i=0; i<document.frmSwap.elements["added_links_id[]"].length ;i++) 
		{
			document.frmSwap.elements["added_links_id[]"][i].selected=true;		
		}

	return true;
	}	
}
function swapMainCategory(from_id,to_id)
{	
		var x=document.getElementById(to_id);					
		
		
		var flagf=0;	
		for(i=0; i<document.frmSwap.elements[from_id].length ;i++) 
		{
			flagf=0;
			 if(document.frmSwap.elements[from_id][i].selected)
			 { 
			 		
			 		for(j=0; j<document.frmSwap.elements[to_id].length ;j++) 
					{
						if(document.frmSwap.elements[from_id][i].value == document.frmSwap.elements[to_id][j].value){	
							alert(' Quick Link \''+frmSwap.elements[from_id][i].text+'\' is already present in the list');
							flagf=1;
						}			
					}
					
					if(flagf){
						continue;
					}
					var y=document.createElement('option');
					y.value=document.frmSwap.elements[from_id][i].value;
					y.text=document.frmSwap.elements[from_id][i].text;
				  try
					{
						x.add(y,null);
					}
				  catch(ex)
					{
						x.add(y);
					}   	

					
					//document.frmSwap.elements[from_id].remove(i);
			 }
	
		}
	}

	
function swapRegCategory(from_id,to_id)
{	
		var x=document.getElementById(to_id);
		
		for(i=0; i<document.frmSwap.elements[from_id].length ;i++) 
		{
			 if(document.frmSwap.elements[from_id][i].selected)
			 { 
					document.frmSwap.elements[from_id].remove(i);
					
			 }
	
		}
	}
	
function mainLinkChanged(){

	/*if(document.frmSwap.elements["added_links_id[]"].length > 0){
		for(i=0; i<document.frmSwap.elements["added_links_id[]"].length ;i++){
			document.frmSwap.elements["added_links_id[]"][i].selected=true;		
		}
	}	*/
document.frmSwap.submit();
}	

/*if('<?php echo $uid?>'){

for(i=0; i<document.frmSwap.elements["added_links_id[]"].length ;i++) 
		{
			if(document.frmSwap.elements["added_links_id[]"][i].value == '<?php echo $uid?>')
			document.frmSwap.elements["added_links_id[]"][i].selected=true;		
		}
}*/		
</script>
<br />
<?php	include("../include/footer.php");?>
