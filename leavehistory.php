<!doctype html>
<html lang="en">
  <head>
  	<title>Sidebar 04</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
		
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
		<link rel="stylesheet" href="admin/home/css/style.css">
    <link rel="stylesheet" type="text/css" href="style.css">
    <link href="style1.css" rel="stylesheet" type="text/css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer">
	
  </head>
  <body >
  	<nav class="navtop">
			<div>
				<h1>My Section</h1>
				<a href="profile.php"><i class="fas fa-user-circle"></i>Profile</a>
					<a href="stuleave.php"><i class="fas fa-user-circle"></i>view leave</a>
				<a href="index.php"><i class="fas fa-sign-out-alt"></i>Logout</a>
			</div>
		</nav>
		
		<table>
			<tr>
				
				<td>
					
				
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
            <a href="stuleave.php"><span class="fa fa-user-o"></span> Apply Leave </a>
          </li>
          <li>
              <a href="leavehistory.php"> <span class="fa fa-address-book-o"></span> View My Leave History</a>
          </li>
         

    	</nav>

                                
     
     

        <table cellspacing="0" cellpadding="0" width="50">
            <tr height="0">
              <td width="100" bgcolor="whitesmoke"></td>
            </tr>
          </table>

      <table  cellspacing="20" cellpadding="100" width="1608	" style="background-color: white;">
            <tr >
              <td>
                <h3>My Leave History</h3>
                      


														   <?php 
														$username = "root"; 
														$password = "empty"; 
														$database = "kukustudent"; 
														$mysqli = new mysqli("localhost", "root", "", "kukustudent"); 
														$query = "SELECT * FROM tbleave";


														echo '<table border="0" cellspacing="3" cellpadding="29px" color="black" style=" font-family: Arial, Helvetica, sans-serif;"> 
														      <tr bgcolor="#424248" font-size="60px" > 
														          <td > <font face="Arial">Id</font> </td> 
														          <td> <font face="Arial">leavetype</font> </td> 
														          <td> <font face="Arial">todate</font> </td> 
														          <td> <font face="Arial">fromedate</font> </td> 
														          <td> <font face="Arial">description</font> </td> 
														         
														      </tr>';

														if ($result = $mysqli->query($query)) {
														    while ($row = $result->fetch_assoc()) {
														        $id = $row["id"];
														        $leavetype = $row["leavetype"];
														        $todate = $row["todate"];
														        $fromedate = $row["fromedate"];
														        $description = $row["description"];
														        

														        echo '<tr  color: red;> 
														        <tr>
														                  <td > '.$id.'</td> 
														                  <td>'.$leavetype.'</td> 
														                  <td>'.$todate.'</td> 
														                  <td>'.$fromedate.'</td> 
														                  <td>'.$description.'</td> 
														                  

														              </tr>';
														    }
														    $result->free();
														} 
														?>






														        


    
              </td>
            </tr>

          </table>

 






   <script src="js/jquery.min.js"></script>
    <script src="js/popper.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
  </body>
</html>