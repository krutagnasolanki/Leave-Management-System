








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

                                
     
     

        <table cellspacing="0" cellpadding="0" width="50">
            <tr height="0">
              <td width="100" bgcolor="whitesmoke"></td>
            </tr>
          </table>

      <table  cellspacing="20" cellpadding="100" width="800" style="background-color: white;">
            <tr>
              <td>
                <h3>Add New Administrator</h3>
            
            


         <form action="insertadmin.php"  method="post">


          
          <p align="left">
               <label  for="id" >id:</label><br>
               <input style="border: 3px solid #ced4da;" class="form-control" type="text" name="id" id="id"  >

          </p>

          <p align="left">
               <label for="username">User Name</label><br>
               <input style="border: 3px solid #ced4da;" class="form-control" type="text" name=" username" id="username" required>
          </p>

           <p align="left">
               <label for="password">Last Name</label><br>
               <input style="border: 3px solid #ced4da;" class="form-control" type="text" name="password" id="password" >
          </p>
 
       <p align="left">
               <label for="fullname">Full Name</label><br>
               <input style="border: 3px solid #ced4da;" class="form-control" type="text" name="fullname" id="fullname" >
          </p>
             
          <p align="left">
               <label for=" emailid">Email</label><br>
               <input style="border: 3px solid #ced4da;" class="form-control" type="text" name="emailid" id=" emailid">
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