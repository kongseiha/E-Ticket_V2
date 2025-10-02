
<script>

$(document).ready(function () {
			$("#show_hide_password a").on('click', function (event) {
				event.preventDefault();
				if ($('#show_hide_password input').attr("type") == "text") {
					$('#show_hide_password input').attr('type', 'password');
					$('#show_hide_password i').addClass("bx-hide");
					$('#show_hide_password i').removeClass("bx-show");
				} else if ($('#show_hide_password input').attr("type") == "password") {
					$('#show_hide_password input').attr('type', 'text');
					$('#show_hide_password i').removeClass("bx-hide");
					$('#show_hide_password i').addClass("bx-show");
				}
			});
});
</script>

<div class="section-authentication-cover">
			<div class="">
				<div class="row g-0">

					<div class="col-12 col-xl-7 col-xxl-8 auth-cover-left align-items-center justify-content-center d-none d-xl-flex">

                        <div class="card shadow-none bg-transparent shadow-none rounded-0 mb-0">
							<div class="card-body">
                                 <img src="Views/assets/images/login-images/login-cover.svg" class="img-fluid auth-img-cover-login" width="650" alt=""/>
							</div>
						</div>
						
					</div>

					<div class="col-12 col-xl-5 col-xxl-4 auth-cover-right align-items-center justify-content-center">
						<div class="card rounded-0 m-3 shadow-none bg-transparent mb-0">
							<div class="card-body p-sm-5">
								<div class="">
									<div class="mb-3 text-center">
										<img src="Views/assets/images/log.png" width="100" alt="">
									</div>
									<div class="text-center mb-4">
										<h5 class="">E-TICKET SYSTEM</h5>
										<p class="mb-0">Please log in to your account</p>
									</div>
									<form method="post" class="row g-3">
									<div class="form-body">
										<div class="row g-3">
											<div class="col-12">
												<label  class="form-label">User Name</label>
												<input type="text" class="form-control" name="ingUserName"  placeholder="Enter Your Username">
											</div>
											<div class="col-12">
												<label class="form-label">Password</label>
												<div class="input-group" id="show_hide_password">
													<input type="password" class="form-control border-end-0" name="ingPassword" placeholder="Enter Password"> <a class="input-group-text bg-transparent"><i class="bx bx-hide"></i></a>
												</div>
											</div>
										
											<div class="col-md-6 text-end">	<a href=""></a>
											</div>
											<div class="col-12">
												<div class="d-grid">
													<button type="submit" class="btn btn-primary">Sign in</button>
												</div>
											</div>
											<?php

											$login = new staffsController();
											$login -> ctrLoginUsers();

											?>
												</div>
											
										</form>
									</div>
									<div class="login-separater text-center mb-5"> <span>Welcome Back</span>
									
									<hr>
									</div>
									

								</div>
							</div>
						</div>
					</div>

				</div>
				<!--end row-->
			</div>
		</div>


		