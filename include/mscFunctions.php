<?php
	require_once(DIR_ROOT."class/phpmailer/class.phpmailer.php");
	//define("MAIL_TO","akhila@netbios.in");
	
	
   function send_mail($subject,$content,$from,$tomailID) 
	{
	   $mail = new PHPMailer();  // create a new object
		$mail->SMTPDebug = 0;  
		$mail->SMTPAuth = true;  
		
		$mail->Host = 'smtp-relay.gmail.com';
		$mail->Username = "saiwebtel2@gmail.com";  
		$mail->Password = "Sai@1234";    
		$mail->From = 'saiwebtel2@gmail.com';
		$mail->FromName = 'Status: Your request for appointment';
		$mail->Subject = $subject;
		$mail->Body = $content;
		
		$mail->IsHTML(true); 
		$mail->AddAddress($tomailID);
		if(!$mail->Send()) {
		$error = 'Mail error: '.$mail->ErrorInfo; 
		return false;
		} else {
		$error = 'Message sent!';
		return true;
		}
     }
	 
	 
	 
	 function send_mailqwq($subject,$content,$from,$tomailID) 
	 #function send_mail($tomailID,$subject,$content,$from) 
		{
		$mail = new PHPMailer();  // create a new object
		$mail->SMTPDebug = 0;  
		$mail->SMTPAuth = true;  
		$mail->Host = 'www.gmail.com';
		
		$mail->Username = "mailhos.rak@gmail.com";  
		$mail->Password = "rak!@#$%^&*";    
		$mail->From = "mailhos.rak@gmail.com";  
		
		$mail->FromName = 'Rak Hospitals';
		$mail->Subject = $subject;
		$mail->Body = $content;
		//$mail->AddBCC("swtresponse@gamil.com");
		$mail->IsHTML(true); 
		$mail->AddAddress($tomailID);
		if(!$mail->Send()) {
		 echo $error = 'Mail error: '.$mail->ErrorInfo; 
		#return false;
		} else {
		echo $error = 'Message sent!';
		#return true;
		}
     }
	 
	 
	
	 
function msg_nodata(){
		echo '<tr><td height="20" align="center" colspan="8" class="row_even"><strong style="color:#B90000;font-size:10px;font-family:Arial, Helvetica, sans-serif;">NO DATA FOUND!</strong></td></tr>';
	
	}
	
	
			function  bannerManagement($position,$width,$page=NULL,$home=NULL){
			      
			       $objBanner    		= new banners('bannerManagement');
			      
			      
			                
			                       if($home==1){
			                                $condition="r.hospital_id in('1','a') and r.page_id in('a','h') and b.status='1' and b.position_id='$position'";
			                       } 
			                       else{
			                          $condition="r.hospital_id in('1','a') and r.page_id in('a','$page') and b.status='1' and b.position_id='$position'";
			                       }
			      
			       
			       $dataBanner=$objBanner->joinBanner($condition,"priority");
			       
			             
      
                                if($dataBanner){
                                        foreach($dataBanner as $val){
                                            $path=SITE_ROOT."uploaded_files/banners/".$val['banner_image'];
                                           
                                                switch($val['banner_type']){
                                                        case "I":
                                                        echo '<p><a href="'.SITE_ROOT.$val['banner_url'].'"><img src="'.$path.'" alt="" width="'.$width.'"  /></a></p>';
                                                        break;
                                                        case "F":
                                                        echo '<object classid="clsid:D27CDB6E-AE6D-11cf-96B8-444553540000" codebase="http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=7,0,19,0" width="'.$width.'" >
                                              <param name="movie" value="'.$path.'" />
                                              <param name="wmode" value="transparent" /> 
                                              <param name="quality" value="high" />
                                              <param name="menu" value="false" />
                                             <embed src="'.$path.'" width="'.$width.'" quality="high" pluginspage="http://www.macromedia.com/go/getflashplayer" type="application/x-shockwave-flash" menu="false"></embed>
                                          </object>';
                                                        break;
                                                        case "S":
                                                        echo $val['banner_url'];
                                                        break;
                                                        
                                                }
                                                
                                        }
                                }
                               
			       
			}
			
			function quickAccess($dataQuickAccess){
			
			     $str= '<div id="Quick">
                                  <div id="Quickasses">
                                    <div id="Asses">
                                      <h4>Quick Access</h4>
                                    </div>
                                    <div id="Quickmark"><a href="#"><img src="images/quickarrow.jpg" alt="" /></a></div>
                                  </div>
                                  <div id="Quicklist">
                                    <ul>';
                                       
                                    if($dataQuickAccess){
                                        foreach($dataQuickAccess as $val){
                                               
                                                                         
                                        $str.=' <li><a href="'.$val['link_url'].'?pid='.$val['pid'].'&sid='.$val['sid'].'&lid='.$val['link_id'].'">'.$val['link_text'].'</a></li>';
                                    
                                        }
                                    }
                                   
                                   $str.=' </ul>
                                  </div>
                                </div>';
                                
                                echo $str;
        }
        
        function quickAccessRightSide($dataQuickAccess){
			
			     $str= '<div id="Quick">
                                  <div id="Quickasses">
                                    <div id="Asses">
                                      <h4>Quick Access</h4>
                                    </div>
                                    <div id="Quickmark"><a href="#"><img src="'.SITE_ROOT.'images/quickarrow.jpg" alt="" /></a></div>
                                  </div>
                                  <div id="Quicklist" style="overflow:auto;width:240px">
                                    <ul>';
                                       
                                    if($dataQuickAccess){
                                        foreach($dataQuickAccess as $val){
                                               if($val['access_type']=="L"){
                                      switch($val['link_url']){
							                          case ($val['link_url']=='content' || $val['link_url']=='domestic' || $val['link_url']=='international'):
							                           $url=WEB_ROOT.$val['link_url']."/".$val['pid']."_".$val['sid']."_".$val['link_id']."_/".convertUrlToHtmlFormat($val['title']);
							                          
							                          break;
							                          
							                           case ($val['link_url']=='news' || $val['link_url']=='photos' || $val['link_url']=='media' || $val['link_url']=='stories' || $val['link_url']=='press'):
							                           $url=WEB_ROOT.$val['link_url']."/".$val['pid']."_".$val['sid']."_".$val['link_id']."_1_2/".convertUrlToHtmlFormat($val['title']);
							                          break;
							                          
							                          case 'videos':
							                           $url=WEB_ROOT.$val['link_url']."/".$val['link_id']."_0_0/".convertUrlToHtmlFormat($val['title']);
							                          break;
							                          
							                       case ($val['link_url']=='feedback' || $val['link_url']=='grievance' || $val['link_url']=='information'):
							                          
							                          $url=WEB_ROOT.$val['link_url']."/".$val['pid']."_".$val['sid']."_".$val['link_id']."/".convertUrlToHtmlFormat($val['title']);
							                          
							                          break; 		
							                          				                          
							                          					                         
							                          default:
							                            $url=$val['link_url'];
							                         
							                          
							                          break;
							                       
							                       }
                                                       
                                               }
                                               else{
                                                        $url=$val['link_url'];
                                               }
                                                                         
                                        $str.=' <li><a href="'.$url.'">'.$val['title'].'</a></li>';
                                        
                                    
                                        }
                                    }
                                   
                                   $str.=' </ul>
                                  </div>
                                </div>';
                                
                                echo $str;
        }
        
        
        
        function virtualTour($dataHospitalOption){
		  if($_SERVER['BREQUEST_URI']== '/index.php'|| $_SERVER['BREQUEST_URI']== '/') 
		  {
		   $dispId = 'id="Virtualsearch"';
		  } else {
		   $dispId = 'id="Virtualsearch1"';
		  }
		  ?>
		   <div <?=$dispId?>>
                          <h4 style="color:#666666; font-size:10pt; font-weight:bold; text-align:center; padding-top:3px;">Virtual Tour of Fortis</h4>
                          <div >
                           
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                              <tr>
                                <td width="170" valign="top">
                                 <select name="hid" class="listbox11" id="select1">
                                    <option value="0">Select</option>
                                     <?=$dataHospitalOption?>
                                  </select>
								  </td>
                                <td>
                               
 <input onClick="getHospital()" type="image" img src="<?=SITE_ROOT?>images/virtualgo.jpg" alt="" style="padding-top:5px; padding-left:2px;"/></td>
                              </tr>
                            </table>
                           
                          </div>
                        </div>
	<?php					
        }
        
        function urlConversion($source,$parent=NULL){
               
             
                $subtitle=convertUrlToHtmlFormat($source['link_text']);
                if(preg_match('/http:\/\/www\./',$source['link_url']))
							                         $url=$source['link_url'];
							               else{
							                        
							                       switch($source['link_url']){
							                          case 'index':
  $url=SITE_ROOT.convertUrlToHtmlFormat($source['link_url']);
										   break;

case ($source['link_url']=='content' ):
							                           $url=WEB_ROOT.$source['link_url']."/".$parent['link_parent_id']."_".$source['link_parent_id']."_".$source['link_id']."_/".$subtitle;
							                          
							                          break;
							                          
							                           case ($source['link_url']=='news' || $source['link_url']=='photos' || $source['link_url']=='media' || $source['link_url']=='stories' || $source['link_url']=='press'):
							                           $url=WEB_ROOT.$source['link_url']."/".$parent['link_parent_id']."_".$source['link_parent_id']."_".$source['link_id']."_1_2/".$subtitle;
							                          break;
							                          
							                          case 'videos':
							                           $url=WEB_ROOT.$source['link_url']."/".$source['link_id']."_0_0/".$subtitle;
							                          break;
							                          
							                       case ($source['link_url']=='feedback' || $source['link_url']=='grievance' || $source['link_url']=='information'):
							                          
							                          $url=WEB_ROOT.$source['link_url']."/".$parent['link_parent_id']."_".$source['link_parent_id']."_".$source['link_id']."/".$subtitle;
							                          
							                          break; 							                         
							                          default:
							                            $url=$source['link_url'];
							                          // $url=WEB_ROOT.$source['link_url']."/".$parent['link_parent_id']."_".$source['link_parent_id']."_".$source['link_id']."/".$subtitle;
							                          
							                          break;
							                       
							                       }
							                       
							                       
							                      
							                       
							                        
							                        
        
                }
                return $url;
	}	
	
	function breadLink($_BREQUEST){
	
	        $objLinks    		= new links('links');
	       
	       
	       
	       
	        if($_SESSION['pid']!=$_SESSION['sid']){
                         $arrayParent=$objLinks->getSingleField("link_text","link_id='{$_SESSION['pid']}'"); 
                         $breadCum=" > ".$arrayParent['link_text'];
                         $arraySub=$objLinks->getSingleField("link_text","link_id='{$_SESSION['sid']}'"); 
                         $breadCum.=" > ".$arraySub['link_text'];
                }
                else{
                         $arraySub=$objLinks->getSingleField("link_text","link_id='{$_SESSION['sid']}'"); 
                         $breadCum=" > ".$arraySub['link_text'];
                }
                
                
                return $breadCum;
               
	
	}
	
	
	//Get Hospital Name 
	
	 function GethospitalName($hid) 
	 {
	  $query = "select * from hospitalMaster where hospitalId=$hid";
	  $sql_query = mysqli_query($query);
	  $fetch_rec = mysqli_fetch_array($sql_query);
	  return $fetch_rec['hospitalName'];
	 }
	 
	 function GethospitalLOcation($hid) 
	 {
	  $query = "select * from hospitalMaster where hospitalId=$hid";
	  $sql_query = mysqli_query($query);
	  $fetch_rec = mysqli_fetch_array($sql_query);
	  return $fetch_rec['shortname'];
	 }
	 function convertUrlToHtmlFormat($source){
	        $subtitle=preg_replace('/[^a-zA-Z0-9-]/', '-', html_entity_decode($source));
                 $subtitle=preg_replace('/-+/','-',$subtitle);
                 #return $subtitle=$subtitle.'.html';
			     return $subtitle=$subtitle;					 
	 }
	
  function getfooterlinks()
  {
     $objFooter = new tblOp("quick_access");
    $sql = "SELECT * FROM quick_access q INNER JOIN links l on l.link_id= q.link_id Where q.type='1'";
    
    $footer_links =$objFooter->getAll_join($sql);
    return $footer_links;
  }
  function prifixDr($doctor=null)
  {
  	return (substr($doctor,0,2) == 'Dr' || substr($doctor,0,2) == 'dr') ? $doctor : 'Dr. '.ucfirst($doctor);
  }	
  
  function treatmentProcedure($array=null)
  {
  	if($array) 
  	{
  		$return = '<div class="treatment">
				  <div class="tophead"><strong>Treatment </strong> Procedures</div>
				  <div class="procedures">
					<ul class="procnav">';
					foreach($array as $key => $val)
					{				  
						$return .= '<li><a href="treatment.php?id='.$_BREQUEST['id'].'&tid='.$val['treatmentId'].'">'.ucfirst($val['treatment']).'</a></li>';
					}
				 $return .='</ul>
				 </div>
				</div>';
		echo $return;
	}
  }
  
  
  
 
  
  
  
  //Banner Management
  function visualBanner($linkid=null,$position=null)
	{
		$objBanners = new tblOp("bannerManagement");
		$where =" status='1' AND banner_type='2'";
		if($linkid)
		{
			if($linkid == 'home')
			{
				$where .=" AND 
				(page_preference LIKE '0|%' OR 
				page_preference = '0') ";
			}
			else
			{
				$where .=" AND 
				(page_preference LIKE '%|$linkid' OR 
				page_preference LIKE '%|$linkid|%' OR 
				page_preference LIKE '$linkid|%' OR 
				page_preference = '$linkid') ";
			}
		}
		if($position)
		{
			$where .= "AND 
			position_id ='$position' ";
		}
		
		$getBanners = $objBanners->getRow($where,"priority ASC");
		if($getBanners){
			echo '<a href='.$getBanners['banner_url'].'><img src="'.SITE_ROOT.'uploaded_files/banners/'.$getBanners['banner_image'].'" width="100%" height="148" align="absmiddle" border="0" /></a>';
		}
		else
		{
			$criteria .=" status='1' AND banner_type = '2' AND
			(page_preference LIKE '-1|%' OR 
			page_preference = '-1') AND 
			position_id ='$position'";
			$getAll = $objBanners->getRow($criteria,"priority ASC");
			if($getAll){
				echo '<a href='.$getAll['banner_url'].'><img src="'.SITE_ROOT.'uploaded_files/banners/'.$getAll['banner_image'].'" width="100%" height="148" align="absmiddle" border="0" /></a>';
			}
		}

	}
	
 //Other Function
  function getPageName($page_id) 
   {
    $query = "select * from links where link_id=$page_id";
	$sql = mysqli_query($query);
	$fetch = mysqli_fetch_array($sql);
	return $fetch["link_text"]; 
   }
   
   function getContentDetails($page_id) 
    {
	 $query = "select * from links as lk left join pagecontents as pc on pc.link_id=lk.link_id where pc.link_id=$page_id";
	 $sql = mysqli_query($query);
	 $fetch = mysqli_fetch_array($sql);
	 return $fetch; 
	}

function time_elapsed_string($datetime, $full = false) {
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $string = array(
        'y' => 'year',
        'm' => 'month',
        'w' => 'week',
        'd' => 'day',
        'h' => 'hour',
        'i' => 'minute',
        's' => 'second',
    );
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
        } else {
            unset($string[$k]);
        }
    }

    if (!$full) $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) . ' ago' : 'just now';
}  	
	
?>