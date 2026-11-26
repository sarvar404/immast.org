<?php

  require_once('tblOp.php');
  class community extends tblOp
  {
	 
  	function community($tablename)
  	{
  		$this->todays_date = date("Y-m-d");
  		parent::__construct($tablename);
  	}

  	function searchCommunity($condition,$order,$fields)
  	{
  		
  		$sql="select $fields from community as c inner join hospitalMaster as h on h.hospitalId=c.hospitalId where $condition order by $order";
  		  		
  		 return $this->getAll_join($sql);
  	}

 	
 
  }
?>

