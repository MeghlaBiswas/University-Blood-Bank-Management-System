<?php
include 'conn.php';
include 'session.php';

if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard</title>
  
  <!-- Bootstrap 3 -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  
  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

  <style>
    #sidebar { position:relative; margin-top:-20px; }
    #content { position:relative; margin-left:210px; }
    @media screen and (max-width: 600px) {
      #content { margin-left:auto; margin-right:auto; }
    }
    .block-anchor { color:red; cursor:pointer; }
  </style>
</head>

<body style="color:black;">

<div id="header">
  <?php include 'header.php'; ?>
</div>

<div id="sidebar">
  <?php
  $active="dashboard";
  include 'sidebar.php';
  ?>
</div>

<div id="content">
  <div class="content-wrapper">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12 col-lg-12 col-sm-12">
          <h1 class="page-title">Dashboard</h1>
        </div>
      </div>
      <hr>

      <div class="row">

        <!-- Donor Count -->
        <div class="col-md-3">
          <div class="panel panel-default panel-info" style="border-radius:50px;">
            <div class="panel-body" style="background-color:#D6EAF8; border-radius:50px;">
              <div class="stat-panel text-center">
                <?php
                $sql = "SELECT COUNT(*) as total FROM donor_details";
                $result = mysqli_query($conn, $sql) or die("Query failed.");
                $data = mysqli_fetch_assoc($result);
                ?>
                <div class="stat-panel-number h1"><?php echo $data['total']; ?></div>
                <div class="stat-panel-title text-uppercase">Blood Donors Available</div>
                <br>
                <button class="btn btn-danger" onclick="window.location.href='donor_list.php';">
                  Full Detail <i class="fa fa-arrow-right"></i>
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- All Queries -->
        <div class="col-md-3">
          <div class="panel panel-default panel-info" style="border-radius:50px;">
            <div class="panel-body" style="background-color:#ABEBC6; border-radius:50px;">
              <div class="stat-panel text-center">
                <?php
                $sql1 = "SELECT COUNT(*) as total FROM contact_query";
                $result1 = mysqli_query($conn, $sql1) or die("Query failed.");
                $data1 = mysqli_fetch_assoc($result1);
                ?>
                <div class="stat-panel-number h1"><?php echo $data1['total']; ?></div>
                <div class="stat-panel-title text-uppercase">All User Queries</div>
                <br>
                <button class="btn btn-danger" onclick="window.location.href='query.php';">
                  Full Detail <i class="fa fa-arrow-right"></i>
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Pending Queries -->
        <div class="col-md-3">
          <div class="panel panel-default panel-info" style="border-radius:50px;">
            <div class="panel-body" style="background-color:#E8DAEF; border-radius:50px;">
              <div class="stat-panel text-center">
                <?php
                $sql2 = "SELECT COUNT(*) as total FROM contact_query WHERE query_status=2";
                $result2 = mysqli_query($conn, $sql2) or die("Query failed.");
                $data2 = mysqli_fetch_assoc($result2);
                ?>
                <div class="stat-panel-number h1"><?php echo $data2['total']; ?></div>
                <div class="stat-panel-title text-uppercase">Pending Queries</div>
                <br>
                <button class="btn btn-danger" onclick="window.location.href='pending_query.php';">
                  Full Detail <i class="fa fa-arrow-right"></i>
                </button>
              </div>
            </div>
          </div>
        </div>

      </div> <!-- end row -->

    </div> <!-- end container-fluid -->
  </div> <!-- end content-wrapper -->
</div> <!-- end content -->

</body>
</html>

<?php
} else {
  echo '<div class="alert alert-danger"><b>Please Login First To Access Admin Portal.</b></div>';
  ?>
  <form method="post" action="login.php" class="form-horizontal">
    <div class="form-group">
      <div class="col-sm-8 col-sm-offset-4" style="float:left">
        <button class="btn btn-primary" name="submit" type="submit">Go to Login Page</button>
      </div>
    </div>
  </form>
<?php } ?>
