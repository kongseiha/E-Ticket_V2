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
								<li class="breadcrumb-item active" aria-current="page">WORKING SIDE DATA</li>
							</ol>
						</nav>
					</div>
					<div class="ms-auto">
						<div class="btn-group">
							
							
						</div>
					</div>
				</div>
				<!--end breadcrumb-->
				<!-- <h6 class="mb-0 text-uppercase">MAGE STAFF</h6> -->
				<hr/>
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
						<div class="card-header">
						<div class="col-sm-12 col-md-6"><div class="dt-buttons btn-group">  
						<!-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#Add_WorkSide">ADD WORK SIDE</button> -->
						<button type="button" class="btn btn-outline-primary px-3 radius-1" data-bs-toggle="modal" data-bs-target="#Add_WorkSide"><i class="bx bx-duplicate"></i>ADD WORK SIDE</button>
							</button>

						</div>
						</div>
						</div>
</br>
							<table id="example" class="table table-striped table-bordered dataTables" style="width:100%">
								<thead>
									<tr>
									<th style="width:20px">No</th>
									
											<th>Location Name</th>

											<th>Status</th>
											<th>Action</th>
									</tr>
								</thead>
								<tbody>

								<?php 

$item = null;
$value = null;

  $show_workside = worksideController::ctrWorkside($item,$value_1);

  foreach ($show_workside as $key =>$value){

	if($value["side_status"] !=1){

		$stst = '<div class="badge rounded-pill text-danger bg-light-danger p-2 text-uppercase px-3"><i class="bx bxs-circle me-1"></i>OFFLINE</div>';

	}else{
	  
		$stst = '<div class="badge rounded-pill text-success bg-light-success p-2 text-uppercase px-3"><i class="bx bxs-circle me-1"></i>ACTIVATED</div>';

	 

	}

	echo'
	
	<tr>
	<td>'.($key + 1).'</td>
	
	<td>'.$value["side_name"].'</td>
	<td>'.$stst.'</td>
	<td>

	<div class="btn-group">
          <button class="btn btn-warning btnEditWorkside" idWorkside="'.$value["id"].'" data-bs-toggle="modal" data-bs-target="#edit_WorkSide"><i class="bx bxs-edit"></i></button>
          <button class="btn btn-danger btnDeleteWorkside" idWorkside="'.$value["id"].'"><i class="bx bxs-trash"></i></button>
        </div>
</div>

</td>
</tr>';
	
   
  
  
  }        

?>

									
									
								</tbody>
							
							</table>
						</div>
					</div>
				</div>
				
			</div>
		</div>
        <!-- Modal -->
        <div class="modal fade" id="Add_WorkSide" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
											<div class="modal-dialog">
												<div class="modal-content">
												<form role="form" method="post" enctype="multipart/form-data">
													<div class="modal-header">
														<h5 class="modal-title" id="AddPosition">Add Work Side</h5>
														<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
													</div>
													<div class="modal-body">
                                                    <div class="mb-3">
													<label for="input25" class="form-label">*Location Name</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bxl-periscope'></i></span>
													<input type="text" class="form-control" id="newWorkside" name="newWorkside" placeholder="Enter Location" >
												</div>
                               				 </div>
                                                    </div>
													<div class="modal-footer">
														<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
														<button type="submit" class="btn btn-primary">Save changes</button>
													</div>
												</div>
											
												<?php 
												
												$InsertWorkSide = new worksideController();
												$InsertWorkSide -> ctrInsertWorkside();

												?>
										</fom>
											</div>
										</div>


										  <!-- Modal -->
        <div class="modal fade" id="edit_WorkSide" >
											<div class="modal-dialog">
												<div class="modal-content">
												<form role="form" method="post" enctype="multipart/form-data">
												<div class="modal-header">
														<h5 class="modal-title">Edit Work Side</h5>
														<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
													</div>
									
													<div class="modal-body">
													<label class="form-label">*Location Name</label>

												
													<div class="input-group">
													<span class="input-group-text"><i class='bx bxl-periscope'></i></span>
													<input type="text" class="form-control" id="editWorkside" name="editWorkside">
													<input type="hidden" id="id_Workside" name="id_Workside">
                                                    </div>
													</div>
													<div class="modal-footer">
														<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
														<button type="submit" class="btn btn-warning">Update</button>
													</div>
											</div>

											<?php 
												
												$EditWorkSide = new worksideController();
												$EditWorkSide -> ctrUpdateWorkside();

												?>
										

										</form>
  
										</div>

										</div>
								
										<?php 
												
												$DeleteWorkSide = new worksideController();
												$DeleteWorkSide -> ctrDeleteWorkside();

												?>


										
								


									



	




									