?php

  require_once('tblOp.php');
  class speciality extends tblOp
  {
	 
  	function speciality($tablename)
  	{
  		$this->todays_date = date("Y-m-d");
  		parent::__construct($tablename);
  	}
  	
  	
  	
}
?>
