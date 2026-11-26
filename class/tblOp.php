<?php



define("TBLOP_EXECUTE_SELECT", 1); 

define("TBLOP_EXECUTE_INSERT", 2);

define("TBLOP_EXECUTE_UPDATE", 3);

define("TBLOP_EXECUTE_DELETE", 4);



/**

 * This is for previous next style Page 1 of 34 |first | Previous | Next | Last|

 */

 

	define("TBLOP_PAGE_STYLE_PRENEX", 1);

/**#@-*/

 //Connect to DB using Connection Class

/***************** Table Operations Class ***************/





class tblOp{

        

	private $db   				= DB_DATABASE;

	private $host 				= DB_HOST;

	private $user 				= DB_USER;

	private $pass 				= DB_PASS;

	private $now				= "0000-00-00 00:00:00";

	private $table				= "";

	private $primaryKey			= "";

	private $fields	  			= array();

	private $insert_id			= 0;

	private $arrFormData		= array();

	private $errorString		= '';



	function __construct($table){

	
      
		$this->connection	= $this->connect();

		$this->table		= $table;

		$this->primaryKey	= $this->getPrimaryKey($table);

		 $this->fields		= $this->optimiseFields($table);

		$this->now 			= date("Y-m-d h:i:s");

		$this->insert_id	= 0;

	}

	function getId(){

		return $this->insert_id;

	}

	function connect()
	{
          
		$connection = mysqli_connect($this->host, $this->user, $this->pass,$this->db) or die("<span style='font-family:Arial, Helvetica, sans-serif; color:#FF0000; font-size:12px; font-weight:bold;'>An connect error occured :</span>".mysqli_errno());
		
		return $connection;

	}



	function optimiseFields($table)

	{

		$con = $this->connect();

		$result = mysqli_query($con,"SHOW COLUMNS FROM $table");



		if (!$result)

		{

			die ('An error occured :'.mysqli_error());

		}

		if (mysqli_num_rows($result) > 0)

		{

			$structure = array();

			while ($row = mysqli_fetch_assoc($result))

			{

				$structure[$row['Field']] = '';

			}

		}

		return $structure;

	}

	function getPrimaryKey($table)
	{
		
		$con = $this->connect();
       
		$result = mysqli_query($con, "SHOW COLUMNS FROM ".$table);
		if (!$result)
		{

			die ('An error occured mm:'.mysqli_error());

		}

		else

		{
			
			if (mysqli_num_rows($result) > 0)

			{

				while ($row = mysqli_fetch_assoc($result))

				{
                
					if ($row['Key'] == 'PRI')

					{

						$primaryKey = $row['Field'];

					}

				}

				return $primaryKey;

			}

		}

	}

	function setError($str)

	{

		$this->errorString = $str;

		return false;

	}

	function getError()

	{

		return $this->errorString;

	}

	/***********************Uploading functions ***********************/

	function uploadWithSave($fieldname, $filename, $path, $newfilename, $condition,$arrImgType)

	{

		$objFiles	=	new files();

		$primaryKey	= 	$this->primaryKey;

		$path		=	DIR_ROOT.$path;





		 $objError	= 	$objFiles->checkFileType($filename['name'], $filename['size'], $arrImgType);





		if($filename['size'] > 0)

		{

		if($objError != 1)

			{

				$this->setError($objError['msg']);

				return false;

			}

			



	

			$newThumbname	= 	$objFiles->setFileName($newfilename, $filename['name']);

			



			if($newThumbname == '')

			{

				$this->setError('Cannot set filename');

				return false;

			}

			

			//echo $newThumbname."rtrt<br>";

			

			

			$objError	= $objFiles->upload($filename, $path, $newThumbname, true);

						



			

			if($objError!= 1)

			{

				$this->setError($objError['msg']);

				return false;

			}



			$objError	=	$this->updateField(array($fieldname => $newThumbname),$condition);

			

			if(!$objError)

			{

				return false;

			}

			else

			{

				return true;

			}



		}

	}

	function imageResize($path,$mode)#..$path = fullpath with filename ...

	{

		if(file_exists($path))

		{

			list($wnews_idth, $height, $imgType, $attr) = getimagesize($path);

			$thumb=new thumbnail($path);

			switch($mode)

			{	case 'icon':

					$height	= 80 ;	$wnews_idth	= 	120;

					break;

				case 'image':

					$height	 = 280;	$wnews_idth	=	400;

					break;

			}



			$thumb->size_height($height);

			$thumb->size_wnews_idth($wnews_idth);



			//$thumb->size_auto();			// set the biggest wnews_idth or height for thumbnail

			$thumb->jpeg_quality(75);		// [OPTIONAL] set quality for jpeg only (0 - 100) (worst - best), default = 75

			$thumb->save($path);

		}

	}



	function DeleteImage($key,$ImgField,$ImgName,$path)

	{

		$objFiles	=	new files();

		$primaryKey	= 	$this->primaryKey;;

		$path		=	DIR_ROOT.$path;



		$objError	=	$objFiles->delFiles($path,$ImgName);

		//if(is_a($objError, "PEAR_Error"))	return $objError;

			$objError	=	$this->updateField(array($ImgField=>""),$primaryKey."=".$key);

		//if(is_a($objError, "PEAR_Error"))	return $objError;

	}

	#...................................................

	/*End uploading functions*/

	function execute($values = NULL, $mode = TBLOP_EXECUTE_INSERT, $where = NULL, $order = NULL,$unrequired=NULL)

	{

		if (($mode == TBLOP_EXECUTE_INSERT || $mode == TBLOP_EXECUTE_UPDATE) && (!is_array($values) || count($values)==0))

		{

			//echo  "No Data for Insertion / Updation";

			$this->setError('An error occured : Invalid Arguments Supplied');

			return false;

		}





		//$values = $this->ArrRemoveXSS($values,$unrequired);



		//print_r($values);

		$values	= $this->clearArray($values);





		$sql	= $this->buildQuery($values, $mode, $where, $order);





	//echo $sql;

	//exit;

		$res  	= $this->query($sql);

		if (!$res)

		{

			$this->setError('An error occured :'.mysqli_error());

			return false;

		}

		 //$this->insert_id = mysqli_insert_id();

		return true;

	}





	function execute_video($values = NULL, $mode = TBLOP_EXECUTE_INSERT, $where = NULL, $order = NULL)

	{

		if (($mode == TBLOP_EXECUTE_INSERT || $mode == TBLOP_EXECUTE_UPDATE) && (!is_array($values) || count($values)==0))

		{

			//echo  "No Data for Insertion / Updation";

			$this->setError('An error occured : Invalid Arguments Supplied');

			return false;

		}

		//$values = $this->ArrRemoveXSS($values);

		$values	= $this->clearArray($values);

		$sql	= $this->buildQuery($values, $mode, $where, $order);

		$res  	= $this->query($sql);

		if (!$res)

		{

			$this->setError('An error occured :'.mysqli_error());

			return false;

		}

		$this->insert_id = mysqli_insert_id();

		return true;

	}





	function clearArray($array) //Will Clear the repeated Elements from array

	{

		if (!is_array($array) || count($array)==0)

		{

			$this->setError('An error occured : Invalid Arguments Supplied');

			return false;

		}

		//print_r($this->fields);

		foreach ($array as $key => $val){

			if (!array_key_exists($key, $this->fields))

				unset($array[$key]);

		}

		return $array;

	}



	function getLimitGroup($from, $count=5, $where = NULL, $order= NULL,$field=NULL)

	 { 

		

		$sql = $this->buildQuery(NULL, TBLOP_EXECUTE_SELECT, $where, $order,$field);

		//$to = $from + $count;

		//echo $from;

		$sql.=" GROUP BY `category_id` LIMIT  $from,$count ";

		//echo $count;

		 //echo $sql."<br>";

		$query	= $this->query($sql);

		if($query)

		{

			while($array 	= 	mysqli_fetch_array($query,MYSQLI_ASSOC)){

					$res[]	= $array;

			}

			mysqli_free_result($query);

			return $res;

		}

		else

		{

			return false;

		}

      } 

	

	function buildQuery($value = NULL, $mode = TBLOP_EXECUTE_SELECT, $where = FALSE, $order = FALSE,$feild=NULL)

	{

		$where	= ($where) ? " WHERE $where " 		: "";

		$order	= ($order) ? " ORDER BY $order " 	: " ";

		$feild	= $feild ? $feild : "*" ;

        switch ($mode) {

            case TBLOP_EXECUTE_SELECT:

				$temp	= implode(",", array_keys($this->fields));

				//echo "SELECT $feild FROM {$this->table} $where $order ";

				return "SELECT $feild FROM {$this->table} $where $order ";



            case TBLOP_EXECUTE_UPDATE:

				array_walk($value, "alter");

				$temp	= implode(", ", array_values($value));

				//echo "UPDATE {$this->table} SET $temp $where "; 

        //exit;

				return "UPDATE {$this->table} SET $temp $where ";



            case TBLOP_EXECUTE_INSERT:

				$tempF	= implode(",", array_keys($value));

				$tempV	= implode("', '", array_values($value));

				//echo "<br> INSERT INTO {$this->table} ($tempF) VALUES ('$tempV')";

				

				return "INSERT INTO {$this->table} ($tempF) VALUES ('$tempV')";



            case TBLOP_EXECUTE_DELETE:

				//echo "DELETE FROM {$this->table} $where ";

				return "DELETE FROM {$this->table} $where ";

			//default:

				//echo " No operations performed ";

		}

	}



	function query($sql)

	{

         $con = $this->connect();

		//echo '<br>inside----'.$sql;

		$res = mysqli_query($con, $sql);
         $this->insert_id = mysqli_insert_id($con);
	//	echo "res---". $res;

		if(!$res)

		{
          
			$this->setError('An error occured :'.mysqli_error());

			return false;

		}

		else

		{
         
			return $res;

		}

	}



	function getAll($where = NULL, $order = NULL,$fields=NULL)

	{



		$sql	= $this->buildQuery(NULL, TBLOP_EXECUTE_SELECT, $where, $order,$fields);

		

	//echo $sql;



		

		$query	= $this->query($sql);

		if(!$query)

		{

			return false;

		}

		else

		{

			while($array 	= 	mysqli_fetch_array($query,MYSQLI_ASSOC))

			{

				$res[]	= $array;

			}



			mysqli_free_result($query);

			return $res;

		}

	}

	function insert($array,$unrequired=NULL)  //onSuccess Return 'success'

	{

		//print_r($unrequired);

		return $this->execute($array,TBLOP_EXECUTE_INSERT,"","",$unrequired);

	}





	function insert_video($array)  //onSuccess Return 'success'

	{return $this->execute_video($array);}





	function delete($cond)   //onSuccess Return 'success'

	{return $this->execute($array = "", TBLOP_EXECUTE_DELETE, $cond);}

	function update($array, $cond) //onSuccess Return 'success'

	{



		return $this->execute($array, TBLOP_EXECUTE_UPDATE, $cond);}

	function update_video($array, $cond) //onSuccess Return 'success'

	{return $this->execute_video($array, TBLOP_EXECUTE_UPDATE, $cond);}

	function updateField($array, $cond) //onSuccess Return 'success'

	{return $this->execute($array, TBLOP_EXECUTE_UPDATE, $cond);}

	function insertId(){return $this->insert_id;} //onSuccess Return 'success'





	function count($where = NULL){



		$where	= ($where) ? " WHERE $where " 		: "";

		$sql 	= "SELECT $this->primaryKey FROM {$this->table} $where";

		$result = $this->query($sql);

		if($result)

		{

			$res = mysqli_num_rows($result);

			//mysqli_free_result($query);

			return $res;

		}

		else

		{

			return false;

		}

	}
	
	
	function count_data($where = NULL){
		//$where	= ($where) ? " WHERE $where " 		: "";
		//$sql 	= "SELECT $this->primaryKey FROM {$this->table} $where";
		$result = $this->query($where);
		if($result)
		{
			$res = mysqli_num_rows($result);
			//mysqli_free_result($query);
			return $res;
		}
		else
		{
			return false;
		}
	}


	function custom_count($sql){//BY MAHESH to GET THE COUNT OF CUSTOME SQL QUERY

		$result = $this->query($sql);

		return mysqli_num_rows($result);



	}

	function getFields($fields, $where = NULL, $order = NULL,$limit=NULL)

	{       

		$fields	= ($fields) ? " $fields " 			: " * ";

		$where	= ($where) ? " WHERE $where " 		: "";

		$order	= ($order) ? " ORDER BY $order " 	: " ORDER BY {$this->primaryKey} ";

		$limit	= ($limit) ? " limit $limit " 	: " ";

		 $sql	= "SELECT $fields FROM {$this->table} $where $order $limit;";

		// echo $sql;

		

		$query	= $this->query($sql);

		if($query)

		{
            
			while($array 	= 	mysqli_fetch_array($query, MYSQLI_ASSOC)){
                   
					$res[]	= $array;

			}

			mysqli_free_result($query);

			return $res;

		}

		else

		{

			return false;

		}

	}

	//get A isngle Field ...

	function getSingleField($field, $where = NULL, $order = NULL)

	{

		global $db;

		$fields	= ($field) ? " $field " 			: " * ";

		$where	= ($where) ? " WHERE $where " 		: "";

		 $order	= ($order) ? " ORDER BY $order " 	: "";

		$sql	= "SELECT $fields FROM {$this->table} $where $order";





		//echo $sql;

	

		$query	= $this->query($sql);

		$array 	= mysqli_fetch_array($query);

		mysqli_free_result($query);

		return $array;

	}

	function getRow($where = NULL, $order = NULL,$feilds=NULL)

	{

		$sql 	= $this->buildQuery(NULL, TBLOP_EXECUTE_SELECT, $where, $order,$feilds);

		$query	= $this->query($sql);

		if($query)

		{

			$array 	= 	mysqli_fetch_array($query,MYSQLI_ASSOC);

			mysqli_free_result($query);



			return $array;

		}

		else

		{

			return false;

		}

	}





function getRow_join($sql = NULL, $order = NULL)

	{

		//$sql 	= $this->buildQuery(NULL, TBLOP_EXECUTE_SELECT, $where, $order);

			

		$query	= $this->query($sql);



		if($query)

		{

			$array 	= 	mysqli_fetch_array($query,MYSQLI_ASSOC);

			mysqli_free_result($query);



			return $array;

		}

		else

		{

			return false;

		}

	}

	

	function getAll_join($sql)

	{



		

		$query	= $this->query($sql);

               	if(!$query)

		{

			return false;

		}

		else

		{

			while($array 	= 	mysqli_fetch_array($query,MYSQLI_ASSOC))

			{

				$res[]	= $array;

			}



			mysqli_free_result($query);

			return $res;

		}

	}







	function getOptions($strKey, $strVal, $selected = NULL, $where = NULL, $order = NULL,$feilds=NULL)

	{

	       



		$strOptions = "";

		$where	= ($where) ? " WHERE $where " 		: "";

		$order	= ($order) ? " ORDER BY $order " 	: " ORDER BY {$this->primaryKey} ";

		$feilds = $feilds ? $feilds : "*";

		$sql 	= "SELECT $feilds FROM {$this->table} $where $order;";



		//echo $sql;

		$query	= $this->query($sql);

		if($query)

		{

			while($array 	= 	mysqli_fetch_array($query,MYSQLI_ASSOC)){

					$res[]	= $array;

			}

			mysqli_free_result($query);

			if($res)

			

			

			foreach ($res as $key => $val){

				$strOptions .= "<option value='{$val[$strKey]}' ".(($val[$strKey] == $selected) ? "selected" : "").">{$val[$strVal]}</option>\r\n";

			}



			return $strOptions;



		}

		else

		{

			return false;

		}

	}

	

	function getOptionsNEWTEST($strKey, $strVal, $selected = NULL, $where = NULL, $order = NULL,$feilds=NULL)

	{

	       



		$strOptions = "";

		$where	= ($where) ? " WHERE $where " 		: "";

		$order	= ($order) ? " ORDER BY $order " 	: " ORDER BY {$this->primaryKey} ";

		$feilds = $feilds ? $feilds : "*";

		$sql 	= "SELECT $feilds FROM {$this->table} $where $order;";



		//echo $sql;

		$query	= $this->query($sql);

		if($query)

		{

			while($array 	= 	mysqli_fetch_array($query,MYSQLI_ASSOC)){

					$res[]	= $array;

			}

			mysqli_free_result($query);

			if($res)

			

			

			foreach ($res as $key => $val){

			   if($this->checkSpeciality($val[$strKey])) 

			    {

				  $strOptions .= "<option value='{$val[$strKey]}' ".(($val[$strKey] == $selected) ? "selected" : "").">{$val[$strVal]}</option>\r\n";

				}

			}



			return $strOptions;



		}

		else

		{

			return false;

		}

	}

	

	

	function checkSpeciality($specid) 

	 {

	  $query = "select * from doctors where specialityId=$specid";

	  $sql = mysqli_query($query);

	  if(mysqli_num_rows($sql)>0) 

	   {

	    return TRUE;

	   }

	  else 

	   {

	    return FALSE;

	   }  

	 }

	

	

	

	

	

	

	function getOptionsTW($strKey, $strVal, $selected = NULL, $where = NULL, $order = NULL,$feilds=NULL)

	{

	    $strOptions = "";

		$where	= ($where) ? " WHERE $where " 		: "";

		$order	= ($order) ? " ORDER BY $order " 	: " ORDER BY {$this->primaryKey} ";

		$feilds = $feilds ? $feilds : "*";

		///$sql 	= "SELECT $feilds FROM {$this->table} $where $order;";

		$sql = "select *from hospitalMaster $where $order";



		//echo $sql;

		$query	= $this->query($sql);

		if($query)

		{

			while($array 	= 	mysqli_fetch_array($query,MYSQLI_ASSOC)){

					$res[]	= $array;

			}

			mysqli_free_result($query);

			if($res)

			

			

			foreach ($res as $key => $val){

				$strOptions .= "<option value='{$val[$strKey]}' ".(($val[$strKey] == $selected) ? "selected" : "").">{$val[$strVal]}({$val['shortname']})</option>\r\n";

			}



			return $strOptions;



		}

		else

		{

			return false;

		}

	}

	

	

	

	

	

	

	

	

	function gethospitalOptions($strKey, $strVal,$strLoc, $selected = NULL, $where = NULL, $order = NULL,$feilds=NULL)

	{

	       



		$strOptions = "";

		$where	= ($where) ? " WHERE $where " 		: "";

		$order	= ($order) ? " ORDER BY $order " 	: " ORDER BY {$this->primaryKey} ";

		$feilds = $feilds ? $feilds : "*";

		$sql 	= "SELECT $feilds FROM {$this->table} $where $order;";



		//echo $sql;

		$query	= $this->query($sql);

		if($query)

		{

			while($array 	= 	mysqli_fetch_array($query,MYSQLI_ASSOC)){

					$res[]	= $array;

			}

			mysqli_free_result($query);

			if($res)

			

			

			foreach ($res as $key => $val){

				$strOptions .= "<option value='{$val[$strKey]}' ".(($val[$strKey] == $selected) ? "selected" : "").">{$val[$strVal]}({$val[$strLoc]})</option>\r\n";

			}



			return $strOptions;



		}

		else

		{

			return false;

		}

	}

	

	

	

	

	

	function JointgetOptionsOne($strKey, $strVal, $strLoc, $selected = NULL,$sql)

	{

               

		$strOptions = "";

		

		$query	= $this->query($sql);

		if($query)

		{

			while($array 	= 	mysqli_fetch_array($query,MYSQLI_ASSOC)){

					$res[]	= $array;

			}

			mysqli_free_result($query);

			if($res)

			foreach ($res as $key => $val){

				$strOptions .= "<option value='{$val[$strKey]}' ".(($val[$strKey] == $selected) ? "selected" : "").">                $val[$strVal] ($val[$strLoc])</option>\r\n";

			}



			return $strOptions;



		}

		else

		{

			return false;

		}

	}

	

	

	

	

	

	

	

	

	function JointgetOptions($strKey, $strVal, $selected = NULL,$sql)

	{

               

		$strOptions = "";

		

		$query	= $this->query($sql);

		if($query)

		{

			while($array 	= 	mysqli_fetch_array($query,MYSQLI_ASSOC)){

					$res[]	= $array;

			}

			mysqli_free_result($query);

			if($res)

			foreach ($res as $key => $val){

				$strOptions .= "<option value='{$val[$strKey]}' ".(($val[$strKey] == $selected) ? "selected" : "").">{$val[$strVal]}</option>\r\n";

			}



			return $strOptions;



		}

		else

		{

			return false;

		}

	}

	

	

	

	

	

	

	

	

	

	

	function JointMultipleOptions($strKey, $strVal, $selected = NULL,$sql)

	{

		$strOptions = "";

		

		$query	= $this->query($sql);

		if($query)

		{

			while($array 	= 	mysqli_fetch_array($query,MYSQLI_ASSOC)){

					$res[]	= $array;

			}

			mysqli_free_result($query);

			if($res)

			foreach ($res as $key => $val){

				$strOptions .= "<option value='{$val[$strKey]}' ".(($val[$strKey] == $selected) ? "selected" : "").">{$val[$strVal]}</option>\r\n";

			}



			return $strOptions;



		}

		else

		{

			return false;

		}

	}

	

	

	

	

//---------------------MAHESH FOR MULTIPLE SELECT

function getMultipleOptions($strKey, $strVal, $selected = NULL, $where = NULL, $order = NULL)

	{



		$strOptions = "";

		$where	= ($where) ? " WHERE $where " 		: "";

		$order	= ($order) ? " ORDER BY $order " 	: " ORDER BY {$this->primaryKey} ";

		 $sql 	= "SELECT * FROM {$this->table} $where $order;";



		$query	= $this->query($sql);

		//echo $sql;

		

		if($query)

		{

			while($array 	= 	mysqli_fetch_array($query,MYSQLI_ASSOC)){

					$res[]	= $array;

			}

			mysqli_free_result($query);

			if($res)

			foreach ($res as $key => $val){

				//$strOptions .= "<option value='{$val[$strKey]}' ".(($val[$strKey] == $selected) ? "selected" : "").">{$val[$strVal]}</option>\r\n";

				$strOptions .= "<option value='{$val[$strKey]}' ".((in_array($val[$strKey], $selected)) ? "selected" : "").">{$val[$strVal]}</option>\r\n";

			//	print_r("$val[$strKey] =$selected");

			}



			return $strOptions;



		}

		else

		{

			return false;

		}

	}

	

	

	

	function getMultiplehospitalOptions($strKey, $strVal, $strLoc, $selected = NULL, $where = NULL, $order = NULL)

	{



		$strOptions = "";

		$where	= ($where) ? " WHERE $where " 		: "";

		$order	= ($order) ? " ORDER BY $order " 	: " ORDER BY {$this->primaryKey} ";

		 $sql 	= "SELECT * FROM {$this->table} $where $order;";



		$query	= $this->query($sql);

		//echo $sql;

		

		if($query)

		{

			while($array 	= 	mysqli_fetch_array($query,MYSQLI_ASSOC)){

					$res[]	= $array;

			}

			mysqli_free_result($query);

			if($res)

			foreach ($res as $key => $val){

				//$strOptions .= "<option value='{$val[$strKey]}' ".(($val[$strKey] == $selected) ? "selected" : "").">{$val[$strVal]}</option>\r\n";

				$strOptions .= "<option value='{$val[$strKey]}' ".((in_array($val[$strKey], $selected)) ? "selected" : "").">{$val[$strVal]}({$val[$strLoc]})</option>\r\n";

			//	print_r("$val[$strKey] =$selected");

			}



			return $strOptions;



		}

		else

		{

			return false;

		}

	}

	

	

//calender date ormat to sql date by MAHESH

	function getSQL_date_Format($passed_date){

		$dd = explode('-',$passed_date);

		$date = $dd[2]."-".$dd[1]."-".$dd[0];

		return $date;

	}

//-------END MAHESH



	function getOptionsJCategory($strKey, $strVal, $selected = NULL, $where = NULL, $order = NULL)

	{



		$strOptions = "";

		$where	= ($where) ? " WHERE $where " 		: "";

		$order	= ($order) ? " ORDER BY $order " 	: " ORDER BY {$this->primaryKey} ";

		$sql 	= "SELECT * FROM {$this->table} $where $order;";



		//echo $sql;

		$query	= $this->query($sql);

		if($query)

		{

			while($array 	= 	mysqli_fetch_array($query,MYSQLI_ASSOC)){

					$res[]	= $array;

			}

			mysqli_free_result($query);

			if($res)

			foreach ($res as $key => $val){

				if($val['parent_id']<>'0'){

					$sqlsub = "SELECT * FROM {$this->table} where job_category_id='{$val['parent_id']}'  $order;";

					$querysub	= $this->query($sqlsub);

					$Subarray 	= 	mysqli_fetch_array($querysub,MYSQLI_ASSOC);

					mysqli_free_result($querysub);

					$subCat =  $Subarray['category_name']." - ".$val[$strVal];

				}else{

					$subCat = $val[$strVal];

				}

				$strOptions .= "<option value='{$val[$strKey]}' ".(($val[$strKey] == $selected) ? "selected" : "").">{$subCat}</option>\r\n";

			}



			return $strOptions;



		}

		else

		{

			return false;

		}

	}



	function getLimit($from, $count=5, $where = NULL, $order= NULL,$field=NULL)

	{

		

		$sql = $this->buildQuery(NULL, TBLOP_EXECUTE_SELECT, $where, $order,$field);

		//$to = $from + $count;

		//echo $from;

		 $sql.=" LIMIT  $from,$count ";

		//echo $count;

		//echo $sql."<br>";

		$query	= $this->query($sql);

		if($query)

		{

			while($array 	= 	mysqli_fetch_array($query,MYSQLI_ASSOC)){

					$res[]	= $array;

			}

			mysqli_free_result($query);

			return $res;

		}

		else

		{

			return false;

		}



	}



function getLimitNew($sql)

	{

		$query	= $this->query($sql);

		if($query)

		{

			while($array 	= 	mysqli_fetch_array($query,MYSQLI_ASSOC)){

					$res[]	= $array;

			}

			mysqli_free_result($query);

			return $res;

		}

		else

		{

			return false;

		}



	}

	function getLimit_join($from, $count=5, $qry = NULL, $order	= NULL)

	{



    $order	= ($order) ? " ORDER BY $order " 	: "";

		$sql="$qry  $order LIMIT  $from,$count ";

		

		$query	= $this->query($sql);

		if($query)

		{

			while($array 	= 	mysqli_fetch_array($query,MYSQLI_ASSOC)){

					$res[]	= $array;

			}

			mysqli_free_result($query);

			return $res;

		}

		else

		{

			return false;

		}



	}



function getListOptions_select(&$object,$sql,$strKey, $strVal, $selected = NULL)

{



		$strOptions = "";

		$query	= $object->query($sql);

		if($query)

		{

			while($array= 	mysqli_fetch_array($query,MYSQLI_ASSOC))

			{

				$res[]=$array;

			}

			mysqli_free_result($query);

			foreach ($res as $key => $val){



				$strOptions .= "<option value='{$val[$strKey]}' ".(in_array($val[$strKey],$selected) ? "selected" : "").">{$val[$strVal]}</option>\r\n";

			}

			return $strOptions;

		}

		else

		{

			return false;

		}

}



function getListBox($strKey, $strVal, $selected = NULL, $where = NULL, $order = NULL)

    {

        global $db;

        

        $strOptions = "";

        $where  = ($where) ? " WHERE $where "       : "";

        $order  = ($order) ? " ORDER BY $order "    : " ORDER BY {$this->primaryKey} ";

        $sql    = "SELECT * FROM {$this->table} $where $order;"; //echo $sql;

        $query  = $this->query($sql);

        while($array    =   mysqli_fetch_array($query,MYSQLI_ASSOC)){

                $res[]  = $array;

        }

        mysqli_free_result($query); 

        if($res)

        foreach ($res as $key => $val){

            $strOptions .= "<option value='{$val[$strKey]}' ".(($val[$strKey] == $selected) ? "selected" : "").">{$val[$strVal]}</option>\r\n";

        }

        return $strOptions;

    }



function getPageLink($pgNo, $totPage, $url, $count = "5", $style = TBLOP_PAGE_STYLE_DEFAULT)

	{	//echo $pgNo." totpage:". $totPage. "url" .$url."count " .$count;

	

		$intPre 	= $pgNo - 1;

		$intNex 	= $pgNo + 1;

		

		$intFirst 	= $pgNo - $count;

		$intLast 	= $pgNo + $count;



		if ($intFirst <= 0){

			$intFirst	= 1;

		}

		

		if ($intLast >= $totPage){

			$intLast	= $totPage;

		}

		

		if ($intPre <= 0){

			$intPre		= 1;

			//$strReturn	= "<li>".$intPre	."</li>";

		} else {

			//$strReturn	= str_replace("{pgNo}", "$intPre", $url);

			//$strReturn	= str_replace("{pgTxt}", "<li>".$pgNo."</li>", $strReturn);

		}

		

		for ($i = $intFirst; $i <= $intLast; $i++){

			if ($i != $pgNo) {

				$strTemp	= str_replace("{pgNo}", "$i", $url);

				$strReturn	.= str_replace("{pgTxt}", "&nbsp;$i", $strTemp);

			} else {

				$strReturn	.= "<li><a style='background-color:#2a7bba;'>$i</a></li>";

			}

		} 

		if ($intNex > $totPage){

			$intNex		= $totPage;

			//$strReturn	.= "<li>".$pgNo."</li>";

		} else {

			//$strTemp	= str_replace("{pgNo}", "$intNex", $url);

			//$strReturn .= str_replace("{pgTxt}", "<li>".$pgNo."</li>", $strTemp);

		}

		return $strReturn;

	}

function getPageLinkCs($pgNo, $totPage, $url, $count = "5",$style = TBLOP_PAGE_STYLE_DEFAULT)

	{

  

   

		$intPre 	= $pgNo - 1;

		$intNex 	= $pgNo + 1;

    //echo $totPage;

     $count=5;

		$intFirst 	= $pgNo - $count;

		$intLast 	= $pgNo + $count;



		if ($intFirst <= 0){

			$intFirst	= 1;

		}



		if ($intLast >= $totPage){

			$intLast	= $totPage;

		}

     $strReturn= "<ul class='pagination justify-content-center'>";

		if ($intPre <= 0){

			$intPre		= 1;

			$strReturn .= "<li class='page-item disabled'><span class='prev page-link'>Previous</span></li>";
			

		}else{

			$strReturn1	= str_replace("{pgNo}", "$intPre", $url);

			$strReturn1	= str_replace("{pgTxt}", "Previous", $strReturn1);
           $strReturn	.= ' <li class="page-item">'.$strReturn1.'</li>';
		}

   

		for ($i = $intFirst; $i <= $intLast; $i++){

			if ($i != $pgNo) {	

				$strTemp	= str_replace("{pgNo}", "$i", $url);
				$strTemp1	=  str_replace("{pgTxt}", "$i", $strTemp);
				$strReturn .='<li class="page-item">'.$strTemp1.'</li>';			

			}else{

				$strReturn	.= "<li class='page-item active'><span class='page-link'>$i</span></li>";

			}

			

		}

	

		if ($intNex > $totPage){

			$intNex		= $totPage;

			$strReturn	.= ' <li class="page-item"><a class="page-link" href="#">Next</a></li>';

		}else{

			$strTemp	= str_replace("{pgNo}", "$intNex", $url);

			$strTemp = str_replace("{pgTxt}", "Next", $strTemp);
          $strReturn	.= ' <li class="page-item">'.$strTemp.'</li>';
		}

		
     $strReturn	.= "</ul>";
		return $strReturn;

		}

	

function getPageLink1($pgNo1, $totPage, $url, $count = "5", $style = TBLOP_PAGE_STYLE_DEFAULT)

	{	//echo $pgNo." totpage:". $totPage. "url" .$url."count " .$count;

	

		$intPre 	= $pgNo1 - 1;

		$intNex 	= $pgNo1 + 1;

		

		$intFirst 	= $pgNo1 - $count;

		$intLast 	= $pgNo1 + $count;



		if ($intFirst <= 0){

			$intFirst	= 1;

		}

		

		if ($intLast >= $totPage){

			$intLast	= $totPage;

		}

		

		if ($intPre <= 0){

			$intPre		= 1;

			//$strReturn	= "<li>".$intPre	."</li>";

		} else {

			//$strReturn	= str_replace("{pgNo}", "$intPre", $url);

			//$strReturn	= str_replace("{pgTxt}", "<li>".$pgNo."</li>", $strReturn);

		}

		

		for ($i = $intFirst; $i <= $intLast; $i++){

			if ($i != $pgNo1) {

				$strTemp	= str_replace("{pgNo1}", "$i", $url);

				$strReturn	.= str_replace("{pgTxt}", "&nbsp;$i", $strTemp);

			} else {

				$strReturn	.= "<li><a style='background-color:#2a7bba;'>$i</a></li>";

			}

		} 

		if ($intNex > $totPage){

			$intNex		= $totPage;

			//$strReturn	.= "<li>".$pgNo."</li>";

		} else {

			//$strTemp	= str_replace("{pgNo}", "$intNex", $url);

			//$strReturn .= str_replace("{pgTxt}", "<li>".$pgNo."</li>", $strTemp);

		}

		return $strReturn;

	}



	



	function getPageLinkNew($pgNo, $totPage, $url, $count = "115",$path=NULL)

	{	



		$path = ($path)?$path:"../images/";

		$prevPgNo 	= $pgNo - 1;

		$nextPgNo 	= $pgNo + 1;	

		

		$intFirst 	= $totPage - $pgNo;

		



		if ($pgNo <= 1){

			$intFirst	= 1;

			$strReturn	= "<td><img src='".$path."off-first.gif'></td>";

		}

		else{

			$strTemp = str_replace("{pgNo}", "1", $url);

			$strReturn = str_replace("{pgTxt}", "<img src='".$path."page_first.gif' alt=First border=0>", $strTemp);

		}



		

		if ($prevPgNo <= 0){

			$prevPgNo		= 1;

			$strReturn.= "<td ><img src='".$path."off-prev.gif'></td>";

		}else{

			$strTemp= str_replace("{pgNo}", "$prevPgNo", $url);

			$strReturn.= str_replace("{pgTxt}", "<img src='".$path."page_prev.gif' alt=Previous border=0>", $strTemp);

		}

		

		$strReturn.= "<td ><select style='width:40px;height:22px' name='pagination1' onchange='paginagtionLink(this.value)'>";

		for($i=1;$i<=$totPage;$i++){

			$strReturn.='<option value="'.$i.'"'.($pgNo==$i ? "Selected" : "").'>'.$i.'</option>';

		}

		$strReturn.='</select></td>';

		

		if ( $nextPgNo > $totPage){

			$nextPgNo		= $totPage;

			$strReturn.= "<td ><img src='".$path."off-next.gif'></td>";

		}else{

			$strTemp	= str_replace("{pgNo}", "$nextPgNo", $url);

			$strReturn.= str_replace("{pgTxt}", "<img src='".$path."page_next.gif' border=0 alt=Next>", $strTemp);

		}

		

		

		if ($pgNo == $totPage){

			$intFirst	= 1;

			$strReturn.= "<td ><img src='".$path."off-last.gif'></td>";

		}

		else{

			$strTemp = str_replace("{pgNo}", $totPage, $url);

			$strReturn.= str_replace("{pgTxt}", "<img src='".$path."page_last.gif' alt=First border=0>", $strTemp);

		}

		return $strReturn;



}







  function getPageLinkNewT($pgNo, $totPage, $url, $count = "5",$path=NULL)

	{	



		$path = ($path)?$path:"../images/";

		$prevPgNo 	= $pgNo - 1;

		$nextPgNo 	= $pgNo + 1;	

		

		$intFirst 	= $totPage - $pgNo;

		



		if ($pgNo <= 1){

			$intFirst	= 1;

			$strReturn	= "<td><img src='".$path."off-first.gif'></td>";

		}

		else{

			$strTemp = str_replace("{pgNo}", "1", $url);

			$strReturn = str_replace("{pgTxt}", "<img src='".$path."page_first.gif' alt=First border=0>", $strTemp);

		}



		

		if ($prevPgNo <= 0){

			$prevPgNo		= 1;

			$strReturn.= "<td ><img src='".$path."off-prev.gif'></td>";

		}else{

			$strTemp= str_replace("{pgNo}", "$prevPgNo", $url);

			$strReturn.= str_replace("{pgTxt}", "<img src='".$path."page_prev.gif' alt=Previous border=0>", $strTemp);

		}

		

		

		/*$strReturn.= "<td >";

		for($i=1;$i<=$totPage;$i++){

			$strReturn.=''.$i.''.($pgNo==$i ? "Selected" : "").'>'.$i.'</option>';

		}

		$strReturn.='</select></td>';*/

		

		

		

		

		

		

		for($i=1;$i<=$totPage;$i++){

			if ($i != $pgNo) {

				$strTemp	= str_replace("{pgNo}", "$i", $url);

				$strReturn	.= str_replace("{pgTxt}", "&nbsp;$i&nbsp;", $strTemp);

			} else {

				$strReturn	.= "<td><b>$i</b></td>";

			}

		} 

		

		

		/*$strReturn.= "<td ><select style='width:40px;height:22px' name='pagination1' onchange='paginagtionLink(this.value)'>";

		for($i=1;$i<=$totPage;$i++){

			$strReturn.='<option value="'.$i.'"'.($pgNo==$i ? "Selected" : "").'>'.$i.'</option>';

		}

		$strReturn.='</select></td>';*/

		

		if ( $nextPgNo > $totPage){

			$nextPgNo		= $totPage;

			$strReturn.= "<td ><img src='".$path."off-next.gif'></td>";

		}else{

			$strTemp	= str_replace("{pgNo}", "$nextPgNo", $url);

			$strReturn.= str_replace("{pgTxt}", "<img src='".$path."page_next.gif' border=0 alt=Next>", $strTemp);

		}

		

		

		if ($pgNo == $totPage){

			$intFirst	= 1;

			$strReturn.= "<td ><img src='".$path."off-last.gif'></td>";

		}

		else{

			$strTemp = str_replace("{pgNo}", $totPage, $url);

			$strReturn.= str_replace("{pgTxt}", "<img src='".$path."page_last.gif' alt=First border=0>", $strTemp);

		}

		return $strReturn;



}















	function joinQuery($sql){

		//echo $sql;

		$query	= $this->query($sql);

		//echo $query;	

		if($query)

		{

			while($array 	= 	mysqli_fetch_array($query,MYSQLI_ASSOC)){

					$res[]	= $array;

			}

			mysqli_free_result($query);

			//print_r($res);

			return $res;

		}

		else

		{

			

			return false;

			

		}

	}

	function limitQuery($sql, $from, $COUNT=NULL){

		if($COUNT)

			$sql.=" LIMIT  $from,$COUNT ";

		

		//echo $sql."<br>";

		$query	= $this->query($sql);

		if($query)

		{

			while($array 	= 	mysqli_fetch_array($query,MYSQLI_ASSOC)){

					$res[]	= $array;

		            }

			mysqli_free_result($query);

			return $res;

		}

		else

		{

			return false;

		}

	}

function limitQuery_count($sql){





		$result = $this->query($sql);

		if($result)

		{

			$res = mysqli_num_rows($result);

			//mysqli_free_result($query);

			return $res;

		}

		else

		{

			return false;

		}

	}



	function joinQueryOne($sql){

		//echo $sql."<br>";

		$query	= $this->query($sql);

		if($query)

		{

			$array 	= 	mysqli_fetch_array($query,MYSQL_NUM);

			//print_r($array);

			return $array[0];

		}

		else

		{

			return false;

		}

	}



	function ArrRemoveXSS($ArrVal,$unrequired=NULL)	 // used for array values

	{

	

	foreach($ArrVal as $key=>$val)

	 {

	  

	   $unrequired = is_array($unrequired) ? $unrequired : array();

	  

	 if(!in_array($val,$unrequired)){



	   $val = preg_replace('/([\x00-\x08][\x0b-\x0c][\x0e-\x20])/', '', $val);



	   $search = 'abcdefghijklmnopqrstuvwxyz';

	   $search .= 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';

	   $search .= '1234567890!@#$%^&*()';

	   $search .= '~`";:?+/={}[]-_|\'\\';

	   for ($i = 0; $i < strlen($search); $i++) {

	      // ;? matches the ;, which is optional

	      // 0{0,7} matches any padded zeros, which are optional and go up to 8 chars



	      // &#x0040 @ search for the hex values

	      $val = preg_replace('/(&#[xX]0{0,8}'.dechex(ord($search[$i])).';?)/i', $search[$i], $val); // with a ;

	      // &#00064 @ 0{0,7} matches '0' zero to seven times

	      $val = preg_replace('/(&#0{0,8}'.ord($search[$i]).';?)/', $search[$i], $val); // with a ;

	   }



	   // now the only remaining whitespace attacks are \t, \n, and \r

	   $ra1 = Array('javascript', 'vbscript', 'expression', 'applet', 'meta', 'xml', 'blink', 'link', 'style', 'script', 'embed', 'object', 'iframe', 'frame', 'frameset', 'ilayer', 'layer', 'bgsound', 'title', 'base');

	   $ra2 = Array('onabort', 'onactivate', 'onafterprint', 'onafterupdate', 'onbeforeactivate', 'onbeforecopy', 'onbeforecut', 'onbeforedeactivate', 'onbeforeeditfocus', 'onbeforepaste', 'onbeforeprint', 'onbeforeunload', 'onbeforeupdate', 'onblur', 'onbounce', 'oncellchange', 'onchange', 'onclick', 'oncontextmenu', 'oncontrolselect', 'oncopy', 'oncut', 'ondataavailable', 'ondatasetchanged', 'ondatasetcomplete', 'ondblclick', 'ondeactivate', 'ondrag', 'ondragend', 'ondragenter', 'ondragleave', 'ondragover', 'ondragstart', 'ondrop', 'onerror', 'onerrorupdate', 'onfilterchange', 'onfinish', 'onfocus', 'onfocusin', 'onfocusout', 'onhelp', 'onkeydown', 'onkeypress', 'onkeyup', 'onlayoutcomplete', 'onload', 'onlosecapture', 'onmousedown', 'onmouseenter', 'onmouseleave', 'onmousemove', 'onmouseout', 'onmouseover', 'onmouseup', 'onmousewheel', 'onmove', 'onmoveend', 'onmovestart', 'onpaste', 'onpropertychange', 'onreadystatechange', 'onreset', 'onresize', 'onresizeend', 'onresizestart', 'onrowenter', 'onrowexit', 'onrowsdelete', 'onrowsinserted', 'onscroll', 'onselect', 'onselectionchange', 'onselectstart', 'onstart', 'onstop', 'onsubmit', 'onunload');

	   $ra = array_merge($ra1, $ra2);



	   $found = true; // keep replacing as long as the previous round replaced something

	   while ($found == true) {

	      $val_before = $val;

	      for ($i = 0; $i < sizeof($ra); $i++) {

	         $pattern = '/';

	         for ($j = 0; $j < strlen($ra[$i]); $j++) {

	            if ($j > 0) {

	               $pattern .= '(';

	               $pattern .= '(&#[xX]0{0,8}([9ab]);)';

	               $pattern .= '|';

	               $pattern .= '|(&#0{0,8}([9|10|13]);)';

	               $pattern .= ')*';

	            }

	            $pattern .= $ra[$i][$j];

	         }

	         $pattern .= '/i';

	         $replacement = substr($ra[$i], 0, 2).'<x>'.substr($ra[$i], 2); // add in <> to nerf the tag

	         $val = preg_replace($pattern, $replacement, $val); // filter out the hex tags

	         if ($val_before == $val) {

	            // no replacements were made, so exit the loop

	            $found = false;

	         }

	      }

	   }

	   $ArrVal[$key]	= $val;

	 }

	}

	   return $ArrVal;

	}



	function RemoveXSS($val) {





	   // remove all non-printable characters. CR(0a) and LF(0b) and TAB(9) are allowed

	   // this prevents some character re-spacing such as <java\0script>

	   // note that you have to handle splits with \n, \r, and \t later since they *are* allowed in some inputs

	   $val = preg_replace('/([\x00-\x08][\x0b-\x0c][\x0e-\x20])/', '', $val);



	   // straight replacements, the user should never need these since they're normal characters

	   // this prevents like <IMG SRC=&#X40&#X61&#X76&#X61&#X73&#X63&#X72&#X69&#X70&#X74&#X3A&#X61&#X6C&#X65&#X72&#X74&#X28&#X27&#X58&#X53&#X53&#X27&#X29>

	   $search = 'abcdefghijklmnopqrstuvwxyz';

	   $search .= 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';

	   $search .= '1234567890!@#$%^&*()';

	   $search .= '~`";:?+/={}[]-_|\'\\';

	   for ($i = 0; $i < strlen($search); $i++) {

	      // ;? matches the ;, which is optional

	      // 0{0,7} matches any padded zeros, which are optional and go up to 8 chars



	      // &#x0040 @ search for the hex values

	      $val = preg_replace('/(&#[xX]0{0,8}'.dechex(ord($search[$i])).';?)/i', $search[$i], $val); // with a ;

	      // &#00064 @ 0{0,7} matches '0' zero to seven times

	      $val = preg_replace('/(&#0{0,8}'.ord($search[$i]).';?)/', $search[$i], $val); // with a ;

	   }



	   // now the only remaining whitespace attacks are \t, \n, and \r

	   $ra1 = Array('javascript', 'vbscript', 'expression', 'applet', 'meta', 'xml', 'blink', 'link', 'style', 'script', 'embed', 'object', 'iframe', 'frame', 'frameset', 'ilayer', 'layer', 'bgsound', 'title', 'base');

	   $ra2 = Array('onabort', 'onactivate', 'onafterprint', 'onafterupdate', 'onbeforeactivate', 'onbeforecopy', 'onbeforecut', 'onbeforedeactivate', 'onbeforeeditfocus', 'onbeforepaste', 'onbeforeprint', 'onbeforeunload', 'onbeforeupdate', 'onblur', 'onbounce', 'oncellchange', 'onchange', 'onclick', 'oncontextmenu', 'oncontrolselect', 'oncopy', 'oncut', 'ondataavailable', 'ondatasetchanged', 'ondatasetcomplete', 'ondblclick', 'ondeactivate', 'ondrag', 'ondragend', 'ondragenter', 'ondragleave', 'ondragover', 'ondragstart', 'ondrop', 'onerror', 'onerrorupdate', 'onfilterchange', 'onfinish', 'onfocus', 'onfocusin', 'onfocusout', 'onhelp', 'onkeydown', 'onkeypress', 'onkeyup', 'onlayoutcomplete', 'onload', 'onlosecapture', 'onmousedown', 'onmouseenter', 'onmouseleave', 'onmousemove', 'onmouseout', 'onmouseover', 'onmouseup', 'onmousewheel', 'onmove', 'onmoveend', 'onmovestart', 'onpaste', 'onpropertychange', 'onreadystatechange', 'onreset', 'onresize', 'onresizeend', 'onresizestart', 'onrowenter', 'onrowexit', 'onrowsdelete', 'onrowsinserted', 'onscroll', 'onselect', 'onselectionchange', 'onselectstart', 'onstart', 'onstop', 'onsubmit', 'onunload');

	   $ra = array_merge($ra1, $ra2);



	   $found = true; // keep replacing as long as the previous round replaced something

	   while ($found == true) {

	      $val_before = $val;

	      for ($i = 0; $i < sizeof($ra); $i++) {

	         $pattern = '/';

	         for ($j = 0; $j < strlen($ra[$i]); $j++) {

	            if ($j > 0) {

	               $pattern .= '(';

	               $pattern .= '(&#[xX]0{0,8}([9ab]);)';

	               $pattern .= '|';

	               $pattern .= '|(&#0{0,8}([9|10|13]);)';

	               $pattern .= ')*';

	            }

	            $pattern .= $ra[$i][$j];

	         }

	         $pattern .= '/i';

	         $replacement = substr($ra[$i], 0, 2).'<x>'.substr($ra[$i], 2); // add in <> to nerf the tag

	         $val = preg_replace($pattern, $replacement, $val); // filter out the hex tags

	         if ($val_before == $val) {

	            // no replacements were made, so exit the loop

	            $found = false;

	         }

	      }

	   }

	   return $val;

	}



	function _setFormData($array)

	{

		$this->arrFormData = $array;

	}



	function getFormData()

	{

		if($this->arrFormData)

			return $this->arrFormData;

	}



	function _clearArray($array)

	{

		if (!is_array($array) || count($array)==0)

			return $this->raiseError(TBLOP_ERROR_INVALID_ARGUMENT, array("file" => __FILE__, "line" => __LINE__));

		foreach ($array as $key => $val){

			if (!array_key_exists($key, $this->fields))

				unset($array[$key]);

		}



		return $array;

	}



	function isExist($where = NULL, $tablename = NULL)

	{



		$where		= ($where) ? " WHERE $where " : "";

		$tablename	= ($tablename) ? $tablename : $this->table;

		$sql 		= "SELECT count(1) count FROM $tablename $where ;";

		$res  		= $this->getOne($sql);

		//if (DB::isError($res))

			//return $this->raiseError($res);

		if ($res >= 1)

			return true;

		return false;

	}



	function getOne($sql)

	{

		//echo $sql;

		$query	= $this->query($sql);

		if(!$query)

		{

			return false;

		}

		else

		{

			$res 	= 	mysqli_fetch_assoc($query);

			mysqli_free_result($query);

			return $res['count'];

		}

	}





	function getPostStats($id)

	{

		//global $db;

		$sql = "SELECT MAX(postdate) AS lastpost "

				 . "FROM df_posts AS P, df_topics AS T, df_forums AS F "

				 . "WHERE F.ctg_id = '$id' "

				 . "AND T.forum_id = F.forum_id AND P.topic_id = T.topic_id";



		//$res	= $this->getRow($sql, DB_FETCHMODE_ASSOC);

		$query	= $this->query($sql);

		if($query)

		{

			$array 	= 	mysqli_fetch_array($query,MYSQLI_ASSOC);

			mysqli_free_result($query);

			return $array;

		}

		else

		{

			return false;

		}

		//if (DB::isError($res))

			//return $this->raiseError($res);



		//return ($res);

	}



	function getSplFields($fields, $where = NULL, $order = NULL){

		$fields	= ($fields) ? " $fields " 			: " * ";

		$where	= ($where) ? " WHERE $where " 		: "";

		$order	= ($order) ? " ORDER BY $order " 	: " ORDER BY {$this->primaryKey} ";



		$sql	= "SELECT $fields FROM {$this->table} $where $order ;";

		$query	= $this->query($sql);

		if($query)

		{

			$array 	= 	mysqli_fetch_array($query,MYSQLI_ASSOC);

			mysqli_free_result($query);

			return $array;

		}

		else

		{

			return false;

		}



	}









	function _setjsSession($array)

	{

		//setcookie('jslogin_name', $array['login_name']);

	 	$_SESSION['jslogin_name']   = $array['login_name'];

		//setcookie('jslogin_id', $array['candidate_id']);

		$_SESSION['jslogin_id']   = $array['candidate_id'];

	}

   





function getLimit_jobs($from, $count=5, $sql=NULL, $order	= NULL)

	{



		$sql.=($order!="") ? " ORDER BY $order" : "";

		$sql.=" LIMIT  $from,$count ";



		

		$query	= $this->query($sql);

		if($query)

		{

			while($array 	= 	mysqli_fetch_array($query,MYSQLI_ASSOC)){

					$res[]	= $array;

			}

			mysqli_free_result($query);

			return $res;

		}

		else

		{

			return false;

		}



	}



function getAllQuery($sql)

	{



		//$sql	= $this->buildQuery(NULL, TBLOP_EXECUTE_SELECT, $where, $order);

		//echo $sql;

		$query	= $this->query($sql);

		if(!$query)

		{

			return false;

		}

		else

		{

			while($array 	= 	mysqli_fetch_array($query,MYSQLI_ASSOC))

			{

				$res[]	= $array;

			}



			mysqli_free_result($query);

			return $res;

		}

	}

	function listSpeciality($hid){

		

		

		$result_set=$this->query("SELECT distinct(sm.specialityId),sm.speciality,smg.priority

					  FROM specialityMaster sm

					  INNER JOIN specialityDetails sd ON

					  sd.specialityId=sm.specialityId

					  AND sd.hospital_id='{$hid}' AND sd.content!=''

					  LEFT JOIN specialityManagement smg on smg.hospital_id='{$hid}'

					  AND smg.specialityId=sd.specialityId  AND sd.content!=''

					  ORDER BY smg.priority ASC");

		if($result_set)

		{

			while($array 	= 	mysqli_fetch_array($result_set,MYSQLI_ASSOC)){

					$res[]	= $array;

			}

			mysqli_free_result($result_set);

			return $res;

		}

		else

		{

			return false;

		}

		

	}

	function get_speciality_details($id){



	$query=$this->query("SELECT

			    sm.speciality,

			    sm.specialityId,

			    smg.priority

			    FROM specialityMaster sm

			    LEFT JOIN specialityManagement smg ON smg.specialityId = sm.specialityId AND smg.hospital_id='{$id}' ORDER BY smg.priority ASC");

		if(!$query)

		{

			return false;

		}

		else

		{

			while($array 	= 	mysqli_fetch_array($query,MYSQLI_ASSOC))

			{

				$res[]	= $array;

			}



			mysqli_free_result($query);

			return $res;

		}

	}

/*End Class*/

}

class numtowords{

	public  $string;

	public  $number;	

	private $fp;

	private $linefeed;

	private $data;

	

	function __construct($string){

		$this->string=$string;

		$this->linefeed=explode(",",$this->string);			

		$this->loopData();

	}

	function loopData(){

		foreach($this->linefeed as $key=>$value){

		$split=explode(".",$value);

		$rspart="Rupees ".$this->numToWords($split[0]);

		$pspart="";

		if(count($split)==2){

		$pspart=($split[1]!="")?" and ".$this->numToWords($split[1])." Paise":"";

		}

		$this->data[]=$rspart.$pspart." Only";

		}

	}

	function numToWords($number){

	  if (($number < 0) || ($number > 999999999)){

        return "$number out of script range";

      }

	  

	  $lakhs = floor($number / 100000);  /* lakhs (giga) */

      $number -= $lakhs * 100000;

	  

      $thousands = floor($number / 1000);     /* Thousands (kilo) */

      $number -= $thousands * 1000;

      $hundreds = floor($number / 100);      /* Hundreds (hecto) */

      $number -= $hundreds * 100;

      $tens = floor($number / 10);       /* Tens (deca) */

      $ones = $number % 10;               /* Ones */

      $res = "";

	  

      if ($lakhs){

        $res .= $this->numToWords($lakhs) ;

        $res.=($lakhs>10)?" Lakhs":" Lakh";

      }

 

	  if($thousands){

        $res .= (empty($res) ? "" : " ") .

        $this->numToWords($thousands) . " Thousand";

      }

	  if ($hundreds){

        $res .= (empty($res) ? "" : " ") .

        $this->numToWords($hundreds) . " Hundred";

      }

	  $arr_ones = array("", "One", "Two", "Three", "Four", "Five", "Six",

      "Seven", "Eight", "Nine", "Ten", "Eleven", "Twelve", "Thirteen",

      "Fourteen", "Fifteen", "Sixteen", "Seventeen", "Eightteen",

      "Nineteen");

      $arr_tens = array("", "", "Twenty", "Thirty", "Fourty", "Fifty", "Sixty",

        "Seventy", "Eigthy", "Ninety");

 

    if ($tens || $ones){

        if (!empty($res)){

            $res .= " and ";

        }

 

        if ($tens < 2){

            $res .= $arr_ones[$tens * 10 + $ones];

        }

        else{

            $res .= $arr_tens[$tens];

            if ($ones){

                $res .= " " . $arr_ones[$ones];

            }

        }

    }

 

    if (empty($res)){

        $res = "zero";

    }

 

    return $res; 

  }

	

  function flushData(){

	return $this->data[0];

  }	



}

function alter(&$val, $key){

	$val = "$key = '$val'";

}

function pre($val){

	echo "<pre>";

	print_r($val);

	echo "</pre>";

}

function pree($val){

	echo "<pre>";

	print_r($val);

	echo "</pre>";

	exit;

}



?>

