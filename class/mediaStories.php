<?php

  require_once('tblOp.php');
  class mediaStories extends tblOp
  {
	 
  	function mediaStories($tablename)
  	{
  		$this->todays_date = date("Y-m-d");
  		parent::__construct($tablename);
  	}

  	function searchMediaStories($condition,$order,$fields)
  	{
  		
  		$sql="select $fields from mediaStories as m inner join hospitalMaster as h on h.hospitalId=m.hospitalId where $condition order by $order";
  		
  		
  		 return $this->getAll_join($sql);
  	}

 	
 
  }
?>

