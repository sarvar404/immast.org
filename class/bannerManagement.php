<?php

  require_once('tblOp.php');
  class bannerManagement extends tblOp
  {
	 
  	function bannerManagement($tablename)
  	{
  		$this->todays_date = date("Y-m-d");
  		parent::__construct($tablename);
  	}
  
  	
 
  }
?>

