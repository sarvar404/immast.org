<?php

  require_once('tblOp.php');
  class banners extends tblOp
  {
	 
  	function banners($tablename)
  	{
  		$this->todays_date = date("Y-m-d");
  		parent::__construct($tablename);
  	}
  
  	function get_banner_listing($cond,$from,$count)
  	{
  		
  		$sql = "Select bm.*,hm.hospitalName from bannerManagement bm 
  		inner join hospitalMaster hm on hm.hospitalId=bm.hospitalId
        where $cond order by bannerTitle";

  		return $this->limitQuery($sql,$from,$count);
  	}
  	
  	function get_banner_listing_count($cond)
  	{
  		
  		$sql = "Select * from bannerManagement bm 
  		inner join hospitalMaster hm on hm.hospitalId=bm.hospitalId
        where $cond ";
  		return $this->custom_count($sql);
  	}	
  	
  
  	
  	function getLimitJoint($from, $count,$cond,$order){
  	       $sql="select * from bannerManagement as bm inner join banner_rights as br on bm.bannerId=br.banner_id where $cond group by br.banner_id order by $order ";
  	        
  	        return $this->limitQuery($sql,$from,$count);
  	}
  	
  	function joinBanner($condition,$order){
  	      $sql="select b.banner_image,b.banner_url,b.banner_type from bannerManagement as b inner join banner_rights as r on b.bannerId=r.banner_id where $condition group by r.banner_id order by $order ";
  	        return $this->joinQuery($sql);
  	}	
 
  }
?>

