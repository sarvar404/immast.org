<?php
        include("../../class/userRights.php");
        include("../../class/phpmailer/class.phpmailer.php");

	function pageTitle($title){
	  echo $str='<table width="95%" border="0"  align="center" cellspacing="0" cellpadding="0">
	  <tr>
	   <td height="15"></td>
	  </tr>
	  <tr>
	   <td><table align="center" width="100%" border="0" cellspacing="0" cellpadding="0">
	    <tr>
	     <td width="100%" class="pagehead" align="left">&nbsp;<strong>'.$title.'</strong></td>                    
	    </tr>
	    </table></td>
	   </tr>	 	
	  </table>';
	}
	
	function pageTitleLink($val){
		$str='<table width="100%" border="0" cellpadding="0" cellspacing="0" align="center"> <tr>';
		if($val==1)
			$str.='<td width="50%" valign="middle" align="center">
			<a href="show_reports.php" class="sidelinksel">Study Wise Reports</a>&nbsp;&nbsp;
			<span class="sidelink">|</span>&nbsp;&nbsp;<a href="show_reports_investigator.php" class="sidelink">
			sites/ investigators wise Reports</a>&nbsp;&nbsp;<span class="sidelink">|</span>&nbsp;&nbsp;
			<a href="show_reports_ipatient.php" class="sidelink">Patient wise Reports</a>&nbsp;&nbsp;
			<span class="sidelink">|</span>&nbsp;&nbsp;<a href="show_reports_randomization.php" class="sidelink">
			Randomization number</a></td>';
		else if($val==2)
			$str.='<td width="50%" valign="middle" align="center">
			<a href="show_reports.php" class="sidelink">Study Wise Reports</a>&nbsp;&nbsp;
			<span class="sidelink">|</span>&nbsp;&nbsp;<a href="show_reports_investigator.php" class="sidelinksel">
			sites/ investigators wise Reports</a>&nbsp;&nbsp;<span class="sidelink">|</span>&nbsp;&nbsp;
			<a href="show_reports_ipatient.php" class="sidelink">Patient wise Reports</a>&nbsp;&nbsp;
			<span class="sidelink">|</span>&nbsp;&nbsp;<a href="show_reports_randomization.php" class="sidelink">
			Randomization number</a></td>';
		else if($val==3)
			$str.='<td width="50%" valign="middle" align="center"><a href="show_reports.php" class="sidelink">
			Study Wise Reports</a>&nbsp;&nbsp;<span class="sidelink">|</span>&nbsp;&nbsp;
			<a href="show_reports_investigator.php" class="sidelink">sites/ investigators wise Reports</a>
			&nbsp;&nbsp;<span class="sidelink">|</span>&nbsp;&nbsp;
			<a href="show_reports_ipatient.php" class="sidelinksel">Patient wise Reports</a>&nbsp;&nbsp;
			<span class="sidelink">|</span>&nbsp;&nbsp;<a href="show_reports_randomization.php" class="sidelink">
			Randomization number</a></td>';
		else
			$str.='<td width="50%" valign="middle" align="center"><a href="show_reports.php" class="sidelink">
			Study Wise Reports</a>&nbsp;&nbsp;<span class="sidelink">|</span>&nbsp;&nbsp;
			<a href="show_reports_investigator.php" class="sidelink">sites/ investigators wise Reports</a>
			&nbsp;&nbsp;<span class="sidelink">|</span>&nbsp;&nbsp;<a href="show_reports_ipatient.php" class="sidelink">
			Patient wise Reports</a>&nbsp;&nbsp;<span class="sidelink">|</span>&nbsp;&nbsp;
			<a href="show_reports_randomization.php" class="sidelinksel">Randomization number</a></td>';
		$str.='</tr></table><br>';
		echo $str;
	}
	
	function pageLinkCaption($caption1,$linkid1,$caption2=NULL,$linkid2=NULL){
		$str='<table width="100%" border="0" cellpadding="0" cellspacing="0" align="center"> <tr> <td width="50%" valign="middle" align="center"><a href="'.$linkid1.'" class="PageLink">'.$caption1.' </a></td>';
		if($caption2)
			$str.='<td width="50%" valign="middle" align="center" class="sidelink"><a href="'.$linkid2.'" class="PageLink">'.$caption2.'</a></td>'; 
		$str.='</tr></table>';
		echo $str;
	}
	
	function msg_nodata(){
		echo '<tr><td height="20" align="center" colspan="8" class="row_even"><strong style="color:#B90000;font-size:10px;font-family:Arial, Helvetica, sans-serif;">NO DATA FOUND!</strong></td></tr>';
	
	}
	/*function disply_msg($msg){
		if($msg)
		 $str='<table border="0" cellspacing="2" cellpadding="2" align="center"><tr><td class="errortext" colspan="2"  height="25" valign="middle" align="center">'.$msg.'</td></tr></table>';
		else 
		 $str='';
		echo $str;
	}*/
	function FourpageLinks($caption1,$linkid1,$caption2=NULL,$linkid2=NULL,$caption3=NULL,$linkid3=NULL,$caption4=NULL,$linkid4=NULL){
		if($sel==1)
		exit;
		$str='<table  border="0" cellspacing="0" cellpadding="0" align="center"><tr> <td   valign="middle" align="center"><a href="'.$linkid1.'" class="sidelink">'.$caption1.' </a>&nbsp;&nbsp;&nbsp;';
			if($caption2)
			$str.='<span class="sidelink">|</span>&nbsp;&nbsp;&nbsp;<a href="'.$linkid2.'" class="sidelink">'.$caption2.'</a>&nbsp;&nbsp;&nbsp;'; 
			if($caption3)
			$str.='<span class="sidelink">|</span>&nbsp;&nbsp;&nbsp;<a href="'.$linkid3.'" class="sidelink">'.$caption3.'</a>&nbsp;&nbsp;&nbsp;';
			if($caption4)
			$str.='<span class="sidelink">|</span>&nbsp;&nbsp;&nbsp;<a href="'.$linkid4.'" class="sidelink">'.$caption4.'</a></td>'; 
		$str.='</tr></table><br>';
		echo $str;
	}

	
	
	
	function send_mail($tomailID,$subject,$content,$from=NULL){
			//echo $from."<br>".$tomailID."<br>".$subject."<br>".$content;
				$flag = 0;
				 $mailmsg	 = 	$content;
				$message 	.=	"This is a multi-part message in MIME format.\n--$boundary\n";
				$message 	.=	"Content-Type: text/plain; charset=$charset\n";
				$message 	.=	"Content-Transfer-Encoding: $ctencoding\n\n" . $mailmsg."\n";
			// send via SMTP
				$mail = new PHPMailer();		
				$mail->IsSMTP();                                   // send via SMTP
				$mail->Host     = "localhost"; // SMTP servers
				//$mail->Host     = "localhost"; // SMTP servers
				$mail->SMTPAuth = FALSE;     // turn on SMTP authentication
				$mail->Username = "admin@fortishealthcare.com"; // SMTP username
				$mail->Password = "fortish";// SMTP password	
				//$mail->Username = "noreply@visualaidscentre.com"; // SMTP username
				//$mail->Password = "visualaids";// SMTP password	
					
				$mail->From     = $from; //"from@email.com";
				$mail->FromName = 'Administrator';
				$mail->AddAddress($tomailID);
				$mail->IsHTML(true);                               // send as HTML		
				$mail->Subject  = 	$subject;
				$mail->Body     = $mailmsg;
				$mail->AltBody  =  "This is the text-only body";
				if(!$mail->Send()) 
				return false;
				else 
				return true;
			}
			
        function pageLinks_old(){
	                $obj_userRights=new userRights("userRights");
	                
	                $condition ="s.sectionId='{$_SESSION['linkId']}' and a.position='1'";
	                
	                $data_userRights=$obj_userRights->getSubLinkforAdmin($condition);
	                
	                
	        	$str='<br><table width="94%" border="0" cellspacing="0" cellpadding="0" align="center"><tr> <td   valign="middle" align="left">';
	        	if($data_userRights){
	        	        foreach($data_userRights as $val){
	        	          $str.='<a href="'.$val['linkUrl'].'?linkId='.$val['linkId'].'&activityId='.$val['activityId'].'" class="sidelink"><img src="../images/'.$val['linkImage'].'" border="0"></a>';      
	        	        
	        	        }
	        	
	        	}
	        	
		$str.='</td></tr></table>';
		echo $str;
	
	}
	function pageLinks($linkId=NULL,$msgC=NULL,$cc=NULL){
	
	                $obj_userRights=new userRights("userRights");
	              
	                
	                
	                if($_SESSION['role_id']==1){
	                        $condition ="sa.sectionId='{$_SESSION['linkId']}' and a.position='1'";
	                        $data_userRights=$obj_userRights->getSubLinkforAdmin($condition);
	                }
	                else{
	                        $condition ="ur.sectionId='{$_SESSION['linkId']}' and a.position='1' and ur.userId='{$_SESSION['userid']}' and ur.hospitalId='{$_SESSION['hospitalId']}'";
	                        $data_userRights=$obj_userRights->getSubLinkforUser($condition);
	                }
	               
	        	$str='<br><table width="94%" border="0" cellspacing="0" cellpadding="0" align="center"><tr> <td   valign="middle" align="left" >';
	        	//pre($data_userRights);
	        	if($data_userRights){
	        	        
	        	        $url=explode("_",$data_userRights[0]['linkUrl']);
	        	         $str.='<a href="list_'.$url[1].'?linkId='.$data_userRights[0]['linkId'].'&activityId=1&flag=1" class="sidelink"><img src="../images/list.gif" border="0"></a>';     
	        	        
	        	        foreach($data_userRights as $val){
	        	          $str.='<a href="'.$val['linkUrl'].'?linkId='.$val['linkId'].'&activityId='.$val['activityId'].'&flag=1" class="sidelink"><img src="../images/'.$val['linkImage'].'" border="0"></a>';      
	        	        
	        	        }
	        	
	        	}
	        	
	        	$contentm=message($msgC,$cc);
	        	
		$str.='</td><td align="center" width="90%">'.$contentm.'</td></tr></table>';
		echo $str;
	
	}
	
	function pageLinks1(){
	                $obj_userRights=new userRights("userRights");
	                
	               
	                if($_SESSION['role_id']==1){
	                        $condition ="sa.sectionId='{$_SESSION['linkId']}' and a.position='1'";
	                        $data_userRights=$obj_userRights->getSubLinkforAdmin($condition);
	                }
	                else{
	                        $condition ="ur.sectionId='{$_SESSION['linkId']}' and a.position='1' and ur.userId='{$_SESSION['userid']}' and ur.hospitalId='{$_SESSION['hospitalId']}'";
	                        $data_userRights=$obj_userRights->getSubLinkforUser($condition);
	                }
	               
	               
	               
	                
	        	$str='<br><table width="94%" border="0" cellspacing="0" cellpadding="0" align="center"><tr> <td   valign="middle" align="left">';
	        	
	        	if($data_userRights){
	        	        foreach($data_userRights as $val){
	        	         switch($val['activityId']){
	        	                case '1':
	        	                    $str.='<a href="'.$val['linkUrl'].'?linkId='.$val['linkId'].'&activityId='.$val['activityId'].'&flag=1" class="sidelink"><img src="../images/'.$val['linkImage'].'" border="0"></a>';       
	        	                break;
	        	                case '2':
	        	                       
	        	                        $val['linkUrl']=str_replace("add","list",$val['linkUrl']);     
	        	                         $str.='<a href="javascript:void(0)" onclick="funshowpanel()" class="sidelink"><img src="../images/'.$val['linkImage'].'" border="0"></a>';  
	        	                break;
	        	         }
	        	         
	        	          
	        	             
	        	        
	        	        }
	        	
	        	}
	        	
		$str.='</td></tr></table>';
		echo $str;
	
	}
	
	
	function rightSideLinks1(){
	                $obj_userRights=new userRights("userRights");
	                $condition ="s.sectionId='{$_SESSION['linkId']}' and a.position='2'";
	                
	                $data_userRights=$obj_userRights->getSubLinkforAdmin($condition);
	                              
	                	
	                return  $data_userRights;               
	}
	
	function rightSideLinks(){
	                $obj_userRights=new userRights("userRights");
	                $condition ="sa.sectionId='{$_SESSION['linkId']}' and a.position='2'";
	                
	                if($_SESSION['role_id']==1){
	                  $condition ="sa.sectionId='{$_SESSION['linkId']}' and a.position='2'";       
	                 $data_userRights=$obj_userRights->getSubLinkforAdmin($condition);
	                }  
	                else{
	                         $condition ="ur.sectionId='{$_SESSION['linkId']}' and a.position='2' and ur.userId='{$_SESSION['userid']}' and ur.hospitalId='{$_SESSION['hospitalId']}'";
	                        $data_userRights=$obj_userRights->getSubLinkforUser($condition);
	                }            
	              	                	
	                return  $data_userRights;               
	}
	
	function rightSideLinksAction_OLD($arrayData,$id,$status,$pgNo=""){
	               
	        
	            foreach((array)$arrayData as $val){
	                $arrayId[]=$val['activityId'];
	                $arrayImage[$val['activityId']]=$val['linkImage'];
	                $arrayUrl[$val['activityId']]=$val['linkUrl'];
	            }
	           
	            if(in_array('14',$arrayId)){
	                $image=$arrayImage['3'];
	                $url=$arrayUrl['3']."?did=".$id."&pgNo=".$pgNo;
	                echo  '<a href="'.$url.'" onclick="return window.confirm(\'Do you want to delete this Record ?\')"><img src="../images/'.$image.'" border="0"></a>&nbsp;&nbsp;&nbsp;&nbsp;';
	                
	            }
	            if(in_array('4',$arrayId)){
	                 $image=$arrayImage['4'];
	                $url=$arrayUrl['4']."?uid=".$id."&pgNo=".$pgNo;
	                echo  '<a href="'.$url.'"><img src="../images/'.$image.'" border="0"></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
	            }
	            if(in_array('5',$arrayId)){
	                $image=$arrayImage['5'];
	                $url=$arrayUrl['5']."?sid=".$id."&status=".$status."&pgNo=".$pgNo;
	              
	               $active   = '<a href="'.$url.'"><img src="../images/active.gif" width="16" height="16" border=0></a>';
	          $deactive  = '<a href="'.$url.'"><img src="../images/deactive.gif" width="16" height="16" border=0></a>';
	                echo ($status=='1') ? $active : $deactive ;
	            }
	             if(in_array('7',$arrayId)){
	                 $image=$arrayImage['7'];
	                $url=$arrayUrl['7']."?uid=".$id;
	                echo  '&nbsp;&nbsp;&nbsp;&nbsp;<a href="'.$url.'"><img src="../images/'.$image.'" border="0"></a>';
	            }
	              
	}
	
	
	function rightSideLinksAction($arrayData,$id,$status,$pgNo="",$isContent="",$noDel=0,$featured=NULL,$publish=NULL,$role_id=NULL,$homeFeatured=NULL){
	               
	        //echo $featured;
			//echo $status;
	            foreach((array)$arrayData as $val){
	                $arrayId[]=$val['activityId'];
	                $arrayImage[$val['activityId']]=$val['linkImage'];
	                $arrayUrl[$val['activityId']]=$val['linkUrl'];
	                
	                
	                switch($val['activityId']){
	                     case '14':
	                     	if(!$noDel){
	                         $image=$val['linkImage'];
	                        $url=$val['linkUrl']."?did=".$id."&pgNo=".$pgNo;
	                         echo  '&nbsp;&nbsp;<a href="'.$url.'" onclick="return window.confirm(\'Do you want to delete this Record ?\')"><img src="../images/'.$image.'" border="0" alt="Delete" title="Delete"></a>&nbsp;&nbsp;';
	                        } 
	                     break;
	                     case '4':
	                     
	                              $image=$val['linkImage'];
	                              $url=$val['linkUrl']."?uid=".$id."&pgNo=".$pgNo;
	                                 echo  '&nbsp;&nbsp;<a href="'.$url.'"><img src="../images/'.$image.'" border="0" alt="Edit" title="Edit"></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
	                     break;  
	                     
	                     case '5':
	                                 $image=$val['linkImage'];
	                                $url=$val['linkUrl']."?sid=".$id."&status=".$status."&pgNo=".$pgNo;
	              
	                                $active   = '&nbsp;&nbsp;<a href="'.$url.'"><img src="../images/active.gif" width="16" height="16" border=0 alt="Deactivate" title="Deactivate"></a>&nbsp;&nbsp;';
	                                 $deactive  = '&nbsp;&nbsp;<a href="'.$url.'"><img src="../images/deactive.gif" width="16" height="16" border=0 alt="Publish To Site" title="DeActive"></a>&nbsp;&nbsp;';
	                                echo ($status=='1') ? $active : $deactive ;
	                     break; 
	                     
	                     case '7':
	                                 $image=$val['linkImage'];
	                                $url=$val['linkUrl']."?uid=".$id."&pgNo=".$pgNo;
	                                 echo  '&nbsp;&nbsp;<a href="'.$url.'"><img src="../images/'.$image.'" border="0" alt="Settings" title="Settings"></a>&nbsp;&nbsp;';
	                     break;
	                     
	                     case '8':
	                        if($role_id!=1){
	                              $image=$val['linkImage'];
	                              $url=$val['linkUrl']."?uid=".$id."&pgNo=".$pgNo;
	                                 echo  '&nbsp;&nbsp;<a href="'.$url.'"><img src="../images/'.$image.'" border="0" alt="Rights" title="Rights"></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
	                        }
	                        else{
	                                 echo  '&nbsp;&nbsp;<img src="../images/error.gif'.$image.'" border="0" alt="Rights" title="Rights">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
	                        }
	                     break;  
	                     
	                      case '9':
	                      		$image=$val['linkImage'];
	                                $url=$val['linkUrl']."?fid=".$id."&featured=".$featured."&pgNo=".$pgNo;
	              
	                                $active   = '&nbsp;&nbsp;<a href="'.$url.'"><img src="../images/applications.gif" width="16" height="16" border=0 alt="Deactivate" title="Deactivate"></a>&nbsp;&nbsp;';
	                                 $deactive  = '&nbsp;&nbsp;<a href="'.$url.'"><img src="../images/applications2.png" width="16" height="16" border=0 alt="Publish to Featured Section" title="Publish to Featured Section"></a>&nbsp;&nbsp;';
	                                echo ($featured=='1') ? $active : $deactive ;
	                     break;
	                     case '10':
	                      			if($isContent){
	                                 $image=$val['linkImage'];
	                                $url=$val['linkUrl']."?uid=".$id."&pgNo=".$pgNo;
	                                 echo  '&nbsp;&nbsp;<a href="'.$url.'"><img src="../images/'.$image.'" border="0" alt="Edit Content" title="Edit Content"></a>&nbsp;&nbsp;';
	                                 }	
	                     break;
	                      case '11':
	                      		$image=$val['linkImage'];
	                                $url=$val['linkUrl']."?pid=".$id."&publish=".$publish."&pgNo=".$pgNo;
	              
	                                $active   = '&nbsp;&nbsp;<a href="'.$url.'"><img src="../images/greenflag.gif" width="16" height="16" border=0 alt="Published" title="Published"></a>&nbsp;&nbsp;';
	                                 $deactive  = '&nbsp;&nbsp;<a href="'.$url.'"><img src="../images/b_error.gif" width="16" height="16" border=0 alt="Rejected" title="Rejected"></a>&nbsp;&nbsp;';
	                                echo ($publish=='1') ? $active : $deactive ;
	                     break;
	                      case '12':
	                     
	                              $image=$val['linkImage'];
	                              $url=$val['linkUrl']."?uid=".$id."&pgNo=".$pgNo;
	                                 echo  '&nbsp;&nbsp;<a href="'.$url.'"><img src="../images/'.$image.'" border="0" alt="View"></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
	                     break;  
	                     
	                     case '15':
	                     
	                                $image=$val['linkImage'];
	                                $url=$val['linkUrl']."?hpid=".$id."&home=".$homeFeatured."&pgNo=".$pgNo;
	              
	                                $active   = '&nbsp;&nbsp;<a href="'.$url.'"><img src="../images/greenflag.gif" width="16" height="16" border=0 alt="Deactivate" title="Deactivate"></a>&nbsp;&nbsp;';
	                                 $deactive  = '&nbsp;&nbsp;<a href="'.$url.'"><img src="../images/b_error.gif" width="16" height="16" border=0 alt="Set to International" title="Set to International"></a>&nbsp;&nbsp;';
	                                echo ($homeFeatured=='1') ? $active : $deactive ;
	                     break;  
	                }
	            }
	           
	        
	   
	            
	             
	                     
	}
	
	function rightSideLinksAction1($arrayData,$id,$status,$pgNo="",$isContent="",$noDel=0,$featured=NULL){
	               
	        
	            foreach((array)$arrayData as $val){
	                $arrayId[]=$val['activityId'];
	                $arrayImage[$val['activityId']]=$val['linkImage'];
	                $arrayUrl[$val['activityId']]=$val['linkUrl'];
	                
	                
	                switch($val['activityId']){
	                
	                        case '14':
	                     	if(!$noDel){
	                         $image=$val['linkImage'];
	                        $url=$val['linkUrl']."?did=".$id."&pgNo=".$pgNo;
	                         echo  '&nbsp;&nbsp;<a href="'.$url.'" onclick="return window.confirm(\'Do you want to delete this Record ?\')"><img src="../images/'.$image.'" border="0" alt="Delete" title="Delete"></a>&nbsp;&nbsp;';
	                        } 
	                     break;
	                     
	                     case '4':
	                               $val['linkUrl']=str_replace("add","list",$val['linkUrl']);     
	                              $image=$val['linkImage'];
	                              $url=$val['linkUrl']."?uid=".$id."&pgNo=".$pgNo;
	                                 echo  '&nbsp;&nbsp;<a href="'.$url.'"><img src="../images/'.$image.'" border="0"></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
	                     break;  
	                     
	                     case '5':
	                                 $image=$val['linkImage'];
	                                $url=$val['linkUrl']."?sid=".$id."&status=".$status."&pgNo=".$pgNo;
	              
	                                $active   = '&nbsp;&nbsp;<a href="'.$url.'"><img src="../images/active.gif" width="16" height="16" border=0></a>&nbsp;&nbsp;';
	                                 $deactive  = '&nbsp;&nbsp;<a href="'.$url.'"><img src="../images/deactive.gif" width="16" height="16" border=0></a>&nbsp;&nbsp;';
	                                echo ($status=='1') ? $active : $deactive ;
	                     break; 
	                     
	                     case '7':
	                                 $image=$val['linkImage'];
	                                $url=$val['linkUrl']."?uid=".$id."&pgNo=".$pgNo;
	                                 echo  '&nbsp;&nbsp;<a href="'.$url.'"><img src="../images/'.$image.'" border="0"></a>&nbsp;&nbsp;';
	                     break;
	                      case '9':
	                      		$image=$val['linkImage'];
	                                $url=$val['linkUrl']."?fid=".$id."&featured=".$featured."&pgNo=".$pgNo;
	              
	                                $active   = '&nbsp;&nbsp;<a href="'.$url.'"><img src="../images/applications.gif" width="16" height="16" border=0></a>&nbsp;&nbsp;';
	                                 $deactive  = '&nbsp;&nbsp;<a href="'.$url.'"><img src="../images/applications2.png" width="16" height="16" border=0></a>&nbsp;&nbsp;';
	                                echo ($featured=='1') ? $active : $deactive ;
	                     break;
	                     case '10':
	                      			if($isContent){
	                                 $image=$val['linkImage'];
	                                $url=$val['linkUrl']."?uid=".$id."&pgNo=".$pgNo;
	                                 echo  '&nbsp;&nbsp;<a href="'.$url.'"><img src="../images/'.$image.'" border="0"></a>&nbsp;&nbsp;';
	                                 }	
	                     break;
	                }
	            }
	           
	        
	   
	            
	             
	                     
	}
	
	function message($msg,$cc=NULL){
	
	        switch($cc){
	                case 0:
	                $appText= ' to'.$_SESSION['hospitalTitle'].' Hospital Site';
	                break;
	                case 1:
	                $appText= ' to All Site';
	                break;
	                case 2:
	                $appText= '';
	                break;
	        }
	        
	        
	       
	        switch($msg){
	                case 'u':
	                $msgText='<span class="errortext">Successfully updated</span> <span style="color:green;font-weight:bold;font-size:13px">'.$appText.' </span>';
	                break;
	                
	                case 'a':
	                $msgText='<span class="errortext">Successfully added </span> <span style="color:green;font-weight:bold;font-size:13px">'.$appText.'</span>';
	                break;
	                case 's':
	                     $msgText='<span class="errortext">Successfully Updated status</span> ';    
	                break;
	                
	                case 'p':
	                     $msgText='<span class="errortext">Successfully Updated Priority</span> ';   
	                     
	                break;
	                 case 'd':
	                     $msgText='<span class="errortext">Successfully Deleted</span> ';    
	                break;
	                case 'k':
	                     $msgText='<span class="errortext">Settings Saved Successfully </span> ';    
	                break;
	                 case 'f':
	                     $msgText='<span class="errortext">Successfully Updated Featured Status</span> ';    
	                break;
	                
	                
	        }
	      
	        if($msg!=""){
	                 return '<img src="../images/tick.gif" width="16" height="16" align="absmiddle"/> '.$msgText;
                 }
	}
 function convertUrlToHtmlFormat($source){
	        $subtitle=preg_replace('/[^a-zA-Z0-9-]/', '-', html_entity_decode($source));
                 $subtitle=preg_replace('/-+/','-',$subtitle);
                 return $subtitle=$subtitle.'.html';	 
	 }
	
	
?>
