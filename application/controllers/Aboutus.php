<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class AboutUs extends Front_Controller
{
	function __construct()
    {
        parent::__construct();	
    }

	function index()
	{
		$data['main'] = 'aboutus';
		$data['websitepagename'] = 'aboutus';
		$this->load->vars($data);
		$this->load->view('template/innermaster');
	}
	function ourteam()
	{
		$data['main'] = 'ourteam';
		$data['websitepagename'] = 'ourteam';
		$this->load->vars($data);
		$this->load->view('template/innermaster');
	}

 
}
