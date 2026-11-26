<?php
require_once("../include/header.php");

$objIndicator = new tblOp("indicators");

/* UPDATE FLOW */
if ($_POST && isset($_POST['indicator_value'])) {

    foreach ($_POST['indicator_value'] as $id => $value) {
        $objIndicator->update(
            array("indicator_value" => intval($value)),
            "id=" . intval($id)
        );
    }

    $msg = "Indicators updated successfully";
}

/* FETCH ALL INDICATORS */
$arrIndicators = $objIndicator->getAll("status=1 ORDER BY display_order");

pageTitle("Manage Indicators");
?>
<table width="95%" border="0" align="center" cellpadding="2" cellspacing="2" class="form_bg_content">
<form name="indicatorForm" method="post">

<?php if (isset($msg)) { ?>
<tr>
  <td colspan="2">
    <div class="successtext" align="center"><?php echo $msg; ?></div>
  </td>
</tr>
<?php } ?>

<?php foreach ($arrIndicators as $row) { ?>
<tr>
  <td></td>
</tr>
<tr>
  <td width="50%">
    <div align="right"><?php echo $row['indicator_name']; ?></div>
  </td>
  <td width="63%">
    <input name="indicator_value[<?php echo $row['id']; ?>]"
           type="number"
           class="textbox"
           value="<?php echo $row['indicator_value']; ?>"
           required>
  </td>
</tr>
<?php } ?>

<tr>
  <td>&nbsp;</td>
  <td>
    <input type="image" src="../images/save2.jpg">
  </td>
</tr>

</form>
</table>

<?php require_once("../include/footer.php"); ?>


<?php require_once("../include/footer.php"); ?>

<script>
function checkIndicator(objForm)
{
    if(objForm.indicator_value.value=="")
    {
        alert("Enter Indicator Value");
        objForm.indicator_value.focus();
        return false;
    }
}
document.indicatorForm.indicator_value.focus();
</script>
