<div class="page-contact">
        <div class="container">
            <div class="row align-items-center">
                 
                 
                <div class="col-lg-12">  
                    <div class="contactformBox bookform">        
                        <h2>Book an appointment</h2>  
                    <?php
                        $flash = '';
                        if (isset($this->session)) {
                            $flash = $this->session->flashdata('message');
                            $flash_type = $this->session->flashdata('message_type');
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
                   <?php echo form_open('Bookappointment/sendmail', 'name="contact_form" id="contact_form" enctype="multipart/form-data" onsubmit="return validatecaptcha(event);"'); ?>
<div class="row">
    <div class="form-group col-md-4 mb-4">
        <input type="text" name="name" class="form-control required" placeholder="Enter Name">
        <input type="hidden" name="name_V" value="Full Name">
    </div>

    <div class="form-group col-md-4 mb-4">
        <input type="email" name="email" class="form-control required email" placeholder="Enter Email">
        <input type="hidden" name="email_V" value="Email">
    </div>

    <div class="form-group col-md-4 mb-4">
        <input type="text" name="phone" class="form-control required number" maxlength="10" minlength="10" placeholder="Phone Number">
        <input type="hidden" name="phone_V" value="Phone Number">
    </div>

    <!-- Time -->
    <div class="form-group col-md-5 mb-4">
        <label class="title">Select Time *</label>
        <ul class="time-select">
            <li><input type="radio" name="time" value="Morning" class="required"> <label>Morning</label></li>
            <li><input type="radio" name="time" value="Afternoon" class="required"> <label>Afternoon</label></li>
            <li><input type="radio" name="time" value="Evening" class="required"> <label>Evening</label></li>
        </ul>
        <input type="hidden" name="time_V" value="Time">
    </div>

    <!-- Day -->
    <div class="form-group col-md-7 mb-4">
        <label class="title">Select Day *</label>
        <ul class="time-select">
            <li><input type="radio" name="days" value="Monday" class="required"> <label>Monday</label></li>
            <li><input type="radio" name="days" value="Tuesday" class="required"> <label>Tuesday</label></li>
            <li><input type="radio" name="days" value="Wednesday" class="required"> <label>Wednesday</label></li>
            <li><input type="radio" name="days" value="Thursday" class="required"> <label>Thursday</label></li>
            <li><input type="radio" name="days" value="Friday" class="required"> <label>Friday</label></li>
            <li><input type="radio" name="days" value="Saturday" class="required"> <label>Saturday</label></li>
        </ul>
        <input type="hidden" name="days_V" value="Day">
    </div>

    <!-- Treatment -->
    <div class="form-group col-md-7 mb-4">
        <label class="title">What treatment interests you? *</label>
        <ul class="time-select">
            <li><input type="checkbox" name="treatment[]" value="Check up/Cleaning" class="required"> <label>Check up/Cleaning</label></li>
            <li><input type="checkbox" name="treatment[]" value="Dental Implants" class="required"> <label>Dental Implants</label></li>
            <li><input type="checkbox" name="treatment[]" value="Fillings" class="required"> <label>Fillings</label></li>
            <li><input type="checkbox" name="treatment[]" value="Laser Dentistry" class="required"> <label>Laser Dentistry</label></li>
            <li><input type="checkbox" name="treatment[]" value="Root Canal" class="required"> <label>Root Canal</label></li>
            <li><input type="checkbox" name="treatment[]" value="Invisalign" class="required"> <label>Invisalign ®</label></li>
            <li><input type="checkbox" name="treatment[]" value="Cosmetic Dentistry" class="required"> <label>Cosmetic Dentistry</label></li>
            <li><input type="checkbox" name="treatment[]" value="Dentures" class="required"> <label>Dentures</label></li>
        </ul>
        <input type="hidden" name="treatment_V" value="Treatment">
    </div>

    <div class="form-group col-md-12 mb-5">
        <textarea name="msg" class="form-control required" rows="5" placeholder="Your Message"></textarea>
        <input type="hidden" name="msg_V" value="Message">
    </div>

    <input type="hidden" name="heading_V" value="Appointment Details">
    <input type="hidden" name="footer_V" value="Northgate Dental">
    <input type="hidden" name="recaptchaResponse" id="recaptchaResponse" value="">

    <div class="col-md-12">
        <button type="submit" class="btn-default btnsubmit hvr-shutter-out-horizontal">Submit</button>
    </div>
</div>
<?php echo form_close(); ?>

                </div>     
                </div>
                
            </div>
        </div>
     </div>

     <script>
        $(document).ready(function () {

    $.validator.addMethod("lettersonly", function (value, element) {
        return this.optional(element) || /^[a-z ]+$/i.test(value);
    }, "Letters only please");

    $("#contact_form").validate({
        rules: {
            name: {
                required: true,
                lettersonly: true
            }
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
            grecaptcha.execute('6LfSKiUsAAAAABMk0G2j2tnIfra06qqszr12dKP-', {action: 'appointment'}).then(function(token) {
                jQuery('#recaptchaResponse').val(token);
                try { $form.off('submit'); } catch(err) {}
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

     