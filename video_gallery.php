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
    
	<section class="video_gallery_section">
			<div class="container">
				<div class="row">
				
					<div class="col-sm-4">				
						<div class="video-block">
							<div class="thumbnail-block">
								<a data-toggle="modal" data-target="#myModal1"> 
									<img src="<?php echo base_url();?>assets/img/thumbnail.jpg" alt="thumbnail">
									<div class="overlap">
										<img src="http://jakura.in/demo1/assets/img/icon-play-circle.svg" alt="icon-play-circle">
									</div>
								</a>
							</div>
								<small class="b_dte">16. May. 2021</small>
								<span>What makes Defend99 Special?</span>
							<!-- Modal -->
							<div class="modal fade" id="myModal1" role="dialog" style="display: none;" aria-hidden="true">
									<div class="modal-dialog modal-md">
									<div class="modal-content">									
										<div class="modal-body modal-video-body">
											<video id="Video_1" width="560" height="315" controls="">/
											  <source src="https://www.w3schools.com/html/movie.mp4" type="video/mp4">
											  Your browser does not support the video tag.
											</video>
										</div>
									</div>
								</div>
							</div>					
						</div>
					</div>
					
					<div class="col-sm-4">				
						<div class="video-block">
							<div class="thumbnail-block">
								<a data-toggle="modal" data-target="#myModal2"> 
									<img src="<?php echo base_url();?>assets/img/thumbnail.jpg" alt="thumbnail">
									<div class="overlap">
										<img src="http://jakura.in/demo1/assets/img/icon-play-circle.svg" alt="icon-play-circle">
									</div>
								</a>
							</div>
								<small class="b_dte">11. Apr. 2021</small>
								<span>Where can you use Defend99?</span>					
							<!-- Modal -->
							<div class="modal fade" id="myModal2" role="dialog" style="display: none;" aria-hidden="true">
								<div class="modal-dialog modal-md">
									<div class="modal-content">									
										<div class="modal-body modal-video-body">										
											<iframe id="Video_2" width="560" height="315" src="https://www.youtube.com/embed/Ynuz1UGPoTg" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen=""></iframe>
										</div>
									</div>
								</div>
							</div>					
						</div>
					</div>
					
					<div class="col-sm-4">				
						<div class="video-block">
							<div class="thumbnail-block">
								<a data-toggle="modal" data-target="#myModal3"> 
									<img src="<?php echo base_url();?>assets/img/thumbnail.jpg" alt="thumbnail">
									<div class="overlap">
										<img src="http://jakura.in/demo1/assets/img/icon-play-circle.svg" alt="icon-play-circle">
									</div>
								</a>
							</div>
								<small class="b_dte">10. Apr. 2021</small>
								<span>How to use Defend99?</span>				
							<!-- Modal -->
							<div class="modal fade" id="myModal3" role="dialog" style="display: none;" aria-hidden="true">
								<div class="modal-dialog modal-md">
									<div class="modal-content">
										<div class="modal-body modal-video-body">										
											<iframe id="Video_3" width="560" height="315" src="https://www.youtube.com/embed/Ynuz1UGPoTg" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen=""></iframe>
										</div>									
									</div>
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
	<script>
		$(document).ready(function() {    
            var url = $("#Video_1").attr('src');			 
            $("#myModal1").on('hide.bs.modal', function(){
                $("#Video_1").attr('src', '');
            });
            $("#myModal1").on('show.bs.modal', function(){
                $("#Video_1").attr('src', url);
            });
            
            var url2 = $("#Video_2").attr('src');
            $("#myModal2").on('hide.bs.modal', function(){
                $("#Video_2").attr('src', '');
            });
            $("#myModal2").on('show.bs.modal', function(){
                $("#Video_2").attr('src', url2 );
            });
            
            var url3 = $("#Video_3").attr('src');
            $("#myModal3").on('hide.bs.modal', function(){
                $("#Video_3").attr('src', '');
            });
            $("#myModal3").on('show.bs.modal', function(){
                $("#Video_3").attr('src', url3 );
            });
            
              var url4 = $("#Video_4").attr('src');
            $("#myModal4").on('hide.bs.modal', function(){
                $("#Video_4").attr('src', '');
            });
            $("#myModal4").on('show.bs.modal', function(){
                $("#Video_4").attr('src', url4 );
            });
            
             var url5 = $("#Video_5").attr('src');
            $("#myModal5").on('hide.bs.modal', function(){
                $("#Video_5").attr('src', '');
            });
            $("#myModal5").on('show.bs.modal', function(){
                $("#Video_5").attr('src', url5 );
            });
            
             var url6 = $("#Video_6").attr('src');
            $("#myModal6").on('hide.bs.modal', function(){
                $("#Video_6").attr('src', '');
            });
            $("#myModal6").on('show.bs.modal', function(){
                $("#Video_6").attr('src', url6 );
            });
		});
	</script>
</body>
</html>