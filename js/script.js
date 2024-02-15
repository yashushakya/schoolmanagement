jQuery(document).ready(function($){
		$("#submit").click(function(){

		var fname = $("#fname").val();
		var lname = $("#lname").val();
		
		if (fname=="") {
			//alert("Enter a First name");
			$("#fnameerror").show();
			return false;

		}
		else if(lname=="")
		{
			//alert("Enter a last name");
			$("#lnameerror").show();
			return false;
		}
		else if(lname=="")
		{
			//alert("Enter a last name");
			$("#emailerror").show();
			return false;
		}
		else if(lname=="")
		{
			//alert("Enter a last name");
			$("#lnameerror").show();
			return false;
		}


	});
	});