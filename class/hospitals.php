<?php

  require_once('tblOp.php');
  class hospitals extends tblOp
  {
	 
  	function hospitals($tablename)
  	{
  		$this->todays_date = date("Y-m-d");
  		parent::__construct($tablename);
  	}

  	function get_hospital_details_listing($cond,$from,$count)
  	{
  		
  		$sql = "Select hm.*,lm.location from hospitalMaster hm 
  		left join locationMaster lm on lm.locationId=hm.locationId
  		left join hospitalSettings hs on hs.hospitalId=hm.hospitalId
        where $cond group by hm.hospitalId order by priority,hospitalName ";
  		      // echo $sql;exit;
  		return $this->limitQuery($sql,$from,$count);
  	}
  	
  	function get_hospital_details_listing_count($cond)
  	{
  		
  		$sql = "Select DISTINCT(hm.hospitalId) from hospitalMaster hm 
  		left join locationMaster lm on lm.locationId=hm.locationId
  		left join hospitalSettings hs on hs.hospitalId=hm.hospitalId
        where $cond ";
  		return $this->custom_count($sql);
  	}
  	
  	function getHospitalSettings($cond,$cond2){
  		 $sql="select t1.treatmentId,t1.treatment,tbl.hospitalId from treatmentMaster as t1 left join (select tm.treatmentId,tm.treatment,hs.hospitalId from treatmentMaster as tm left join hospitalSettings as hs on tm.treatmentId=hs.treatmentId where $cond) as tbl on tbl.treatmentId=t1.treatmentId  where $cond2";
  		return $this->joinQuery($sql);
  	
  	}
  	function getAssignedHospitals($condition,$order){
  	       $sql="select h.hospitalName,h.hospitalId,h.color from hospitalMaster as h inner join userRights as ur on h.hospitalId=ur.hospitalId where $condition order by $order limit 1";
  	    return $this->joinQuery($sql);   
  	}
  	
	function assignedHospitals($strKey,$strVal,$selected,$condition,$order){
  	   $sql="select h.hospitalName,h.shortname,h.hospitalId,h.color from hospitalMaster as h inner join userRights as ur on h.hospitalId=ur.hospitalId where $condition group by h.hospitalId order by $order ";
  	    return $this->JointgetOptions($strKey, $strVal,$selected,$sql);   
  	}
	
	
	function assignedHospitalsOne($strKey,$strVal,$strLoc,$selected,$condition,$order){
  	   $sql="select h.hospitalName,h.shortname,h.hospitalId,h.color from hospitalMaster as h inner join userRights as ur on h.hospitalId=ur.hospitalId where $condition group by h.hospitalId order by $order ";
  	    return $this->JointgetOptionsOne($strKey, $strVal,$strLoc,$selected,$sql);   
  	}
	
	
  	
  	
  	function assignedHospitalsMultipleOption($strKey,$strVal,$selected,$condition,$order){
  	       
  	      
  	       $sql="select h.hospitalName,h.hospitalId,h.color from hospitalMaster as h inner join userRights as ur on h.hospitalId=ur.hospitalId where $condition group by h.hospitalId order by $order ";
  	    return $this->JointMultipleOptions($strKey, $strVal,$selected,$sql);   
  	}
  	
  	
  	
  	function locationHospitals($strKey,$strVal,$selected,$condition,$order){
  	       
  	      
  	       $sql="select h.hospitalName,h.hospitalId,h.color from hospitalMaster as h inner join userRights as ur on h.hospitalId=ur.hospitalId inner join locationMaster as l on l.locationId=h.locationId where $condition group by h.hospitalId order by $order ";
  	    return $this->JointgetOptions($strKey, $strVal,$selected,$sql);   
  	}
  	function getjointHospitalDate($feilds,$condition,$order=NULL){
  	        $order =$order ? "order by $order" : "";
  	        $sql="select $feilds from hospitalMaster as h inner join locationMaster as l on l.locationId=h.locationId inner join locationMaster as l2 on l.parentId=l2.locationId inner join locationMaster as l3 on l2.parentId=l3.locationId where $condition $order";
  	        
  	       return $this->getRow_join($sql,$order);
  	}
  	
  	function getjointHospitalFolder($feilds,$condition,$order=NULL){
  	        $order =$order ? "order by $order" : "";
  	        $sql="select $feilds from hospitalMaster as h left join locationMaster as l on l.locationId=h.locationId left join locationMaster as l2 on l.parentId=l2.locationId left join locationMaster as l3 on l2.parentId=l3.locationId where $condition $order";
  	        
  	       return $this->getRow_join($sql,$order);
  	}
  	function getjointHospitalAll($feilds,$condition,$order=NULL){
  	        $order =$order ? "order by $order" : "";
  	        $sql="select $feilds from hospitalMaster as h inner join locationMaster as l on l.locationId=h.locationId inner join locationMaster as l2 on l.parentId=l2.locationId inner join locationMaster as l3 on l2.parentId=l3.locationId   where $condition group by h.hospitalId $order";
  	        
  	       return $this->getAll_join($sql,$order);
  	}
  	function getjointHospitalAllContent($feilds,$condition,$order=NULL){
  	        $order =$order ? "order by $order" : "";
  	        $sql="select $feilds from hospitalMaster as h inner join locationMaster as l on l.locationId=h.locationId inner join locationMaster as l2 on l.parentId=l2.locationId inner join locationMaster as l3 on l2.parentId=l3.locationId inner join pagecontents as c on c.hospitalId=h.hospitalId where $condition group by h.hospitalId $order";
  	        
  	       return $this->getAll_join($sql,$order);
  	}
  	
  	function hospitalStateOptions($strKey,$strVal,$selected,$condition,$order,$feilds){
  	          $sql="select $feilds from hospitalMaster as h inner join locationMaster as l on l.locationId=h.locationId  where $condition ";
  	        
  	      return $this->JointgetOptions($strKey, $strVal,$selected,$sql);
  	}
  	function getLoginPatient($condition){
  	      
  	       $sql="select h.folder_name,p.userId,h.hospitalId from hospitalMaster as h inner join patientMaster as p on p.hospitalId=h.hospitalId where $condition";
  	     
  	       return $this->getRow_join($sql,$order);
  	}
	function getOptionsJoint($strKey,$strVal,$selected,$condition,$order,$feilds){
  	       $sql="select $feilds from hospitalMaster as h inner join virtual_tour as l on l.hospitalId=h.hospitalId  where $condition group by l.hospitalId";
  	        
  	      return $this->JointgetOptions($strKey, $strVal,$selected,$sql);
  	}
 	
 
  }
?>

