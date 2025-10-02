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
								<li class="breadcrumb-item active" aria-current="page">POSITION DATA</li>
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
						<!-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#AddPosition">ADD POSITION</button> -->
						<button type="button" class="btn btn-outline-primary px-3 radius-1" data-bs-toggle="modal" data-bs-target="#AddPosition"><i class="bx bx-duplicate"></i>ADD POSITION</button>
							</button>

						</div>

						</div>
					</div>
							</br>
							<table class="table table-striped table-bordered dataTables" style="width:100%">
								<thead>
									<tr>
									<th style="width:20px">No</th>
									
											<th>Position Name</th>

											<th>Status</th>
											<th>Action</th>
									</tr>
								</thead>
								<tbody>

								<?php 

$item = null;
$value = null;

  $show_position = positionsController::ctrShowPosition($item,$value);

  foreach ($show_position as $key =>$value){

	if($value["et_post_status"] !=1){

		$stst = '<div class="badge rounded-pill text-danger bg-light-danger p-2 text-uppercase px-3"><i class="bx bxs-circle me-1"></i>OFFLINE</div>';

	}else{
	  
		$stst = '<div class="badge rounded-pill text-success bg-light-success p-2 text-uppercase px-3"><i class="bx bxs-circle me-1"></i>ACTIVATED</div>';

	 

	}

	echo'
	
	<tr>
	<td>'.($key + 1).'</td>
	
	<td>'.$value["et_postionName"].'</td>
	<td>'.$stst.'</td>
	<td>

	<div class="btn-group">
          <button class="btn btn-warning btnEditPosition" idPosition="'.$value["id"].'" data-bs-toggle="modal" data-bs-target="#edit_Position"><i class="bx bxs-edit"></i></button>
          <button class="btn btn-danger btnDeletePosition" idPosition="'.$value["id"].'"><i class="bx bxs-trash"></i></button>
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
        <div class="modal fade" id="AddPosition" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
											<div class="modal-dialog">
												<div class="modal-content">
												<form role="form" method="post" enctype="multipart/form-data">
													<div class="modal-header">
														<h5 class="modal-title" id="AddPosition">Add Position</h5>
														<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
													</div>
													<div class="modal-body">
                                                    <div class="mb-3">
													<label for="input25" class="form-label">*Position Name</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bxs-purchase-tag-alt'></i></span>
													<input type="text" class="form-control" id="newPosition" name="newPosition" placeholder="Enter Position Name" >
												</div>
                               				 </div>
                                                    </div>
													<div class="modal-footer">
														<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
														<button type="submit" class="btn btn-primary">Save changes</button>
													</div>
												</div>
												
												<?php 
          
												$InsertPosition = new positionsController();
												$InsertPosition -> ctrInsertPosition();

												?>
										</fom>
											</div>
										</div>


										  <!-- Modal -->
        <div class="modal fade" id="edit_Position" >
											<div class="modal-dialog">
												<div class="modal-content">
												<form role="form" method="post" enctype="multipart/form-data">
												<div class="modal-header">
														<h5 class="modal-title">Edit Position</h5>
														<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
													</div>
									
													<div class="modal-body">
													<label class="form-label">*Position Name</label>

												
													<div class="input-group">
													<span class="input-group-text"><i class='bx bxs-purchase-tag-alt'></i></span>
													<input type="text" class="form-control" id="editPosition" name="editPosition">
													<input type="hidden" id="id_Position" name="id_Position">
                                                    </div>
													</div>
													<div class="modal-footer">
														<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
														<button type="submit" class="btn btn-warning">Update</button>
													</div>
											</div>

											<?php 
											
											$EditPosition = new positionsController();
											$EditPosition -> ctrUpdatePosition();
											
											?>

										</form>
  
										</div>

										</div>
								


										<?php 
											
											$DeletePosition = new positionsController();
											$DeletePosition -> ctrDeletePosition();
											
											?>
										
								


									



	




									