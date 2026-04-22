<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$config['base_url']         = 'https://admin.dmic.org.in/';
$config['index_page']       = '';
$config['uri_protocol']     = 'AUTO';
$config['url_suffix']       = '';
$config['language']         = 'english';
$config['charset']          = 'UTF-8';
$config['enable_hooks']     = FALSE;
$config['subclass_prefix']  = 'MY_';
$config['composer_autoload'] = FALSE;
$config['permitted_uri_chars'] = 'a-z 0-9~%.:_\-';
$config['allow_get_array']  = TRUE;
$config['enable_query_strings'] = FALSE;
$config['log_errors']       = TRUE;
$config['log_threshold']    = 1;
$config['log_path']         = APPPATH . 'logs/';
$config['log_file_extension'] = '';
$config['log_file_permissions'] = 0644;
$config['log_date_format']  = 'Y-m-d H:i:s';
$config['error_views_path'] = '';
$config['cache_path']       = '';
$config['encryption_key']   = getenv('CI_ENCRYPTION_KEY') ?: '';

// Session
$config['sess_driver']          = 'database';
$config['sess_cookie_name']     = 'dmic_admin_sess';
$config['sess_expiration']      = 7200;
$config['sess_save_path']       = 'ci_sessions';
$config['sess_match_ip']        = FALSE;
$config['sess_time_to_update']  = 300;
$config['sess_regenerate_destroy'] = FALSE;

// Cookies
$config['cookie_prefix']   = '';
$config['cookie_domain']   = '';
$config['cookie_path']     = '/';
$config['cookie_secure']   = TRUE;
$config['cookie_httponly']  = TRUE;

// CSRF
$config['csrf_protection']  = TRUE;
$config['csrf_token_name']  = 'csrf_token';
$config['csrf_cookie_name'] = 'csrf_cookie';
$config['csrf_expire']      = 7200;
$config['csrf_regenerate']  = TRUE;
$config['csrf_exclude_uris'] = [];

$config['compress_output']  = FALSE;
$config['time_reference']   = 'local';
$config['rewrite_short_tags'] = FALSE;
$config['proxy_ips']        = '';

// ── SaaS-specific ─────────────────────────────────────────────────────────────
$config['tenant_webroot']   = '/var/www/tenants/';
$config['tenant_template']  = '/var/www/tenant_template/';
$config['fpm_pool_dir']     = '/etc/php/8.1/fpm/pool.d/';
$config['nginx_conf_dir']   = '/etc/nginx/conf.d/tenants/';
$config['domain_suffix']    = '.dmic.org.in';
