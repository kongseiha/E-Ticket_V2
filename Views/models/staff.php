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
								<li class="breadcrumb-item active" aria-current="page">STAFF DATA</li>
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
						<div class="col-sm-12 col-md-6"><div class="dt-buttons btn-group">  
						<!-- <button type="button" class="btn btn-primary " data-bs-toggle="modal" data-bs-target="#AddStaff"><i class="bx bx-user"></i>ADD STAFF</button> -->
						<button type="button" class="btn btn-outline-primary px-3 radius-1 " data-bs-toggle="modal" data-bs-target="#AddStaff"><i class="bx bx-duplicate"></i>ADD STAFF</button>
							
							</button>
							</div>
							</div>
						</div>
							</br>
							<table class="table table-striped table-bordered DatasTableStaff" style="width:100%">
								<thead style="text-align: center;">
									<tr>
									<th style="width:20px">No</th>
											<th>ID Card</th>
											<th>Image</th>
											<th>Staff's Name</th>
											<th>Position</th>
											<th>Profile</th>
											<th>Status</th>
											<th>Last Login</th>
											<th>Action</th>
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
			<!-- Modal -->
			<div class="modal fade" id="AddStaff" tabindex="-1" aria-hidden="true">
											<div class="modal-dialog modal-lg" >
												<div class="modal-content" >
												<form role="form" method="post" enctype="multipart/form-data">
													<div class="modal-header" style="background: #ffff;">
														<h5 class="modal-title">ADD STAFF</h5>
														<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
													</div>
													<div class="modal-body" >
												<div class="row">
												<div class="mb-3">
													<img class=" mx-auto d-block" src="Views/image/users/defult/anonymous.png" class="img-thumbanil " id="viewImages" width="100px">
              
                               				 </div>
													<div class="col-md-6">
												
													<div class="mb-3">
													<label  class="form-label">*ID Card</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bx-code-alt'></i></span>
						
													<?php
				 
															$select_IdCard = staffsController::ctrSelectIdCard();

															$et_last = $select_IdCard['id_card'];

															
															if(empty($et_last)){

																$et_idCard_out = "CID00001";
															
															}else{
															
																$et_idCard_1 = str_replace('CID','',$et_last);
																$et_idCard_2 = str_pad($et_idCard_1 + 1,5,0,STR_PAD_LEFT);
																$et_idCard_out = 'CID'.$et_idCard_2;
															
															}
															
													?>

														<input class="form-control"  style="background: #c5dce7;" type="text" name="newIdCard" id="newIdCard" value="<?php echo $et_idCard_out ?>" readonly="">
												</div>
                               				 </div>

												<div class="mb-3">
													<label  class="form-label">*Staff Name</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bx-user'></i></span>
													<input type="text" class="form-control" name="newStaff" placeholder="Enter Staff Name">
												</div>
                               				 </div>

												<div class="mb-3">
												<label  class="form-label">*Date of Birth</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bx-calendar-check'></i></span>
													<input type="date" class="form-control"  name="date_of_birth" placeholder="Date of Birth" required>
												</div>
										
                               				 </div>

												<div class="mb-3">
												
												<label  class="form-label">*Gender</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bxl-redux'></i></span>
													<select  class="form-select" name="newGender" required>
													<option value="" disabled selected>Select Gender</option>
														<option value="Other" >Other</option>
														<option value="Male" >Male</option>
														<option value="Female" >Female</option>
														
														
										</select>
												</div>
												</div>
												<div class="mb-3">
													<label   class="form-label">*Email</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bx-envelope'></i></span>
													<input type="text" class="form-control" name="newEmail" placeholder="Enter Email">
												</div>
                               				 </div>
												<div class="mb-3">
													<label   class="form-label">*Phone Number</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bx-phone-incoming'></i></span>
													<input type="text" class="form-control" name="newPhone" placeholder="Enter Phone Number">
												</div>
                               				 </div>
												<div class="mb-3">
												
												<label  class="form-label">*City</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bx-buildings'></i></span>
													<select  class="form-select" name="newCity" required>
													<option value="" disabled selected>Select City</option>
														<option value="Phnom Penh" >Phnom Penh</option>
														<option value="Banteay Meanchey" >Banteay Meanchey</option>
														<option value="Battambang" >Battambang</option>
														<option value="Kampong Cham" >Kampong Cham</option>
														<option value="Kampong Chhnang" >Kampong Chhnang</option>
														<option value="Kampong Speu" >Kampong Speu</option>
														<option value="Kampot" >Kampot</option>
														<option value="Kandal" >Kandal</option>
														<option value="Kep" >Kep</option>
														<option value="Koh Kong" >Koh Kong</option>
														<option value="Kratie" >Kratie</option>
														<option value="Mondulkiri" >Mondulkiri</option>
														<option value="Oddor Meanchey" >Oddor Meanchey</option>
														<option value="Pailin" >Pailin</option>
														<option value="Prey Veng" >Prey Veng</option>
														<option value="Pursat" >Pursat</option>
														<option value="Rattanakiri" >Rattanakiri</option>
														<option value="Siem Reap" >Siem Reap</option>
														<option value="Sihanouk ville" >Sihanouk ville</option>
														<option value="Stung Treng" >Stung Treng</option>
														<option value="Svay Rieng" >Svay Rieng</option>
														<option value="Takeo" >Takeo</option>
														<option value="Kampong Thom" >Kampong Thom</option>
														<option value="Preah Vihear" >Preah Vihear</option>
														<option value="Tbong Khmum" >Tbong Khmum</option>
														
										</select>
												</div>
										
									
											</div>
												<div class="mb-3">
												<label class="form-label">*Address</label>
										<textarea class="form-control"  name="newAddress" placeholder="Address ..." rows="3" required></textarea>
										
                               				 </div>
										

													</div>
													<div class="col-md-6">
													<div class="form-group">
												
													<div class="mb-3">
													<label   class="form-label">*Account Login</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bxs-group'></i></span>
													<input type="text" class="form-control" name="newUsername" id="newUsername" placeholder="Enter Account User">
												</div>
                               				 </div>

												<div class="mb-3">
													<label class="form-label">*Password</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bxs-key'></i></span>
													<input type="password" class="form-control"  name="newPassword" placeholder="Enter Password">
												</div>
                               				 </div>
												<div class="mb-3">
													<label   class="form-label">*Confirm Password</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bx-lock-alt'></i></span>
													<input type="password" class="form-control"  name="newConfirmPassword" placeholder="Enter Double Password">
												</div>
                               				 </div>
										
											
											<div class="mb-3">
												
												<label  class="form-label">*Lavel Profile</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bx-street-view'></i></span>
													<select class="form-select" name="newProfile" required>
													<option value="">Select Profile </option>
													<option value="administrator">Administrator</option>
													<option value="support">Support</option>
													<option value="special">Special</option>
													
											</select>
										
										</select>
												</div>
										

											</div>
											<div class="mb-3">
												
												<label class="form-label">*Position</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bxs-purchase-tag-alt'></i></span>
													<select  class="form-select" name="newPosition" required>
													<option value="">Select Position </option>

													<?php 

													$item = null;
													$value = null;

													$select_postion = positionsController::ctrShowPosition($item,$value);


														foreach ($select_postion as $key => $value){

														echo'<option value="'.$value["id"].'" >'.$value["et_postionName"].'</option>';

														}


													?>
										</select>
												</div>
											</div>
											<div class="mb-3">
												
												<label class="form-label">*Stanby Side</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bxl-periscope'></i></span>
													<select  class="form-select" name="newWorkside" required>
											<option value="">Select Work Side</option>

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
									<label  class="form-label">*Upload Phonto</label>
									
									<p class="help-block" style="color:#b80819;">Maximum Upload Image 2MB</p>
									
									<input class="form-control newPhoto" type="file"  name="newPhoto">
										</div>
											</div>
												</div>
													</div>
													</div>

													<div class="modal-footer">
														<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
														<button type="submit" class="btn btn-primary">Save changes</button>
														<?php 
													
													$InsertStaff = new staffsController();
													$InsertStaff -> ctrCreteStaff();
											
													?>
													</div>
													
												</div>

												</form>
											</div>
										</div>
										</div>
										
										
										<div class="modal fade" id="Edit_Staff" tabindex="-1" aria-hidden="true">
											<div class="modal-dialog modal-lg" >
												<div class="modal-content" >
												<form role="form" method="post" enctype="multipart/form-data">
													<div class="modal-header" style="background: #ffff;">
														<h5 class="modal-title">EDIT STAFF</h5>
														<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
													</div>
													<div class="modal-body" >
												<div class="row">
												<div class="mb-3">
													<img class=" mx-auto d-block" src="Views/image/users/defult/anonymous.png" class="img-thumbanil " id="editViewImages" width="100px">
													<input type="hidden" id="currPhoto" name="currPhoto">
                               				 </div>
													<div class="col-md-6">
												
													<div class="mb-3">
													<label  class="form-label">*ID Card</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bx-code-alt'></i></span>

														<input class="form-control"  style="background: #c5dce7;" type="text" name="editIdCard" id="editIdCard" value="" readonly="">
														<input type="hidden" name="exitUsername" id="editUsername"  value="">
														<input type="hidden" name="curr_pass" id="curr_pass" value="" />
												</div>
                               				 </div>

												<div class="mb-3">
													<label  class="form-label">*Staff Name</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bx-user'></i></span>
													<input type="text" class="form-control" name="editStafff" id="editStaff"  value="">
													
												</div>
                               				 </div>

												<div class="mb-3">
												<label  class="form-label">*Date of Birth</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bx-calendar-check'></i></span>
													<input type="date" class="form-control"  name="editDate_of_birth" id="editDate_of_birth" required>
												</div>
										
                               				 </div>

												<div class="mb-3">
												
												<label  class="form-label">*Gender</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bxl-redux'></i></span>
													<select  class="form-select" name="editGender" required>
													<option id="editGender"></option>
														<option value="Other" >Other</option>
														<option value="Male" >Male</option>
														<option value="female" >Female</option>
														
														
										</select>
												</div>
												</div>
												<div class="mb-3">
													<label   class="form-label">*Email</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bx-envelope'></i></span>
													<input type="email" class="form-control"  name="editEmail" id="editEmail">
												</div>
                               				 </div>
												<div class="mb-3">
													<label   class="form-label">*Phone Number</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bx-phone-incoming'></i></span>
													<input type="text" class="form-control" name="editPhone" id="editPhone" >
												</div>
                               				 </div>
													</div>
													<div class="col-md-6">
													<div class="form-group">
												
													<div class="mb-3">
												
												<label  class="form-label">*City</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bx-buildings'></i></span>
													<select  class="form-select" name="editCity" required>
													<option id="editCity"></option>
														<option value="Phnom Penh" >Phnom Penh</option>
														<option value="Banteay Meanchey" >Banteay Meanchey</option>
														<option value="Battambang" >Battambang</option>
														<option value="Kampong Cham" >Kampong Cham</option>
														<option value="Kampong Chhnang" >Kampong Chhnang</option>
														<option value="Kampong Speu" >Kampong Speu</option>
														<option value="Kampot" >Kampot</option>
														<option value="Kandal" >Kandal</option>
														<option value="Kep" >Kep</option>
														<option value="Koh Kong" >Koh Kong</option>
														<option value="Kratie" >Kratie</option>
														<option value="Mondulkiri" >Mondulkiri</option>
														<option value="Oddor Meanchey" >Oddor Meanchey</option>
														<option value="Pailin" >Pailin</option>
														<option value="Prey Veng" >Prey Veng</option>
														<option value="Pursat" >Pursat</option>
														<option value="Rattanakiri" >Rattanakiri</option>
														<option value="Siem Reap" >Siem Reap</option>
														<option value="Sihanouk ville" >Sihanouk ville</option>
														<option value="Stung Treng" >Stung Treng</option>
														<option value="Svay Rieng" >Svay Rieng</option>
														<option value="Takeo" >Takeo</option>
														<option value="Kampong Thom" >Kampong Thom</option>
														<option value="Preah Vihear" >Preah Vihear</option>
														<option value="Tbong Khmum" >Tbong Khmum</option>
														
										</select>
												</div>
										
									
											</div>
													<div class="mb-3">
												<label class="form-label">*Address</label>
										<textarea class="form-control"  name="editAddress" id="editAddress"rows="4" required></textarea>
										
                               				 </div>
											<div class="mb-3">
												
												<label class="form-label">*Position</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bxs-purchase-tag-alt'></i></span>
													
													<select  class="form-select" name="edit_Position" required>
													<option id="editPosition"></option>

													<?php 

													$item = null;
													$value = null;

													$select_postion = positionsController::ctrShowPosition($item,$value);


														foreach ($select_postion as $key => $value){

														echo'<option value="'.$value["id"].'" >'.$value["et_postionName"].'</option>';

														}


													?>
										</select>
												</div>
											</div>
										
											<div class="mb-3">
												
												<label class="form-label">*Stanby Side</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bxl-periscope'></i></span>
													<select  class="form-select" name="edit_Workside" required>
												
												<option id="editWorkside"></option>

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
									<label  class="form-label">*Upload Phonto</label>
									
									<p class="help-block" style="color:#b80819;">Maximum Upload Image 2MB</p>
									
									<input class="form-control newPhoto" type="file"  name="editPhoto">
										</div>
											</div>
												</div>
													</div>
													</div>

													<div class="modal-footer">
														<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
														<button type="submit" class="btn btn-primary">Update changes</button>
													</div>
													
													<?php 
													
													$UpdateStaff = new staffsController();
													$UpdateStaff -> ctrUpdateStaff();
											
													?>
			
													
												</div>
							
												</form>
											</div>
										</div>
									</div>
	
										<div class="modal fade" id="ShowStaffInfo" tabindex="-1" aria-hidden="true">
											<div class="modal-dialog modal-lg" >
												<div class="modal-content" >
												<form role="form" method="post" enctype="multipart/form-data">
													<div class="modal-header" style="background: #ffff;">
														<h5 class="modal-title">Staff Informatoin</h5>
														<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
													</div>
													<div class="modal-body" >
														<!--end breadcrumb-->
														<div class="container">
																		<div class="main-body">
																			<div class="row">
																				<div class="col-lg-4">
																					<div class="card">
																						<div class="card-body">
																							<div class="d-flex flex-column align-items-center text-center">
																							
																								<img class=" mx-auto d-block" src="Views/image/users/defult/anonymous.png"  id="showViewImages" alt="Admin" class="rounded-circle p-1 bg-primary" width="110">
																								
																								<div class="mt-3">
																									<h4> <p class="text-secondary mb-1" id="showStaffName"></p></h4>
																									<p class="text-secondary mb-1" id="showPosition"></p><span>
																									
																									
																								</div>
																							</div>
																							<hr class="my-4" />
																							
																						</div>
																					</div>
																				</div>
																				<div class="col-lg-8">
																					<div class="card">
																						<div class="card-body">
																							<div class="row mb-3">
																								<div class="col-sm-3">
																									<h6 class="mb-0">ID Card</h6>
																								</div>
																								<div class="col-sm-9 text-secondary">
																									<input type="text" class="form-control" style="background-color: #fffcf9;" id="showIdCard" value="" readonly=""/>
																								</div>
																							</div>
																							<div class="row mb-3">
																								<div class="col-sm-3">
																									<h6 class="mb-0">Email</h6>
																								</div>
																								<div class="col-sm-9 text-secondary">
																									<input type="text" class="form-control" style="background-color: #fffcf9;"  id="showEmail" Value="" readonly=""/>
																								</div>
																							</div>
																							<div class="row mb-3">
																								<div class="col-sm-3">
																									<h6 class="mb-0">Gender</h6>
																								</div>
																								<div class="col-sm-9 text-secondary">
																									<input type="text" class="form-control" style="background-color: #fffcf9;"  id="showGender" Value="" readonly=""/>
																								</div>
																							</div>
																							<div class="row mb-3">
																								<div class="col-sm-3">
																									<h6 class="mb-0">Phone</h6>
																								</div>
																								<div class="col-sm-9 text-secondary">
																									<input type="text" class="form-control" style="background-color: #fffcf9;" id="showPhone" value="" readonly=""/>
																								</div>
																							</div>
																							<div class="row mb-3">
																								<div class="col-sm-3">
																									<h6 class="mb-0">DBO</h6>
																								</div>
																								<div class="col-sm-9 text-secondary">
																								
																										<input type="date" style="background-color: #fffcf9;" class="form-control"  id="showDBO" readonly="">
																								</div>
																							</div>
																							<div class="row mb-3">
																								<div class="col-sm-3">
																									<h6 class="mb-0">City</h6>
																								</div>
																								<div class="col-sm-9 text-secondary">
																									<input type="text" class="form-control" style="background-color: #fffcf9;" id="showCity" value="" readonly=""/>
																								</div>
																							</div>
																							<div class="row mb-3">
																								<div class="col-sm-3">
																									<h6 class="mb-0">Address</h6>
																								</div>
																								<div class="col-sm-9 text-secondary">
																									<input type="text" class="form-control" style="background-color: #fffcf9;" id="showAddress" value="" readonly=""/>
																								</div>
																							</div>
																							<div class="row mb-3">
																								<div class="col-sm-3">
																									<h6 class="mb-0">Stand By</h6>
																								</div>
																								<div class="col-sm-9 text-secondary">
																									<input type="text" class="form-control" style="background-color: #fffcf9;" id="showWorksides" value="" readonly=""/>
																								</div>
																							</div>
																							
																						</div>
																					</div>
																			
																					</div>
																				</div>
																			</div>
																		</div>
																	</div>
																</div>
															</form>
														</div>
													</div>
													</div>

													<div class="modal fade" id="ChangePassword" tabindex="-1" aria-hidden="true">
											<div class="modal-dialog modal-lg" >
												<div class="modal-content" >
												<form role="form" method="post" enctype="multipart/form-data">
													<div class="modal-header" style="background: #ffff;">
														<h5 class="modal-title">Change Password</h5>
														<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
													</div>
													<div class="modal-body" >
														<!--end breadcrumb-->
														<div class="container">
																		<div class="main-body">
																			<div class="row">
																			<div class="col-lg-4">
																			</div>
																				<div class="col-lg-4">
																					<div class="card">
																						<div class="card-body">
																							<div class="d-flex flex-column align-items-center text-center">
																							
																								<img class=" mx-auto d-block" src="Views/image/users/defult/anonymous.png"  id="changeViewImages" alt="Admin" class="rounded-circle p-1 bg-primary" width="110">
																								<input type="hidden" id="currPhotos" name="currPhotos">
																								
																								<div class="mt-3">
																									<h4> <p class="text-secondary mb-1" id="changeStaffName"></p></h4>
																									<p class="text-secondary mb-1" id="changeLavel"></p><span>
																									
																									
																								</div>
																							</div>
																							<hr class="my-4" />
																							
																						</div>
																					</div>
																				</div>
																				<div class="col-lg-12">
																					<div class="card">
																						<div class="card-body">
																							<div class="row mb-3">
																								<div class="col-sm-3">
																									<h6 class="mb-0">*ID Card</h6>
																								</div>
																								<div class="col-sm-9 text-secondary">
																									<input type="text" class="form-control" style="background-color: #fffcf9;" id="changeIdCard" name="changeIdCard" value="" readonly=""/>

																									
																								</div>
																							</div>
																							<div class="row mb-3">
																								<div class="col-sm-3">
																									<h6 class="mb-0">*User Name</h6>
																								</div>
																								<div class="col-sm-9 text-secondary">
																									<input type="text" class="form-control" style="background-color: #fffcf9;"  id="changeUser" Value="" readonly=""/>
																								</div>
																							</div>
																							<div class="row mb-3">
																								<div class="col-sm-3">
																									<h6 class="mb-0">*Lavel Profile</h6>
																								</div>
																								<div class="col-sm-9 text-secondary">
													
																								<select class="form-select" name="change_Profile" required>
																											<option id="change_profile"></option>
																											<option value="administrator">Administrator</option>
																											<option value="support">Support</option>
																											<option value="special">Special</option>
																								</select>
																								</div>
																								
																							</div>
																							<!-- <div class="row mb-3">
																								<div class="col-sm-3">
																									<h6 class="mb-0">*Old Password</h6>
																								</div>
																								<div class="col-sm-9 text-secondary">
																									<input type="password" class="form-control" name="old_password" id="old_password" value="" />
																									
																								</div>
																							</div> -->
																							<div class="row mb-3">
																								<div class="col-sm-3">
																									<h6 class="mb-0">*New Password</h6>
																								</div>
																								<div class="col-sm-9 text-secondary">
																								
																								<input type="password" class="form-control" name="new_password"  id="new_password" value="" />
																								<input type="hidden" name="curr_password" id="curr_password" value="" />
																								</div>
																							</div>
																							<div class="row mb-3">
																								<div class="col-sm-3">
																									<h6 class="mb-0">*Confirm Password</h6>
																								</div>
																								<div class="col-sm-9 text-secondary">
																									<input type="password" class="form-control" name="new_confirm" id="new_confirm" value="" />
																								</div>
																							</div>

																				

																							<div class="modal-footer">
																							<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
																							<button type="submit" class="btn btn-primary">Change Password</button>
																						</div>
																							
																						<?php 
													
																							$changePass = new staffsController();
																							$changePass -> ctrChangePassword();
																												
																							?>
																						
																						</div>
																						
																					</div>
																			
																					</div>
																				</div>
														
																			</div>
																		</div>
																	</div>
																	
																</div>
																
															</form>
														</div>
													</div>
													
													</div>
	

													<?php 
													
																							$delectStaff = new staffsController();
																							$delectStaff -> ctrDeleteStaff();
																												
																							?>
																						
	