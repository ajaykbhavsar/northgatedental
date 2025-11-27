<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Services extends Front_Controller
{
	function __construct()
    {
        parent::__construct();	
    }

	function index()
	{
		$data['main'] = 'services';
		$data['websitepagename'] = 'services';
		$this->load->vars($data);
		$this->load->view('template/innermaster');
	}

	function comprehensive_dental_checkup_dental_xray()
	{
		$data['main'] = 'comprehensive_dental_checkup_dental_xray';
		$data['websitepagename'] = 'comprehensive_dental_checkup_dental_xray';
		$this->load->vars($data);
		$this->load->view('template/innermaster');
	}

	function tooth_colored_dental_fillings()
	{
		$data['main'] = 'tooth_colored_dental_fillings';
		$data['websitepagename'] = 'tooth_colored_dental_fillings';
		$this->load->vars($data);
		$this->load->view('template/innermaster');
	}

		function crown_and_bridge()
	{
		$data['main'] = 'crown_and_bridge';
		$data['websitepagename'] = 'crown_and_bridge';
		$this->load->vars($data);
		$this->load->view('template/innermaster');
	}

		function dentistry_for_children()
	{
		$data['main'] = 'dentistry_for_children';
		$data['websitepagename'] = 'dentistry_for_children';
		$this->load->vars($data);
		$this->load->view('template/innermaster');
	}

	
		function root_canal_therapy()
	{
		$data['main'] = 'root_canal_therapy';
		$data['websitepagename'] = 'root_canal_therapy';
		$this->load->vars($data);
		$this->load->view('template/innermaster');
	}
	 

	function implants()
	{
		$data['main'] = 'implants';
		$data['websitepagename'] = 'implants';
		$this->load->vars($data);
		$this->load->view('template/innermaster');
	}
	function teethwhitening()
	{
		$data['main'] = 'teeth_whitening';
		$data['websitepagename'] = 'teethwhitening';
		$this->load->vars($data);
		$this->load->view('template/innermaster');
	}
	

	function sedation()
	{
		$data['main'] = 'sedation';
		$data['websitepagename'] = 'sedation';
		$this->load->vars($data);
		$this->load->view('template/innermaster');
	}

	

	function wisdom_teeth_extractions()
	{
		$data['main'] = 'wisdom_teeth_extractions';
		$data['websitepagename'] = 'wisdom_teeth_extractions';
		$this->load->vars($data);
		$this->load->view('template/innermaster');
	}

	function emergencies()
	{
		$data['main'] = 'emergencies';
		$data['websitepagename'] = 'emergencies';
		$this->load->vars($data);
		$this->load->view('template/innermaster');
	}

	function invisalign()
	{
		$data['main'] = 'invisalign';
		$data['websitepagename'] = 'invisalign';
		$this->load->vars($data);
		$this->load->view('template/innermaster');
	}

	function mtm_clear_aligners()
	{
		$data['main'] = 'mtm_clear_aligners';
		$data['websitepagename'] = 'mtm_clear_aligners';
		$this->load->vars($data);
		$this->load->view('template/innermaster');
	}
	 
	function cosmetic_dentistry()
	{
		$data['main'] = 'cosmetic_dentistry';
		$data['websitepagename'] = 'cosmetic_dentistry';
		$this->load->vars($data);
		$this->load->view('template/innermaster');
	}

	function dentures()
	{
		$data['main'] = 'dentures';
		$data['websitepagename'] = 'dentures';
		$this->load->vars($data);
		$this->load->view('template/innermaster');
	}

	
}
