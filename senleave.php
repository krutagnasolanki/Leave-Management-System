<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
	<center>
		<?php
 
        // servername => localhost
        // username => root
        // password => empty
        // database name => kukustudent
        $conn = mysqli_connect("localhost", "root", "", "kukustudent");
         
        // Check connection
        if($conn === false){
            die("ERROR: Could not connect. "
                . mysqli_connect_error());
        }
         
        // Taking all 5 values from the form data(input)
        $id =  $_REQUEST['id'];
        $leavetype=  $_REQUEST['leavetype'];
        $todate =  $_REQUEST['todate'];
        $fromedate = $_REQUEST['fromedate'];
        $description=$_REQUEST['description'];
       
      
        
        // Performing insert query execution
        // here our table name is data
        $sql = "INSERT INTO tbleave  VALUES ('$id',' $leavetype','$todate','$fromedate','$description' )";
          
        if(mysqli_query($conn, $sql)){
            echo "<h3>Your leave application has been applied, Thank You.</h3>"; 

                
            
 
           
        } else{
            echo "ERROR: Hush! Sorry $sql. "
                . mysqli_error($conn);
        }
         
        // Close connection
        mysqli_close($conn);
        ?>
        <button onclick="window.location.href='stuleave.php';">Back</button>

	</center>

</body>
</html>