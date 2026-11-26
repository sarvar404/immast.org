<?php
ob_start();
	session_start();
require("../include/header.php");

$objEC	=	new tblOp("directory");
$tbl_relation=new tblOp("related_directory");

$uid = $_GET['uid'];

$objKeyWord= new tblOp("keywords");
$keyMaster = $objKeyWord->getAll("keyword_status='1'","keyword_name");

//Get the Related Diseases Listbox optons
$selected_list= $tbl_relation->getAll("parent_id=".$uid." OR directory_id=".$uid,"");

//This will convert the $selected_list to single array[to be used as selected="selected"]
if(is_array($selected_list)) {
    foreach ($selected_list as $key=>$val) {
        $list[]=$val['directory_id'];
        $list[]=$val['parent_id'];
    }
}


$obj_fck1           = new FCKeditor('full_description');	
if($_POST) {
	
	
		
    if($uid=="") {
		
		$cnt = count($_POST['keywords']);
	$keywordIds = implode($_POST['keywords'],",");
	$_POST['keywords'] = $keywordIds;
        $objEC->insert($_POST);
        $msg="a";

        //Get the lastInsert id to be used in related_directory table
        $id=$objEC->insertId();
        if($id) {
            $selected_diseases=$_POST['diseases'];
            if(is_array($selected_diseases) && $selected_diseases!=0) {
                foreach($selected_diseases as $val) {
                    $data=array(
                            'directory_id'=>$val,
                            'parent_id'=>$id
                    );
                    $tbl_relation->insert($data);
                }
            }
        }
    }
    else {
		 $cnt = count($_POST['keywords']);
	$keywordIds = implode($_POST['keywords'],",");
	$_POST['keywords'] = $keywordIds;
        $objEC->update($_POST,"directory_id = '$uid'");
        $tbl_relation->delete("parent_id='{$uid}'");
        $selected_diseases=$_POST['diseases'];
        if(is_array($selected_diseases) && $selected_diseases!=0) {
            foreach($selected_diseases as $val) {
                
                
                    $data=array(
                            'directory_id'=>$val,
                            'parent_id'=>$uid
                    );
                    $reverse_relation=$tbl_relation->getRow("directory_id=".$uid." AND parent_id=".$val);
                    if(!is_array($reverse_relation)) {
                        $tbl_relation->insert($data);
                    }
                }
            }
        header("location:list_directory.php?letter=$letter&msg=u");
    }
}	

pageTitle("CONDITIONS & TREATMENTS");
pageLinks($linkId,$msg,2);

if($uid) {
    $arrData	=	$objEC->getRow("directory_id=".$uid);
	 $keywordIds = explode(",",$arrData['keywords']);
}
?>

<table width="95%" border="0" align="center" cellpadding="5" cellspacing="0" class="form_bg_content" >
    <form action="" method="post" name="frmEC" onSubmit="return checkEC()">
        <tr>
            <td align="center" colspan="2" class="errortext" height=20">
                <?php//=$msg?>
            </td>
        </tr>

        <tr>
            <td width="32%" align="right" valign="top"><span class="errortext"> * </span> Title</td>
            <td width="68%"><input type="text" name="title" class="textbox" value="<?php echo $arrData['title']?>" style="width:390px"></td>
        </tr>
        <tr>
            <td width="32%" align="right" valign="top">Alias Name</td>
            <td width="68%"><input type="text" name="alias_name" class="textbox" value="<?php echo $arrData['alias_name']?>" style="width:390px"></td>
        </tr>
        <tr>
        <tr>

            <td align="right" valign="top"><span class="errortext">* </span>Short Description</td>
            <td><textarea name="description" class="textbox" style="width:390px;height:150px;"><?php echo $arrData['description']?></textarea></td></tr>
        <tr>
            <td align="right" valign="top">Related Diseases</td>
            <td>
                <select  class="textbox" id="diseases" name="diseases[]" multiple="multiple" style="width:250px;height:130px;">
                    <option value="0"></option>
                    <?php
                    echo $objEC->getMultipleOptions('directory_id','title',$list,"directory_id!='{$_REQUEST['uid']}'");
                    ?>
                </select>
            </td>
        </tr>
		
		
		
		
		<tr>
            <td align="right" valign="top">Tag Key Word</td>
            <td>
               <select name="keywords[]" class="textbox" style="width:350px; height:120px;" multiple="multiple">
                   <option value="">[Select Keyword]</option>
                   <?php 
				  foreach($keyMaster as $spkey =>$spval){
				   if(in_array($spval['keyword_id'],$keywordIds))
					{
					$selected = "selected";
					}
				 
				  else
				  {
					$selected  = "";
				  }
				  ?>
				  <option value="<?php echo $spval['keyword_id']?>" <?php echo $selected?>><?php echo $spval['keyword_name']?></option>
				  <?php}?>
                </select>
            </td>
        </tr>
		
		
		 
		
		
        <tr>
            <td align="right" valign="top"><span class="errortext">* </span> Description</td>
            <td></td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <?php
                $obj_fck1->Value	= str_replace('<x>','',stripslashes($arrData['full_description']));
                $obj_fck1->Width	= "100%";
                $obj_fck1->Height	= 350;
                $obj_fck1->Create();
                ?>      </td>
        </tr>
        <tr>
            <td></td>
            <td align="left"> <input type="image"  src="../images/save2.jpg" name="Submit"   />&nbsp;&nbsp;
                <a href="javascript:void(0)" onclick="document.frmEC.reset();document.frmEC.title.focus();"><img src="../images/reset2.jpg" border="0"></a>			</td></tr>
        <tr><td>&nbsp;</td><td>&nbsp;</td></tr>
    </form>
</table>
<?php
require("../include/footer.php");
ob_end_flush();
?>
<script language="javascript" type="text/javascript">
    window.onLoad = document.frmEC.title.focus();
    function checkEC()
    {
        var oFCKeditor=FCKeditorAPI.GetInstance('full_description');
        frmEC.full_description.value = oFCKeditor.GetXHTML();

        if(document.frmEC.title.value=="")
        {alert("Please Enter The Title");
            document.frmEC.title.focus();
            return false;}

        if(document.frmEC.description.value=="")
        {alert("Please Enter The Short Description");
            document.frmEC.description.focus();
            return false;}

        //        if(document.frmEC.diseases.selectedIndex==-1)
        //        {alert("Please select Related Diseases");
        //            //document.frmEC.diseases.focus();
        //            return false;}

        if(frmEC.full_description.value==""){
            alert("Please enter full description");
            oFCKeditor.Focus();
            return false;
        }

    }

    document.frmEC.title.focus();

</script>

