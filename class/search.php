<?php

  require_once('tblOp.php');
  class search extends tblOp
  {
  	function search($tablename)
  	{
  		$this->todays_date = date("Y-m-d");
  		parent::__construct($tablename);
  	}
   }
?>

