<?php
// We need to use sessions, so you should always start sessions using the below code.
session_start();
// If the user is not logged in redirect to the login page...
if (!isset($_SESSION['loggedin'])) {
    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
  <head>
  	<title>Sidebar 04</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
    <link href="style1.css" rel="stylesheet" type="text/css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer">
    
		
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
		<link rel="stylesheet" href="admin/home/css/style.css">
    <link rel="stylesheet" type="text/css" href="style.css">
  </head>
  <body >
 <tr>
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
           <li>
              <a href="profile.php"> <span class="fa fa-user"></span> Chek your profile</a>
          </li>
         
         

    	</nav>

  
     

        <table cellspacing="0" cellpadding="100" width="50">
            <tr height="870">
              <td width="100" bgcolor="whitesmoke"></td>

            </tr>
          </table>
               


      <table  cellspacing="0" cellpadding="90" width="1640" style="background-color: white;">
            <tr height=780>

              <td>
                  
                   <div align="right" >

                   </div></div>

                <h3>Apply For Leave Days</h3>
            
            

                           
    
  
         <form action="senleave.php"  method="post">


          
          <p align="left">
               <label  for="id" > Student Id</label><br>
               <input style="border:groove;" class="form-control" type="text" name="id" id="id"  >

          </p>

      
 

           <p align="left">
               <label for="gender">Your Leave Type</label><br>
               <?php
                $con = mysqli_connect("localhost","root","","kukustudent");
                 $s=mysqli_query($con,"select * from tbleavetype");
                 ?>


                 <select class="custom-select" name="leavetype" id="leavetype">
                  <?php 


                        while ($r = mysqli_fetch_array($s))
                         {
                          
                            ?>
                                
                                  <option ><?php echo $r['leavetype']; ?> </option>
                                  
                             <?php
                             }

                             ?>
                                
                                               
                                            </select>
                              
            </p>
           




 
          <p align="left">
               <label for="todate">startin Date</label><br>                    
              <input  class="form-control" type="date" name="todate" id="todate"  style="border:groove;" required>
                                        

          </p>


          <p align="left">
               <label for="fromedate">End Date</label><br>                    
              <input  class="form-control" type="date" name="fromedate" id="fromedate"  style="border:groove;">
                                        

          </p>


             
         
          <p align="left">
               <label for="description">Describe Your Conditions</label><br>
               <input style="border: groove;" class="form-control" type="text" name="description" length="800"  rows="50" id="description" >
          </p>
 
            <input type="submit"  value="Submit">



         </form>
      </center>

    
              </td>
            </tr>

          </table>

    






   <script src="js/jquery.min.js"></script>
    <script src="js/popper.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
  </body>
</html>