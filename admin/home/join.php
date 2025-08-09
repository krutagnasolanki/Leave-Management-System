   
<html> 
<body> 
<?php 
//servername 
$servername = "localhost"; 
//username 
$username = "root"; 
//empty password 
$password = ""; 
//database is the database name 
$dbname = "kukustudent"; 
  
// Create connection by passing these connection parameters 
$conn = new mysqli($servername, $username, $password, $dbname); 
echo "inner join on student_address: "; 
echo "<br>"; 
echo "<br>"; 
//sql query to display all student_address table based on student id using  inner join 
$sql = "SELECT  * from tbstudent INNER JOIN tbleave on tbstudent.id=tbleave.id"; 
$result = $conn->query($sql); 
//display data on web page 
while($row = mysqli_fetch_array($result)){ 
    echo " STUDENT-ID : ". $row['id'], " ----- NAME : ". $row['firstname'] ," ----- ADDRESS : ". $row['gender'] ; 
    echo "<br>"; 
      
} 
  
echo "<br>"; 
echo "inner join on student_marks: "; 
echo "<br>"; 
echo "<br>"; 
//sql query to display all student_marks  table based on student id using  inner join 
$sql1 = "SELECT  * from tbleave INNER JOIN tbstudent on tbstudent.id=tbleave.id"; 
$result1 = $conn->query($sql1); 
//display data on web page 
while($row = mysqli_fetch_array($result1)){ 
    echo " STUDENT-ID : ". $row['id'], " ----- SUBJECT 1 : ". $row['leavetype'] ," ----- SUBJECT 2 : ". $row['todate'] ; 
    echo "<br>"; 
      
} 
  
  
//close the connection 
  
$conn->close(); 
?> 
</body> 
</html>