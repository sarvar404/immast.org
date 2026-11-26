<?php
include('include/config.php');
require_once("class/tblOp.php");
require_once("class/links.php");
require_once("include/mscFunctions.php");
$objLinks    = new links('links');
$objContent		= new tblOp('pagecontents');
$objTestimonials= new tblOp('success_stories');
$objSpeciality= new tblOp('specialityMaster');
$objNews= new tblOp('news');
$objDoctor= new tblOp('doctors');
$objCountry= new tblOp('country');
$fetchParent = $objLinks->getFields("link_id,link_text,link_parent_id,short_url,link_url","link_parent_id='1' AND link_status='1'","link_priority",9);
$fetchFooter = $objLinks->getFields("link_id,link_text,link_parent_id,short_url,link_url","link_parent_id='1' AND link_status='1'","link_priority",57);
$splArray1 = $objSpeciality->getFields("*","status='1' and featured='1' ","priority",'100');
$splArray2 = $objSpeciality->getFields("*","status='1' and featured='1' " ,"priority",'8,9');
$splCoeArray = $objSpeciality->getFields("*","status='1' and featured='1'","priority","");
$testimonialArray = $objTestimonials->getAll("status ='1' and featured='1'","success_story_id DESC limit 4");
$newsArray = $objNews->getFields("*","news_status='1' and featured='1'","priority",3);	
/*******************************CODE START FOR PAGE CONTENT*********************************/
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Best Hospitals in Delhi| Top Hospitals in Delhi|Best Hospital in Delhi|Heart Transplant in Delhi</title>
 


 <!--
 <script src="https://code.jquery.com/jquery-1.10.2.js"></script>--->
 <script src="<?php echo SITE_ROOT?>js/jquery.min.js" type="text/javascript"></script> 



 
 





<script>
function divhide()

	{

		setTimeout(function(){ 

			//if(chkdivclk != 1)

			//{

					

					//$("#search1").val("");

					//$("#search2").val("");

					$("#display").hide();

					$("#display02").hide();

			//}

			//chkdivclk = 0;

		}, 200);

	}

	

	function divshow()

	{

		var chkvluesr = $("#search1").val();

		setTimeout(function(){ 

			if(chkvluesr.length > 1)

			{

				$("#display").show();

				$("#display02").show();

			}

				

		}, 100);

	}

	var chkdivclk = 0;

	function divshow1()

	{

		chkdivclk = 1;

	}
</script>


<script>
function callsearchresult(ajaxurl,item)
{
	var main_url = ajaxurl;

			var search = $(item).val();
		//alert(search);
			ajaxurl += "searchresult.php";			

			//alert($(item).attr("id"));
			if($(item).attr("id") == "search1")
			{
				$("#search2").val($(item).val());
			}
			else
			{
				$("#search1").val($(item).val());
			}
			
			if(search.trim() == "")

			{
				$("#display").html("");

				$("#display02").html("");

				$("#display").hide();

				$("#display02").hide();
			}	
			else
			{	
		
				 
				$.ajax({
				  type: "POST",
				  url: ajaxurl,
				  cache: false,
				  data: {namess : search},
				  
				  success: function(output_str){
					//alert(output_str);
					$('#display').html(output_str).show();
						var obj = JSON.parse(output_str);
						var chkele = 0;
						
						$('#display').html("");

						$('#display02').html("");
							
						
						if(search ==$(item).val())
						{
							var addht = document.getElementById('display');
							
							if(obj['treatment'].length > 0)
							{
								var test = "<ul><h4>Treatment</h4>";
								//addht.innerHTML += "<li><b>Treatment</b></li>";
								chkele++;
								
								for (i = 0; i < obj['treatment'].length; i++) 
								{
									temp = main_url + "healthtipdet.php?hid="+obj['treatment'][i]['directory_id'];
									//addht.innerHTML += "<li><a href="+temp+">"+obj['treatment'][i]['treatment_name']+"</a></li>";	
									test	+= "<li><a href="+temp+">"+obj['treatment'][i]['title']+"</a></li>";							
								} 
								
								test	+= "</ul>";
								$('#display').append(test);

								$('#display02').append(test);
							}
							
													
							
							
							if(obj['disease'].length > 0)
							{

								$("#display").show();

								$("#display02").show();

								var test = "<ul><h4>Speciality</h4>";
								
								//$('#display').append("<li><b>Disease</b></li>");
								chkele++;
								
								for (i = 0; i < obj['disease'].length; i++) 
								{
									temp = main_url + "speciality-detail/"+obj['disease'][i]['short_url'];
									//$('#display').append("<li><a href="+temp+">"+obj['disease'][i]['disease_name']+"</a></li>");	
									test	+= 	"<li><a href="+temp+">"+obj['disease'][i]['speciality']+"</a></li>";							
								}
								test	+= "</ul>";
								$('#display').append(test);

								$('#display02').append(test);
							}
							
							if(obj['doctor'].length > 0)
							{

								$("#display").show();

								$("#display02").show();

								var test = "<ul><h4>Doctor</h4>";
								//$('#display').append("<li><b>Doctor</b></li>");
								chkele++;
								
								for (i = 0; i < obj['doctor'].length; i++) 
								{
									temp = main_url + "dr-profile/"+obj['doctor'][i]['short_url']+"/"+obj['doctor'][i]['short_url'];
									//$('#display').append("<li><a href="+temp+">"+obj['doctor'][i]['doctor_name']+"</a></li>");	
									test	+= "<li><a href="+temp+">"+obj['doctor'][i]['doctor_name']+"</a></li>";
								}
								test	+= "</ul>";
								$('#display').append(test);

								$('#display02').append(test);
								
							}
							
							 
						}
						
												
						if(chkele == 0)
						{

							$("#display").show();

							$("#display02").show();

							$('#display').append("<ul><li><a href='<?=SITE_ROOT?>'>Treatment</a></li><li><a href='<?=SITE_ROOT?>speciality-listing/specility/1'>Speciality</a></li><li><a href='<?=SITE_ROOT?>doctor_listing.php'>Doctor</a></li></ul>");								

							$('#display02').append("<ul><li><a href='<?=SITE_ROOT?>'>Treatment</a></li><li><a href='<?=SITE_ROOT?>speciality-listing/specility/1'>Speciality</a></li><li><a href='<?=SITE_ROOT?>doctor_listing.php'>Doctor</a></li></ul>");								
						}

						
					}
				  
				});
			}
}




var chkserchcall = 0;
		var timer;
		function searchResult(ajaxurl,item)
		{
			//alert("1");
			clearTimeout(timer);
			
			/*if(chkserchcall == 0)
			{
				chkserchcall = 1;
			}
			else
			{
			//	return;
			}*/
			
			timer = setTimeout(function(){ 
				var search1 = $(item).val();
				//alert("2");
				
				if(search1.length > 1)
				{	
					 
					callsearchresult(ajaxurl,item);
				}
				else
				{
					$('#display').html("");
					$('#display02').html("");
						
					$("#display").show();
					$("#display02").show();
						$('#display').append("<ul><li><a href='<?=SITE_ROOT?>'>Treatment</a></li><li><a href='<?=SITE_ROOT?>speciality-listing/specility/1'>Speciality</a></li><li><a href='<?=SITE_ROOT?>doctor_listing.php'>Doctor</a></li></ul>");								
						$('#display02').append("<ul><li><a href='<?=SITE_ROOT?>'>Treatment</a></li><li><a href='<?=SITE_ROOT?>speciality-listing/specility/1'>Speciality</a></li><li><a href='<?=SITE_ROOT?>doctor_listing.php'>Doctor</a></li></ul>");								

				}
				//chkserchcall = 0;
						
			}, 1000);	
		}
</script>


</head>




<body>	
	
	 <div class="search">
	  
	  <form method="post" action="<?=SITE_ROOT?>">
			<input id="search1" name="search1" onfocusin="divshow()" onfocusout="divhide()" onKeyUp="searchResult('<?=SITE_ROOT?>',this)" type="name" placeholder="Choose by Speciality, Treatment, Disease, Hospital or Doctor" autocomplete="off" class="text01">
			<input name="" type="submit" value="Search" class="text02">
	  </form>
		
      </div>
	  <div id="display"></div>
</body>	  
</html>