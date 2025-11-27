<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Bookappointment extends Front_Controller
{
	function __construct()
    {
        parent::__construct();	
    }

	function index()
	{
		$data['main'] = 'bookappointment';
		$data['websitepagename'] = 'bookappointment';
		$this->load->vars($data);
		$this->load->view('template/innermaster');
	}

	function sendmail()
	{
		if (isset($_POST['txtemail']) && $_POST['txtemail'] != '') {
			// Handle null or empty values safely
			$firstName = isset($_POST['txtfname']) && !empty($_POST['txtfname']) ? ucfirst($_POST['txtfname']) : 'Unknown';
			$lastName = isset($_POST['txtlname']) && !empty($_POST['txtlname']) ? ucfirst($_POST['txtlname']) : 'Unknown';
			
			$name = $firstName . ' ' . $lastName;
			$from = $_POST['txtemail'];
			$to = $this->config->item('toemailaddress');
			$cc = '';
			$subject = "Contact Detail from Website";
			$body = $this->load->view('email_templates/contact', $_POST, true);
	
			// Debug: Print the email body and stop execution
			echo $body;
			die;
			
			$flag = $this->Utilities_m->sendMail($from, $name, $to, $cc, $subject, $body, "");
			if ($flag == true) {
				$this->session->set_flashdata('message', 'Thanks for your contact. We will get back to you soon.');
				redirect('Contactus', 'refresh');
			} else {
				$this->session->set_flashdata('error', 'Something went wrong. Please try again later!');
				redirect('Contactus', 'refresh');
			}
		}
	}

	// function checkcaptchacode()
	// {	
	// 	$key = substr($this->session->userdata('ResultStr'),0,8);
	// 	$captchacode = $_POST['code'];

	// 	if($captchacode!=$key)
	// 	{ 
	// 		$value= "false";
	// 		echo $value;
	// 	}
	// 	else
	// 	{
	// 		$value= "true";
	// 		echo $value;
	// 	}
	// }
}
