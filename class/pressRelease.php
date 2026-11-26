<?php

  require_once('tblOp.php');
  class pressRelease extends tblOp
  {
	 
  	function pressRelease($tablename)
  	{
  		$this->todays_date = date("Y-m-d");
  		parent::__construct($tablename);
  	}

  	function searchPressRelease($condition,$order,$fields)
  	{
  		
  		$sql="select $fields from pressRelease as p inner join hospitalMaster as h on h.hospitalId=p.hospitalId where $condition order by $order";
  		
  		
  		 return $this->getAll_join($sql);
  	}

 	
 
  }
?>

