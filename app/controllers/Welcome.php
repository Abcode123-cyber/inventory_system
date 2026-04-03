<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends MY_Controller {
	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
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
        $this->load->model('welcome_model');
        $this->load->model('members_model');
        $this->load->model('user_model');
        $this->load->model('auth_model');
        $this->load->library('ion_auth');
        $this->load->library('upload');
    }
    
	public function index()
	{
        redirect("student/notification");
		$this->data['error'] = $this->session->flashdata('error');
		$this->data['warning'] = $this->session->flashdata('warning');
		$this->data['message'] = $this->session->flashdata('message');
		$this->data['page_title'] = lang('dashboard');
        $bc = array(array('link' => '#', 'page' => lang('dashboard')));
        $meta = array('page_title' => lang('dashboard'), 'bc' => $bc);
        $rec = $this->site->getMultipleAllRecord('fname', 'DESC', 'users');
        exit(var_dump($rec));
		$this->landing_page_construct('front_end/index', $this->data, $meta);
	}



    function login() {
        $data = array();
        $data['title'] = lang('dashboard');
        // $this->data['page_title'] = lang('dashboard');
        $this->form_validation->set_rules('username', $this->lang->line('username'), 'trim|required');
        $this->form_validation->set_rules('password', $this->lang->line('password'), 'trim|required');
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('sign-in-page', $data);
        } else {
            $login_post = array(
                'phone' => $this->input->post('username'),
                'password' => md5($this->input->post('password'))
            );
            $result = $this->site->getUserLogin($login_post, 'users');
            // exit(var_dump($result));
            
            if ($result) {
                $user_session = array(
                    'user_id' 	=> $result->id,
                    'username' 	=> $result->username,
                    'email' 	=> $result->email,
                    'fname' 	=> $result->fname,
                    'lname' 	=> $result->lname,
                    'password' 	=> $this->input->post('password')
                );
                $this->session->set_userdata('user', $user_session);

                if (isset($_SESSION['redirect_to']))
                    redirect($_SESSION['redirect_to']);
                else
                
			        redirect('meeting/member_card/'.$result->id);
            }
            else {
                $data['error'] = "Invalid Login Details";
                $this->load->view('sign-in-page', $data);
            }
        }
    }   
    
    function logout() {
        $admin_session = $this->session->userdata('admin');
        $users_session = $this->session->userdata('users');

        $this->session->unset_userdata('admin');
        $this->session->unset_userdata('users');
        redirect('welcome/login');
    }
    
	public function signup()
	{
		$this->data['error'] = $this->session->flashdata('error');
		$this->data['warning'] = $this->session->flashdata('warning');
		$this->data['message'] = $this->session->flashdata('message');
		$this->data['page_title'] = lang('dashboard');
        $bc = array(array('link' => '#', 'page' => lang('dashboard')));
        $meta = array('page_title' => lang('dashboard'), 'bc' => $bc);
		$this->page_construct_main('pages/sign-up', $this->data, $meta);
	}

	public function contact()
	{
		$this->data['error'] = $this->session->flashdata('error');
		$this->data['warning'] = $this->session->flashdata('warning');
		$this->data['message'] = $this->session->flashdata('message');
		$this->data['page_title'] = 'Contact Us | '.lang('dashboard');
        $bc = array(array('link' => '#', 'page' => lang('dashboard')));
        $meta = array('page_title' => lang('dashboard'), 'bc' => $bc);
		$this->other_pages('contact', $this->data, $meta);
	}

	public function about()
	{
		$this->data['error'] = $this->session->flashdata('error');
		$this->data['warning'] = $this->session->flashdata('warning');
		$this->data['message'] = $this->session->flashdata('message');
		$this->data['page_title'] = "About Us | ".lang('dashboard');
        $bc = array(array('link' => '#', 'page' => lang('dashboard')));
        $meta = array('page_title' => $this->data['page_title'], 'bc' => $bc);
		$this->page_construct('about', $this->data, $meta);
	}
	
    public function update($member_id = null)
    {
        //validate form input
        $this->form_validation->set_rules('fname', $this->lang->line("fname"), 'required');
        $this->form_validation->set_rules('mname', $this->lang->line("mname"), '');
        $this->form_validation->set_rules('lname', $this->lang->line("lname"), 'required');
        $this->form_validation->set_rules('email', $this->lang->line("email"), '');
        $this->form_validation->set_rules('address', $this->lang->line("address"), '');
                
        if ($this->form_validation->run() == true)
        {
            $member = $this->input->post('member');
            $data = array(
                'fname'         => ucwords(strtolower($this->input->post('fname'))),
                'mname'         => ucwords(strtolower($this->input->post('mname'))),
                'lname'         => ucwords(strtolower($this->input->post('lname'))),
                'member_id'     => $this->input->post('member_id'),
                'gender'        => $this->input->post('gender'),
                'phone'         => $this->input->post('phone'),
                'address'       => $this->input->post('address'),
                'email'         => $this->input->post('email'),
                'nok_name'      => $this->input->post('nok_name'),
                'nok_phone'     => $this->input->post('nok_phone'),
                'nok_address'   => $this->input->post('nok_address'),
                'photo'         => $this->input->post('photo'),
                'zone_id'       => $this->input->post('zone_id'),
                'category'      => $this->input->post('category')
            );
        }
        
        if ($this->form_validation->run() == true && $this->site->updateRecord($data, 'users', 'id', $member))
        { //check to see if we are creating the customer
            //redirect them back to the add customer page
            $user = $this->session->userdata('user');
            $post = $user['post'];
            $this->session->set_flashdata('message', $this->lang->line("member_updated"));
            $meta['category'] = "member";
            exit(var_dump("Hello World"));
            redirect('meeting/member_card/'.$member, 'refresh');
        }
        else
        { //display the create customer form
            //set the flash data error message if there is one
            $data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $meta['member'] = $this->members_model->getMemberByID($member_id);
            $meta['category'] = "member";
            $meta['page_title'] = $this->lang->line("update_member");
            $data['page_title'] = $this->lang->line("update_member");
            $this->page_construct_main('pages/edit-member', $this->data, $meta);
        }
    }
}

