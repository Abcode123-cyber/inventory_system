<?php defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {

    function __construct() {
        parent::__construct();
        $this->data['assets'] = base_url() . 'assets/';
    }   

    function page_construct($page, $data = array(), $meta = array()) {
        if(empty($meta)) { $meta['page_title'] = $data['page_title']; }
        $meta['message'] = isset($data['message']) ? $data['message'] : $this->session->flashdata('message');
        $meta['error'] = isset($data['error']) ? $data['error'] : $this->session->flashdata('error');
        $meta['warning'] = isset($data['warning']) ? $data['warning'] : $this->session->flashdata('warning');
        $meta['ip_address'] = $this->input->ip_address();
        $meta['assets'] = $data['assets'];
        $this->load->view('design_blocks/header', $meta);
        $this->load->view($page, $data);
        $this->load->view('design_blocks/footer');
    }

    function admin_page_construct($page, $data = array(), $meta = array()) {
        if(empty($meta)) { $meta['page_title'] = $data['page_title']; }
        $meta['message'] = isset($data['message']) ? $data['message'] : $this->session->flashdata('message');
        $meta['error'] = isset($data['error']) ? $data['error'] : $this->session->flashdata('error');
        $meta['warning'] = isset($data['warning']) ? $data['warning'] : $this->session->flashdata('warning');
        $meta['ip_address'] = $this->input->ip_address();
        $meta['assets'] = $data['assets'];
        $this->load->view('design_blocks/admin/header', $meta);
        $this->load->view('design_blocks/admin/sidebar', $meta);
        $this->load->view($page, $data);
        $this->load->view('design_blocks/admin/footer');
    }

    function superadmin_page_construct($page, $data = array(), $meta = array()) {
        if(empty($meta)) { $meta['page_title'] = $data['page_title']; }
        $meta['message'] = isset($data['message']) ? $data['message'] : $this->session->flashdata('message');
        $meta['error'] = isset($data['error']) ? $data['error'] : $this->session->flashdata('error');
        $meta['warning'] = isset($data['warning']) ? $data['warning'] : $this->session->flashdata('warning');
        $meta['ip_address'] = $this->input->ip_address();
        $meta['assets'] = $data['assets'];
        $this->load->view('design_blocks/admin/header', $meta);
        $this->load->view('design_blocks/admin/admin_sidebar', $meta);
        $this->load->view($page, $data);
        $this->load->view('design_blocks/admin/footer');
    }

    function student_page_construct($page, $data = array(), $meta = array()) {
        if(empty($meta)) { $meta['page_title'] = $data['page_title']; }
        $meta['message'] = isset($data['message']) ? $data['message'] : $this->session->flashdata('message');
        $meta['error'] = isset($data['error']) ? $data['error'] : $this->session->flashdata('error');
        $meta['warning'] = isset($data['warning']) ? $data['warning'] : $this->session->flashdata('warning');
        $meta['ip_address'] = $this->input->ip_address();
        $meta['assets'] = $data['assets'];
        $this->load->view('design_blocks/header', $meta);
        $this->load->view('design_blocks/student-links', $meta);
        $this->load->view($page, $data);
        $this->load->view('design_blocks/footer');
    }    

    // For The Admin Heading
    function ona_page_construct($page, $data = array(), $meta = array()) {
        if(empty($meta)) { $meta['page_title'] = $data['page_title']; }
        $meta['message'] = isset($data['message']) ? $data['message'] : $this->session->flashdata('message');
        $meta['error'] = isset($data['error']) ? $data['error'] : $this->session->flashdata('error');
        $meta['warning'] = isset($data['warning']) ? $data['warning'] : $this->session->flashdata('warning');
        $meta['ip_address'] = $this->input->ip_address();
        $meta['assets'] = $data['assets'];
        $this->load->view('design_blocks/admin/header', $meta);
        $this->load->view($page, $data);
        $this->load->view('design_blocks/admin/footer');
    }
    function applicant_page_construct($page, $data = array(), $meta = array()) {
        if(empty($meta)) { $meta['page_title'] = $data['page_title']; }
        $meta['message'] = isset($data['message']) ? $data['message'] : $this->session->flashdata('message');
        $meta['error'] = isset($data['error']) ? $data['error'] : $this->session->flashdata('error');
        $meta['warning'] = isset($data['warning']) ? $data['warning'] : $this->session->flashdata('warning');
        $meta['ip_address'] = $this->input->ip_address();
        $meta['assets'] = $data['assets'];
        $this->load->view('design_blocks/admin/header', $meta);
        $this->load->view('design_blocks/admin/sidebar', $meta);
        $this->load->view($page, $data);
    }
     
}
