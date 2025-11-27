<header class="main-header">
    <div class="headerTop">
        <div class="container">
            <div class="headerTopcontent">
                <div class="sociallinks">
                    <a href="https://www.facebook.com/northgatedentals" target="_blank">
                        <img src="<? echo site_url('assets/images/facebook.png')?>" />
                    </a>
                    <a href="https://www.instagram.com/northgate__dental" target="_blank">
                        <img src="<? echo site_url('assets/images/instagram.png')?>" />
                    </a>
                    <a href="https://www.tiktok.com/@northgate.dental" target="_blank">
                        <img src="<? echo site_url('assets/images/tik-tok.png')?>" />
                    </a>
                </div>
                <div class="phonebox">
                    <img src="<? echo site_url('assets/images/phone-call.png')?>" /> 905-458-4111
                </div>

            </div>
        </div>
    </div>
    <div class="header-sticky">
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand" href="<?echo site_url('/')?>">
                    <img src="<? echo site_url('assets/images/ngd-logo.png')?>" alt="Logo">
                </a>
                <div class="collapse navbar-collapse main-menu">
                    <div class="nav-menu-wrapper">
                        <ul class="navbar-nav mr-auto" id="menu">
                            <li class="nav-item"><a
                                    class="nav-link <? if($websitepagename=='' || $websitepagename =='index') {?>active <?}?>"
                                    href="<?echo site_url('/')?>">Home</a></li>
                            <li class="nav-item"><a class="nav-link <? if($websitepagename=='aboutus') {?>active <?}?>"
                                    href="<?echo site_url('/Aboutus')?>">About Us</a></li>
                            <li class="nav-item"><a class="nav-link  <? if($websitepagename=='ourteam') {?>active <?}?>"
                                    href="<?echo site_url('/OurTeam')?>">Our Team</a></li>
                            <li class="nav-item"><a
                                    class="nav-link  <? if($websitepagename=='services' || $websitepagename=='implants' || $websitepagename=='teethwhitening' ||  $websitepagename=='sedation'
||  $websitepagename=='wisdom_teeth_extractions' ||  $websitepagename=='emergencies' ||  $websitepagename=='invisalign'  ||  $websitepagename=='mtm_clear_aligners'
||  $websitepagename=='cosmetic_dentistry'||  $websitepagename=='dentures' || $websitepagename=='comprehensive_dental_checkup_dental_xray' || 
 $websitepagename=='tooth_colored_dental_fillings' || $websitepagename=='root_canal_therapy'
 || $websitepagename=='crown_and_bridge'  || $websitepagename=='dentistry_for_children') {?>active <?}?>"
                                    href="<?echo site_url('/Services')?>">Services</a></li>
                            <li class="nav-item"><a
                                    class="nav-link  <? if($websitepagename=='patienteducation') {?>active <?}?>"
                                    href="#">Patient Education</a>
                                <ul class="dropdownmenu">
                                    <li><a href="<?echo site_url('/PatientEducation/cdcp')?>">Canadian Dental Care Plan
                                            (CDCP)</a></li>
                                    <li><a href="<?echo site_url('/PatientEducation/financing')?>">0% Financing &
                                            Payment Plans</a></li>
                                    
                                    <li><a href="<?echo site_url('/PatientEducation')?>">FAQ's</a></li>
                                </ul>
                            </li>
                            <li class="nav-item"><a
                                    class="nav-link  <? if($websitepagename=='contactus') {?>active <?}?>"
                                    href="<?echo site_url('/Contactus')?>">Contact Us</a></li>
                            <li class="nav-item highlighted-menu"><a class="nav-link"
                                    href="<?echo site_url('/Bookappointment')?>">book appointment</a></li>
                        </ul>
                    </div>
                    <div class="header-btn d-inline-flex">
                        <a href="<?echo site_url('/Bookappointment')?>" class="btn-default">book appointment</a>
                    </div>
                </div>
                <div class="navbar-toggle"></div>
            </div>
        </nav>
        <div class="responsive-menu"></div>
    </div>
</header>