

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
								<li class="breadcrumb-item active" aria-current="page">E-TICKET DATA</li>
							</ol>
						</nav>
					</div>
					<div class="ms-auto">
						<div class="btn-group">
					
						
						</div>
					</div>
				</div>
				<!--end breadcrumb-->
				<hr/>
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
				
						<div class="card-header">
						<div class="col-sm-12 col-md-6">
							
						<div class="dt-buttons btn-group">  
							
						<!-- <button type="button" class="btn btn-lg btn-primary " data-bs-toggle="modal" data-bs-target="#AddEticket"><i class="bx bx-duplicate"></i>ADD E-Ticket</button> -->
						<button type="button" class="btn btn-outline-primary px-5 radius-30" data-bs-toggle="modal" data-bs-target="#AddEticket"><i class="bx bx-duplicate"></i>ADD E-Ticket</button>
							
						</div>
						</div>
						</div>
</br>
							<table class="table table-striped table-bordered DataEticket" style="width:100%">
								<thead style="text-align: center;">
									<tr>
                                        <th >No</th>
                                        <th>Tiket Number</th>
                                        <th>Issued Data</th>
                                        <th>Issued Time</th>
                                        <th>Building / Room</th>
                                        <!-- <th>Root Case</th> -->
                                        <th>Proccess By</th>
                                        <th>Proccess Status</th>
                                        <th>Priority</th>
                                        <th>Status</th>
                                    	<th style="text-align: center">Action</th>
									</tr>
								</thead>
								<tbody >
								</tbody>
							
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>


        <div class="modal fade" id="AddEticket" tabindex="-1" aria-hidden="true">
											<div class="modal-dialog modal-xl">
												<div class="modal-content">
												<form role="form" method="post" enctype="multipart/form-data">
													<div class="modal-header">
														<h5 class="modal-title">Add E-Ticket</h5>
														<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
													</div>
                                                    <div class="modal-body" >
												<div class="row">
								
													<div class="col-md-6">
												
													<div class="mb-3">
													<label  class="form-label">*E-Tikcet Number</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bx-code-alt'></i></span>
						
													<?php
				 
															$EticketNumber = eticketsController::ctrSelectEticketNumber();
															
															$et_last = $EticketNumber['ticket_number'];

															if(empty($et_last)){

																$et_EticketNumber_out = "ET00001";
															
															}else{

																$et_Eticket_1 = str_replace('ET','',$et_last);
																$et_Eticket_2 = str_pad($et_Eticket_1 + 1,5,0,STR_PAD_LEFT);
																$et_EticketNumber_out = 'ET'.$et_Eticket_2;
															
															}
															
													?>

														<input class="form-control"  style="background: #d7e6de;" type="text" name="newEticket_number" id="newEticket_number" value="<?php echo $et_EticketNumber_out ?>" readonly="">
												</div>
                               				 </div>

												<div class="mb-3">
													<label  class="form-label">*Staff Proccess</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bx-user'></i></span>
													<input type="text" class="form-control" name="newStaffName" value="<?php echo $_SESSION["staff_name"] ?>" style="background: #d7e6de;" readonly="">
													<input type = "hidden" name="newStaff_Proccess" value="<?php echo $_SESSION["id"] ?>">
												</div>
                               				 </div>

						
												<div class="mb-3">
												
												<label class="form-label">*Issed Subject</label>
												<div class="input-group">
                                                <span class="input-group-text"><i class='bx bx-street-view'></i></span>
													<select  class="form-select" name="newSubject" required>
											<option value="">Select Subject</option>

													<?php 

													$item = null;
													$value = null;

													$select_Suject = subjectsController::ctrShowSubject($item,$value);


														foreach ($select_Suject as $key => $value){

														echo'<option value="'.$value["id"].'" >'.$value["et_subjectName"].'</option>';

														}


													?>
													</select>
												</div>
										
									
											</div>
                                            <div class="mb-3">
												
												<label class="form-label">*Location Side</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bxl-periscope'></i></span>
													<select  class="form-select" name="newWorkside" required>
											<option value="">Select Location</option>

													<?php 

													$item = null;
													$value = null;

													$select_workside = worksideController::ctrWorkside($item,$value);


														foreach ($select_workside as $key => $value){

														echo'<option value="'.$value["id"].'" >'.$value["side_name"].'</option>';

														}


													?>
													</select>
												</div>
										
									
											</div>

                                                <div class="mb-3">
													<label   class="form-label">*Building / Room</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bx-home-alt'></i></span>
													<input type="text" class="form-control" name="newLocation" placeholder="Enter Bulilding Room">
												</div>
                               				 </div>

                                                <div class="mb-3">
													<label   class="form-label">*Issued Date</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bx-calendar-event'></i></span>
													<input type="text" class="form-control datepicker" name="newIssedDate" placeholder="Select Issed Date"/>
												</div>
                               				 </div>

                                                <div class="mb-3">
													<label   class="form-label">*Issued Time</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bxs-timer'></i></span>
													<input type="text" class="form-control time-picker" name="newIssuedTime" placeholder="Select Issed Time"/>
												</div>
                               				 </div>



													</div>
													<div class="col-md-6">
													<div class="form-group">
                                              
												
													<div class="mb-3">
												<label class="form-label">*Root Case</label>
										<textarea class="form-control"  name="newRootCase" placeholder="" rows="3" required></textarea>
										
                               				 </div>
                                                    <div class="mb-3">
												<label class="form-label">*Description</label>
										<textarea class="form-control"  name="newDescription" placeholder="" rows="3"></textarea>
										
                               				 </div>
												<div class="mb-3">
												<label class="form-label">*Pending</label>
										<textarea class="form-control"  name="newPending" id="newPending" placeholder="" rows="3" style="background-color: #EBEBE4" readonly></textarea>
										
                               				 </div>
			
											<div class="mb-3">
												
												<label  class="form-label">*Job Level</label>
												<div class="input-group">

												<div class="form-check">
												<input type="radio" class="form-check-input" value="1" name="rb_job" checked>
												<label class="form-check-label" >Normal</label>
											  </div>
											  <div class="form-check">
												
											  </div>
											  <div class="form-check">
												<input type="radio" class="form-check-input" value="2" name="rb_job" >
												<label class="form-check-label">Medium</label>
											  </div>

											  <div class="form-check">
												
												</div>
												<div class="form-check">
												  <input type="radio" class="form-check-input"  value="3" name="rb_job" >
												  <label class="form-check-label" >High</label>
												</div>
													
										
												</div>
										

											</div>
											<div class="mb-3">
												
												<label  class="form-label">*Status</label>
												<div class="input-group">

												<div class="form-check">
												<input type="radio" class="form-check-input" id="issued_active" value="1"  name="rb_status" checked >
												<label class="form-check-label" >Active</label>
											  </div>
											  <div class="form-check">
												
											  </div>
											  <div class="form-check">
												<input type="radio" class="form-check-input" id="issued_pending" value="2" name="rb_status" >
												<label class="form-check-label">Pending</label>
											  </div>

											</div>
											
										
											</div>
												</div>
													</div>
													</div>
													<div class="modal-footer">
														<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
														<button type="submit" class="btn btn-primary">Save changes</button>
													</div>


												</div>
											
												<?php 
												
												$eticketIssed = new eticketsController();
												$eticketIssed -> ctrEticketIssed();
												
												?>
											</form>
											</div>
										</div>
									</div>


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
<div class="cbp_tmicon bg-green"> <i class="zmdi zmdi-case"></i></div>
<div class="cbp_tmlabel">
<h2><a href="javascript:void(0);">E-Ticket Number</a> <span><strong id="EticketNumber"></strong></span></h2>
<p id="issRoot_case"></p>
<h2><hr></h2>
<h2><a href="javascript:void(0);">Description Issued</a> <span></span></h2>
<p id="issDescription"></p>
<h2><hr></h2>
<h2><a href="javascript:void(0);">Pending Case</a> <span></span></h2>
<p id="issPending"></p>
<h2><hr></h2>
<!-- <h2><a href="javascript:void(0);">Checkin Report Issued</a> <strong><span ></span></strong></h2>

<iframe src="https://maps.google.com/maps?width=600&amp;height=400&amp;hl=en&amp;q=siha&amp;t=k&amp;z=14&amp;ie=UTF8&amp;iwloc=B&amp;output=embed" frameborder="0" style="border:0; width: 100%;" allowfullscreen></iframe>
<h2><hr></h2> -->
<!-- <h2><a href="javascript:void(0);">Information</a> <span></span></h2> -->
<p>*Location [ <strong id="issLocation"></strong> ]</p>
<p>*Room 	[ <strong id="issRoom"></strong> ]</p>
<p>*Job Lavel [ <strong id="issPriority"></strong> ]</p>
<p>*Job Subject [ <strong id="issSubject"></strong> ]</p>
</div>
</li>

<li>
	
<time class="cbp_tmtime" datetime=""><span id="pro_date"></span> <span>15/Sep/2023</span></time>

<div class="cbp_tmicon bg-info"><i class="zmdi zmdi-label"></i></div>
<div class="cbp_tmlabel">
<h2><a href="javascript:void(0);">Proccesing By</a></h2>
<p>*Technical Name [ <strong id="pro_staff"></strong> ]</p>
<p>*Status Info [ <strong id="issStatus"></strong> ]</p>
</div>
</li>

<li>
<time class="cbp_tmtime" datetime="2017-11-04T03:45"><span >04:10 PM</span> <span>15/Sep/2023</span></time>
<div class="cbp_tmicon bg-blush"> <i class="zmdi zmdi-case"></i></div>
<div class="cbp_tmlabel">
<h2><a href="javascript:void(0);">E-ticket Solution</a> <span></span></h2>
<p>We already install New connection for customer.</p>
<h2><hr></h2>
<h2><a href="javascript:void(0);">Description Solution</a> <span></span></h2>
<p>Noted:This cutomer is internal customer.</p>
<!-- <h2><hr></h2>
<h2><a href="javascript:void(0);">Location Checkin Report Solution</a><span></span></h2>
<iframe src="https://maps.google.com/maps?width=600&amp;height=400&amp;hl=en&amp;q=siha&amp;t=k&amp;z=14&amp;ie=UTF8&amp;iwloc=B&amp;output=embed" frameborder="0" style="border:0; width: 100%;" allowfullscreen></iframe> -->
	<h2><hr></h2>
	<h2><a href="javascript:void(0);">Solved By</a> <span></span></h2>
	<p>Technical Name:<strong>Yang Long</strong></p>
	<p>Status Info:<strong id="issStatus"></strong></p>
</div>

</li>
<li>
<time class="cbp_tmtime" datetime="2017-11-04T03:45"><span ><br></span> <span><br></span></time>
<div class="cbp_tmicon bg-blush"> <i class="zmdi zmdi-case"></i></div>
<div class="cbp_tmicon bg-orange"><i class="zmdi zmdi-check-circle"></i></div>
<div>
<div class="cbp_tmlabel">
<h2><a href="javascript:void(0);">E-Ticket Successfully</a> <span></span></h2>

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
												
																						
	
	========================================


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
								// $totalEticketActive = count($count_TotalEticket);
								$total_Active = $count_TotalActive->active_count;
							
								// var_dump($total_Active);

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
									 // $totalEticketActive = count($count_TotalEticket);
									 $total_Pending = $count_TotalPending->pending_count;
	 
									  ?>  
								 
								
								   <h4 class="my-1 text-danger"><?php echo $total_Pending ?></h4>
								   <!-- <p class="mb-0 font-13">+5.4% from last week</p> -->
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
									 // $totalEticketActive = count($count_TotalEticket);
									 $total_closed = $count_TotalClosed->closed_count;

									 
									//  var_dump($total_closed);
									 
	 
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
                   <div class="col-12 col-lg-8 d-flex">
                      <div class="card radius-10 w-100">
						<div class="card-header">
							<div class="d-flex align-items-center">
								<div>
									<h6 class="mb-0">PENDING CASE E-TICKET</h6>
								</div>
								
								
							</div>
						</div>
						  <div class="card-body">
						  <table class="table table-striped table-bordered DataDash" style="width:100%">
								<thead>
									<tr>
								
                                        <th>Eticket</th>
                                        <th>Issued Data</th>
                                        <th>Issued Time</th>
										<!-- <th>Issued / Subject</th> -->
										<th>Location</th>
                                        <th>Room</th>

                                        <!-- <th>Root Case</th> -->
                                       
                                        <th>Status</th>
                                    	<th style="text-align: center">Continue</th>
									</tr>
								</thead>
								<tbody>

									
								</tbody>
							
							</table>
							

							  
						  </div>
						
					  </div>
				   </div>
				   <div class="col-12 col-lg-4 d-flex">
                      <div class="card radius-10 w-100">
						<div class="card-header">
							<div class="d-flex align-items-center">
								<div>
									<h6 class="mb-0">MONITORING E-TICKET</h6>
								</div>
								
							</div>
						</div>
						  <div class="card-body">
							
						
							<div class="chart-container-1">
								<canvas id="chart1"></canvas>
								
							  </div>
						  </div>
						
					  </div>
				   </div>
				 
				</div><!--end row-->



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
										<label class="form-label">*Noted: Click status Close first if you want to update Solution Places.</label>
                               				
									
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

