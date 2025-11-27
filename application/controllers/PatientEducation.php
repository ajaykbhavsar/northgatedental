<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class PatientEducation extends Front_Controller
{
	function __construct()
    {
        parent::__construct();	
    }

	function index()
	{
		$data['main'] = 'patienteducation';
		$data['websitepagename'] = 'patienteducation';
		$this->load->vars($data);
		$this->load->view('template/innermaster');
	}

	function financing()
	{
		$data['main'] = 'financing';
		$data['websitepagename'] = 'financing';
		$this->load->vars($data);
		$this->load->view('template/innermaster');
	}

	function cdcp()
	{
		$data['main'] = 'cdcp';
		$data['websitepagename'] = 'cdcp';
		$this->load->vars($data);
		$this->load->view('template/innermaster');
	}
	 
}