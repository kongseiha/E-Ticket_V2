<!--start page wrapper -->
<div class="page-wrapper">
			<div class="page-content">
			<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="breadcrumb-title pe-3">Home</div>
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">STAFF REPORT</li>
							</ol>
						</nav>
					</div>
					<div class="ms-auto">
						<div class="btn-group">

							
						</div>
					</div>
				</div>
				<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">
                   <div class="col">
					 <div class="card radius-10 border-start border-0 border-4 border-info">
						<div class="card-body">
							<div class="d-flex align-items-center">
								<div>
									<p class="mb-0 text-secondary">TOTAL STAFF</p>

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
				
				  </div>
				 
				 
				
				</div><!--end row-->

				
				<div class="row">
				
				<div class="col-12 col-lg-12">
                      <div class="card radius-6 ">
						<div class="card-header">
							<div class="d-flex align-items-center">
								<div>
									<h6 class="mb-0">List Eticket Report</h6>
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
			
								</tbody>
							
							</table>
							

							  
						  </div>
						
					  </div>
					 
				   </div>
			
				
				
				 
				</div><!--end row-->
				
				</div>
				</div>


		</div>
		<!--end page wrapper -->

		<!-- Eticket Solution Update -->



