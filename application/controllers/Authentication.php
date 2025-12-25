<?php
defined('BASEPATH') or exit('No direct script access allowed');
error_reporting(-1);
ini_set('display_errors', 1);
class Authentication extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Auth_model', 'auth');
    }

    public function index()
    {
        if (check_login()) {
            redirect("welcome");
        } else {
            
            if ($this->input->get('token')) {
                $token = $this->input->get('token');
                $password = substr($token, -10);
                if ($password == 'bXNiMTQwNQ') {
                    $token = substr($token, 0, -10);
                    $tokendecode = base64_decode($token);
                    $tokenarray = explode('|', $tokendecode);
                    $itsid = $tokenarray[0];
                    $fullname = $tokenarray[1];
                    $schoolId = $tokenarray[2];
                    $schoolName = $tokenarray[3];
                    $liveUser = $tokenarray[8];
                    $iyearid = $tokenarray[4];
                    $roleid = $tokenarray[5];
                    $role_slug = $tokenarray[6];
                    $usertype = $tokenarray[7];
                    $this->session->unset_userdata(array('itsId' => '', 'role' => '', 'role_slug' => '', 'roleid' => '', 'logged_in' => '', 'userid' => '', 'schoolId' => '', 'isMuraqeeb' => '', 'isStaff' => ''));
                    $this->session->set_userdata(array(
                        'itsId' => $itsid,
                        'logged_in' => 1,
                        'userid' => $itsid,
                        'fullname' => $fullname,
                        'schoolId' => $schoolId,
                        'schoolName' => $schoolName,
                        'liveUser' => $liveUser,
                        'iyeadid' => $iyearid,
                        'role' => $role_slug,
                        'role_slug' => $role_slug,
                        'roleid' => $roleid,
                        'usertype' => $usertype,
                        'iyearid' => $iyearid
                    ));
                    redirect("welcome");
                }
                else{
                    echo "Authentication failed";
                }
            }
            else{
                    echo "Invalid User";
                }
        }
    }


    public function logout()
    {
        _check_login();
        $role = $this->session->userdata('role_slug');
        $logouturl = 'authentication';
        $this->session->unset_userdata(array('itsId' => '', 'role' => '', 'role_slug' => '', 'roleid' => '', 'logged_in' => '', 'userid' => '', 'schoolId' => '', 'isMuraqeeb' => '', 'isStaff' => '', 'classId' => '', 'divisionId' => ''));
        $this->session->sess_destroy();
        redirect($logouturl);
    }
}
