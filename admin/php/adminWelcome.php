<?php	require_once("../include/header.php");	?>



<table width="100%" border="0" cellpadding="5" cellspacing="5" align="center">

  <tr>

    <td align="center" ><br>

      <br />

      <br />

      <br>
	  <?php
$_queryLogo1 = "SELECT * FROM bannerManagement WHERE status='1'";
$_recLogo1 = @mysqli_query($_queryLogo1);
$_fetchLogo1 = @mysqli_fetch_array($_recLogo1);
if($_fetchLogo1['bannerTitle']) {
?>
      <span class="welcome">Welcome to the <br>Administrative Console of <?php echo $_fetchLogo1['bannerTitle']?></span>
<?php } else {?>
<span class="welcome">Welcome to the <br>Administrative Console of Enter Title</span>
<?php }?>
      <br />

    </td>

  </tr>

</table>

<?php	require_once("../include/footer.php");	?>

