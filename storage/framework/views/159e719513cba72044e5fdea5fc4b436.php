<?php
    $specialityFooterUrl = $defaultSpecialityUrl ?? route('Specialities.index', [], false);
  ?>
<footer class="tj-footer-section footer-1 section-gap-x">
    <div class="footer-main-area">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-12 footer-top kpu-footer-top">
                    <div class="footer-widget">
                        <div class="sub-form-container">
                            <div class="cta-area kpu-footer-callback">
                                <div class="cta-content">
                                    <div class="cta-texts">
                                        <h2 class="title">Request a callback</h2>
                                        <h4 class="sub-title">
                                            Could not find what you are looking for?
                                        </h4>
                                    </div>
                                    <div class="contact-form">
                                        <form id="contact-form">
                                            <div class="row footer-callback-form">
                                                <div class="col-lg-4 col-sm-6">
                                                    <div class="form-input">
                                                        <input id="footer-callback-name" type="text" name="cfName" placeholder=" " />
                                                        <label class="cf-label" for="footer-callback-name">Full Name <span>*</span></label>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-sm-6">
                                                    <div class="form-input">
                                                        <input id="footer-callback-phone" type="tel" name="cfPhone" placeholder=" " />
                                                        <label class="cf-label" for="footer-callback-phone">Phone number <span>*</span></label>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-sm-12">
                                                    <div class="submit-btn">
                                                        <button class="tj-primary-btn ftr-form" type="submit">
                                                            <span class="btn-text"><span>Request Call Back</span></span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
								
								<div class='cta-img'>
								<a href="<?php echo e(url('/home')); ?>">
                                    <img src="<?php echo e(asset('assets/images/logos/kpu-logo-white-latest.png')); ?>" alt="KPU Hospital" />
                                </a>
								</div>
                            </div>
                        </div>
                    </div>
                </div>
				
				<div class='footer-tob-bar'>
				
				<div class="footer-logo">
                                <a href="<?php echo e(url('/home')); ?>">
                                    <img src="<?php echo e(asset('assets/images/logos/kpu-logo-white-latest.png')); ?>" alt="KPU Hospital" />
                                </a>
                            </div>
							
							<div class='cntct-numbers'>
							   <div class='emergency-number'>
							   <h4 class='title'>Emergency</h4>
							   <p class='em-nmbr'>+1 453 456-7890</p>
							   </div>
							   <div class='ambulance-number'>
							   <h4 class='title'>Ambulance</h4>
							   <p class='em-nmbr'>+1 453 456-7890</p>
							   </div>
							</div>
				
				</div>

                <div class="footer-bottom kpu-footer-columns">

                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="footer-widget widget-nav-menu wow fadeInUp" data-wow-delay=".3s">
                            
                            <div class="footer-text">
                                <h5 class="title">Address</h5>
                                <p>Kpu Hospital</p>
                                <p>Palakkad</p>
                                <p>Kerala.India</p>
                            </div>
                            <div class="footer-text">
                                <h5 class="title">Contact</h5>
                                <p>0484 359 2320/ 700</p>
                            </div>
                            <div class="footer-text">
                                <h5 class="title">Email</h5>
                                <p>info@kpuhospital.com</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="footer-widget widget-nav-menu wow fadeInUp" data-wow-delay=".3s">
                            <h5 class="title">Services</h5>
                            <ul>
                                <li><a href="#">Customer Experience</a></li>
                                <li><a href="#">Training Programs</a></li>
                                <li><a href="#">Business Strategy</a></li>
                                <li><a href="#">Training Program</a></li>
                                <li><a href="#">ESG Consulting</a></li>
                                <li><a href="#">Development Hub</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-2 col-lg-4 col-md-6">
                        <div class="footer-widget widget-nav-menu wow fadeInUp" data-wow-delay=".5s">
                            <h5 class="title">Resources</h5>
                            <ul>
                                <li><a href="<?php echo e(route('ambulance.index')); ?>">ambulance</a></li>
                                <li><a href="<?php echo e(route('blood_bank.index')); ?>">blood bank</a></li>
                                <li><a href="<?php echo e(route('directors.index')); ?>">directors</a></li>
                                <li><a href="<?php echo e(url('doctors')); ?>">doctors</a></li>
                                <li>
                                    <a href="<?php echo e(route('health_packages.index')); ?>">health packages</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-2 col-lg-4 col-md-6">
                        <div class="footer-widget widget-nav-menu wow fadeInUp" data-wow-delay=".5s">
                            <h5 class="title">Resources</h5>
                            <ul>
                                <li><a href="<?php echo e(route('icu.index')); ?>">Icu</a></li>
                                <li>
                                    <a href="<?php echo e(route('hospital-international.index')); ?>">Hospital International</a>
                                </li>
                                <li><a href="<?php echo e(route('hospital-ot.index')); ?>">Ot</a></li>
                                <li>
                                    <a href="<?php echo e(route('hospital-testing.index')); ?>">Hospital Testing </a>
                                </li>
                                <li><a href="<?php echo e(route('insurance.index')); ?>">Insurance</a></li>
                                <li><a href="<?php echo e(route('medical-turism.index')); ?>">Medical Tourism</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-2 col-lg-4 col-md-6">
                        <div class="footer-widget widget-nav-menu wow fadeInUp" data-wow-delay=".5s">
                            <h5 class="title">Resources</h5>
                            <ul>
                                <li><a href="<?php echo e(route('pharmacy.index')); ?>">Pharmacy</a></li>
                                <li><a href="<?php echo e(route('rehab.index')); ?>">Rehabilitation</a></li>
                                <li><a href="<?php echo e(route('career.index')); ?>">Careers</a></li>
                                <li><a href="<?php echo e(route('second_opinion.index')); ?>">Second Opinion</a></li>
                                <li><a href="<?php echo e($specialityFooterUrl); ?>">Speciality</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <div class="tj-copyright-area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="copyright-content-area">
                        <div class="social-links">
                            <ul>
                                <li>
                                    <a href="https://www.facebook.com/" target="_blank"><i
                                            class="fa-brands fa-facebook-f"></i></a>
                                </li>
                                <li>
                                    <a href="https://www.instagram.com/" target="_blank"><i
                                            class="fa-brands fa-instagram"></i></a>
                                </li>
                                <li>
                                    <a href="https://x.com/" target="_blank"><i class="fa-brands fa-x-twitter"></i></a>
                                </li>
                                <li>
                                    <a href="https://www.linkedin.com/" target="_blank"><i
                                            class="fa-brands fa-linkedin-in"></i></a>
                                </li>
                            </ul>
                        </div>
                        <div class="social-links">
                            <p class="copy-right-text">Copyright 2026 KPU Hospital All Rights Reserved</p>
                        </div>
                        <div class="social-links">
                            <p class="emergency-numbr">Emergency : <span>+1 453 456-7890</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/frondend/footer.blade.php ENDPATH**/ ?>