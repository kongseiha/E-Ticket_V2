<?php 

session_start();

?>

<!doctype html>
<html lang="en">

<head>

	<!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<!--Image CCSS Icone-->
	<link rel="apple-touch-icon" sizes="180x180" href="Views/assets/images/logo-icon.png">
	<link rel="icon" type="image/png" sizes="32x32" href="Views/assets/images/logo.png">
	<link rel="icon" type="image/png" sizes="16x16" href="Views/assets/images/log.png">	

	<!--plugins-->
	<link href="Views/assets/plugins/simplebar/css/simplebar.css" rel="stylesheet" />
	<link href="Views/assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet" />
	<link href="Views/assets/plugins/metismenu/css/metisMenu.min.css" rel="stylesheet" />
	<!--favicon-->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/material-design-iconic-font/2.2.0/css/material-design-iconic-font.min.css">
	<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <!--Data Tabel-->
	<link href="Views/assets/plugins/datatable/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
	<link href="Views/assets/plugins/datatable/css/responsivedata.bootstrap5.min.css" rel="stylesheet" /> 

	<!-- Icone Falatpickr-->
	<link href="Views/assets/plugins/flatpickr/flatpickr.min.css" rel="stylesheet" />
	<link href="Views/assets/plugins/iconic/material-design-iconic-font.min.css" rel="stylesheet">

	<!-- loader-->
	<link href="Views/assets/css/pace.min.css" rel="stylesheet" />
	<script src="Views/assets/js/pace.min.js"></script>

	<!-- Bootstrap CSS  Theme Style CSS -->
	<link href="Views/assets/css/bootstrap.min.css" rel="stylesheet">
	<link href="Views/assets/css/bootstrap-extended.css" rel="stylesheet">
	<link href="Views/assets/css/app.css" rel="stylesheet">
	<link href="Views/assets/css/icons.css" rel="stylesheet">
	<!-- <link rel="stylesheet" href="Views/assets/css/semi-dark.css" />  -->
	<link rel="stylesheet" href="Views/assets/css/header-colors.css" />

	<!-- CCS Tracking-->
	<link rel="stylesheet" href="Views/assets/css/tracking.css" />

	<!-- Bootstrap JS -->
	<script src="Views/assets/js/bootstrap.bundle.min.js"></script>
	<script src="Views/assets/js/jquery.min.js"></script>
	<script src="Views/assets/plugins/simplebar/js/simplebar.min.js"></script>
	<script src="Views/assets/plugins/metismenu/js/metisMenu.min.js"></script>
	<script src="Views/assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
	<script src="Views/assets/plugins/chartjs/js/chart.js"></script>

	<!-- Data Tabel	-->
	<script src="Views/assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
	<script src="Views/assets/plugins/datatable/js/dataTables.bootstrap5.min.js"></script>
	
	<!-- Data Tabel sweetalert2 -->
	<script src="Views/assets/plugins/sweetalert2/sweetalert2.all.js"></script>
	<script src="Views/assets/plugins/flatpickr/flatpickr.js"></script>


	<!--app JS Team-->
	<script src="Views/assets/js/app.js"></script>

	<title>E-Ticket System</title>
</head>

<body>

<?php

if(isset($_SESSION["loginSession"]) && $_SESSION["loginSession"] == 'ok'){



	echo '<div class="wrapper">';
	
	

	include "models/body/header.php";
	 // Location MENU Page
	include "models/body/menu.php";

	 if(isset($_GET["route"])){

		if($_GET["route"] == "dashboard" || 
		   $_GET["route"] == "staff" ||
		   $_GET["route"] == "position" ||
		   $_GET["route"] == "workside" ||
		   $_GET["route"] == "subjob" ||
		   $_GET["route"] == "eticket" ||
		   $_GET["route"] == "reportStaff" ||
		   $_GET["route"] == "reportEticket" ||
		   $_GET["route"] == "logout"){
  
		  include "Views/models/".$_GET["route"].".php";
  
		}else{

		  include "Views/models/authentication/404.php";
	
		}
  
	  }else{
  
		include "Views/models/dashboard.php";

	  }
	 // Location Footer Page
	 include "models/body/footer.php";

	   // End wrapper
	   echo '</div>';

	}else{

		// Location Login Page
		include "Views/models/authentication/login.php";


	}
		?>
	</div>

</body>

<script src="Views/js/dashboard.js"></script>
<script src="Views/js/eticket.js"></script>
<script src="Views/js/eticketReport.js"></script>
<script src="Views/js/subjob.js"></script>
<script src="Views/js/staff.js"></script>
<script src="Views/js/workside.js"></script>
<script src="Views/js/position.js"></script>
<script src="Views/js/backend.js"></script>

<script>
	
	</script>


</html>

