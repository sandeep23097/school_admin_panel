<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tenant_model extends CI_Model
{
    protected $table = 'tenants';

    public function get_all()
    {
        return $this->db->order_by('created_at', 'DESC')->get($this->table)->result();
    }

    public function get($id)
    {
        return $this->db->where('id', (int) $id)->get($this->table)->row();
    }

    public function get_by_subdomain($subdomain)
    {
        return $this->db->where('subdomain', $subdomain)->get($this->table)->row();
    }

    public function create($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data)
    {
        return $this->db->where('id', (int) $id)->update($this->table, $data);
    }

    public function delete($id)
    {
        return $this->db->where('id', (int) $id)->delete($this->table);
    }

    public function get_stats()
    {
        return [
            'total'       => $this->db->count_all($this->table),
            'active'      => $this->db->where('status', 'active')->count_all_results($this->table),
            'inactive'    => $this->db->where('status', 'inactive')->count_all_results($this->table),
            'provisioned' => $this->db->where('provisioned', 1)->count_all_results($this->table),
        ];
    }

    public function get_recent($limit = 5)
    {
        return $this->db->order_by('created_at', 'DESC')->limit($limit)->get($this->table)->result();
    }
}
