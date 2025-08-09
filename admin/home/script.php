<?php 


$firstname=null;
$firstname_error=null;
$lastname=null;
$lastname_errorn=null;
   if(isset($_POST['sign-up'])){


   	$firstname=$_POST['firstname'];
   	$lastname=$_POST['lastname'];




   	if(empty(trim($firstname))){


   		 $firstname_error="field username is empty";

   	}else{

   		if(empty(trim($lastname))){
   			 $lastname_error="field lastname is empty";

   		}
   	}

   }