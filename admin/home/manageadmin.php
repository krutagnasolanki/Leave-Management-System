<!doctype html>
<html lang="en">
  <head>
  	<title>Sidebar 04</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
		
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
		<link rel="stylesheet" href="css/style.css">
  </head>
  <body>
		
		<div class="wrapper d-flex align-items-stretch">
			<nav id="sidebar">
				<div class="custom-menu">
					<button type="button" id="sidebarCollapse" class="btn btn-primary">
	          <i class="fa fa-bars"></i>
	          <span class="sr-only">Toggle Menu</span>
	        </button>
        </div>
	  		<h1><a href="index.html" class="logo"> Leave Management </a></h1>
        <ul class="list-unstyled components mb-5">
          <li class="active">
            <a href="dashbord.php"><span class="fa fa-tachometer"></span> Dashboard</a>
          </li>
          <li>
              <a href="studentsection.php"> <span class="fa fa-user-circle-o"></span> Student Section</a>
          </li>
          <li>
            <a href="department.php"><span class="fa fa-th-large"></span>  Department Section</a>
          </li>
          <li>
            <a href="leavetype.php"><span class="fa fa-sign-out"></span>  Leave Types</a>
          </li>
          <li>
            <a href="manageype.php"><span class="fa fa-briefcase"></span>  Manage Leave</a>
            <ul>
                <li ><a href="pending-history.php"><i class="fa fa-spinner"></i> Pending</a></li>
                <li ><a href="approved-history.php"><i class="fa fa-check"></i> Approved</a></li>
                <li ><a href="declined-history.php"><i class="fa fa-times-circle"></i> Declined</a></li>
                <li ><a href="leave-history.php"><i class="fa fa-history"></i> Leave History</a></li>
            </ul>

          </li>
          <li>
            <a href="manageadmin.php"><span class="fa fa-lock"></span>  Manage Admin</a>
          </li>
        </ul>

    	</nav>

        <!-- Page Content  -->
      <div id="content" class="p-4 p-md-5 pt-5">
        <h2 class="mb-4">Student section</h2>



        <table cellpadding="20" cellspacing="0" width="100%" align="center">
         
            <tr  align="center">
              <td >
                 
                  <button onclick="window.location.href = 'adminindex.php';" style="background-color: DarkTurquoise ;font-size: 20px; color: white; border-radius: 15px; ">Add New Admin</button>
                                                    

              </td>
            </tr>

                </table>
       




<center>
<html>
<body>
<?php 
$username = "root"; 
$password = "empty"; 
$database = "kukustudent"; 
$mysqli = new mysqli("localhost", "root", "", "kukustudent"); 
$query = "SELECT * FROM admin";


echo '<table border="0" cellspacing="3" cellpadding="29px" color="black" style=" font-family: Arial, Helvetica, sans-serif;"> 
      <tr bgcolor="#424248" font-size="60px" > 
          <td > <font face="Arial">Id</font> </td> 
          <td> <font face="Arial">username</font> </td> 
          <td> <font face="Arial">password</font> </td> 
          <td> <font face="Arial">fullname</font> </td> 
          <td> <font face="Arial">email</font> </td> 
          
          
      </tr>';

if ($result = $mysqli->query($query)) {
    while ($row = $result->fetch_assoc()) {
        $id = $row["id"];
        $username = $row["username"];
        $password = $row["password"];
        $fullname = $row["fullname"];
        $email = $row["email"]; 
      


        echo '<tr  color: red;> 
        <tr>
                  <td > '.$id.'</td> 
                  <td>'.$username.'</td> 
                  <td>'.$password.'</td> 
                  <td>'.$fullname.'</td> 
                  <td>'.$email.'</td> 
                 

              </tr>';
    }
    $result->free();
} 
?>
</body>
</html>
</center>
<a href="../index.php">Log out</a>





      </div>




		</div>





    <script src="js/jquery.min.js"></script>
    <script src="js/popper.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
  </body>
</html>
