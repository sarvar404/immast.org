<?php
$s_id=$_REQUEST['s_id'];
$h_id=$_REQUEST['h_id'];
require_once("../FCKeditor/fckeditor.php");
require_once("../../include/config.php");
require_once("../../class/tblOp.php");


$objSpeciality = new tblOp("specialityDetails");
if($_POST) {
    $cout=$_POST['count'];
    $uid=$_POST['uid'];
    $s_id=$_POST['s_id'];

    if($count==1) {
        $data=array(
                'hospital_id'=>$uid,
                'specialityId'=>$s_id,
                'content'=>$_POST['details']
        );
        $objSpeciality->insert($data);
    }else {
        $id=$_POST['d_id'];
        $data=array(
                'hospital_id'=>$uid,
                'specialityId'=>$s_id,
                'content'=>$_POST['details']
        );
        $objSpeciality->update($data," details_id='{$id}'");
    }
    header('location:setting_hospitals.php?uid='.$uid.'&pgNo=1');
}

$obj_fck1           = new FCKeditor('details');

$result=$objSpeciality->getRow("specialityId='{$s_id}' and hospital_id='{$h_id}'");
//print_r($result);
$count=count($result);
?>
<script type="text/javascript">
    function checkFields(obj){
        //alert(FCKeditorAPI.GetInstance('details').GetHTML(true))
         return true;
    }
</script>
<style>

    #header_wrapper{
        width:100%;
    }
    .Maincontainer{ width:536px; height:auto; position:relative; background:none;}

    .Popup{ width:509px; height:292px; background:url(../../images/pop-bg1.gif) left top no-repeat; padding-top:25px; padding-left:27px;}

    .Popuptext{ width:500px; height:215px; overflow-y: scroll;  font-family:Arial, Helvetica, sans-serif; font-size:11px; }
</style>
<div class="Maincontainer" >
    <img src="../../images/close1.gif" alt="" style="position:absolute; top:10px; right:20px;" class="jqmClose"/>

    <div class="Popup">
        <form action="speciality_edit_popup.php" method="POST" onsubmit="return checkFields(this.form)" name="detailsForm">
            <div class="Popuptext" style="margin-top: 13px;">


                <?php

                $obj_fck1->Value	= str_replace('<x>','',stripslashes($result['content']));
                $obj_fck1->Create();
                //$obj_fck1->Height	= 350;
                ?>

            </div>
            <table width="100%">
                <tr>
                    <td align="center">
                        <input type="hidden" name="d_id" value="<?php echo $result['details_id']?>"/>
                        <input type="hidden" name="uid" value="<?php echo $h_id?>"/>
                        <input type="hidden" name="s_id" value="<?php echo $_REQUEST['s_id']?>"/>
                        <input type="hidden" name="count" value="<?php echo $count?>"/>
                        <input type="submit" value="Save"/>
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>
