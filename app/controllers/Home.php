<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends MY_Controller {
    /**
     * Index Page for this controller.
     *
     * Maps to the following URL
     *      http://example.com/index.php/welcome
     *  - or -
     *      http://example.com/index.php/welcome/index
     *  - or -
     * Since this controller is set as the default controller in
     * config/routes.php, it's displayed at http://example.com/
     *
     * So any other public methods not prefixed with an underscore will
     * map to /index.php/welcome/<method_name>
     * @see https://codeigniter.com/user_guide/general/urls.html
     */

    function __construct() {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('members_model'); 
        $this->load->model('loan_model'); 
        $user = $this->session->userdata('user');
        // if(!$user){
        //     redirect('config/logout');
        // }
    }

    /* All About login starts Here */
    

    public function index()
    {
        $this->data['page_title'] = lang('Home || AGMCSLTD');
        $bc = array(array('link' => '#', 'page' => lang('dashboard')));
        $meta = array('page_title' => lang('Home || AGMCSLTD'), 'bc' => $bc);
        $this->page_construct('landpage/index', $this->data, $meta);
    } 
    public function about()
    {
        $this->data['page_title'] = lang('About || AGMCSLTD');
        $bc = array(array('link' => '#', 'page' => lang('dashboard')));
        $meta = array('page_title' => lang('About || AGMCSLTD'), 'bc' => $bc);
        $this->page_construct('landpage/about', $this->data, $meta);
    }
    public function contact()
    {
        $this->data['page_title'] = lang('Contact || AGMCSLTD');
        $bc = array(array('link' => '#', 'page' => lang('dashboard')));
        $meta = array('page_title' => lang('Contact || AGMCSLTD'), 'bc' => $bc);
        $this->page_construct('landpage/contact', $this->data, $meta);
    }
    public function services()
    {
        $this->data['page_title'] = lang('Services || AGMCSLTD');
        $bc = array(array('link' => '#', 'page' => lang('dashboard')));
        $meta = array('page_title' => lang('Services || AGMCSLTD'), 'bc' => $bc);
        $this->page_construct('landpage/services', $this->data, $meta);
    }
    public function blog()
    {
        $this->data['page_title'] = lang('Blog || AGMCSLTD');
        $bc = array(array('link' => '#', 'page' => lang('dashboard')));
        $meta = array('page_title' => lang('Blog || AGMCSLTD'), 'bc' => $bc);
        $this->page_construct('landpage/blog', $this->data, $meta);
    }  
    public function services_details()
    {
        $this->data['page_title'] = lang('Service details || AGMCSLTD');
        $bc = array(array('link' => '#', 'page' => lang('dashboard')));
        $meta = array('page_title' => lang('dashboard'), 'bc' => $bc);
        $this->page_construct('landpage/services_details', $this->data, $meta);
    } 
    public function blog_details()
    {
        $this->data['page_title'] = lang('Blog details || AGMCSLTD');
        $bc = array(array('link' => '#', 'page' => lang('dashboard')));
        $meta = array('page_title' => lang('Blog details || AGMCSLTD'), 'bc' => $bc);
        $this->page_construct('landpage/blog_details', $this->data, $meta);
    }  
    public function sign_up()
    {
        $this->data['page_title'] = lang('Sign Up || AGMCSLTD');
        $bc = array(array('link' => '#', 'page' => lang('dashboard')));
        $meta = array('page_title' => lang('Sign Up || AGMCSLTD'), 'bc' => $bc);
        $this->ona_page_construct('signup', $this->data, $meta);
    }
    public function sign_in()
    {
        $this->data['page_title'] = lang('Sign In || AGMCSLTD');
        $bc = array(array('link' => '#', 'page' => lang('dashboard')));
        $meta = array('page_title' => lang('Sign In || AGMCSLTD'), 'bc' => $bc);
        $this->ona_page_construct('signin', $this->data, $meta);
    }
    public function payment()
    {
        $this->data['page_title'] = lang('Payment || AGMCSLTD');
        $bc = array(array('link' => '#', 'page' => lang('admin')));
        $meta = array('page_title' => $this->data['page_title'], 'bc' => $bc);
        $this->ona_page_construct('payment', $this->data, $meta);
    }
    public function welcome()
    {
        $user = $this->session->userdata('user');
        //var_dump($user);
         if($user["applicant_id"]){
            //echo $user['applicant_id']; die();
            $app_id = array(
                'applicant_number' => $user['applicant_id']
            );
            $this->data['member'] = $this->site->getSingleAllRecord('all_members', $app_id);
            $this->data['page_title'] = lang('Welcome page || AGMCSLTD');
            $bc = array(array('link' => '#', 'page' => lang('welcome')));
            $meta = array('page_title' => 'Welcome page || AGMCSLTD', 'bc' => $bc);
            $this->ona_page_construct('welcomepage', $this->data, $meta);
            
        }
         else{
             redirect("home/sign_up");
         }
    }
    public function add_member(){
        $this->form_validation->set_rules('val_firstname', $this->lang->line('firstname'), 'required');
        $this->form_validation->set_rules('val_middlename', $this->lang->line('middlename'), 'required');
        $this->form_validation->set_rules('val_lastname', $this->lang->line('lastname'), 'required');
        $this->form_validation->set_rules('val_phone', $this->lang->line('phone'), 'required');
        $this->form_validation->set_rules('val_email', $this->lang->line('email'), 'trim');
        $this->form_validation->set_rules('val_state', $this->lang->line('state'), 'trim|required');

        if ($this->form_validation->run() == TRUE ) {
            $firstname = $this->input->post('val_firstname');
            $lastname = $this->input->post('val_lastname');
            $middlename = $this->input->post('val_middlename');
            $phone = $this->input->post('val_phone');
            $email = $this->input->post('val_email');
            $state = $this->input->post('val_state');
            $numericMonth = date('m');
            $password = md5($lastname);
            $applicant_id = strtoupper(substr($state, 0, 3))."/".$numericMonth."/".$phone;
            $is_submitted = 0;
            $status = 0;
            //var_dump($phone);

            $CreateMember= array(
                'firstname'=> $firstname,
                'lastname' => $lastname,
                'middlename' => $middlename,
                'phone_number' => $phone,
                'email' => $email,
                'state_of_residence' => $state,
                'referral_code' => "ADE098",
                'applicant_number' => $applicant_id,
                'password' => $password,
                'is_submitted' => $is_submitted,
                'status' => $status
            );
            $app_p = array(
                
                'phone_number' => $phone
            );
            $checkNumber = $this->site->getSingleAllRecord('all_members', $app_p);
            if($checkNumber)
            {?>
                <script>
                    alert("The Provided phone number already exist fill with another number");
                    window.location = "https://agmcs.com.ng/home/sign_up";
                </script>
            <?php 
            }
            else{
                $result = $this->site->addRecord($CreateMember, 'all_members');
                if($result){
                    $user_session = array(
                        'applicant_id'  => $applicant_id
                    );
                    
                    $this->session->set_userdata('user', $user_session);
                    $this->session->set_flashdata('message', $this->lang->line("member_created_succesfully"));
                    $user = $this->session->userdata('user');
                    
                    $sms_message = "Dear ".ucwords(strtolower($firstname. " ". $middlename. " ". $lastname))." kindly check your email for verification";
                    //$this->site->sendSMS($sms_message, $phone);
                    $to_email =  strtolower($email);
                    $subject = "AGMCS-LTD <>";
                    $message = "<html><body><p>Dear ".ucwords(strtolower($firstname. " ". $middlename. " ". $lastname))." </p>
                    <p>Your request to apply for application at AGMCS-LMT, have been received. Kindly proceed to our portal to complete your application.</p>
                    <h3> Your Applicant Number: ".$applicant_id."</h3>
                    <p>kindly login to our website with your applicant number and lastname.</p>
                    <p>Click <a href='https://chat.whatsapp.com/IgnO4BhYOBb8mBHXRFnhU8'>here</a> to join our whatsapp group.</p>
                    <p>You may wish to make payment online, click <a href='https://agmcs.com.ng/home/payment'>here</a> to make payment with your valid debit card</p>
                    <p>Thank you</p>
                    <p>Yours faithfully,</p>
                    <p>Signed</p>
                    <p>Ake Joseph Olusiji</p>
                    <p>Registrar</p>
                    <p>AGMCS-LTD Ilorin Kwara State</p></body></html>";
                    $from = "info@ogooluwainvestment.com.ng";
                    $from_name = "AGMCS-LTD";
                    $this->site->send_email($to_email, $subject, $message, $from, $from_name);
                    ?>
                    <script>
                        alert("application submitted successfully.\n check your mail for confirmation and login details");
                        window.location = "https://agmcs.com.ng/home/welcome";
                    </script>
                    <?php
                }
                else{
                    echo "Error in adding member";
                }
            }
           
        }
        else{
            echo (form_error('val_firstname'). form_error('val_lastname'). form_error('val_lastname'). form_error('val_phone'). form_error('val_email'). form_error('val_state'));
        }        
    }    
}