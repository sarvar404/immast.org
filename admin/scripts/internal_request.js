function createRequestObject()
{	var request_o; 
	var browser = navigator.appName; 
	if(browser == "Microsoft Internet Explorer")
		request_o = new ActiveXObject("Microsoft.XMLHTTP");
	else		
		request_o = new XMLHttpRequest();	
	return request_o; 
	
}
/******************** BEGIN : EXAMPLE Dont Edit ******************************************
var http = createRequestObject(); 
function getStudents()
{	http.open('get', 'ajax_test.php?action=get_student&id=' 
			+ document.frmStudent.course.value);
	http.onreadystatechange = handleStudents; 
	http.send(null);
}
function handleStudents()
{	if(http.readyState == 4)
	{	var response = http.responseText;		
		document.getElementById('student_list').innerHTML = response;
	}
}
/******************** END : EXAMPLE Dont Edit ******************************************/
var http = createRequestObject(); 



			//************************ BEGIN : hotel search *********************************
	
function getLocation()//verify function name used in onchange event of select tag
{	

	http.open('get', 'ajax_test.php?action=GetTourCategory&parent_id='+ document.f1.parent_id.value);//verify form name & field name
	http.onreadystatechange = handlegetLocation;// it is function name,defined below 
	http.send(null);
}
function handlegetLocation()
{	
	if(http.readyState == 4)
	{	var response = http.responseText;		
		document.getElementById('show_location').innerHTML = response;//verify div tag id
	}
}

function checkusername(u)//verify function name used in onchange event of select tag
{	
	http.open('get', 'ajax_test.php?action=get_checkusername&user_name='+u);//verify form name & field name
	http.onreadystatechange = handlecheckusername;// it is function name,defined below 
	http.send(null);
}

function handlecheckusername()
{	
	if(http.readyState == 4)
	{	
		var response = http.responseText;
		if (response!="")
		{
			document.getElementById('username').value="";
			document.getElementById('username').focus();
		}
		document.getElementById('show_user_name').innerHTML = response;//verify div tag id
	}
}

function call_location(u)//verify function name used in onchange event of select tag
{	
	
	http.open('get', 'ajax_test.php?action=get_checkLocation&car_id='+u);//verify form name & field name
	http.onreadystatechange = handlecheckLocation;// it is function name,defined below 
	http.send(null);
}

function handlecheckLocation()
{	
	if(http.readyState == 4)
	{	
		
		var response = http.responseText;
		
			document.getElementById('div_location').innerHTML = response;//verify div tag id
	}
}
		
		
//**********************************END ***** Search [to get hotel select]***************************/	

//************************ BEGIN : room search *****************************************************
		

		
		

