<?php
ob_start();
session_start();
require_once("../../include/config.php");
require_once("../../class/tblOp.php");	
include("../../class/links.php");

switch($_REQUEST['action']){
	case 'checkTitle'  	:	$objRTI	= new right_info();
		if(@$_REQUEST['title'] == ""){
			echo "Please enter title.";
		}else{
			$getCount	= 	$objRTI->count("rin_title ='".$_REQUEST['title']."'");
			if($getCount>0)
				echo "Title already exist.";
			else
				echo "Title is available.";
		}
		break;
		case 'checkSubtitle'	: 	$objRTI	= new right_info();		  
    		if(@$_REQUEST['subtitle'] == ""){
			echo "Please enter subtitle.";
			}else {
					$getCount	= 	$objRTI->count("rin_title ='".$_REQUEST['subtitle']."'");
					if($getCount>0)
				echo "Sub title Already Exist.Please enter another one";
			else
				echo "Sub title is available.";
		}
		break;
		
		case 'ViewFaq':
				$objFaq			=	new faq();
				$arrFaq			=	$objFaq->getRow("faq_id=".$faq_id);
				$tbl	=	'<table width="100%" border="0" cellspacing="0" cellpadding="2" class=form_bg_content>
							<tr class=rowhead><td colspan=2 align=left>'.$arrFaq['faq_question'].'</td></tr>
							<tr  class=row_odd><td width=7%></td><td align=left>'.$arrFaq['faq_answer'].'</td></tr>
							</table>';
				echo $tbl;
				break;
				
	case 'ViewFaqUser':
				$objFU			=	new faq_user();
				$objFaq			=	new faq();
				$arrFaq			=	$objFaq->getRow("faq_id=".$faq_id);
				$arrFaq_user	=	$objFU->getRow("user_id=".$user_id);
				$tbl	=	'<table width="100%" border="0" cellspacing="0" cellpadding="2" class=form_bg_content>
							<tr class=rowhead><td colspan=2 align=left>FAQ posted by '.$arrFaq_user['name'].'</td></tr>
							<tr  class=row_odd><td></td><td align=left>Name : '.$arrFaq_user['name'].'</td></tr>
							<tr  class=row_odd><td></td><td align=left>Email : '.$arrFaq_user['email'].'</td></tr>
							<tr  class=row_odd><td></td><td align=left>Posted on : '.substr(date('d F  Y'),$arrFaq_user['added_date']).'</td></tr>
							<tr  class=row_odd><td></td><td align=left>Question : '.$arrFaq['faq_question'].'</td></tr>
							</table>';
				echo $tbl;
				break;
		
		case 'ViewMedia':
				$objMC			=	new media_coverage();
				$arrMC			=	$objMC->getRow("media_id=".$_GET['media_id']);
				$tbl			=	'<table width="100%" border="0" cellspacing="0" cellpadding="2" class=form_bg_content>
									<tr class=rowhead><td colspan=2 align=left>'.$arrMC['title'].'</td></tr>
									<tr  class=row_odd><td></td><td align=left>Edition : '.$arrMC['edition'].'</td></tr>
									<tr  class=row_odd><td></td><td align=left>'.$arrMC['short_description'].'</td></tr>
									<tr  class=row_odd><td></td><td align=left>'.$arrMC['details'].'</td></tr>
									</table>';
				echo $tbl;
				break;						
		case 'success_story':
				$objFaq			=	new success_story();
				$arrFaq			=	$objFaq->getRow("success_story_id='{$_REQUEST['success_story_id']}'");
				$tbl	=	'<table width="100%" border="0" cellspacing="0" cellpadding="2" class=row_odd>
							<tr class=title><td colspan=2 align=left>'.$arrFaq['case_title'].'</td></tr>
							<tr><td width=7%></td><td align=left>'.$arrFaq['case_story'].'</td></tr>
							</table>';
				echo $tbl;
				break;
		case 'testimonial':
				$objTst				=	new testimonials();
				$arrTest			=	$objTst->getRow("tes_id ='{$_REQUEST['tes_id']}'");
				$tbl				=	'<table width="100%" border="0" cellspacing="0" cellpadding="2" class=row_odd>
										<tr class=title><td colspan=2 align=left>'.$arrTest['tes_name'].'</td></tr>
										<tr><td width=7%></td><td align=left>'.$arrTest['short_testimonial'].'</td></tr>
										</table>';
				echo $tbl;
				break;				
						
	case 'ViewAskSpecialist':
	
				$objAskSp		= new tblOp("ask_to_specialist");
				$arrAskSp			=	$objAskSp->getRow("ask_id=".$ask_id);
				
				$tbl	=	'<table width="100%" border="0" cellspacing="0" cellpadding="0" class="rowodd">
				
				   <tr>
					<td width="60%" align="justify">'.ucfirst($arrAskSp['description']).'</td>
				  </tr>
				</table>';				 

				echo $tbl;
				break;	
				
			case 'DOCTORSLIST':
			       
			        $objDoctors		= new tblOp("doctors");
			        $dataDoctors=$objDoctors->getOptions("doctor_id","first_name",'',"status='1' and specialityId='{$_REQUEST['specialityId']}'","first_name ASC","doctor_id,concat(first_name,'',last_name) as first_name");
			        
			        echo '<select name="doctorId" ><option >Select Doctor</option>'.$dataDoctors.'
			        
			        </select>';
			
			break;	
			
			
			case 'HOSPITALHEADLIST':
			       
			        $objDoctors		= new tblOp("doctors");
			        $dataDoctors=$objDoctors->getOptions("doctor_id","first_name",'',"status='1' and hospitalID='{$_REQUEST['hospital_id']}'","first_name ASC","doctor_id,concat(first_name,'',last_name) as first_name");
			        
			        echo '<option >Select Doctor</option>'.$dataDoctors;
			
			break;	
			
			case 'STATE_COMBO':		
					$objLocation		= new tblOp("locationMaster");
			        $states=$objLocation->getOptions("locationId","location",'',"status='1' and parentId='{$_REQUEST['id']}'","location ASC");
			        if($states){
				       	echo "<option value=''>Select State</option>".$states;
			        }
			        else{
			       		echo "<option  value=''>No Values</option>";
			        }
			
			break;
			
			case 'LOCATION_COMBO':		
					$objLocation		= new tblOp("locationMaster");
			        $states=$objLocation->getOptions("locationId","location",'',"status='1' and parentId='{$_REQUEST['id']}'","location ASC");
			        if($states){
				       	echo "<option  value=''>Select Location</option>".$states;
			        }
			        else{
			       		echo "<option  value=''>No Values</option>";
			        }
			
			break;
			
			case 'CHECK_LINKS':
				include("../../class/quick_access.php");
				$objQA = new quick_access('quick_access');
				echo $objQA->getTopParent($_REQUEST['id']);
				
			break;
			case 'SUB_LINKS':
				
				$objLinks		 	= new links('links');
				$link_id	= $_REQUEST['link_id'];	
				
				
				$arrGetLinks	= $objLinks->getAsArray($link_id);
				if($arrGetLinks){
				
		                foreach($arrGetLinks as $val){
		                
		              
	echo '<option  value="'.$val['id'].'">'.$val['text'].'
								</option>';
		            } 
		       }
				
			break;
			
			case 'HOSPITALHEAD':
			
			
			$objDoctors    = new tblOp("doctors");
			
			if($_REQUEST['isDoctor']){
			 echo '<table border="1" width="100%" cellpadding="0" cellspacing="0">
			                        <tr>
			                        
			                                <td width="25%">Doctor</td><td width="70%"><select>'.$objDoctors->getOptions("doctor_id","first_name").'</select></td>
			                        </tr>			 
			        </table>';
			        
			}
			else{
			 require_once(DIR_ROOT."admin/FCKeditor/fckeditor.php"); 
	                 $objEditor 	 		= new FCKeditor('link_contents');
	                 $objEditor->BasePath = "../FCKeditor/";
			 echo '<table border="0" width="100%" cellpadding="5" cellspacing="0">';
			                       ?>
			                       
			                        <tr>
        <td align="right">&nbsp;</td>
        <td >
            Name   
        </td> <td >
           <input type="text">
        </td>
    
    </tr>
			                       <tr>
      <td align="right">&nbsp;</td>
      <td align="left">Image<?php echo ASTRIK; ?></td>
      <td><input name="bannerImage"   tabindex="12" type="file" class="input" style="width:250px;"/>
<?php 		if($getData['bannerImage']){
				list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/banners/".$getData['bannerImage']);

?>
				<a href="#" onmouseover="showtrail('<?php echo SITE_ROOT?>uploaded_files/banners/<?php echo $getData['bannerImage']?>','<?php echo $getData['image_title']?>',<?php echo $ImgWidth?>,<?php echo $ImgHeight?>)" onmouseout="hidetrail();"><img src="../images/view.png" border="0" /></a>				
				</a>
				&nbsp;&nbsp;&nbsp;
				<a href="javascript:void(0)" onclick="deletePhoto(<?php echo $uid;?>)"><img src="../images/b_drop.png" border="0" /></a>
<?php
	}
?>
      </td>
    </tr> 
    <tr>
        <td align="right">&nbsp;</td>
        <td colspan="2">
             Profile   
        </td>
    
    </tr>
        <tr>
        <td align="right">&nbsp;</td>
        <td colspan="2">
              <?php
					$objEditor->ToolbarSet	= "WithoutSaveButton";
					$objEditor->Value		= str_replace('<x>','',stripslashes($getCont['link_contents']));
					$objEditor->Width		= '98%';  
					$objEditor->Height		= 350;  
					$objEditor->Create() ;
				?> 
        </td>
    
    </tr>
			                       <?php		 
			        echo '</table>';
			
			}        
			 break;
			 
			case 'HOMECONTENTSECTIONS':
			        $sel=$_REQUEST['selected'];
			        switch($_REQUEST['id']){
			                case 1:
			                       $objDDContent    = new tblOp("specialityMaster"); 
			                       $ddcontent= $objDDContent->getOptions("specialityId","speciality",$sel,"status='1'","speciality");
			                break;
			                
			               case 2:
			                       $objDDContent    = new tblOp("treatmentMaster"); 
			                       $ddcontent= $objDDContent->getOptions("treatmentId","treatment",$sel,"status='1'","treatment");
			                break;
			                
			               case 3:
			                       $objDDContent    = new tblOp("doctors"); 
			                       $ddcontent= $objDDContent->getOptions("doctor_id","first_name",$sel,"status='1'","first_name","concat(first_name,'',last_name,'-(',doctor_username,')') as first_name");
			                break;  
			                
			                case 4:
			                       $objDDContent    = new tblOp("hospitalMaster"); 
			                       $ddcontent= $objDDContent->getOptions("hospitalId","hospitalName",$sel,"status='1'","hospitalName");
			                break;  
			                 case 5:
			                       $objDDContent    = new tblOp("news"); 
			                       $ddcontent= $objDDContent->getOptions("news_id","news_title",$sel,"news_status='1'","news_title");
			                break;  
			                
			                case 13:
			                       $objDDContent    = new tblOp("links"); 
			                       $ddcontent= $objDDContent->getOptions("link_id","link_text",$sel,"link_status='1' ","link_text");
			                break; 
			                 case 14:
			                       $objDDContent    = new tblOp("faq"); 
			                       $ddcontent= $objDDContent->getOptions("faq_id","faq_question",$sel,"status='1'","faq_question");
			                break;  
			                
			                 case 15:
			                       $objDDContent    = new tblOp("pressRelease"); 
			                       $ddcontent= $objDDContent->getOptions("pr_id","release_title",$sel,"pr_status='1'","release_title");
			                break;  
			                
			                 case 17:
			                       $objDDContent    = new tblOp("video"); 
			                       $ddcontent= $objDDContent->getOptions("id","title",$sel,"status='1'","title");
			                break;  
			                 
			                 case 18:
			                       $objDDContent    = new tblOp("success_stories"); 
			                       $ddcontent= $objDDContent->getOptions("success_story_id","case_title",$sel,"publish_status='1' and view_status='1' and status='1'","case_title");
			                break;  
			                
			                 case 20:
			                       $objDDContent    = new tblOp("photo_gallery"); 
			                       $ddcontent= $objDDContent->getOptions("photo_id","photo_title",$sel,"status='1'","photo_title");
			                break;  
			                
			                 case 21:
			                       $objDDContent    = new tblOp("directory"); 
			                       $ddcontent= $objDDContent->getOptions("directory_id","case_title",$sel,"status='1'","title");
			                break;  
			               
			        
			        }  
			      
			        $str='<option value="">Select</option>';       
			        $str.= $ddcontent;       
			       
			         echo $str;
			        
			break;  
			
			
			case 'BANNERSECTIONS':
			$objLinks 			= new links('links');
			$arrGetLinks	= $objLinks->getAsArray($_REQUEST['id']);
			
			
			 echo '<option value="a">All Pages</option>';
			 echo '<option value="h">Home Page</option>';
		        if($arrGetLinks){
		                foreach($arrGetLinks as $val){
		                        echo '<option value="'.$val['id'].'">'.$val['text'].'</option>';
		                }
		        }
		
		        
			
			
			break;      
	default:
 }

?>
