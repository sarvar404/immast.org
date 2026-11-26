<?php
require_once('tblOp.php');	#OK for binani

class links extends tblOp{
	var $arrVals			= 	array();
	var $indent				=	"&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	var $TempData			= 	array();
	
	function links($tablename)
	{
		$this->todays_date = date("Y-m-d");	
		
  		parent::__construct($tablename);
	}
	
	function getAsArray($id=NULL)
	{
		$this->_getAsArray($id);
		$returnArray	= array();
		$i				= 0;
	
		foreach ($this->arrVals as $val) {
			$strIndent				= "";
			$returnArray[$i]["id"]		= $val["id"];
			$returnArray[$i]["pid"]		= $val["pid"];
			for ($j = 1; $j < $val["level"]; $j++ )
				$strIndent	.= $this->indent;

			$returnArray[$i]["text"]	= $strIndent.$val["text"];
			$returnArray[$i]["status"]	= $val["status"];
			$returnArray[$i]["sub"]		= $val["sub"];
			$returnArray[$i]["url"]		= $val["url"];

			$returnArray[$i]["level"]	= $val["level"];
			
			$i++;
		}
		return $returnArray;
	}	
	
	function _getAsArray($id = 0, $level = 1, $exitLevel = 0)
	{
		if ($exitLevel <> 0 && $level == $exitLevel+1)
		return false;
		$arrGetAll	= $this->getAll("link_parent_id = '$id' and link_status='1'", "link_priority");
		if($arrGetAll){
			foreach($arrGetAll as $key => $val) {
				$this->arrVals[$val["link_id"]]["id"] 		= $val["link_id"];
				$this->arrVals[$val["link_id"]]["pid"] 		= $val["link_parent_id"];
				$this->arrVals[$val["link_id"]]["text"] 	= $val["link_text"];
				$this->arrVals[$val["link_id"]]["status"] 	= $val["link_status"];
				$this->arrVals[$val["link_id"]]["url"] 	= $val["link_url"];
				$this->arrVals[$val["link_id"]]["sub"] 		= $val["link_sub"];
				$this->arrVals[$val["link_id"]]["level"]	= $level;
				$this->_getAsArray($val["link_id"], $level+1, $exitLevel);
				
			}
		}
		return $this->arrVals;
	}
	function siteMap($id=NULL)
	{
		$this->_siteMap($id);
		$returnArray	= array();
		$i				= 0;
		
		
		foreach ($this->arrVals as $val) {
			$strIndent				= "";
			$returnArray[$i]["link_id"]		= $val["link_id"];
			$returnArray[$i]["link_parent_id"]		= $val["link_parent_id"];
			
			$returnArray[$i]["level"]	= $val["level"];
			$returnArray[$i]["link_text"]	= $val["link_text"];
			
						$returnArray[$i]["link_url"]		= $val["link_url"];
			$returnArray[$i]["link"]		= $val["link"];
			$i++;
		}
		return $returnArray;
	}	
	
	function _siteMap($id = 0, $level = 1, $exitLevel = 0)
	{
		if ($exitLevel <> 0 && $level == $exitLevel+1)
		return false;
		$arrGetAll	= $this->getAll("link_parent_id = '$id' and link_status='1'", "link_priority");
		
		if($arrGetAll){
			foreach($arrGetAll as $key => $val) {
				$this->arrVals[$val["link_id"]]["link_id"] 		= $val["link_id"];
				$this->arrVals[$val["link_id"]]["link_parent_id"] 		= $val["link_parent_id"];
				$this->arrVals[$val["link_id"]]["link_text"] 	= $val["link_text"];
				$this->arrVals[$val["link_id"]]["link_url"] 	= $val["link_url"];
				$this->arrVals[$val["link_id"]]["level"]	= $level;
				$this->_siteMap($val["link_id"], $level+1, $exitLevel);
				$count=$this->count("link_parent_id = '{$val["link_id"]}' and link_status='1'");
				if($count==0)
					$this->arrVals[$val["link_id"]]["link"]	= "1";
			}
		}
		
		return $this->arrVals;
	}



	function quickAccessLinks($feilds,$condition,$order){
	        $sql="select $feilds from links as l inner join quick_access as q on q.link_id=l.link_id where $condition order by $order desc";
	        return $this->joinQuery($sql);
	
	}
	
	function quickAccessLinksRightSide($feilds,$condition,$order){
	       $sql="(select $feilds from links as l inner join quickaccess as q on q.link_id=l.link_id where $condition and q.access_type='L' order by $order desc) UNION (select null as link_id,q.link_url,q.title, null as pid,q.access_type  from quickaccess as q where access_type='U')";
	        return $this->joinQuery($sql);
	
	}
	function jointContent($feilds,$condition){
	        echo $sql="select $feilds from links as l , pagecontents as p where  $condition ";
	          return $this->getRow_join($sql);      
	}
	
	function getAsArray1($id)
	{
		$this->_getAsArray1($id);
		$returnArray	= array();
		$i				= 0;
	
		foreach ($this->arrVals as $val) {
			$strIndent				= "";
			$returnArray[$i]["id"]		= $val["id"];
			$returnArray[$i]["pid"]		= $val["pid"];
			for ($j = 1; $j < $val["level"]; $j++ )
				$strIndent	.= $this->indent;

			$returnArray[$i]["text"]	= $strIndent.$val["text"];
			$returnArray[$i]["url"]	= $val["url"];
			$returnArray[$i]["status"]	= $val["status"];
			$returnArray[$i]["sub"]		= $val["sub"];
			$returnArray[$i]["level"]	= $val["level"];
			$i++;
		}
		return $returnArray;
	}	
	
	function _getAsArray1($id, $level = 1, $exitLevel = 0)
	{
		if ($exitLevel <> 0 && $level == $exitLevel+1)
		return false;
		$arrGetAll	= $this->getAll("link_parent_id = '$id' and link_status='1' ", "link_priority");
		if($arrGetAll){
			foreach($arrGetAll as $key => $val) {
				$this->arrVals[$val["link_id"]]["id"] 		= $val["link_id"];
				$this->arrVals[$val["link_id"]]["pid"] 		= $val["link_parent_id"];
				$this->arrVals[$val["link_id"]]["text"] 	= $val["link_text"];
				$this->arrVals[$val["link_id"]]["url"] 	= $val["link_url"];
				$this->arrVals[$val["link_id"]]["status"] 	= $val["link_status"];
				$this->arrVals[$val["link_id"]]["sub"] 		= $val["link_sub"];
				$this->arrVals[$val["link_id"]]["level"]	= $level;
				$this->_getAsArray($val["link_id"], $level+1, $exitLevel);

			}
		}
		return $this->arrVals;
	}
	####################################################################
	/*function GetAsTree($id,$level,$cond="")
	{	$cond	=	($cond) ? " AND ".$cond : "" ;		 
		$this->_GetAsTree($id,0,$cond);
		return $this->TempData;
	}	
	function _GetAsTree($id,$level=0,$cond="")
	{ 	$arr		=	$this->DB->getAll("link_parent_id=".$id.$cond);	
		foreach($arr as $r_key1=>$r_val)		
		{	$r_val	=	array_merge(array("level"=>$level),$r_val);		
			array_push($this->TempData,$r_val);			 
			$this->_GetAsTree($r_val['link_id'],$level+1,$cond);	
		}	 
	}####################################################################
	
	
	function insert($array)
	{
		$this->DB->_setFormData($array);
		
		$cond		= "link_text = '{$array['link_text']}' AND link_parent_id = '{$array['link_parent_id']}'";
		$isExist 	= $this->DB->isExist($cond);
		
		if($isExist)
			return parent::raiseError(TBLOP_ERROR_ALREADY_EXISTS, array("file" => __FILE__, "line" => __LINE__));
		
		if($array['link_url'] == "")
		$array			= array_merge(array('link_url' => "showContent.php"), $array);
		if($array['link_sub'] == "")
		$array			= array_merge(array('link_sub' => "N"), $array);
		if($array['link_page'] == "")
		$array			= array_merge(array('link_page' => "N"), $array);

		return $this->DB->execute($array);
	}
	
	function insertId()
	{
		return $this->DB->insertId();
	}
	
	function update($array, $id)
	{
		$this->DB->_setFormData($array);

		$condUpdate		= "link_id = $id";
		$condCat		= "link_text = '{$array['link_text']}' AND link_parent_id = '{$array['link_parent_id']}' AND link_id <> '$id'";
		
		if ($array["link_id"] == $array["link_parent_id"])
			return parent::raiseError(TBLOP_ERROR_INVALID_MOVE, array("file" => __FILE__, "line" => __LINE__));

		$isChild		= $this->isChild($array["link_id"], $array["link_parent_id"]);

		if ($isChild)
			return parent::raiseError(TBLOP_ERROR_INVALID_MOVE, array("file" => __FILE__, "line" => __LINE__));

		$isCatExist 	= $this->DB->isExist($condCat);
		
		if ($isCatExist)
			return parent::raiseError(TBLOP_ERROR_ALREADY_EXISTS, array("file" => __FILE__, "line" => __LINE__));

		if($array['link_sub'] == "")
		$array			= array_merge(array('link_sub' => "N"), $array);
		if($array['link_page'] == "")
		$array			= array_merge(array('link_page' => "N"), $array);

		return $this->DB->execute($array, TBLOP_EXECUTE_UPDATE, $condUpdate);
	}

	function delete($id)
	{
		$cond			= "link_id = '$id'";
		$condParent		= "link_parent_id = '$id'";
		
 	 	$isParentExist 	= $this->DB->isExist($condParent);
 		if ($isParentExist)
			return parent::raiseError(TBLOP_ERROR_DELETION_DENIED, array("file" => __FILE__, "line" => __LINE__));

		return $this->DB->execute($array = "", TBLOP_EXECUTE_DELETE, $cond);
	}
	
	function updateField($array, $cond)
	{
		return $this->DB->execute($array, TBLOP_EXECUTE_UPDATE, $cond);
	}

	function getRow($where = NULL)
	{
		return $this->DB->getRow($where, $order = NULL);
	}

	function getFormData()
	{
		return $this->DB->getFormData();
	}
	
	function getOptions1($strKey, $strVal, $selected = NULL, $where = NULL, $order = NULL)
	{
		return $this->DB->getOptions($strKey, $strVal, $selected, $where, $order);
	}
	
	function getMenu($id = 0) 
	{
		$this->_getParents($id);
		$res	= $this->_getMenu();

	 	if (is_a($res, "PEAR_Error"))
			return $this->DB->raiseError($res);
			
		return $this->arrVals;
	}
	
	function _getMenu($id = 0, $level = 0) 
	{

		$res 	= $this->DB->getAll("link_parent_id = '$id'", "link_priority");
	 	if (is_a($res, "PEAR_Error"))
			return $this->DB->raiseError($res);
		
		foreach ($res as $arr) {
			
			$this->arrVals[$arr["link_id"]]["link_id"] 			= $arr["link_id"];
			$this->arrVals[$arr["link_id"]]["link_parent_id"] 	= $arr["link_parent_id"];
			$this->arrVals[$arr["link_id"]]["link_text"] 		= $arr["link_text"];
			$this->arrVals[$arr["link_id"]]["link_priority"] 	= $arr["link_priority"];
			$this->arrVals[$arr["link_id"]]["link_status"] 		= $arr["link_status"];
			$this->arrVals[$arr["link_id"]]["link_level"]		= $level;
		}
	}

	function getAll($where = NULL, $order = NULL)
	{
		return $this->DB->getAll($where, $order);
	}
	
	function _getParents($id)
	{
		if ($id == 0)
			return;
			
		$arr	=  $this->DB->getRow("link_id = '$id' AND link_status = 'A'", "link_priority");
		$this->parentIDs[$arr['link_id']]	= $arr['link_text'];
		$this->_getParents($arr['link_parent_id']);
	}
	
	function getWord($word, $length)
	{
		$getLength	= strlen($word);
		if ($getLength > $length){
			$word = substr($word, 0, $length);
			$word .= "...";
		}
		
		return $word;
	}
	
	function count($where = NULL)
	{
		return $this->DB->count($where);
	}

	function getOptions($id = "")
	{
		return $this->DB->getOptions('link_id', 'link_text', $id, $cond = "", 'link_priority');
	}
	
	function isChild($catId, $catParentId)
	{
		$this->arrValss	= array();
		$subIds	= $this->_getAsArray($catId);
		if (is_a($subIds, "PEAR_Error"))
			return PEAR::raiseError("Error in getting Ids: ". $subIds->getMessage());
			
		$str	=	"";
		foreach ($subIds as $val) {	
			$str	.= $val["id"] . "', '";
		}
		$str	.= "-1";

		$sql	= "SELECT  count(*) FROM links WHERE link_id IN ('$str') AND link_id='$catParentId'";

		return $res	= $this->DB->getOne($sql);

	}

	

	*/
	
	function JointGetData($field=NULL,$condition=NULL,$order=NULL){
	    $sql="(select $field from links as l  where $condition and l.commonContent!='1' order by $order) union (select $field from links as l inner join pagecontents as p on l.link_id=p.link_id where $condition and p.link_contents!='' and p.hospitalId='{$_SESSION['hospitalId']}' and l.commonContent='1' order by $order)";
	         return $this->joinQuery($sql);
	        exit;
	}
	function searchContent($condition,$order,$fields){
	        $sql="select $fields from pagecontents as p left join hospitalMaster as h on h.hospitalId=p.hospitalId inner join links as l on l.link_id=p.link_id where $condition order by $order";
	        return $this->getAll_join($sql);
	}
}
?>
