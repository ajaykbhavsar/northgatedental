<div class="page-contact">
        <div class="container">
            <div class="row">
                <div class="col-md-4">                     
                    <div class="contact-us-content">                        
                        <div class="contactBox address">                               
                                <p>980 Central Park Drive, Unit 2B <br/>
                                    Brampton, ON
                                    L6S 3L7</p>
                        </div>        
                     
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="contact-us-content">     
                    <div class="contactBox phone">                           
                            <p>905-458-4111</p>
                    </div>
                    <div class="contactBox email">                       
                        <p><a href="mailto:info@northgatesmiles.ca">info@northgatesmiles.ca</a></p>
                    </div>
                </div>
                     
                </div>
                <div class="col-md-4">
                    <div class="contact-us-content">     
                       <div class="contactBox workinghours">                      
                        <p>
                            Monday-Friday: 10AM - 7PM <br/>
                            Saturday: 9AM - 7PM<br/>
                            Sunday: Closed</p>
                    </div> 
                </div>
                </div>
            </div>
            <div class="row align-items-center">
                
                <div class="col-md-6">
                    <div class="section-title">                         
                        <h2 class="text-anime-style-2" ><span>Northgate </span>Dental </h2>
                        <p class="wow fadeInUp" >We are always excited to welcome new patients to Northgate Dental and we take great pride in introducing new patients to our office and staff members. We also appreciate your kind referrals of family and friends from Brampton and the surrounding area. you can be assured that we will extend the same comprehensive, caring service to your friends and coworkers that we give you every time you visit. Thank you for your confidence!</p>
                        <p class="wow fadeInUp">We appreciate the loyalty and support of all our existing patients and we vow to continue to pursue excellence in patient-centered care. We encourage you to contact our office today if you have any questions or concerns about our treatments or services. Our commitment to you and your family is to provide comprehensive dentistry and to ensure you are receiving the highest quality oral care in Brampton.</p>
                    </div>
                </div>
                
                <div class="col-lg-6">  
                    <div class="contactformBox">        
                        <h2>Feedback Form</h2>  
                     <?php
                        $flash = '';
                        if (isset($this->session)) {
                            $flash = $this->session->flashdata('message');
                            $flash_type = $this->session->flashdata('message_type');
                        } else {
                            $flash = isset($message) ? $message : '';
                            $flash_type = isset($message_type) ? $message_type : '';
                        }
                        if (!empty($flash)) {
                            $cls = 'alert-info';
                            if (!empty($flash_type)) {
                                if ($flash_type === 'success') $cls = 'alert-success';
                                elseif ($flash_type === 'danger') $cls = 'alert-danger';
                                elseif ($flash_type === 'warning') $cls = 'alert-warning';
                                else $cls = 'alert-info';
                            }
                        ?>
                        <div class="alert <?php echo $cls; ?>">
                            <?php echo $flash; ?>
                        </div>
                        <?php } ?>

                        <? echo form_open('Contactus/sendmail','name="contact_form" id="contact_form" enctype="multipart/form-data" onsubmit="return validatecaptcha(event);"');?>
                        <input type="hidden" id="csrftokan" value="" />
                        <input class="dispnon" name="field_name" type="text">

                        <ul class="row">
                            <li class="col-sm-6">
                                <div class="form-group">
                                    <input type="text" placeholder="First Name*" name="txtfname" maxlength="200"
                                        minlength="2" class="form-control required">
                                    <input type="hidden" name="txtfname_V" value="First Name">
                                </div>
                            </li>
                            <li class="col-sm-6">
                                <div class="form-group">
                                    <input type="text" placeholder="Last Name*" name="txtlname" maxlength="200"
                                        minlength="2" class="form-control required">
                                    <input type="hidden" name="txtlname_V" value="Last Name">
                                </div>
                            </li>

                            <li class="col-sm-6">
                                <div class="form-group">
                                    <input type="text" placeholder="Email*" name="txtemail" maxlength="200"
                                        minlength="2" class="form-control required email">
                                    <input type="hidden" name="txtemail_V" value="Email">
                                </div>
                            </li>
                            <li class="col-sm-6">
                                <div class="form-group">
                                    <input type="text" placeholder="Phone No.*" name="txtphone" maxlength="10"
                                        minlength="10" class="form-control required number">
                                    <input type="hidden" name="txtphone_V" value="Phone">
                                </div>
                            </li>
                             
                             
                            <li class="col-sm-12">
                                <div class="form-group">
                                    <textarea class="form-control" placeholder="Special Instruction" name="txtmessage"
                                        maxlength="500"></textarea>
                                    <input type="hidden" name="txtmessage_V" value="Special Instruction">
                                </div>
                                <input type="hidden" name="recaptchaResponse" id="recaptchaResponse">
                            </li>
                            <li class="col-sm-12">
                                <div class="btnarea">
                                    <input type="hidden" name="heading_V" value="Contact Details">
                                    <input type="hidden" name="footer_V" value="Northgate Dental">
                                    <button type="submit"
                                        class="btn-default btn_1 outline btn btndefault btnsubmit btn-primary  hvr-shutter-out-horizontal">Submit</button>
                                </div>
                            </li>
                            
                        </ul>
                        <?php echo form_close(); ?>
                </div>     
                </div>
                <div class="col-md-12">
                    <div class="googlemaps">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d5765.761604522188!2d-79.720576!3d43.733803!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x882b3d5ebe46109d%3A0xd8bcfb3aaf006fd1!2sNorthGate%20Dental!5e0!3m2!1sen!2sca!4v1728742692341!5m2!1sen!2sca" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
     </div>

         <script>
    jQuery.validator.addMethod("lettersonly", function(value, element) {
        return this.optional(element) || /^[a-z ]+$/i.test(value);
    }, "Letters only please");

    $().ready(function() {
        $("#contact_form").validate({
            rules: {
                txtname: {
                    lettersonly: true
                },
                //txtfname:{lettersonly: true},
                //txtlname_V:{lettersonly: true}
            }
        });
    });
    </script>
    <!-- Google reCAPTCHA v3 -->
    <script src="https://www.google.com/recaptcha/api.js?render=6LfSKiUsAAAAABMk0G2j2tnIfra06qqszr12dKP-"></script>
    <script>
    function validatecaptcha(e) {
        var $form = jQuery('#contact_form');
        // If token already present, allow normal submit (prevents re-entry)
        if (jQuery('#recaptchaResponse').val()) {
            return true;
        }
        // If jQuery Validation plugin exists, ensure the form is valid before requesting token
        if (typeof $form.valid === 'function') {
            if (!$form.valid()) {
                // Let validation messages show and prevent recaptcha/submit
                return false;
            }
        }
        e = e || window.event;
        if (e && e.preventDefault) e.preventDefault();
        grecaptcha.ready(function() {
            grecaptcha.execute('6LfSKiUsAAAAABMk0G2j2tnIfra06qqszr12dKP-', {action: 'contact'}).then(function(token) {
                jQuery('#recaptchaResponse').val(token);
                // submit the form using native submit to avoid triggering handlers again
                try {
                    $form.off('submit');
                } catch (err) {}
                if ($form.length && $form[0].submit) {
                    $form[0].submit();
                } else {
                    $form.submit();
                }
            });
        });
        return false;
    }
    </script>