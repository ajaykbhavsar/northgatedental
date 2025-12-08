<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Reservation extends Front_Controller
{
	function __construct()
    {
        parent::__construct();	
		$this->load->library('session');
    }

	function index()
	{
		$data['main'] = 'reservation';
		$data['websitepagename'] = 'reservation';
		$this->load->vars($data);
		$this->load->view('template/innermaster');
	}

	function sendmail()
	{
		// Server-side required fields
		$email = isset($_POST['email']) ? trim($_POST['email']) : '';
		$name = isset($_POST['name']) ? trim($_POST['name']) : '';
		$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
		if ($email === '' || $name === '' || $phone === '') {
			$this->session->set_flashdata('message', 'Please fill all required fields (Name, Email, Phone).');
			$this->session->set_flashdata('message_type', 'danger');
			redirect('Reservation');
		}

		// Verify Google reCAPTCHA v3
		$token = isset($_POST['recaptchaResponse']) ? $_POST['recaptchaResponse'] : '';
		if (empty($token)) {
			$this->session->set_flashdata('message', 'Captcha token missing.');
			$this->session->set_flashdata('message_type', 'danger');
			redirect('Reservation');
		}

		$verifyUrl = 'https://www.google.com/recaptcha/api/siteverify';
		$verifyData = [
			'secret' => '6LfSKiUsAAAAAAFMaOUe4x8z_qC7V9_k0N_xHbWx',
			'response' => $token
		];
		$options = [
			'http' => [
				'header' => "Content-type: application/x-www-form-urlencoded\r\n",
				'method' => 'POST',
				'content' => http_build_query($verifyData)
			]
		];
		$context = stream_context_create($options);
		$resp = @file_get_contents($verifyUrl, false, $context);
		$res = json_decode($resp, true);
		if (empty($res['success']) || $res['success'] != 1) {
			$this->session->set_flashdata('message', 'Captcha verification failed.');
			$this->session->set_flashdata('message_type', 'danger');
			redirect('Reservation');
		}
		$score = isset($res['score']) ? floatval($res['score']) : 0;
		$action = isset($res['action']) ? $res['action'] : '';
		if ($action !== 'appointment' && $action !== 'contact') {
			$this->session->set_flashdata('message', 'Invalid captcha action.');
			$this->session->set_flashdata('message_type', 'warning');
			redirect('Reservation');
		}
		if ($score < 0.5) {
			$this->session->set_flashdata('message', 'Submission looks suspicious. Please try again.');
			$this->session->set_flashdata('message_type', 'warning');
			redirect('Reservation');
		}

		// Collect and prepare email
		$nameLabel = ucwords($name);
		$from = $email;
		$to = $this->config->item('toemailaddress');
		$cc = '';
		$subject = "Appointment Request from Website";
		$body = $this->load->view('email_templates/contact', $_POST, true);

		$flag = $this->Utilities_m->sendMail($from, $nameLabel, $to, $cc, $subject, $body, "");
		if ($flag) {
			$this->session->set_flashdata('message', 'Thanks for your appointment request. We will get back to you soon.');
			$this->session->set_flashdata('message_type', 'success');
		} else {
			$this->session->set_flashdata('message', 'There was an error sending your request. Please try later.');
			$this->session->set_flashdata('message_type', 'danger');
		}
		redirect('Reservation');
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
