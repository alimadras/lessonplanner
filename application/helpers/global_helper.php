<?php

/**
 * Outputs language string based on passed line
 * @since  Version 1.0.1
 * @param  string $line  language line string
 * @param  string $label sprint_f label
 * @return string  formated language
 */
function _l($line, $label = '')
{
    $CI = &get_instance();
    $_line = sprintf($CI->lang->line($line), $label);
    if ($_line !== '') {
        return $_line;
    }
    // dont change this line
    return 'translate_not_found_' . $line;
}

/**
 * Set session alert / flashdata
 * @param string $type    Alert type
 * @param string $message Alert message
 */
function set_alert($type, $message)
{
    $CI = &get_instance();
    $CI->session->set_flashdata('message-' . $type, $message);
}

/**
 * String starts with
 * @param  string $haystack
 * @param  string $needle
 * @return boolean
 */
if (!function_exists('_startsWith')) {

    function _startsWith($haystack, $needle)
    {
        // search backwards starting from haystack length characters from the end
        return $needle === "" || strrpos($haystack, $needle, -strlen($haystack)) !== FALSE;
    }
}
//check user is login or not============
if (!function_exists('check_login')) {

    function check_login()
    {
        $CI = &get_instance();
        if ($CI->session->userdata('logged_in') == 1) {
            return TRUE;
        } else {
            return FALSE;
        }
    }
}
if (!function_exists('_check_login')) {

    function _check_login()
    {
        if (check_login() == FALSE)
            redirect(base_url('authentication'));
    }
}

function has_permission($permission, $userid = '')
{
    $CI = &get_instance();

    // check for passed is_admin function
    if (function_exists($permission) && is_callable($permission)) {
        return call_user_func($permission, $userid);
    }
    $userid = $CI->session->userdata('userid');
    $CI->db->select('permissionid');
    $CI->db->where('shortname', $permission);
    $permission = $CI->db->get('tblpermissions')->row();
    if (!empty($permission)) {
            return true;
    }
    return false;
}

function callAPI($method, $url, $data=false,$headers = [])
{
   $curl = curl_init();

   switch ($method) {
      case "POST":
         curl_setopt($curl, CURLOPT_POST, 1);
         if ($data)
            //curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
            //curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
         break;
      case "PUT":
         curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "PUT");
         if ($data)
            curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
         break;
      default:
         if ($data)
            $url = sprintf("%s?%s", $url, http_build_query($data));
   }

   // OPTIONS:
   curl_setopt($curl, CURLOPT_URL, $url);
   if (!empty($headers)) {
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
    }
   curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
   curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
   // curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 0); 
   //  curl_setopt($ch, CURLOPT_TIMEOUT, 400); //timeout in seconds

   // EXECUTE:
   $result = curl_exec($curl);
   if (!$result) {
      die("We will be right back. Just need to oil the wheels.");
   }
   curl_close($curl);
   // usleep(500000);
   return $result;
}