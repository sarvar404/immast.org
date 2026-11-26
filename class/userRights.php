<?php
  require_once('tblOp.php');
  class userRights extends tblOp
  {


  	function userRights($tablename)
  	{
  		$this->todays_date = date("Y-m-d");
  		parent::__construct($tablename);
  	}
  	function getSubLinks($condition){
  	       $sql="select concat(a.urlPrefix,'_',s.page_url) as linkUrl,a.icon as linkImage from  userRights as u left join activityMaster as a on a.activityId=u.activityId left join sectionMaster as s on s.sectionId=u.sectionId where $condition ";
  	    return $this->joinQuery($sql);    
  	        
  	}
  	
  	function getSubLinkforAdmin1($condition){
  	      $sql="select a.activityId,s.sectionId as linkId, concat(a.urlPrefix,'_',s.page_url) as linkUrl,a.icon as linkImage from activityMaster as a, sectionMaster as s  where $condition ";
  	    return $this->joinQuery($sql);    
  	}
  	
  	function getSubLinkforAdmin($condition){
  	     $sql="select a.activityId,s.sectionId as linkId, concat(a.urlPrefix,'_',s.page_url) as linkUrl,a.icon as linkImage from sectionActivityRelation as sa inner join activityMaster as a on a.activityId=sa.activityId inner join  sectionMaster as s  on s.sectionId=sa.sectionId  where $condition group by a.activityId";
  	    return $this->joinQuery($sql);   
  	}
  	function getSubLinkforUser($condition){
  	 
  	     
  	     
  	     $sql="SELECT a.activityId,s.sectionId as linkId, concat(a.urlPrefix,'_',s.page_url) as linkUrl,a.icon as linkImage FROM `userRights` as ur inner join activityMaster as a on a.activityId=ur.activityId inner join sectionMaster as s on s.sectionId=ur.sectionId  where $condition group by a.activityId";
  	    return $this->joinQuery($sql);   
  	}
  	
  	
  	function getAssignedLinks($condition,$order){
  	     $sql="select s.section,s.sectionId , s.urlPrefix,s.page_url from sectionMaster as s inner join userRights as ur on s.sectionId=ur.sectionId where $condition  group by s.sectionId order by $order";
  	    return $this->joinQuery($sql);   
  	}
  	
  	

  	
 
  }
?>

