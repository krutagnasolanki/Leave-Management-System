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
        $id =  $_REQUEST['id'];
        $username=  $_REQUEST['username'];
        $password =  $_REQUEST['password'];
        $fullname = $_REQUEST['fullname'];
        $email =  $_REQUEST['email'];
        
      
        
        // Performing insert query execution
        // here our table name is datausername
        $sql = "INSERT INTO admin  VALUES ('$id',' $username','$password','$fullname','$email')";
          
        if(mysqli_query($conn, $sql)){
            echo "<h3>You data successfully insert</h3>"; 

                
            
 
           
        } else{
            echo "ERROR: Hush! Sorry $sql. "
                . mysqli_error($conn);
                echo nl2br("\n$id \n$username \n $password  \n $fullname \n $email ");
        }
         
        // Close connection
        mysqli_close($conn);
        ?>
    </center>
</body>
  <div align="center"><a href="addstudent.php"><i class="fas fa-sign-out-alt"></i>Back</a></div>
</html>
