<!--start page wrapper -->
<div class="page-wrapper">
			<div class="page-content">
				<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">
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
                   <div class="col">
					<div class="card radius-10 border-start border-0 border-4 border-success">
					   <div class="card-body">
						   <div class="d-flex align-items-center">
							   <div>
								   <p class="mb-0 text-secondary">ACTIVE E-TICKET</p>

								   <?php 
								 
								 $item = null;
								 $value = null;

								$count_TotalActive = eticketsController::ctrShowActive($item,$value);
							
								$total_Active = $count_TotalActive->active_count;
							

								 ?>
								   <h4 class="my-1 text-success"><?php echo $total_Active ?></h4>
								   <!-- <p class="mb-0 font-13">-4.5% from last week</p> -->
							   </div>
							   <div class="widgets-icons-2 rounded-circle bg-gradient-ohhappiness text-white ms-auto"><i class='bx bx-edit' ></i>
							   </div>
						   </div>
					   </div>
					</div>
				  </div>
				   <div class="col">
					<div class="card radius-10 border-start border-0 border-4 border-danger">
					   <div class="card-body">
						   <div class="d-flex align-items-center">
							   <div>
								   <p class="mb-0 text-secondary">PENDING E-TICKET</p>

								   <?php
								 	
	 
									 $count_TotalPending = eticketsController::ctrShowPending();
									 $total_Pending = $count_TotalPending->pending_count;
	 
									  ?>  
								 
								   <h4 class="my-1 text-danger"><?php echo $total_Pending ?></h4>
					
							   </div>
							   <div class="widgets-icons-2 rounded-circle bg-gradient-burning text-white ms-auto"><i class='bx bx-pin'></i>
							   </div>
						   </div>
					   </div>
					</div>
				  </div>
				 
				  <div class="col">
					<div class="card radius-10 border-start border-0 border-4 border-warning">
					   <div class="card-body">
						   <div class="d-flex align-items-center">
							   <div>
								   <p class="mb-0 text-secondary">CLOSED E-TICKET</p>
								   
								   <?php
								 	
									 $count_TotalClosed = eticketsController::ctrShowClosed();
									 $total_closed = $count_TotalClosed->closed_count;
									 
									  ?>  

								   <h4 class="my-1 text-warning"><?php echo $total_closed ?></h4>
								   <!-- <p class="mb-0 font-13">+8.4% from last week</p> -->
							   </div>
							   <div class="widgets-icons-2 rounded-circle bg-gradient-orange text-white ms-auto"><i class='bx bx-task'></i>
							   </div>
						   </div>
					   </div>
					</div>
				  </div> 
				</div><!--end row-->

				
				<div class="row">
				
				<div class="col-12 col-lg-12">
                      <div class="card radius-6 ">
						<div class="card-header">
							<div class="d-flex align-items-center">
								<div>
									<h6 class="mb-0">E-Ticket Pending Case</h6>
								</div>
								
							</div>
						</div>
						  <div class="card-body">
						  <table class="table table-striped table-bordered dataDashTables" style="width:100%">
								<thead>
									<tr>
								
                                        <th>Ticket Number</th>
                                        <th>Issued Data</th>
										<th>Issued Time</th>
								
										<th>Issued Subject</th>
                                        <th>Location Side</th>
                                        <th>Building / Room</th>
                                    	<th style="text-align: center">Continue</th>
									</tr>
								</thead>
								<tbody>
								<?php 

									$item = null;
									$value = null;
									$respon_pending = eticketsController::ctrDashPending($item,$value);
									

									foreach ($respon_pending as $key =>$value){

										$item = "id";
										$value_1 = $value["work_side"];
						
										$value_workside = worksideController::ctrWorkside($item,$value_1);
						

										$item = "id";
										$value_2 = $value["subject_job"];
						
										$value_subject = subjectsController::ctrShowSubject($item,$value_2);
						
								
                                
					$et_tracking = $value["proccess_status"];
                    
                    if($et_tracking == 2){

                     
                        if($et_status == 3){

                          $button =  "<div class'btn-group'><button type='button' class='btn btn-outline-info btnSulTrackingEticket' data-bs-toggle='modal' data-bs-target='#SulTrackingEticket' EticketNumber=".$value["ticket_number"]."><i class='bx bx-search-alt me-0'></i></button>";
                      
                        }else{
                        
                          $button =  "<div class'btn-group'><button type='button' class='btn btn-outline-info btnTrackingEticket' data-bs-toggle='modal' data-bs-target='#TrackingEticket' EticketNumber=".$value["ticket_number"]."><i class='bx bx-search-alt me-0'></i></button> <button type='button' class='btn btn-outline-success btnEditEticket' editEticket=".$value["ticket_number"]." data-bs-toggle='modal' data-bs-target='#Edit_Staff'><i class='bx bx-send me-0'></i></button>";
                      
                        }

                    }else{

                      // $button =  "<span class='badge rounded-pill bg-secondary'>Waiting Proccess</span>";
                      $button = "<span class='badge bg-gradient-bloody text-white shadow-sm w-100'>Waiting Proccess</span>";
                    
                  				  }

										$value_date_iss = date('d-M-Y',strtotime($value["Issued_data"]));
										$value_time_iss = date(('h:i A'), strtotime($value["Issued_time"]));
									
										echo'
										
										<tr>
										<td>'.$value["ticket_number"].'</td>
										<td>'.$value_date_iss.'</td>
										<td>'.$value_time_iss.'</td>
										
										<td>'.$value_subject["et_subjectName"].'</td>
										<td>'.$value_workside["side_name"].'</td>
										
										
										<td>'.$value["location"].'</td>
										<td>'.$button.'</div>
									
									</td>
									</tr>';
										
									   
									  
									  
									  } 
								?>
									
								</tbody>
							
							</table>
							

							  
						  </div>
						
					  </div>
					 
				   </div>
			
				
				 <div class="col-12 col-lg-8">
                      <div class="card radius-6 ">
						<div class="card-header">
							<div class="d-flex align-items-center">
								<div>
									<h6 class="mb-0">E-Ticket Monitoring Proccess</h6>
								</div>
								
							</div>
						</div>
						  <div class="card-body">
						  <table class="table table-striped table-bordered dataDashTables" style="width:100%">
								<thead>
									<tr>
								
										<th>Staff's CID</th>
                                        <th>Image</th>
										<th>Staff's Name</th>
                                     
                                        <th>Total Solved</th>
                                    	<th style="text-align: center">Check Info</th>
									</tr>
								</thead>
								<tbody>

								<?php 

									// $item = null;
									// $value_1 = null;
									$respon_TotalProccess = eticketsController::ctrTotalProccess($item,$value_1);
									
									
									foreach ($respon_TotalProccess as $key =>$value_1){
									
										$item = "id";
										$value = $value_1["solved_by"];
										$respon_staff = staffsController::ctrShowStaff($item,$value);

										$value_button =  "<div class'btn-group'><button type='button' class='btn btn-outline-info btnTrackingEticket' data-bs-toggle='modal' data-bs-target='#StaffInfo' StaffInfo=".$value_1["solved_by"]."><i class='bx bx-search-alt me-0'></i></button> ";
                      
										$image = "<img src='".$respon_staff["photo"]."' class='img-thumbnail' width='40px'>";

										$value_Total = "<span class='badge bg-gradient-quepal text-white shadow-lg  w-50'>".$value_1["total"]." Times</span>";


										echo'
										
										<tr>
										<td>'.$respon_staff["id_card"].'</td>
										<td>'.$image.'</td>
										<td>'.$respon_staff["staff_name"].'</td>
										<td>'.$value_Total.'</td>
										<td>'.$value_button.'</div>
									
									</td>
									</tr>';

									}
									
									
									?>
								
									
								</tbody>
							
							</table>
							

							  
						  </div>
						
					  </div>
					 
				   </div>
				   <div class="col col-lg-4">
					
					<div class="card ">
					<div class="card-header">
						  <div class="align-items-center">
							  <div>
								  <h6 class="mb-0">E-Ticket Summary Chart</h6>
							  </div>
							  
						  </div>
					  </div>
					  <div class="card-body" >
					  <div class="chart-container-1">
								  <canvas id="chart4"></canvas>
								  </div>
						  </div>
						  </div>
						  
		  
					
				 </div>
				 <!-- <div class="col col-lg-8">
					
					<div class="card ">
					<div class="card-header">
						  <div class="align-items-center">
							  <div>
								  <h6 class="mb-0">E-Ticket Proccess Chart</h6>
							  </div>
							  
						  </div>
					  </div>
					  <div class="card-body">
							
							<div class="chart-container-1">
								<canvas id="chart1"></canvas>
							  </div>
						  </div>
						  </div>
						  </div> -->
						
				 
				</div><!--end row-->
				
				</div>
				</div>


		</div>
		<!--end page wrapper -->

		<!-- Eticket Solution Update -->

		<div class="modal fade" id="Edit_Staff" tabindex="-1" aria-hidden="true">
											<div class="modal-dialog modal-xl">
												<div class="modal-content">
												<form role="form" method="post" enctype="multipart/form-data">
													<div class="modal-header">
														<h5 class="modal-title">E-TICKET SOLUTION</h5>
														<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
													</div>
                                                    <div class="modal-body" >
												<div class="row">
								
													<div class="col-md-6">
												
													<div class="mb-3">
													<label  class="form-label">*E-Tikcet Number</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bx-code-alt'></i></span>
						
												
													<input class="form-control" style="background: #c5dce7;" type="text" name="sulNumber" id="sulNumber" value="" readonly=""/>
													
												</div>
                               				 </div>

												<div class="mb-3">
													<label  class="form-label">*Solved by Staff</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bx-user'></i></span>
													<input type="text" class="form-control" name="sulStaff_Name" value="<?php echo $_SESSION["staff_name"] ?>" style="background: #d7e6de;" readonly="">
													<input type = "hidden" name="sulStaff_id" value="<?php echo $_SESSION["id"] ?>">
												</div>
                               				 </div>

						
												<div class="mb-3">
												
												<label class="form-label">*Issed Subject</label>
												<div class="input-group">
                                                <span class="input-group-text"><i class='bx bx-street-view'></i></span>
												<input class="form-control" style="background: #d7e6de;" type="text" name="sulSubject" id="sulSubject" readonly="">
												<input type="hidden" name="sulSubject_id" id="sulSubject_id" >
											</div>
										
									
											</div>
                                            <div class="mb-3">
												
												<label class="form-label">*Location</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bxl-periscope'></i></span>
													<input class="form-control"  style="background: #d7e6de;" type="text" name ="sulWorkside"  id="sulLocation" readonly="">
													<input type="hidden" name ="sulLocation_id"  id="sulLocation_id" >
												</div>
										
									
											</div>

                                                <div class="mb-3">
													<label   class="form-label">*Building / Room</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bx-home-alt'></i></span>
													<input class="form-control"  style="background: #d7e6de;" type="text" name="sulRoomNumber" id="sulRoomNumber" readonly="">
												</div>
                               				 </div>

												<div class="mb-3">
												<label class="form-label">*Root Case</label>
										<textarea class="form-control"  name="sulRootCase" id="sulRootCase" placeholder="" rows="3"  readonly=""></textarea>
										
                               				 </div>
												<div class="mb-3">
												<label class="form-label">*Description / Issued</label>
										<textarea class="form-control"  name="sulDescription" id="sulDescription" placeholder="" rows="3" readonly=""></textarea>
										
                               				 </div>
                                               

													</div>
													<div class="col-md-6">
													<div class="form-group">
													<div class="mb-3">
												<label class="form-label">*Pending Case</label>
										<textarea class="form-control"  name="sulPending" id="sulPending" placeholder="" rows="3"  ></textarea>
										<br>
										<label class="form-label">*Noted: Click status Close first if you want to update Solution.</label>
                               				
									
									</div>
									<div class="mb-3">
												
												<label  class="form-label">*Job Level</label>
												<div class="input-group">

												<div class="form-check">
												<input type="radio" class="form-check-input" value="1" name="rb_sulJob" id="sul_priority1">
												<label class="form-check-label" >Normal</label>
											  </div>
											  <div class="form-check">
												
											  </div>
											  <div class="form-check">
												<input type="radio" class="form-check-input" value="2" name="rb_sulJob" id="sul_priority2">
												<label class="form-check-label">Medium</label>
											  </div>

											  <div class="form-check">
												
												</div>
												<div class="form-check">
												  <input type="radio" class="form-check-input"  value="3" name="rb_sulJob" id="sul_priority3">
												  <label class="form-check-label" >High</label>
												</div>
													
										
												</div>
										

											</div>
											<div class="mb-3">
												
												<label  class="form-label">*Status</label>
												<div class="input-group">

												<div class="form-check">
												<input type="radio" class="form-check-input"  value="2"   name="rb_sulStatus" id="sul_sta_2" >
												<label class="form-check-label" >Pending</label>
											  </div>
											  <div class="form-check">
											  </div>
											  <div class="form-check">
												<input type="radio" class="form-check-input" value="3"  name="rb_sulStatus"  id="sul_sta_3">
												<label class="form-check-label">Closed</label>
											  </div>

											</div>
											</div>
													<div class="mb-3">
													<label   class="form-label">*Solved Date</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bx-calendar-event'></i></span>
													<input type="text" class="form-control datepicker" id="sul_date" name="sulDate" placeholder="Select Date"/>
												</div>
                               				 </div>

                                                <div class="mb-3">
													<label   class="form-label">*Solved Time</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bxs-timer'></i></span>
													<input type="text" class="form-control time-picker" id="sul_time" name="sulTime" placeholder="Select Time"/>
												</div>
                               				 </div>
												<div class="mb-3">
												<label class="form-label">*Solution</label>
										<textarea class="form-control"  name="sulSolution" id="sul_Sol" placeholder="" rows="3" required></textarea>
										
                               				 </div>
												<div class="mb-3">
												<label class="form-label">*Description / Solution</label>
										<textarea class="form-control"  name="sulDescription" id="sul_Desc" placeholder="" rows="3"></textarea>
										
                               				 </div>
												
                                              
			
											
												</div>
													</div>
													</div>
													<div class="modal-footer">
														<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
														<button type="submit" class="btn btn-primary">Update</button>
													</div>


												</div>
											
												<?php 
												
												$eticketSolution = new eticketsController();
												$eticketSolution -> ctrEticketSolution();
												
												?>

											</form>
											</div>
										</div>
									</div>


									<!-- TRACKING View E-TICKET Issued-->
<div class="modal fade" id="TrackingEticket" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<form role="form" method="post" enctype="multipart/form-data">
				<div class="modal-header">
					<h5 class="modal-title">TRACKING E-TICKET</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
         <div class="modal-body" >
	<div class="row">
						
<div class="container">
<div class="row">
<div class="col-md-10">
<ul class="cbp_tmtimeline">
<li>

<time class="cbp_tmtime" datetime="2017-11-04T18:30"><span class="hidden">Created By</span><span><br></span> <span class="large"> </span></time>
<div class="cbp_tmicon"><i class="zmdi zmdi-account"></i></div>
<div class="cbp_tmlabel "> <strong> <span id="issStaff"></span> </strong> </div>
</li>

<li>
<time class="cbp_tmtime" datetime="2017-11-04T03:45"><span id="issTime"></span> <span id="issDate"></span></time>
<div class="cbp_tmicon bg-blush"> <i class="zmdi zmdi-case"></i></div>
<div class="cbp_tmlabel">
<h2><a href="javascript:void(0);"><strong>[ E-Ticket Number ]</strong></a> <span><strong id="EticketNumber"></strong></span></h2>
<h2><hr></h2>
<h2><a class="mb-0 text-danger"><strong>[ Root Case ]</strong></a> <span></span></h2>
<p id="issRoot_case"></p>
<h2><hr></h2>
<h2><a class="mb-0 text-info"><strong>[ Description Issued ] </strong></a> <span></span></h2>
<p id="issDescription"></p>
<h2><hr></h2>
<h2><a href="javascript:void(0);" class="mb-0" ><strong style="color:#cc0382">[ Pending Case ] </strong></a> <span></span></h2>
<p id="issPending"></p>
<h2><hr></h2>

<p>*Location | <strong id="issLocation"></strong> |</p>
<p>*Room 	| <strong id="issRoom"></strong> |</p>
<p>*Job Subject | <strong id="issSubject"></strong> |</p>


</div>
</li>

<li>

<time class="cbp_tmtime" datetime="2017-11-04T03:45"><span id="pro_time"></span> <span id="pro_date"></span></time>

<div class="cbp_tmicon bg-info"><i class="zmdi zmdi-label"></i></div>
<div class="cbp_tmlabel" >
<h2><a href="javascript:void(0);"><strong>[ Proccesing By ]</strong></a></h2>
<p>*Technical Name [ <strong id="pro_staff"></strong> ]</p>
<p>*Job Lavel [ <strong id="issPriority"></strong> ]</p>
<p>*Status Info [ <strong id="issStatus"></strong> ]</p>
</div>

</li>

</ul>
</div>
</div>
</div>
												
</div>
		<div class="modal-footer">
		<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
</div>


			</div>
											
												
		</form>
			
			</div>
	</div>
</div>


									<!-- TRACKING View E-TICKET Issued-->
<div class="modal fade" id="StaffInfo" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<form role="form" method="post" enctype="multipart/form-data">
				<div class="modal-header">
					<h5 class="modal-title">Staff's Infromation</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
         <div class="modal-body" >
		 <div class="row">
							<div class="col-lg-6">
								<div class="card">
									<div class="card-body">
										<div class="d-flex flex-column align-items-center ">
											<img id="staff_ImagesDone" src="Views/image/users/admin/464.png" alt="Admin" class="rounded-circle p-1 bg-primary" width="110">
											<div class="mt-3">
												<h4 class="text-center"><span id="staff_NameDone"></span> </h4>
												<p class="text-secondary mb-1">Postion: <span id="staff_PostionDone"></span> </p>
												<p class="text-secondary mb-1">Phone: <span id="staff_PhoneDone"></span></p>
							
												
												<hr class="my-4">
											</div>
										</div>
									
									</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="card">
									<div class="card-body">
										<div class="d-flex flex-column align-items-center text-center">
											
										</div>
									

										<div class="chart-container-1">
								  <canvas id="chart6"></canvas>
								  </div>
									
									</div>
								</div>
							</div>
							
						</div>

	
		<div class="modal-footer">
		<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
		
		</div>


		</div>
											
												
		</form>
			
			</div>
	</div>
</div>


<script>
 $(function () {
	var ctx = document.getElementById('chart4').getContext('2d');
      var myChart = new Chart(ctx, {
          type: 'doughnut',
          data: {
              labels: ['TOTAL E-TICKET','ACTIVE E-TICKET','PENDING E-TICKET', 'CLOSED E-TICKET', ],
              datasets: [{
                  data: [<?php echo $totalEticket?>, <?php echo $total_Active?>, <?php echo $total_Pending?>, <?php echo $total_closed?>],
                  backgroundColor: [
					'#0dcaf0',
					'#15ca20',
                     '#fd3550',
                     '#fd7e14',
                    
                ],
                  borderWidth: 1
              }]
          },
          options: {
             maintainAspectRatio: false,
             plugins: {
				legend: {
					position:'bottom',
					display: true,
				}
			},
             
          }
      });


	   // chart6
	  var ctx = document.getElementById('chart6').getContext('2d');
      var myChart = new Chart(ctx, {
          type: 'polarArea',
          data: {
            labels: [

				'Active','Pending','Closed'
              ],
              datasets: [{
                label: 'My First Dataset',
                data: [ 7,4, 14],
                backgroundColor: [
					 '#0dcaf0','#d63384','#fd7e14'
                     
                ],
              }]
          },
          options: {
            maintainAspectRatio: false,
            plugins: {
				legend: {
					position:'bottom',
					display: true,
				}
			},
            elements: {
              line: {
                borderWidth: 3
              }
            }
          },
      });

   
  });
  
	</script>



<!-- var ctx = document.getElementById("chart1").getContext('2d');
 
var gradientStroke1 = ctx.createLinearGradient(0, 0, 0, 300);
	gradientStroke1.addColorStop(0, '#6078ea');  
	gradientStroke1.addColorStop(1, '#17c5ea'); 
 
var gradientStroke2 = ctx.createLinearGradient(0, 0, 0, 300);
	gradientStroke2.addColorStop(0, '#ff8359');
	gradientStroke2.addColorStop(1, '#ffdf40');

	var myChart = new Chart(ctx, {
	  type: 'bar',
	  data: {
	  
		labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
		datasets: [{
		  label: 'Laptops',
		  data: [65, 59, 80, 81,65, 59, 80, 81,59, 80, 81,65],
		  borderColor: gradientStroke1,
		  backgroundColor: gradientStroke1,
		  hoverBackgroundColor: gradientStroke1,
		  pointRadius: 0,
		  fill: false,
		  borderRadius: 20,
		  borderWidth: 0
		}, {
		  label: 'Mobiles',
		  data: [28, 48, 40, 19,28, 48, 40, 19,40, 19,28, 48],
		  borderColor: gradientStroke2,
		  backgroundColor: gradientStroke2,
		  hoverBackgroundColor: gradientStroke2,
		  pointRadius: 0,
		  fill: false,
		  borderRadius: 20,
		  borderWidth: 0
		}]
	  },
	  
	  options: {
				maintainAspectRatio: false,
		barPercentage: 0.5,
		categoryPercentage: 0.8,
				plugins: {
					legend: {
						display: false,
					}
				},
				scales: {
					y: {
						beginAtZero: true
					}
				}
			}
	}); -->

<!-- SELECT et_staff.photo,et_staff.id_card,et_staff.staff_name,COUNT(et_solution.ticket_number) as total FROM et_solution INNER JOIN et_staff ON et_solution.solved_by = et_staff.id GROUP BY et_staff.id; -->