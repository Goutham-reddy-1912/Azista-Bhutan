<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('layout/meta');  ?>
	<?php $this->load->view('layout/styles');  ?>
</head>
<body  data-spy="scroll" data-target=".navbar" data-offset="50" onload="myFunction()">
<!-- Page Loading -->    
<div id="loading"></div>
    <!-- Nav Menu  -->
    <div class="">
        <div class="container">
        <!-- navbar-me -->
            <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
                <a class="navbar-brand" href="<?php echo base_url();?>">Navbar</a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav mr-auto scrollpy">
                        <li class="nav-item">
                            <a class="nav-link" name='link' href="#home">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" name='link' href="#aboutus">About Us</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" name='link' href="#blog">Blog</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" name='link' href="#testimonials">Testimonials</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Gallery</a>
                            <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <a class="dropdown-item" href="<?php echo base_url();?>photo-gallery">Photo Gallery</a>
                                <a class="dropdown-item" href="<?php echo base_url();?>video-gallery">Video Gallery</a>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" name='link' href="#faq">FAQs</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" name='link' href="#contactus">Contact Us</a>
                        </li>
                    </ul>
                </div>
            </nav>
    </div>
</div>
    
    
	<section class="image_gallery_section">
			<div class="container">
			<style>
				.tz-gallery .col-md-4{
					padding: 10px !important
				}
				.tz-gallery .col-md-4 img{
					border: 1px solid #ddd;
					padding: 2px !important;
					background-color: #f3d9ed;
					border-radius: 5px;
				}
			</style>
				<div class="row">
					<div class="col-sm-12 col-md-12 col-lg-12">
						<div class="container gallery-container">

							<div class="tz-gallery">

								<div class="row">
									<!-- Images -->
									<div class="col-sm-6 col-md-4">
										<a class="lightbox" href="<?php echo base_url();?>assets/img/thumbnail.jpg">
											<img src="<?php echo base_url();?>assets/img/thumbnail.jpg" alt="thumbnail" title="thumbnail" style="border: 1px solid #ddd; padding: 5px;">
										</a>
									</div>
									<div class="col-sm-6 col-md-4">
										<a class="lightbox" href="<?php echo base_url();?>assets/img/thumbnail.jpg">
											<img src="<?php echo base_url();?>assets/img/thumbnail.jpg" alt="thumbnail" title="thumbnail">
										</a>
									</div>
									<div class="col-sm-6 col-md-4">
										<a class="lightbox" href="<?php echo base_url();?>assets/img/thumbnail.jpg">
											<img src="<?php echo base_url();?>assets/img/thumbnail.jpg" alt="thumbnail" title="thumbnail">
										</a>
									</div>
									<div class="col-sm-6 col-md-4">
										<a class="lightbox" href="<?php echo base_url();?>assets/img/thumbnail.jpg">
											<img src="<?php echo base_url();?>assets/img/thumbnail.jpg" alt="thumbnail" title="thumbnail">
										</a>
									</div>
									<div class="col-sm-6 col-md-4">
										<a class="lightbox" href="<?php echo base_url();?>assets/img/thumbnail.jpg">
											<img src="<?php echo base_url();?>assets/img/thumbnail.jpg" alt="thumbnail" title="thumbnail">
										</a>
									</div>
									<div class="col-sm-6 col-md-4">
										<a class="lightbox" href="<?php echo base_url();?>assets/img/thumbnail.jpg">
											<img src="<?php echo base_url();?>assets/img/thumbnail.jpg" alt="thumbnail" title="thumbnail">
										</a>
									</div>
									<!-- End Images -->
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

    <!-- Footer -->
	<?php $this->load->view('layout/footer');  ?>
    <!-- End Footer -->
    <!-- Copyright -->
    <?php $this->load->view('layout/copyright'); ?>
    <!-- End Copyright -->  
	<!--  JavaScript -->
    <?php $this->load->view('layout/js');  ?>
    <!--  End JavaScript -->
</body>
</html>