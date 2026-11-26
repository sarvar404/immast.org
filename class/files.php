<?php
class files {

	var $arrFiles		= array();
	var $dir			= "./";
	var $arrFormData	= array();
	var $fileExten   	= "jpg";
	
	function files (){
	}

	function getIcons($path = "./"){
		$this->dir 	= $path;
		$objDir 		= dir($this->dir);
		$i				= 0;
	
		while ($file = $objDir->read()) {
			$fileExten			= pathinfo($file);
			if ($fileExten['extension'] == "jpg" || $fileExten['extension'] == "gif"  || $fileExten['extension'] == "png" )
			{
				$this->arrFiles[$i]["fileName"] 	= $file;
				$iconName							  	= explode('.', $file);
				$this->arrFiles[$i]["basename"] 	= $iconName[0];
				$i++;
			}
		}
		$objDir->close();
		return $this->arrFiles;
	}
	
	function mdir($path){
	
		if(file_exists($path))		
			return '3300';
			
		
		if(mkdir($path,0777))
			return true;
			
		return false;
	}
	
	function readAll($fileName){
		$content	= "";
		if (!file_exists($fileName))
			return '3301';

		$content 	= File::readAll($fileName);
		
		return $content;
	}
	
	function writeFile($filename, $somecontent){

			if (is_writable($filename)) {
			if (!$handle = fopen($filename, 'w')) {
				 echo "Cannot open file ($filename)";
				 exit;
			}
			$bytes = File::write($filename, $somecontent);
						
			fclose($handle);
		} else {
			echo "The file $filename is not writable";
		}
	}
	
	function checkFileType($filename, $filesize, $array){
		$ext = strrchr($filename,'.');
		
		if ($filesize == '0') {
			return "3302";
		}
		if (in_array ($ext, $array)) {
			return true;
		} else {
			return "3303";
		}
	}

	
	function upload($file, $path, $fileName = "", $replace = false){
	 
		if ($fileName == "" )
			$path	.= "/".$file["name"];
		else
			$path	.= "/".$fileName;

		if ($file == "")
			return "3304";
			
		if(file_exists($path) && !$replace)
			return "3305";
	
		if (!move_uploaded_file($file["tmp_name"], $path))
			return "3306";
		chmod($path,0777);			
		return true;
	}

	function getFiles($path = "./"){
		$this->dir 	= $path;
		$objDir 		= dir($this->dir);
		$i				= 0;
		while ($file = $objDir->read()) {
			$fileExten			= pathinfo($file);
			if (!isset($fileExten['extension'])){
				$this->arrFiles[$i]["fileName"] = $file;
				$i++;
			}
		}
		$objDir->close();
		return $this->arrFiles;
	}
	
	function delFiles($paths, $name){	
		 
		$this->dir 	= $paths;
		$objDirs		= dir($this->dir);
		while ($files = $objDirs->read()) {
			$filenames = pathinfo($files);
			$newFilename =  $filenames['basename']; 
			if ($newFilename == $name){
				unlink($paths.$filenames['basename']);
			}
		}
		$objDirs->close();
	}
	
	function delAllFiles($path){	
		if (!is_dir($path))
			return false;
		$objDir 	= dir($path);
		while(($file = $objDir->read()) !== false){
			$fileExten = pathinfo($file);
			if(!isset($fileExten['extension'])){
				$this->delAllFiles($path.$file);
			} elseif (is_file($path."/".$file)) {
				unlink($path."/".$file);
			} 
		}
		if(is_dir($path)){
			$remove = rmdir($path);
			return false;
		} 
		$objDir->close();
	}
	
	function rmDir($path, $name){
		$this->dir 	= $path;
		$objDir 		= dir($this->dir);
		while ($file = $objDir->read()) {
			$filename = pathinfo($file);
			if ($filename['basename'] == $name){
				$remove = rmdir($path.$filename['basename']);
				if(!$remove){
					return "3307";
				}
			}
		}
		$objDir->close();
		$this->arrFiles;
	}
	//renaming a file.
	function setFileName($strFilename, $filename){
		$fileExten		= pathinfo($filename);
		$strFilename 	= str_replace (" ", "_", $strFilename);
		$fileExten 		= strrchr($filename,'.');
		$newFilename 	= $strFilename.strtolower($fileExten);
		return $newFilename;
		
	}
}
?>
