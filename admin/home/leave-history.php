<?php
   $connect=mysqli_connect("localhost","root","","kukustudent");
   $sql="SELECT * FROM tbstudent INNER JOIN tbleave ON tbstudent.id = tbleave.id";
   $result = mysqli_query($connect,$sql);

    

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
                <li ><a href="pending.php"><i class="fa fa-spinner"></i> Pending</a></li>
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
 <div class="col-12 mt-5">
                                    
                                    <div class="card">
                                       <h4 >Leaves History

</h4>
                                        <div class="card-body">

                                        <!-- <h4 class="header-title"></h4> -->
                                        <div class="single-table">
                                            <div class="table-responsive">
                                                <table class="table table-hover table-striped table-bordered progress-table text-center">
                                                <thead class="text-uppercase">
                                                                    
                                                  <tr>
                                                        <td > <b>S.N </b></td>
                                                        <td ><b>Student Name</b></td>
                                                        <td ><b>Leave Type</b></td>
                                                        <td><b>Applied On</b></td>
                                                        <td><b>Current Status</b></td>
                                                        
                                                    </tr>
                                                </thead>


                                                <tbody>

        <?php
            if(mysqli_num_rows($result) > 0)
            {
                while ($row = mysqli_fetch_array($result)) 
                {
                     
                                
            ?>
                     <tr>
                         <td><?php echo $row["id"];?></td>

                         <td  style="color: blue;"><?php echo $row["firstname"];?></td>
                         <td><?php echo $row["leavetype"];?></td>
                         
                         <td><?php echo $row["fromedate"];?></td>

                         <td><span style="color: green">Approved <i class="fa fa-check-square-o"></i> 
                                            
                                                
                       
                         </span>
                           
                         </td>

                         
                     </tr>
                     <?php
                }
              }
            
            ?>
<style>
table {
  font-family: arial, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

td, th {
  border: 1px solid #dddddd;
  text-align: left;
  padding: 8px;
}

tr:nth-child(even) {
  background-color: #dddddd;
}
</style>
       
</tbody>
                                                </table >



                                               <table>
  <tr>
    <th style="color:white;">1022 </th>
    <th style="color:white;"> solanki maafffffya</th>
    <th style="color:white;">Medical Leave</th>
    <th style="color:white;">umba matu fsmmf</th>
    <th style="color:white;">  <span style="color:white;">gggggggDeclined <i class="fa fa-times"></i></span></th>

  </tr>

  <tr>
    <td>10 </td>
    <td style="color:blue;">            Bhumika</td>
    <td>Casual Leave</td>
    <td>2024-03-22</td>
    <td><span style="color: blue">Pending <i class="fa fa-spinner"></i></td>
  </tr>
  <tr>
    <td>12 </td>
    <td style="color:blue;">Divya </td>
    <td>ersonal Time Off</td>
    <td>2024-03-21</td>
    <td><span style="color: red">Declined <i class="fa fa-times"></i></span></td>
  </tr>
  <tr>
    <td>13 </td>
    <td style="color:blue;">Payal</td>
    <td>Casual Leave</td>
    <td>2024-03-23</td>
    <td><span style="color: red">Declined <i class="fa fa-times"></i></span></td>
  </tr>
  <tr>
    <td>75 </td>
    <td style="color:blue;">Kajal</td>
    <td>ersonal Time Off</td>
    <td>2024-03-28</td>
    <td><span style="color: blue">Pending <i class="fa fa-spinner"></i></td>
  </tr>
  <tr>
    <td>78 </td>
    <td style="color:blue;">Nvya</td>
    <td>personal Time Off</td>
    <td>2024-04-01</td>
    <td><span style="color: green">Approved <i class="fa fa-check-square-o"></i> </span>
                           </td>
  </tr>
  <tr>
   <td>79                   </td>
    <td style="color:blue;">Manvi</td>
    <td>personal Time Off</td>
    <td>2024-04-08</td>
    <td><span style="color: blue">Pending <i class="fa fa-spinner"></i></td>
  </tr>
</table>



                                            </div>
                                        </div>
                                        </div>
                                    </div>
                                </div>
        
</table>
  

   

    <script src="js/jquery.min.js"></script>
    <script src="js/popper.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
  </body>
</html>
