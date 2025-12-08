<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Contactus extends Front_Controller
{
	function __construct()
    {
        parent::__construct();	
        // Ensure session library is available for flash messages
        $this->load->library('session');
    }

	function index()
	{
		$data['main'] = 'contactus';
		$data['websitepagename'] = 'contactus';
		$this->load->vars($data);
		$this->load->view('template/innermaster');
	}

	function sendmail()
{
    // Honeypot check
    if ($this->input->post('field_name') != "") {
        $this->session->set_flashdata('message', 'Invalid submission detected.');
        $this->session->set_flashdata('message_type', 'danger');
        redirect('Contactus');
    }

    // Server-side required fields validation (prevent empty submissions)
    $firstName_check = trim($this->input->post('txtfname'));
    $email_check = trim($this->input->post('txtemail'));
    $phone_check = trim($this->input->post('txtphone'));
    if (empty($firstName_check) || empty($email_check) || empty($phone_check)) {
        $this->session->set_flashdata('message', 'Please fill all required fields (First name, Email, Phone).');
        $this->session->set_flashdata('message_type', 'danger');
        redirect('Contactus');
    }

    // Google reCAPTCHA verification
    $url = "https://www.google.com/recaptcha/api/siteverify";
    $data = [
        'secret' => "6LfSKiUsAAAAAAFMaOUe4x8z_qC7V9_k0N_xHbWx",
        'response' => $this->input->post('recaptchaResponse')
    ];

    $options = [
        'http' => [
            'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
            'method'  => 'POST',
            'content' => http_build_query($data)
        ]
    ];
    $context  = stream_context_create($options);
    $response = file_get_contents($url, false, $context);
    $res = json_decode($response, true);

    // If reCAPTCHA failed
    if (empty($res['success']) || $res['success'] != 1) {
        $this->session->set_flashdata('message', 'Captcha verification failed.');
        $this->session->set_flashdata('message_type', 'danger');
        redirect('Contactus');
    }

    // Optional: check score and action (recaptcha v3)
    $score = isset($res['score']) ? floatval($res['score']) : 0;
    $action = isset($res['action']) ? $res['action'] : '';
    // require action to be 'contact' and score threshold >= 0.5
    if ($action !== 'contact' || $score < 0.5) {
        $this->session->set_flashdata('message', 'Submission looks suspicious. Please try again.');
        $this->session->set_flashdata('message_type', 'warning');
        redirect('Contactus');
    }

    // Collect POST values
    $firstName = ucfirst($this->input->post('txtfname'));
    $lastName  = ucfirst($this->input->post('txtlname'));
    $email     = $this->input->post('txtemail');
    $phone     = $this->input->post('txtphone');
    $message   = $this->input->post('txtmessage');

    // Prepare email
    $name = $firstName . ' ' . $lastName;
    $to = $this->config->item('toemailaddress');
    $subject = "Contact Detail from Website";
    $body = $this->load->view('email_templates/contact', $_POST, true);

    // Send email
    $flag = $this->Utilities_m->sendMail($email, $name, $to, '', $subject, $body, "");

    if ($flag) {
        $this->session->set_flashdata('message', 'Thank you — your message has been sent.');
        $this->session->set_flashdata('message_type', 'success');
        redirect('Contactus');
    } else {
        $this->session->set_flashdata('message', 'There was an error sending your message. Please try again later.');
        $this->session->set_flashdata('message_type', 'danger');
        redirect('Contactus');
    }
}
}
