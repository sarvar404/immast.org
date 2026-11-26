function  checkAddCategory1(){
	if(document.addCategory.prd_cat_name.value==""){
		alert("Please enter category name.");
		document.addCategory.prd_cat_name.focus();
		return false;
	}
}

function checkProduct1(){
	if(document.f1.prd_cat_id.value==""){
		alert("Please select photo category.");
		document.f1.prd_cat_id.focus();
		return false;
	}
	if(document.f1.prd_name.value==""){
		alert("Please enter photo name.");
		document.f1.prd_name.focus();
		return false;
	}
 }
 

function checkReciepts(arrAttach){
	  my_div1.innerHTML = "";
	  my_div2.innerHTML = "";
	  my_div3.innerHTML = "";
	  /*my_div4.innerHTML = "";*/
	  sel 	= document.addSubscribers.numrep.selectedIndex;
      selval= document.addSubscribers.numrep.options[sel].value;
	 for(i=1; i<=selval; i++)  {
		my_div1.innerHTML = my_div1.innerHTML +"<input type=text name=count[] value="+i+" class=textbox style=width:25px><br>";
		my_div2.innerHTML = my_div2.innerHTML +"<input type=text name=name[] class=textbox style=width:99%><br>";
		/*my_div4.innerHTML = my_div4.innerHTML +"<input type=text name=lastname[] class=textbox style=width:99%><br>";*/
		my_div3.innerHTML = my_div3.innerHTML +"<input type=text name=email[] class=textbox style=width:99%><br>";
	 }
}
function checkEditProduct(){
	
	if(document.f1.category.value==""){
			alert("Please select photo category.");
			document.f1.category.focus();
			return false;
	}
	if(document.f1.prd_name.value==""){
			alert("Please enter photo name.");
			document.f1.prd_name.focus();
			return false;
			
	}
	
}


function checkLink(){

	document.frmLink.link_parent_id.value = trimSpaces(document.frmLink.link_parent_id.value);
	if(document.frmLink.link_parent_id.value == ""){
		alert("Please select any category");
		document.frmLink.link_parent_id.focus();
		return false;
	}
	document.frmLink.link_text.value = trimSpaces(document.frmLink.link_text.value);
	if(document.frmLink.link_text.value==""){
		alert("Please enter the link name");
		document.frmLink.link_text.focus();
		return false;
	}
	if(trimSpaces(document.frmLink.link_title.value)==""){
		alert("Please enter the link title");
		document.frmLink.link_title.focus();
		return false;
	}
}

function checkSubscribers(f){
		document.addSubscribers.group_id.value = trimSpaces(document.addSubscribers.group_id.value);
		if(document.addSubscribers.group_id.value==""){
			alert("Please select a group");
			document.addSubscribers.group_id.focus();
			return false;	
		}
		document.addSubscribers.numrep.value = trimSpaces(document.addSubscribers.numrep.value);
		if(document.addSubscribers.numrep.value==""){
			alert("Please select a number");
			document.addSubscribers.numrep.focus();
			return false;	
		}
		var numRec	= document.addSubscribers.numrep.value; 
		if(numRec == '1'){
			 if(document.addSubscribers.elements["name[]"].value == ""){
				alert("Please enter name");
				document.addSubscribers.elements["name[]"].focus();
				return false;
			 }
			 if(document.addSubscribers.elements["email[]"].value == ""){
				alert("Please enter  email address"); 
				document.addSubscribers.elements["email[]"].focus();
				return false;
			 }
			 if(!checkEmail(document.addSubscribers.elements["email[]"].value)) {
				document.addSubscribers.elements["email[]"].select();
				return false;
			 }
		} else {
			 for(i=0; i<numRec; i++){
				 if(document.addSubscribers.elements["name[]"][i].value == ""){
					alert("Please enter name");
					document.addSubscribers.elements["name[]"][i].focus();
					return false;
				 }
				 if(document.addSubscribers.elements["email[]"][i].value == ""){
					alert("Please enter  email address"); 
					document.addSubscribers.elements["email[]"][i].focus();
					return false;
				 }
				 if(!checkEmail(document.addSubscribers.elements["email[]"][i].value)) {
					document.addSubscribers.elements["email[]"][i].select();
					return false;
				 }
			}
	 	}
}
function copySubs(){
	var subCnt	= (document.groupss.subsCnt.value );//- 1
	var checkedYes	= false;
	if(subCnt > '0'){
		if(subCnt == '1'){
		   if(document.groupss.elements["movecopy[]"].checked==true){
				checkedYes = true;
		   }
		} else {
			for(i=0; i<subCnt; i++){
			  	if(document.groupss.elements["movecopy[]"][i].checked==true){
			   		checkedYes	= true;;
				}
			}
		}
		if(checkedYes == false ){
			alert("Please select a subscriber");
			return false;
		}
	}

 	document.groupss.copy_id.value = trimSpaces(document.groupss.copy_id.value);
   	if(document.groupss.copy_id.value==""){
   		alert("Please select a group");
		document.groupss.copy_id.focus();
		return false;	
   	}
	document.groupss.frmAction.value="addCopy";
	document.groupss.submit();
}
function moveSubs(){
		var subCnt	= (document.groupss.subsCnt.value);
	var checkedYes	= false;
	if(subCnt > '0'){
		if(subCnt == '1'){
		   if(document.groupss.elements["movecopy[]"].checked==true){
				checkedYes = true;
		   }
		} else {
			for(i=0; i<subCnt; i++){
			  	if(document.groupss.elements["movecopy[]"][i].checked==true){
			   		checkedYes	= true;;
				}
			}
		}
		if(checkedYes == false ){
			alert("Please select a subscriber");
			return false;
		}
	}


   document.groupss.move_id.value = trimSpaces(document.groupss.move_id.value);
   if(document.groupss.move_id.value==""){
   		alert("Please select a group");
		document.groupss.move_id.focus();
		return false;	
   }
   document.groupss.frmAction.value="addMove";
   document.groupss.submit();
}
function checkSend(){
   document.frmSend.nl_subject.value = trimSpaces(document.frmSend.nl_subject.value);
   if(document.frmSend.nl_subject.value==""){
   		alert("Please enter the subject");
		document.frmSend.nl_subject.focus();
		return false;	
   }
   document.frmSend.nl_from.value = trimSpaces(document.frmSend.nl_from.value);
   if(document.frmSend.nl_from.value==""){
   		alert("Please enter email address");
		document.frmSend.nl_from.focus();
		return false;	
   }
	if(!checkEmail(document.frmSend.nl_from.value)) {
		document.frmSend.nl_from.focus();
		return false;
	}
   document.frmSend.temp_id.value = trimSpaces(document.frmSend.temp_id.value);
   if(document.frmSend.temp_id.value==""){
   		alert("Please select a template");
		document.frmSend.temp_id.focus();
		return false;	
   }
   document.frmSend.group_id.value = trimSpaces(document.frmSend.group_id.value);
   if(document.frmSend.group_id.value==""){
   		alert("Please select a group");
		document.frmSend.group_id.focus();
		return false;	
   }

}
function trimSpaces(stringValue) {
	// Checks the first occurance of spaces and removes them
	for(i = 0; i < stringValue.length; i++) {
		if(stringValue.charAt(i) != " ") {
			break;
		}
	}
	if(i > 0) {
		stringValue = stringValue.substring(i);
	}
	
	// Checks the last occurance of spaces and removes them
	strLength = stringValue.length - 1;
	for(i = strLength; i >= 0; i--) {
		if(stringValue.charAt(i) != " ") {
			break;
		}

	}
	if(i < strLength) {
		stringValue = stringValue.substring(0, i + 1);
	}
	
	// Returns the string after removing leading and trailing spaces.
	return stringValue;
}

