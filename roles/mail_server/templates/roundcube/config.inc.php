<?php
// {{ ansible_managed }}
$config['db_dsnw'] = 'mysql://{{ roundcube_db_user | urlencode | replace("/", "%2F") }}:{{ roundcube_db_password | urlencode | replace("/", "%2F") }}@localhost/{{ roundcube_db_name }}';
$config['imap_host'] = 'ssl://{{ mail_server_name }}:993';
$config['smtp_host'] = 'tls://{{ mail_server_name }}:587';
$config['smtp_user'] = '%u';
$config['smtp_pass'] = '%p';
$config['support_url'] = '';
$config['skin_logo'] = '';
$config['des_key'] = '{{ lookup("password", roundcube_des_key_path + " length=24") }}';
$config['spellcheck_engine'] = 'pspell';
$config['smtp_log'] = true;
$config['smtp_debug'] = false;
$config['log_logins'] = true;
$config['log_session'] = true;
$config['imap_debug'] = false;
$config['reply_mode'] = 1;
$config['language'] = '{{ roundcube_language }}';
$config['plugins'] = array('subscriptions_option','managesieve','additional_message_headers');
$config['additional_message_headers']['X-RoundCube-Server'] = '{{ ansible_hostname }}';
$config['use_subscriptions'] = false;

$config['log_driver'] = 'syslog';
$config['syslog_facility'] = LOG_MAIL;
//$config['debug_level'] = 4;

$config['managesieve_default'] = '/etc/dovecot/sieve/default.sieve';
$config['session_lifetime'] = 30;
