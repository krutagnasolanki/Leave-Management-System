<?php
    session_start();
    error_reporting(0);
    include('../includes/dbconn.php');
   ?>
<!doctype html>
<html lang="en">
  <head>
  	<title>Sidebar 04</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
		
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
		<link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" type="text/css" href="style.css">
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
            <a ><span class="fa fa-briefcase"></span>  Manage Leave</a>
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


  

      <div id="content" class="p-4 p-md-5 pt-5"  class="b1">
       
                                          <div id="content" class="p-4 p-md-5 pt-5"  >
                                            <table cellpadding=20 cellspacing=30 width=100% style="color:black; font-size: 23px; " >
                                          <tr height=150>

                                          <td width=100 bgcolor="white" >
                                          <i class="fa fa-users" style="font-size:48px;color:#00a676;"></i>
                                          <center>
                                          <h1><?php include 'counters/Aavailableleave-counter.php'?></h1>
                                        
                                           Available Leave Types
                                          </td> 
                                          </center>


                                          <td width=100 bgcolor="#00a676" color="white">
                                            <i class="fa fa-briefcase" style="font-size:48px;color:white; "></i>
                                             <center>
                                           <h1> <?php include 'counters/registeredstudent-counter.php'?></h1>
                                              Registered Student
                                          </td> </center>




                                          <td width=900 bgcolor="white">

                                            <i class="fa fa-th-large" style="font-size:48px;color:#00a676;"></i>
                                             <center>
                                           <h1> <?php include 'counters/dept-counter.php'?></h1>
                                            Available Departments
                                          </td> </center>



                                        </tr>
                                        <tr height=150>
                                          <td width=900 bgcolor="#00a676">
                                            <i class="fa fa-spinner" style="font-size:48px;color:white;"></i>
                                            <center> <h1>2</h1>
                                          Pending Application 
                                         

                                          </td> </center>






                                          <td width=900 bgcolor="white">
                                            <i class="fa fa-times"  style="font-size:48px;color:#00a676;"></i>
                                           <center> <h1>4</h1> <center>Declined Application
                                          </td></center>








                                          <td width=900 bgcolor="#00a676">
                                            <i class="fa fa-check-square-o"  style="font-size:48px;color:white;"></i>
                                            <center><h1> 6</h1>Approved Application
                                          </td> </center>
                                        </tr>
                                      </table>
                                      
                                          </div>
      </div>
		</div>

    <script src="js/jquery.min.js"></script>
    <script src="js/popper.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
  </body>
</html>
