<!DOCTYPE html>
<html lang="en">

<head>
	<?php $this->load->view('layout/meta');  ?>
	<?php $this->load->view('layout/styles');  ?>
</head>

<body id="body" data-spy="scroll" data-target=".navbar" data-offset="50">
	<!-- Page Loading -->
	<div id="loading"></div>

	<!-- Nav Menu  -->
	<?php $this->load->view('layout/nav');  ?>

	<!-- Slider Start -->
	<div class="bann_image">
		<img src="<?php echo base_url();?>assets/img/banner-img.png" alt="Slide 1" class="d-block w-100 carousel-img">
		<div class="carousel-caption">
			<h1 class="main-heading">We Contribute to the Gross National Happiness.</h1>
			<p class="subtitle">By taking care of your health and keeping up your well-being.</p>
		</div>
	</div>
	<!-- <div id="demo" class="carousel slide" data-ride="carousel">
		<ul class="carousel-indicators">
			<li data-target="#demo" data-slide-to="0" class="active"></li>
			<li data-target="#demo" data-slide-to="1"></li>
			<li data-target="#demo" data-slide-to="2"></li>
		</ul>
		<div class="carousel-inner">
			<div class="carousel-item active">
				<img src="<?php echo base_url();?>assets/img/banner-img.png" alt="Slide 1"
					class="d-block w-100 carousel-img">
				<div class="carousel-caption">
					<h1 class="main-heading">We Contribute to the Gross National Happiness.</h1>
					<p class="subtitle">By taking care of your health and keeping up your well-being.</p>
				</div>
			</div>
			<div class="carousel-item">
				<img src="https://www.w3schools.com/bootstrap4/chicago.jpg" alt="Slide 2"
					class="d-block w-100 carousel-img">
				<div class="carousel-caption">
					<h1 class="main-heading">Slide Title 2</h1>
					<p class="subtitle">Slide description for slide 2.</p>
				</div>
			</div>
			<div class="carousel-item">
				<img src="https://www.w3schools.com/bootstrap4/ny.jpg" alt="Slide 3" class="d-block w-100 carousel-img">
				<div class="carousel-caption">
					<h1 class="main-heading">Slide Title 3</h1>
					<p class="subtitle">Slide description for slide 3.</p>
				</div>
			</div>
		</div>
		<a class="carousel-control-prev" href="#demo" data-slide="prev">
			<span class="carousel-control-prev-icon"></span>
		</a>
		<a class="carousel-control-next" href="#demo" data-slide="next">
			<span class="carousel-control-next-icon"></span>
		</a>
	</div> -->


	<!-- Video section  -->
	<section class="video_section" id="videossec">
		<div class="container">
			<div class="row">
				<div class="col-lg-6 col-md-6 col-sm-12">
					<div class="video_img">
						<img src="<?php echo base_url();?>assets/img/video-index.png" alt="">
					</div>
				</div>
				<div class="col-lg-6 col-md-6 col-sm-12">
					<div class="video_right_details">
						<h6 class="video_head_p">Azista Bhutan Healthcare</h6>
						<h4>Contributing to the quality of life</h4>
						<p>ABHL is setting up a full – fledged pharmaceutical plant at Motanga Industrial Park, Samdrup
							Jongkhar to manufacture, package and distribute wide range of prescription medicines under
							the
							brand Azista Bhutan. Such facility would be first of its kind in Bhutan that would
							manufacture,
							package and distribute allopathic drugs.</p>
						<p>Given the rising demand for pharmaceutical products
							both in the local and international markets, and the fact that Bhutan has been importing all
							allopathic drugs from outside, DHI took such initiative not only to curb import but also to
							promote brand Bhutan in a global market through export of locally manufactured quality
							pharmaceutical products. </p>
						<a class="know_more">Know More</a>
					</div>
				</div>
			</div>
		</div>
	</section>


	<!-- Our Vision Mission  -->
	<section class="Our_Vision__mission">
		<div class="container">
			<div class="row">
				<div class="col-lg-6 col-md-6 col-sm-12">
					<div class="Our_vis_mis">
						<h6>Our Vision</h6>
						<h5>To become a global healthcare organization and to be recognized as domestic and
							internationally integrated healthcare and pharmaceutical company through Innovation, Quality
							and Competence.</h5>
						<p class="pb-4 mb-2">To become the leading pharmaceutical player in the industry by assuring
							high quality
							standards and cost effective products at all times. We want to mark our presence in the
							society by creating a portfolio of low cost medicines available to all.</p>
					</div>
					<div class="Our_vis_mis">
						<h6>Our Mission</h6>
						<h5>To uphold our social responsibilities of delivering the highest standard healthcare services
							to all segments of society without compromising on our core values of integrity, good ethics
							and commitment.</h5>
						<p>To become a globally acclaimed pharmaceutical company through development and introduction of
							wide portfolio of Pharmaceutical.</p>
					</div>
				</div>
				<div class="col-lg-6 col-md-6 col-sm-12">
					<div class="our_vision_mission">
						<img src="<?php echo base_url();?>assets/img/our-vis-mis.png" alt="">
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Brand section -->
	<section class="brands_sec p-5">
		<div class="container">
			<div class="brand_info">
				<h6>Brands</h6>
				<h5>Get to know our Brands</h5>
				<p>Azista Industries is a pharmaceutical organization committed to global health. We are one of the top
					players in the manufacturing and bulk supply of cutting-edge, best-in-class, and competitively
					priced
					brands. Our oncology brands are listed here for the easy emphasis of our clients and customers. We
					will
					keep adding more brands that treat various types of cancers to this page over time.</p>
			</div>
			<div class="row">
				<div class="card">
					<div class="card-body">
						<a href="#">
							<h5>Ositab</h5>
							<img src="<?php echo base_url();?>assets/img/brand-1.png" alt="" class="float-right">
						</a>
					</div>
				</div>
				<div class="card">
					<div class="card-body">
						<a href="#">
							<h5>Palbib</h5>
							<img src="<?php echo base_url();?>assets/img/brand-2.png" alt="">
						</a>
					</div>
				</div>
				<div class="card">
					<div class="card-body">
						<a href="#">
							<h5>Letero</h5>
							<img src="<?php echo base_url();?>assets/img/brand-3.png" alt="">
						</a>
					</div>
				</div>
				<div class="card">
					<div class="card-body">
						<a href="#">
							<h5>Imatero</h5>
							<img src="<?php echo base_url();?>assets/img/brand-4.png" alt="">
						</a>
					</div>
				</div>
				<div class="card">
					<div class="card-body">
						<a href="#">
							<h5>Lynide</h5>
							<img src="<?php echo base_url();?>assets/img/brand-5.png" alt="">
						</a>
					</div>
				</div>
				<div class="card">
					<div class="card-body">
						<a href="#">
							<h5>Tamtero</h5>
							<img src="<?php echo base_url();?>assets/img/brand-6.png" alt="">
						</a>
					</div>
				</div>
				<div class="card">
					<div class="card-body">
						<a href="#">
							<h5>Anatero</h5>
							<img src="<?php echo base_url();?>assets/img/brand-7.png" alt="">
						</a>
					</div>
				</div>
				<div class="card">
					<div class="card-body">
						<a href="#">
							<h5>Dyronib</h5>
							<img src="<?php echo base_url();?>assets/img/brand-8.png" alt="">
						</a>
					</div>
				</div>
			</div>
			<div class="view_all"><a href="#">View All</a></div>
		</div>
	</section>

	<!-- News section -->
	<section class="news_sec p-5">
		<div class="container">
			<div class="news_info text-center px-5">
				<h6>News</h6>
				<h5 class="py-5">Our newest offerings and capabilities. Recent investments in our facilities, new and
					expanded
					services and expertise.</h5>
			</div>
			<div class="row">
				<div class="col-lg-4 col-md-4 col-sm-6">
					<div class="news">
						<a href="#">
							<img src="<?php echo base_url();?>assets/img/news-1.png" alt="" class="w-100">
							<p>13 June, 2024</p>
							<h5>Transforming Bhutan’s Healthcare Azista Bhutan Healthcare Limited Leads the
								Charge Thimphu, Bhutan
						</a>
						</a>
					</div>
				</div>
				<div class="col-lg-4 col-md-4 col-sm-6">
					<div class="news">
						<a href="#">
							<img src="<?php echo base_url();?>assets/img/news-2.png" alt="" class="w-100">
							<p>24 February, 2024</p>
							<h5>Team Blood Donation Drive</h5>
						</a>
					</div>
				</div>
				<div class="col-lg-4 col-md-4 col-sm-6">
					<div class="news">
						<a href="#">
							<img src="<?php echo base_url();?>assets/img/news-3.png" alt="" class="w-100">
							<p>26 January, 2024</p>
							<h5>Adding Another Success Story with BFDA's GMP Renewal!</h5>
						</a>
					</div>
				</div>
			</div>
		</div>
		<div class="view_all"><a href="#">View All</a></div>
		</div>
	</section>

	<!-- Blogs section -->
	<section class="blog_sec">
		<div class="container">
			<div class="blog_info text-center px-5">
				<h6>Blog</h6>
				<h5 class="py-5">Discover our innovative solutions driving advancements in pharmaceutical research and
					patient care.</h5>
			</div>
			<div class="row">
				<div class="col-lg-4 col-md-4 col-sm-6">
					<div class="blog">
						<a href="#">
							<img src="<?php echo base_url();?>assets/img/blog-1.png" alt="" class="w-100">
							<h5>Clean Living for a Healthy Future: Azista Bhutan Healthcare's Approach to Cancer
								Prevention</h5>
							<h6>Bhutan, nestled in the majestic Himalayas, is a country renowned for its breathtaking...
							</h6>
							<p>26 June, 2024</p>
						</a>
					</div>
				</div>
				<div class="col-lg-4 col-md-4 col-sm-6">
					<div class="blog">
						<a href="#">
							<img src="<?php echo base_url();?>assets/img/blog-2.png" alt="" class="w-100">
							<h5>Nature's Healing Touch: Complementary Therapies for Cancer Patients.</h5>
							<h6>A cancer diagnosis can be overwhelming, and the focus often falls on traditional...</h6>
							<p>13 June, 2024</p>
						</a>
					</div>
				</div>
				<div class="col-lg-4 col-md-4 col-sm-6">
					<div class="blog">
						<a href="#">
							<img src="<?php echo base_url();?>assets/img/blog-3.png" alt="" class="w-100">
							<h5>Understanding Cancer Staging: A Vital Guide to Treatment Planning.</h5>
							<h6>Understanding Cancer Staging: A Vital Guide to Treatment Planning....</h6>
							<p>30 September, 2024</p>
						</a>
					</div>
				</div>
			</div>
		</div>
		<div class="view_all"><a href="#">View All</a></div>
		</div>
	</section>

	<!-- Careers section  -->
	<section class="careers">
		<div class="back_img">
			<img src="<?php echo base_url();?>assets/img/careers-img.png" alt="">
		</div>
		<div class="container">
			<div class="row">

				<div class="col-10">
					<div class="col-lg-8">
						<div class="careers_cont">
							<p>Careers</p>
							<h1>Jobs that make the world a better place</h1>
							<a href="#">Explore Careers</a>
						</div>
					</div>
					<div class="col-lg-6"></div>
				</div>
			</div>
		</div>
	</section>




	<!-- Blog -->
	<!-- <section class="pt-50 pb-50" id="blog">
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<h1 class="animate__zoomIn duration-2">Blog</h1>
					<div id="blog-slider" class="owl-carousel">
						<div class="post">
							<div class="post-img">
								<a href="#"><img
										src="https://img.freepik.com/free-vector/web-search-concept_52683-63900.jpg?size=626&ext=jpg"
										alt=""></a>
							</div>
							<div>
								<h3><a href="#">Latest News Post</a></h3>
								<p>
									Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec nec elementum mauris.
									Praesent vehicula gravida dolor, ac efficitur sem sagittis.
								</p>
								<a href="#">read more</a>
							</div>
						</div>

						<div class="post">
							<div class="post-img">
								<a href="#"><img
										src="https://img.freepik.com/free-vector/web-search-concept_52683-63900.jpg?size=626&ext=jpg"
										alt=""></a>
							</div>
							<div>
								<h3><a href="#">Latest News Post</a></h3>
								<p>
									Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec nec elementum mauris.
									Praesent vehicula gravida dolor, ac efficitur sem sagittis.
								</p>
								<a href="#">read more</a>
							</div>
						</div>

						<div class="post">
							<div class="post-img">
								<a href="#"><img
										src="https://img.freepik.com/free-vector/web-search-concept_52683-63900.jpg?size=626&ext=jpg"
										alt=""></a>
							</div>
							<div>
								<h3><a href="#">Latest News Post</a></h3>
								<p>
									Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec nec elementum mauris.
									Praesent vehicula gravida dolor, ac efficitur sem sagittis.
								</p>
								<a href="#">read more</a>
							</div>
						</div>

						<div class="post">
							<div class="post-img">
								<a href="#"><img
										src="https://img.freepik.com/free-vector/web-search-concept_52683-63900.jpg?size=626&ext=jpg"
										alt=""></a>
							</div>
							<div>
								<h3><a href="#">Latest News Post</a></h3>
								<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec nec elementum mauris.
									Praesent vehicula gravida dolor, ac efficitur sem sagittis.</p>
								<a href="#">read more</a>
							</div>
						</div>

					</div>
				</div>
			</div>
		</div>
	</section> -->

	<!-- Testimonials -->
	<!-- <section class="testimonials_section pt-50 pb-50" id="testimonials">
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<h1 class="animate__zoomIn duration-2">Testimonials</h1>
				</div>
				<div class="col-md-12">
					<div id="testimonial-slider" class="owl-carousel">
						<div class="testimonial">
							<div class="pic">
								<img src="assets/img/img-1.jpg" alt="">
							</div>
							<p class="description">
								Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut eu dolor eget ante pretium
								commodo. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur
								ridiculus mus. Aenean purus sem, aliquam eget lorem at, efficitur
								mattis risus. Morbi efficitur molestie cursus. Etiam eget sodales lorem. Proin volutpat
								lectus at pulvinar consectetur. Aliquam erat volutpat. Sed.
							</p>

							<h3 class="testimonial-title">
								Williamson
								<small class="post">Web Developer</small>
							</h3>
						</div>
						<div class="testimonial">
							<div class="pic">
								<img src="assets/img/img-1.jpg" alt="">
							</div>
							<p class="description">
								Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut eu dolor eget ante pretium
								commodo. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur
								ridiculus mus. Aenean purus sem, aliquam eget lorem at, efficitur
								mattis risus. Morbi efficitur molestie cursus. Etiam eget sodales lorem. Proin volutpat
								lectus at pulvinar consectetur. Aliquam erat volutpat. Sed.
							</p>

							<h3 class="testimonial-title">
								Williamson
								<small class="post">Web Developer</small>
							</h3>
						</div>
						<div class="testimonial">
							<div class="pic">
								<img src="assets/img/img-1.jpg" alt="">
							</div>
							<p class="description">
								Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut eu dolor eget ante pretium
								commodo. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur
								ridiculus mus. Aenean purus sem, aliquam eget lorem at, efficitur
								mattis risus. Morbi efficitur molestie cursus. Etiam eget sodales lorem. Proin volutpat
								lectus at pulvinar consectetur. Aliquam erat volutpat. Sed.
							</p>

							<h3 class="testimonial-title">
								Williamson
								<small class="post">Web Developer</small>
							</h3>
						</div>
						<div class="testimonial">
							<div class="pic">
								<img src="assets/img/img-2.jpg" alt="">
							</div>
							<p class="description">
								Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut eu dolor eget ante pretium
								commodo. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur
								ridiculus mus. Aenean purus sem, aliquam eget lorem at, efficitur
								mattis risus. Morbi efficitur molestie cursus. Etiam eget sodales lorem. Proin volutpat
								lectus at pulvinar consectetur. Aliquam erat volutpat. Sed.
							</p>
							<h3 class="testimonial-title">
								kristiana
								<small class="post">Web Designer</small>
							</h3>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section> -->

	<!-- FAQs -->
	<!-- <section class="faq_section" id="faq">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-sm-12">
					<h1 class="animate__zoomIn duration-2">FAQ</h1>
					<div id="accordion" class="mt_3em faq">
						<div class="card">
							<div class="card-header" id="qstn-1">
								<h5 class="mb-0 hdng">
									<a class="collapsed" role="button" data-toggle="collapse" href="#collapse-1"
										aria-expanded="true" aria-controls="collapse-2">
										<span>Q</span>How to reset the iconnect password?
									</a>
								</h5>
							</div>
							<div id="collapse-1" class="collapse show" data-parent="#accordion" aria-labelledby="qstn-1"
								style="">
								<div class="card-body">
									<p>Follow these steps to <strong>reset</strong> the new password: </p>
									<ul>
										<li>Click on <strong>Forgot password.</strong></li>
										<li>Enter your employee Id/User Id and click on <strong>verify.</strong></li>
										<li>Confirm your Mobile Number and click on <strong>"Get OTP."</strong></li>
										<li>You will receive an OTP on the registered mobile number</li>
										<li>Enter the OTP and click on <strong>"Reset."</strong></li>
										<li>You will see two tabs, <strong>"Enter Password"</strong> and
											<strong>"Confirm Password."</strong></li>
										<li><strong>Enter</strong> the new password in the "Enter password" and "Confirm
											Password" tabs.</li>
										<li>Confirm the password.</li>
										<li>Your password will be changed, and you will be redirected to the iconnect
											software login page.</li>
										<li>Enter the User id/Employee Id with a new password and login into iconnect.
										</li>
									</ul>
								</div>
							</div>
						</div>
						<div class="card">
							<div class="card-header" id="qstn-1">
								<h5 class="mb-0 hdng">
									<a class="collapsed" role="button" data-toggle="collapse" href="#collapse-2"
										aria-expanded="false" aria-controls="collapse-2">
										<span>Q</span>How to apply for Casual/Sick Leave/Loss of Pay/Work from Home?
									</a>
								</h5>
							</div>
							<div id="collapse-2" class="collapse" data-parent="#accordion" aria-labelledby="qstn-1">
								<div class="card-body">
									<ul>
										<li>Step 1: Go to the iconnect login page</li>
										<li>Step 2: Login using User Id/Employee Id and Password.</li>
										<li>Step 3: Select the 4th display box with the name - <strong>"Leave and
												Attendance Monitoring".</strong></li>
										<li>Step 4. Select the first option <strong>"Apply for Leave".</strong></li>
										<li>Step 5: A page will display options to apply all types of leaves and work
											from home.</li>
										<li>Step 6: Go to the option <strong>"Select Leave category"</strong> and click
											on the drop-down box opposite to it.
										</li>
										<li>You will find all the categories of leave.</li>
										<li>Step 7: Select your leave category or the Work from home option.</li>
										<li>Step 8: Enter the <strong>"From date to To date"</strong> </li>
										<li>Step 9: Verify the name of your reporting manager in the tab.</li>
										<li>Step 10: Write the reason for Leave in the dialogue box of <strong>"Reason
												for Leave".</strong></li>
										<li>Step 11: Click on the option <strong>"send"</strong> button.</li>
										<li>Step 12: Your request will be directly processed to your manager.
										</li>
										<li>If you are applying for a <strong>Half-day leave:</strong></li>
										<li>Step 13. Select the <strong>leave category</strong>, Enter the <strong>"From
												date to To date"</strong></li>
										<li>Step 14. <strong>Tick</strong> the Yes icon written opposite to Half day
											leave.</li>
										<li>Step 15. Click on <strong>send</strong> button.</li>
										<li>Your request will automatically be processed to your reporting manager.</li>
										<li>Click on the <strong>cross "X" button</strong> on the display page to go
											back to the dashboard.</li>
									</ul>
								</div>
							</div>
						</div>
						<div class="card">
							<div class="card-header" id="qstn-1">
								<h5 class="mb-0 hdng">
									<a class="collapsed" role="button" data-toggle="collapse" href="#collapse-3"
										aria-expanded="false" aria-controls="collapse-2">
										<span>Q</span>How to check for Jobs in Hetero HealthCare?
									</a>
								</h5>
							</div>
							<div id="collapse-3" class="collapse" data-parent="#accordion" aria-labelledby="qstn-1">
								<div class="card-body">
									<ul>
										<li>Open the <strong>iconnect login page.</strong></li>
										<li>Login using the <strong>Employee Id/User Id and password.</strong></li>
										<li>You will see the <strong>"Dashboard page".</strong></li>
										<li>You will see an <strong>index</strong> of pages on the left side.</li>
										<li>Click on <strong>Careers</strong> option.</li>
										<li>You will find the <strong>information</strong> about:
											<ul>
												<li>list of vacancies </li>
												<li>product description, </li>
												<li>number of vacancies</li>
												<li>required qualifications,</li>
												<li>Required skills, educational experience, and contact person details,
												</li>
											</ul>
										</li>
										<li>Job seekers can <strong>directly apply</strong> to email id of the contact
											person.</li>
									</ul>
								</div>
							</div>
						</div>
						<div class="card">
							<div class="card-header" id="qstn-1">
								<h5 class="mb-0 hdng">
									<a class="collapsed" role="button" data-toggle="collapse" href="#collapse-4"
										aria-expanded="false" aria-controls="collapse-2">
										<span>Q</span>Can we apply for TDS in iconnect? How do we apply?
									</a>
								</h5>
							</div>
							<div id="collapse-4" class="collapse" data-parent="#accordion" aria-labelledby="qstn-1">
								<div class="card-body">
									<p>Yes, you can apply the Provisional Income Tax Declaration Form in iconnect.</p>
									<p>Steps to apply the TDS form</p>
									<ul>
										<li>Step 1: Open the <strong>iconnect login</strong> page</li>
										<li>Step 2: Login using the Employee Id/User Id and password.</li>
										<li>Step 3: You will see the <strong>"Dashboard page"</strong>.</li>
										<li>Step 4: You will see <strong>an index of pages</strong> on the left side.
										</li>
										<li>Step 5: Click on <strong>TDS Declaration</strong> option.</li>
										<li>Step 6: Enter your <strong>personal information:</strong>
											<ul>
												<li>Employee ID, Name, Designation, Department, Address, Contact,
													Region, Age, and Pan number.</li>
												<li>As soon as you enter the details the fields below unfreeze for
													further information.</li>
											</ul>
										</li>
										<li>Step 7: Enter the required information and <strong>tick the declaration
												form</strong> at the bottom.</li>
										<li>Step 8: To edit the whole information on the page, click on
											<strong>reset</strong>.</li>
										<li>Step 9: Confirm the entered information is rite and clear, <strong>print the
												form</strong> before you click submit to provide the duly signed copy to
											HR Department.</li>
										<li>Step 9: Click on <strong>submit</strong>.</li>
									</ul>
									<p>Your TDS form will be submitted successfully to the concerned department.</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section> -->

	<!-- Modal -->
	<?php $this->load->view('layout/modal');  ?>

	<!-- Footer -->
	<?php $this->load->view('layout/footer');  ?>

	<!-- Copyright -->
	<?php $this->load->view('layout/copyright'); ?>

	<!--  JavaScript -->
	<?php $this->load->view('layout/js');  ?>
	<?php if(DisclaimerPopUp == 'True'){ $this->load->view('layout/disclaimerhomepage'); }?>
	<?php if(Popbox == 'True'){ $this->load->view('layout/popbox'); }?>
	<?php if(OnLoadModal == 'True'){ $this->load->view('layout/onloadmodal'); }?>
</body>

</html>