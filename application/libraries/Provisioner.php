<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Provisioner
{
    protected $CI;
    protected $log_file;

    public function __construct()
    {
        $this->CI      =& get_instance();
        $this->log_file = APPPATH . 'logs/provisioner.log';
    }

    /**
     * Full tenant provisioning: directory, DB, FPM pool, Nginx status file.
     * Idempotent — safe to run twice.
     */
    public function setup($tenant)
    {
        $this->_log("setup START: {$tenant->subdomain}");

        $cmd = sprintf(
            'sudo /usr/local/bin/provision_tenant.sh %s %s %s %s 2>&1',
            escapeshellarg($tenant->subdomain),
            escapeshellarg($tenant->db_name),
            escapeshellarg($tenant->db_user),
            escapeshellarg($tenant->db_pass)
        );

        exec($cmd, $output, $exit_code);
        $msg = implode("\n", $output);
        $this->_log("setup END [{$exit_code}]: {$msg}");

        return [
            'success' => ($exit_code === 0),
            'message' => $msg ?: ($exit_code === 0 ? 'Provisioned successfully.' : "Script exited with code {$exit_code}."),
        ];
    }

    /**
     * Remove all server resources for a tenant (keeps a DB dump).
     */
    public function teardown($tenant)
    {
        $this->_log("teardown START: {$tenant->subdomain}");

        $cmd = sprintf(
            'sudo /usr/local/bin/deprovision_tenant.sh %s %s %s 2>&1',
            escapeshellarg($tenant->subdomain),
            escapeshellarg($tenant->db_name),
            escapeshellarg($tenant->db_user)
        );

        exec($cmd, $output, $exit_code);
        $msg = implode("\n", $output);
        $this->_log("teardown END [{$exit_code}]: {$msg}");

        return [
            'success' => ($exit_code === 0),
            'message' => $msg ?: ($exit_code === 0 ? 'Deprovisioned successfully.' : "Script exited with code {$exit_code}."),
        ];
    }

    /**
     * Enable or disable a tenant by writing/clearing its Nginx status file.
     */
    public function toggle($tenant, $enable)
    {
        $action = $enable ? 'enable' : 'disable';
        $this->_log("toggle START: {$tenant->subdomain} action={$action}");

        $cmd = sprintf(
            'sudo /usr/local/bin/toggle_tenant.sh %s %s 2>&1',
            escapeshellarg($tenant->subdomain),
            escapeshellarg($action)
        );

        exec($cmd, $output, $exit_code);
        $msg = implode("\n", $output);
        $this->_log("toggle END [{$exit_code}]: {$msg}");

        return [
            'success' => ($exit_code === 0),
            'message' => $msg ?: ($exit_code === 0 ? 'Toggle successful.' : "Nginx reload failed, code {$exit_code}."),
        ];
    }

    protected function _log($message)
    {
        $line = '[' . date('Y-m-d H:i:s') . '] ' . $message . PHP_EOL;
        file_put_contents($this->log_file, $line, FILE_APPEND | LOCK_EX);
    }
}
