<div class="container margin_120_95">
            <div class="row justify-content-between">
               
                <div class="col-xl-4 col-lg-5 order-lg-2">
                        <img src="<? echo site_url('assets/images/home_1.jpg')?>" class="img-fluid rounded-img"/>
                </div>
                <div class="col-xl-7 col-lg-7 order-lg-1">
                    <h3 class="mb-3">Book Your Room</h3>
                    <div id="message-contact"></div>
                    <? echo form_open('Reservation/sendmail','name="contact_form" id="contact_form" enctype="multipart/form-data"');?>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="mb-4">
                                    <select class="form-select form-control required" aria-label="Default select example"  name="txtroomtype">
                                        <option value="">Select Room Type</option>
                                        <option value="Suite Room">Suite Room</option>
                                        <option value="Executive Deluxe Room">Executive Deluxe Room</option>
                                        <option value="Superior Room">Superior Room</option>
                                      </select>
                                      <input type="hidden" name="txtroomtype_V" value="Room Type">
                                </div>
                            </div>
                            
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-floating mb-4">
                                   

                                <input type="text" placeholder="First Name*" name="txtfirstname" maxlength="200" minlength="2" class="form-control required">
                                <input type="hidden" name="txtfirstname_V" value="First Name">

                                    <label for="name_contact">Name</label>


                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-floating mb-4">
                                <input type="text" placeholder="Name*" name="txtlastname" maxlength="200" minlength="2" class="form-control required">
                                <input type="hidden" name="txtlastname_V" value="Last Name">
                                    <label for="lastname_contact">Last name</label>
                                </div>
                            </div>
                        </div>
                        <!-- /row -->
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-floating mb-4">
                                <input type="text" placeholder="Email*" name="txtemail" maxlength="200" minlength="2" class="form-control required email">   
                                <input type="hidden" name="txtemail_V" value="Email">
                                    <label for="email_contact">Email</label>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-floating mb-4">
                                <input type="text" placeholder="Phone No.*" name="txtphone" maxlength="10" minlength="10" class="form-control required number">  
                                <input type="hidden" name="txtphone_V" value="Phone">
                                    <label for="phone_contact">Telephone</label>
                                </div>
                            </div>
                        </div>
                        <div class="row"> 
                            <div class="col-sm-6">
                                <div class="form-floating mb-4">
                                <input type="text" placeholder="Address 1 *" name="txtaddress1" class="form-control required ">  
                                <input type="hidden" name="txtaddress1_V" value="Address 1">
                                    <label for="address1">Address 1 </label>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-floating mb-4">
                                <input type="text" placeholder="Address 2 *" name="txtaddress2"  class="form-control required ">  
                                <input type="hidden" name="txtaddress2_V" value="Address 2">
                                    <label for="address2">Address 2</label>
                                </div>
                            </div>
                        </div>
                        <div class="row"> 
                            <div class="col-sm-4">
                                <div class="form-floating mb-4">
                                <input type="text" placeholder="Country*" name="txtcountry" class="form-control required ">  
                                <input type="hidden" name="txtcountry_V" value="Country">
                                    <label for="country">Country </label>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-floating mb-4">
                                <input type="text" placeholder="State*" name="txtstate" class="form-control required ">  
                                <input type="hidden" name="txtstate_V" value="State">
                                    <label for="state">State</label>
                                </div>
                            </div>
                            <div class="col-sm-4"> 
                                <div class="form-floating mb-4">
                                <input type="text" placeholder="State*" name="txtCity" class="form-control required ">  
                                <input type="hidden" name="txtCity_V" value="City">
                                    <label for="city">City</label>
                                </div>
                            </div>
                        </div>
                        <div class="row"> 
                            <div class="col-sm-3">
                                <div class="form-floating mb-s">
                                <input type="text" placeholder="Adult*" name="txtAdult" class="form-control required ">  
                                <input type="hidden" name="txtAdult_V" value="Adult">
                                    <label for="email_contact">Adult </label>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-floating mb-4">
                                <input type="text" placeholder="Childsren*" name="txtChildred" class="form-control required ">  
                                <input type="hidden" name="txtChildred_V" value="Children">
                                    <label for="phone_contact">Childrens</label>
                                </div>
                            </div>
                            <div class="col-sm-3"> 
                                <div class="form-floating mb-4">
                                    <!-- <input class="form-control" type="text"  id="datepicker" name="phone_contact" placeholder="Telephone"> -->
                                    <input type="text" placeholder="Check In*" id="datepicker"  name="txtCheckin" class="form-control required ">  
                                <input type="hidden" name="txtCheckin_V" value="Check In Date">
                                    <label for="phone_contact">Check In Date</label>
                                </div>
                            </div>
                            <div class="col-sm-3"> 
                                <div class="form-floating mb-4">
                                    <!-- <input class="form-control" type="text" id="datepickertwo" name="phone_contact" placeholder="Telephone"> -->
                                    <input type="text" placeholder="Check Out*" id="datepickertwo"  name="txtCheckout" class="form-control required ">  
                                    <input type="hidden" name="txtCheckout_V" value="Check Out Date">
                                    <label for="phone_contact">Check Out Date</label>
                                </div>
                            </div>
                        </div>
                        <!-- /row -->
                        <div class="form-floating mb-4">
                            <!-- <textarea class="form-control" placeholder="Message" id="message_contact" name="message_contact"></textarea> -->
                            <textarea class="form-control" placeholder="Message" name="txtmessage" maxlength="500" ></textarea> 
										<input type="hidden" name="txtmessage_V" value="Message">
                            <label for="message_contact">Message</label>
                        </div>
                    
                        <!-- <p class="mt-3"><input type="submit" value="Submit" class="btn_1 outline" id="submit-contact"></p> -->
                        <input type="hidden" name="heading_V" value="Reservation Details">
										<input type="hidden" name="footer_V" value="Hotel The Sevens">
										<button type="submit" class="btn_1 outline btn btndefault btnsubmit  hvr-shutter-out-horizontal">Submit</button>
                                        <?php echo form_close(); ?>
                </div>
            </div>
            <!-- /row -->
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