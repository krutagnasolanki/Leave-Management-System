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
        $firstname=  $_REQUEST['firstname'];
        $lastname =  $_REQUEST['lastname'];
        $emailid = $_REQUEST['emailid'];
        $gender =  $_REQUEST['gender'];
        $dob = $_REQUEST['dob'];
        $department = $_REQUEST['department'];
        $address = $_REQUEST['address'];
        $city = $_REQUEST['city'];
        $country = $_REQUEST['country'];
        $Phonenumber = $_REQUEST['Phonenumber'];
         
            $password = $_REQUEST['password'];
              $status = $_REQUEST['status'];
      
      
        
        // Performing insert query execution
        // here our table name is data
        $sql = "INSERT INTO tbstudent  VALUES ('$id',' $firstname','$lastname','$emailid','$gender',' $dob ','$department','$address',' $city ','$country',' $Phonenumber','$password ','$status')";
          
        if(mysqli_query($conn, $sql)){
            echo "<h3>You data successfully insert</h3>"; 

                
            
 
           
        } else{
            echo "ERROR: Hush! Sorry $sql. "
                . mysqli_error($conn);
                echo nl2br("\n$id \n$firstname \n $lastname  \n $emailid \n $gender \n $dob \n $department  \n $address  \n  $city\n $country \n $Phonenumber  \n $password \n$status");
        }
         
        // Close connection
        mysqli_close($conn);
        ?>
    </center>
</body>
  <div align="center"><a href="addstudent.php"><i class="fas fa-sign-out-alt"></i>Back</a></div>
</html>
