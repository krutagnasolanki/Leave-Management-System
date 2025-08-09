<!DOCTYPE html>
<html>
 
<head>
    <title>Insert Page page</title>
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
           $id   =  $_REQUEST['id'];
        $leavetype   =  $_REQUEST['leavetype'];
        $description=  $_REQUEST['description'];
      
        
      
        
        // Performing insert query execution
        // here our table name is data
        $sql = "INSERT INTO tbleavetype VALUES ( '$id','$leavetype'   ,'$description')";
          
        if(mysqli_query($conn, $sql)){
            echo "<h3>You data successfully insert</h3>"; 

                
            
 
           
        } else{
            echo "ERROR: Hush! Sorry $sql. "
                . mysqli_error($conn);
                echo nl2br("\n $id \n$leavetype    \n $description    ");
        }
         
        // Close connection
        mysqli_close($conn);
        ?>
    </center>
</body>
  <div align="center"><a href="add_leavetype.php"><i class="fas fa-sign-out-alt"></i>Back</a></div>

 
</html>
