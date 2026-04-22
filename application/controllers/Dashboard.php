<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        Auth::is_logged_in();
        $this->load->model('Tenant_model');
    }

    public function index()
    {
        $data['stats']  = $this->Tenant_model->get_stats();
        $data['recent'] = $this->Tenant_model->get_recent(5);
        $this->load->view('layout/header', ['title' => 'Dashboard']);
        $this->load->view('dashboard/index', $data);
        $this->load->view('layout/footer');
    }
}
