<?php
include("../include/header.php");
//include("../../class/hospitals.php");
$objHospital =  new hospitals('hospitalMaster');
$objSpeciality = new tblOp("specialityMaster");
$objLocation = new tblOp("locationMaster");
$obj_sp_priority=new tblOp("specialityManagement");
$objHospitalSettings =  new hospitals('hospitalSettings');
$uid=$_REQUEST['uid'];

if($_POST) {
    $objHospitalSettings->delete("hospitalId=$uid");
    $hospSettArr = $_POST['treat'];
    //Get Listed Speciality
    $speciality=$_POST['h_speciality'];
    //get the priorities of the listed speciality
    $priority_array=$_POST['priority'];
    
    if($hospSettArr){
        foreach($hospSettArr as $key=>$val) {
            for($j=0;$j<count($val);$j++) {
                $objHospitalSettings->insert(array("hospitalId"=>$uid,"specialityId"=>$key,"treatmentId"=>$val[$j]));
            }
    
        }
    }
    
    foreach($speciality as $key=>$val){
        $obj_sp_priority->delete("specialityId='{$val}' and hospital_id='{$uid}'");
        $obj_sp_priority->insert(array("specialityId"=>$val,"hospital_id"=>$uid,"priority"=>$priority_array[$key]));
        
    }
    //print_r($speciality);
    
    //header("location:list_hospitals.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=Settings Saved Successfully");
}	



$hospitalName = $objHospital->getSingleField("hospitalName","hospitalId='{$_REQUEST['uid']}'");



//$res= $objSpeciality->getFields("specialityId,speciality");
$res=$objSpeciality->get_speciality_details($uid);

pageTitle("Hospital Settings - ".$hospitalName['hospitalName']);
pageLinks($linkId);	



?>


<!--script src="../scripts/jquery.js" type="text/javascript"></script-->
<!--<link rel="stylesheet" href="../css/screen.css" />-->
<link rel="stylesheet" href="../css/jquery.treeview.css" />
<script src="../scripts/jquery.treeview.js" type="text/javascript"></script>

<link rel="stylesheet" href="../../css/jqModal.css" type="text/css" />
<script src="../../js/jqModal.js" type="text/javascript"></script>
<script src="../../js/jqDnR.js" type="text/javascript"></script>



<form action="" method="post" name="frm">
    <table width="95%" border="0"cellpadding="2" cellspacing="1" align="center" class="form_bg_content">
        <tr>
            <?php
            $count=0;
            foreach((array)$res as $val) {
                $priority=($val['priority']=='')?0:$val['priority'];
                $loopRes = $objHospital->getHospitalSettings("hs.hospitalId=$uid and hs.specialityId={$val['specialityId']}","specialityId={$val['specialityId']}");


                if(!$loopRes) {
                    continue;
                }

                if($count==2) {
                    $count=0;
                    ?>
        </tr>

        <tr>
            <td>&nbsp;</td>
        </tr>

        <tr>
                    <?php
                }

                ?>
        <script>
            $(document).ready(function(){
                $("#example<?php echo $val['specialityId']?>").treeview();
            });
        </script>

        <td style="padding-left:5px" width="34%" valign="top">
            <ul id="example<?php echo $val['specialityId']?>" class="filetree">
                <li class="closed">
<!--<input type='checkbox' name="speciality<?php echo $val['specialityId']?>" id="speciality<?php echo $val['specialityId']?>">-->


                    <div id="secDiv<?php echo $val['specialityId']?>">
                    <input type="hidden" name="h_speciality[]" value="<?php echo $val['specialityId']?>"/>
                    <input  name="priority[]" align="right" type="text" class="textbox" value="<?php echo $priority?>" style="width:20px;"/>&nbsp;&nbsp;<b><?php echo $val['speciality']?></b>&nbsp;
                        <a href="#" onclick="showEditor(<?php echo $val['specialityId']?>)"><!--img border="0" title="Edit" alt="Edit" src="../images/pencil.png" /-->[Edit]</a>
                    </div>

                        <?php if($loopRes) { ?>
                    <ul>
                        <li >
                            <a href="javascript:void(0)" onclick="selectSub('<?php echo $val['specialityId']?>',1)"><span class="text">Check All</span></a>&nbsp;
                            <a href="javascript:void(0)" onclick="selectSub('<?php echo $val['specialityId']?>',0)"><span class="text">Clear All</span></a>
                        </li>
                    </ul>
                            <?php }?>



                        <?php

                        $checkFlag=0;
                        foreach((array)$loopRes as $row) {
                            if($row['hospitalId']) {
                                $checkFlag=1;
                            }
                            ?>
                    <ul>
                        <li ><input type='checkbox' <?php echo $row['hospitalId']?"checked":''?> name="treat[<?php echo $val['specialityId']?>][]" id="treat[]" value="<?php echo $row['treatmentId']?>"><?php echo $row['treatment']?></li>
                    </ul>





                            <?php

                        }
                        if(!$loopRes) {
                            ?>
                    <ul>
                        <li >No Treatments specified for this Speciality</li>
                    </ul>
                            <?php
                        }
                        if($checkFlag) {
                            ?>
                    <script>
                        //document.getElementById('<?php echo "speciality".$val['specialityId']?>').checked=true;

                        var vdivVal = document.getElementById('secDiv<?php echo $val['specialityId']?>').innerHTML;
                        document.getElementById('secDiv<?php echo $val['specialityId']?>').innerHTML = "<font color='red'>"+vdivVal+"</font>";
                    </script>
                            <?php
                        }

                        ?>
                </li>
            </ul>
        </td>



            <?php
            $count++;
        }
        ?>


        <tr>
            <td colspan="3" align="center">
                <input type="image"  src="../images/save2.jpg" name="Submit"  />&nbsp;&nbsp;
                <a href="javascript:history.go(-1)" ><img src="../images/cancel.jpg" border="0"></a></td>
        </tr>
    </table>
</form>

<div style="position: absolute;z-index:100;width:540px;margin: 0px; left: 20%; top: 50px;">
    <div id="emergency_popup" class="jqmNotice" style="position:absolute;width:100%; z-index:50;margin:0px;">
        <div class="emergency_popup_drag" style="cursor: move;">

        </div>
        <div class="emergency_Content">

        </div>

    </div>


</div>


<script type="text/javascript">
    function showEditor(id){
        var $JQ_Obj = jQuery.noConflict();
        $JQ_Obj('#emergency_popup')
        .jqDrag('.emergency_popup_drag')
        .jqm({ modal:true, overlay: 10,
            ajax:'speciality_edit_popup.php?s_id='+id+'&h_id='+<?php echo $_REQUEST['uid']?>,
            ajaxText: '<img alt="Loadinganimation1" id="loadingModal" src="../../images/progress.gif" />',

            target: 'div.emergency_Content',
            autoOpen: false,
            autoScroll:true,
            onShow: function(h) {h.w.css('opacity',0.95).slideDown();},
            onHide: function(h) { h.w.slideUp("fast",function() { if(h.o) h.o.remove();}); }
        }).jqmShow();
    }
</script>


<script>


    function selectSub(id,flag){
        var chk;
        chk=document.getElementsByName('treat['+id+'][]');
        if (flag==1){
            for (i =0;i<chk.length;i++){
                chk[i].checked=true;
            }
        }
        else{
            for (i =0;i<chk.length;i++){
                chk[i].checked=false;
            }
        }
    }
</script>


<?php
require_once("../include/footer.php");
ob_end_flush();
?>
