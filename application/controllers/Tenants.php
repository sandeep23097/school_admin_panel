<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tenants extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        Auth::is_logged_in();
        $this->load->model('Tenant_model');
        $this->load->library('Provisioner');
    }

    public function index()
    {
        $data['tenants'] = $this->Tenant_model->get_all();
        $this->load->view('layout/header', ['title' => 'Tenants']);
        $this->load->view('tenants/index', $data);
        $this->load->view('layout/footer');
    }

    public function create()
    {
        if ($this->input->post()) {
            $this->_set_create_rules();

            if ($this->form_validation->run()) {
                $subdomain = $this->input->post('subdomain', TRUE);
                $data = [
                    'name'          => $this->input->post('name', TRUE),
                    'subdomain'     => $subdomain,
                    'db_name'       => 'db_' . $subdomain,
                    'db_user'       => $subdomain . '_user',
                    'db_pass'       => bin2hex(random_bytes(16)),
                    'contact_name'  => $this->input->post('contact_name', TRUE),
                    'contact_email' => $this->input->post('contact_email', TRUE),
                    'contact_phone' => $this->input->post('contact_phone', TRUE),
                    'plan'          => $this->input->post('plan', TRUE),
                    'notes'         => $this->input->post('notes', TRUE),
                    'status'        => 'active',
                    'provisioned'   => 0,
                ];

                if ($this->Tenant_model->create($data)) {
                    $this->session->set_flashdata('success', 'Tenant "' . $subdomain . '" created. Click Provision to complete server setup.');
                    redirect('tenants');
                } else {
                    $this->session->set_flashdata('error', 'Failed to save tenant record. Please try again.');
                }
            }
        }

        $this->load->view('layout/header', ['title' => 'Add Tenant']);
        $this->load->view('tenants/create');
        $this->load->view('layout/footer');
    }

    public function edit($id)
    {
        $tenant = $this->Tenant_model->get($id);
        if (!$tenant) {
            $this->session->set_flashdata('error', 'Tenant not found.');
            redirect('tenants');
        }

        if ($this->input->post()) {
            $this->_set_edit_rules();

            if ($this->form_validation->run()) {
                $data = [
                    'name'          => $this->input->post('name', TRUE),
                    'contact_name'  => $this->input->post('contact_name', TRUE),
                    'contact_email' => $this->input->post('contact_email', TRUE),
                    'contact_phone' => $this->input->post('contact_phone', TRUE),
                    'plan'          => $this->input->post('plan', TRUE),
                    'notes'         => $this->input->post('notes', TRUE),
                ];

                if ($this->Tenant_model->update($id, $data)) {
                    $this->session->set_flashdata('success', 'Tenant updated successfully.');
                } else {
                    $this->session->set_flashdata('error', 'Failed to update tenant.');
                }
                redirect('tenants');
            }
        }

        $data['tenant'] = $tenant;
        $this->load->view('layout/header', ['title' => 'Edit Tenant']);
        $this->load->view('tenants/edit', $data);
        $this->load->view('layout/footer');
    }

    public function toggle($id)
    {
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404();
        }

        $tenant = $this->Tenant_model->get($id);
        if (!$tenant) {
            $this->session->set_flashdata('error', 'Tenant not found.');
            redirect('tenants');
        }

        $enable = ($tenant->status !== 'active');
        $result = $this->provisioner->toggle($tenant, $enable);
        $new_status = $enable ? 'active' : 'inactive';
        $this->Tenant_model->update($id, ['status' => $new_status]);

        if ($result['success']) {
            $label = $enable ? 'enabled' : 'disabled';
            $this->session->set_flashdata('success', 'Tenant "' . $tenant->subdomain . '" ' . $label . ' successfully.');
        } else {
            $this->session->set_flashdata('error', 'Toggle failed: ' . $result['message']);
        }

        redirect('tenants');
    }

    public function delete($id)
    {
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404();
        }

        $tenant = $this->Tenant_model->get($id);
        if (!$tenant) {
            $this->session->set_flashdata('error', 'Tenant not found.');
            redirect('tenants');
        }

        $result = $this->provisioner->teardown($tenant);
        $this->Tenant_model->delete($id);

        if ($result['success']) {
            $this->session->set_flashdata('success', 'Tenant deleted and server resources removed.');
        } else {
            $this->session->set_flashdata('error', 'Record deleted but server teardown had issues: ' . $result['message']);
        }

        redirect('tenants');
    }

    public function provision($id)
    {
        $tenant = $this->Tenant_model->get($id);
        if (!$tenant) {
            $this->session->set_flashdata('error', 'Tenant not found.');
            redirect('tenants');
        }

        $result = $this->provisioner->setup($tenant);

        if ($result['success']) {
            $this->Tenant_model->update($id, ['provisioned' => 1]);
            $this->session->set_flashdata('success', 'Provisioning complete for "' . $tenant->subdomain . '": ' . $result['message']);
        } else {
            $this->session->set_flashdata('error', 'Provisioning failed: ' . $result['message']);
        }

        redirect('tenants');
    }

    private function _set_create_rules()
    {
        $this->form_validation->set_rules('name', 'School Name', 'required|trim|max_length[255]');
        $this->form_validation->set_rules('subdomain', 'Subdomain',
            'required|trim|min_length[3]|max_length[50]|regex_match[/^[a-z0-9-]+$/]|is_unique[tenants.subdomain]');
        $this->form_validation->set_rules('contact_name', 'Contact Name', 'trim|max_length[255]');
        $this->form_validation->set_rules('contact_email', 'Contact Email', 'trim|valid_email|max_length[255]');
        $this->form_validation->set_rules('contact_phone', 'Contact Phone', 'trim|max_length[50]');
        $this->form_validation->set_rules('plan', 'Plan', 'required|in_list[basic,standard,premium]');
        $this->form_validation->set_rules('notes', 'Notes', 'trim');
    }

    private function _set_edit_rules()
    {
        $this->form_validation->set_rules('name', 'School Name', 'required|trim|max_length[255]');
        $this->form_validation->set_rules('contact_name', 'Contact Name', 'trim|max_length[255]');
        $this->form_validation->set_rules('contact_email', 'Contact Email', 'trim|valid_email|max_length[255]');
        $this->form_validation->set_rules('contact_phone', 'Contact Phone', 'trim|max_length[50]');
        $this->form_validation->set_rules('plan', 'Plan', 'required|in_list[basic,standard,premium]');
        $this->form_validation->set_rules('notes', 'Notes', 'trim');
    }
}
