

<div class="page-wrapper">
			<div class="page-content">
				<!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="breadcrumb-title pe-3">Home</div>
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">E-Ticket Report System</li>
							</ol>
						</nav>
					</div>
				</div>
				<!--end breadcrumb-->
				   <div class="row">
				   <div class="col-lg-4">

				   <div class="col">
					 <div class="card radius-10 border-start border-0 border-4 border-info">
						<div class="card-body">
							<div class="d-flex align-items-center">
								<div>
									<p class="mb-0 text-secondary">TOTAL E-TICKET</p>

									<?php 
								 
							$item = null;
							$value = null;

								$count_TotalEticket = eticketsController::ctrShowEticket($item,$value);
								$totalEticket = count($count_TotalEticket);

								 ?>
									<h4 class="my-1 text-info"><?php echo $totalEticket ?></h4>
								
								</div>
								<div class="widgets-icons-2 rounded-circle bg-gradient-blues text-white ms-auto"><i class='bx bx-server'></i>
								</div>
							</div>
						</div>
					 </div>
				   </div>	 
				 </div>

				 <div class="col-lg-5">
				</div>

				   <div class="col-lg-3 col-sm-12">
						 
						<label class="form-label ">*E-Ticket Date Report</label>
							<!-- <input type="text " class="form-control date-range" placeholder="Select Date Range" /> -->
							<input type="text" class="form-control date-range" placeholder="Select Date Range">
							<br>
							<button type="button" class="btn btn-warning px-4" id="btnDate">Clear Date</button>

				</div>

					</div>
						<hr>				   
				
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
						<div class="card-header">
						<div class="col-sm-12 col-md-3"><div class="dt-buttons btn-group">  
						<div class="d-flex align-items-center">
								<div>
									<h6 class="mb-0">E-Ticket Report System</h6>
								</div>
								
							</div>

						</div>

						</div>
					</div>
							


							<table id="example2" class="table table-striped responsive table-bordered" style="width:100%">
							 	
								 <thead style="text-align: center;">
								<br>  
										   <tr>
										   
											   <th>Tiket_Number</th>
											   <th>Issued_Data</th>
											   <th>Issued_Time</th>
											   <th>Building_Room</th>
											   <th>Created_By</th>
											   <th>Root_Cause</th>
											   <th>Description_Issued</th>
											   <th>Pending_Cause</th>
											   <th>Solution</th>
											   <th>Description_Solution</th>
											   <th>Solved_Data</th>
											   <th>Solved_Time</th>
											   <th>Solved_By</th>
											   <th>Status</th>
										   </tr>
									   </thead>
									   <tbody >
	   
							   <?php

							   if(isset($_GET["startDate"])) {
								$startDate = $_GET["startDate"];
								$endDate = $_GET["endDate"];

							   }else{
								$startDate = null;
								$endDate = null;
							   }

							//    echo $startDate;
							//    echo'   -  ';
							//    echo $endDate;
							//    echo '<hr>';
							
								$show_Eticket = eticketsController::ctrShowRangeEticket($startDate,$endDate);
							   
						   		foreach ($show_Eticket as $key =>$value){
	   
	   
						   $itemStaffReport = "id";
						   $valueStaffReport = $value['process_by'];
						   $result_staff_iss = eticketsController::ctrReportStaff($valueStaffReport,$itemStaffReport);
	   
							   // echo '<pre>';
							   // var_dump($result_staff["staff_name"]);
							   // echo '</pre>';
							   // echo '<pre>';
							   // var_dump($value);
							   // echo '</pre>';
	   
						   $status = $value["status"];
									   
						   if($status  == 1){
	   
						   // $et_status_out = "<div class='badge rounded-pill text-info bg-light-info p-2 text-uppercase px-3'><i class='bx bxs-circle me-1'></i>ACTIVE</div>";
						   $result_status = " <span class='badge bg-success'>ACTIVE</span>";
	   
						   }elseif($status  == 2){
	   
						   // $et_status_out = "<div class='badge rounded-pill text-warning bg-light-warning p-2 text-uppercase px-3'><i class='bx bxs-circle me-1'></i>PENDING</div>";
						  
						   $result_status = " <span class='badge bg-warning text-dark'>PENDING</span>";
	   
						   }elseif($status  == 3){
							 
							   // $et_status_out = "<div class='badge rounded-pill text-danger bg-light-danger p-2 text-uppercase px-3'><i class='bx bxs-circle me-1'></i>CLOSED</div>";
							   $result_status = " <span class='badge bg-danger'>CLOSED</span>";
						   }
	   
					   
						   $et_date_iss = date('d-M-Y',strtotime($value["Issued_data"]));
						   $et_time_iss = date(('h:i A'), strtotime($value['Issued_time']));
	   
						   $item_su = "ticket_number";
						   $value_su = $value['ticket_number'];
						   $result_solution = eticketsController::ctrSulTrackingEticketReport($value_su,$item_su);
	   
						   $itemStaffReport = "id";
						   $valueStaffReport = $result_solution['solved_by'];
						   $result_staff_su = eticketsController::ctrReportStaff($valueStaffReport,$itemStaffReport);
	   
						   // echo '<pre>';
						   // var_dump($result_staff_su['staff_name']);					
						   // echo '</pre>';
	   
	   
						   if(empty($result_solution["ticket_number"])){
	   
							   $result_date_su = "";
							   $result_time_su = "";
				 
							 }else{
				 
							   $result_date_su = date('d-M-Y',strtotime($result_solution["solved_data"]));
							   $result_time_su = date(('h:i A'), strtotime($result_solution['solved_time']));
				 
							 }
	   
						   echo '
						   
						   <tr>
	   
						   <td>'.$value['ticket_number'].'</td>            
						   <td>'.$et_date_iss.'</td>
						   <td>'.$et_time_iss.'</td>
						   <td>'.$value['location'].'</td>
						   <td>'.$result_staff_iss["staff_name"].'</td>
						   <td>'.$value['root_case'].'</td>
						   <td>'.$value['description'].'</td>
						   <td>'.$value['pending'].'</td>
						   <td>'.$result_solution['solution'].'</td>
						   <td>'.$result_solution['description'].'</td>
						   <td>'.$result_date_su.'</td>
						   <td>'.$result_time_su.'</td>
						   <td>'.$result_staff_su['staff_name'].'</td>
						   <td>'.$result_status.'</td>';?>
				
						   <?php 
							
					
						   ?>
						   
					 
					   <?php echo ' 
				   
						 </tr>
	   
						   ';
			   
	   
						 }
	   
							   ?>
				   </tbody>	
								   						   
								   </table>
	   
						</div>
					</div>
				</div>
				
			</div>
		</div>

	
     		<!--end page wrapper -->
		<script>
		$(document).ready(function() {
			var table = $('#example2').DataTable( {
			
				lengthChange: false,
				buttons: ['excel'],
				deferRender: true,
				retrieve: true,
				processing: true,
				responsive: true,
  			    language: {
        sProcessing:"Processing ...",
        sZeroRecords:"No results found",
        sLengthMenu:"បង្ហាញ _MENU_ ទិន្នន័យ",
        sEmptyTable:"គ្មានទិន្នន័យ.....!",
        sInfo:"ចាប់ពី _START_ ទៅ  _END_ ដល់  ទិន្នន័យទាំងអស់មាន _TOTAL_",
        sInfoEmpty:"ចាប់ពី 0 ទៅ 0 ដល់ ទិន្នន័យទាំងអស់មាន  0",
        sInfoFiltered:"(filtering a total of _MAX_ records)",
        sInfoPostFix:"",
        sSearch:"ស្វែងរក :",
        sUrl:"",
        sInfoThousands:",",
        sLoadingRecord:"Loading ...",
        oPaginate: {
            // sFirst:"First",
            // sLast:"Last",
            sNext:"ទៅមុខ",
            sPrevious:"ត្រលប់"
        },
        oAria: {
            sSortAscending: ": Activate to sort the column in ascending order",
            sSortDescending: ": Activate to sort the column in descending order"
        }
	}
			} );
		 
			table.buttons().container()
				.appendTo( '#example2_wrapper .col-md-6:eq(0)' );
		} );
	</script>


<script>
    // Get reference to the button
    var button = document.getElementById('btnDate');
    // Add click event listener
    button.addEventListener('click', function() {
        // Redirect to a new URL
        window.location.href = 'reportEticket';
    });
</script>






