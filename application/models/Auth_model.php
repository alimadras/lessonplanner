<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }
    
    //authenticate user============================
    
     public function auth_login($data='')//created at 14th sept 2021
     {	
        $this->load->library('loginclass');
        $its_id=$this->input->post('its_id'); 
        $password=$this->input->post('password');
        $chk = $this->db->select('aid')->from('tblauthentication')->where('itsId',$its_id)->where('password',md5($password))->get()->row();
        if(!empty($chk))
        {
            $update_data=  array(
              
                'last_login_time'=>date('Y-m-d H:i:s'),
                'ipaddress'=> $_SERVER['REMOTE_ADDR']

            );
            $this->db->where('aid', $chk->aid);
            $this->db->update('tblauthentication', $update_data);
           return 1;
        } 
        else{
            return 0;
           
            $respo_login=$this->loginclass->get_Authentication($its_id,$this->input->post('password'));
            if($respo_login==1){
                $insert_data=  array(
                    'itsId' =>$its_id,
                    'password' =>md5($password),
                    'last_login_time'=>date('Y-m-d H:i:s'),
                    'created_date'=>date('Y-m-d H:i:s'),
                    'ipaddress'=> $_SERVER['REMOTE_ADDR']

                );
                $this->db->insert("tblauthentication", $insert_data);
            } 
        }
       
        //$respo_login = $this->dbhandle->get_whereall('tblusers', array('itsId'=>$its_id,'itsId'=>$password));
        return $respo_login;
    }
    
    public function auth_login_old($data=''){	
        $this->load->library('loginclass');
        $its_id=$this->input->post('its_id'); 
        $password=$this->input->post('password');
        $respo_login=$this->loginclass->get_Authentication($its_id,$this->input->post('password'));
        if($respo_login!=1){
            $respo_login = $this->dbhandle->get_whereall('tblusers', array('itsId'=>$its_id,'password'=>$password,'status'=>1));
        } 
        //$respo_login = $this->dbhandle->get_whereall('tblusers', array('itsId'=>$its_id,'itsId'=>$password));
        return $respo_login;
    }
    
    //authenticate user============================
    public function auth_applogin($its_id,$password){	
        $this->load->library('loginclass');
        /*$respo_login=$this->loginclass->get_Authentication($its_id,$this->input->post('password'));
        if($respo_login!=1){
            $respo_login = $this->dbhandle->get_whereall('tblusers', array('itsId'=>$its_id,'password'=>$password,'status'=>1));
        }*/
            
        //$respo_login = $this->dbhandle->get_whereall('tblusers', array('itsId'=>$its_id,'itsId'=>$password));
        $respo_login=$this->loginclass->get_Authentication($its_id,$this->input->post('password'));
        return $respo_login;
    }
    
    //authenticate user============================
    public function auth_login2($data=''){	
        $this->load->library('loginclass');
        $its_id=$this->input->post('its_id'); 
        $password=$this->input->post('password');
        $chk = $this->db->select('aid')->from('tblauthentication')->where('itsId',$its_id)->where('password',md5($password))->get()->row();
        if(!empty($chk))
        {
            $update_data=  array(
              
                'last_login_time'=>date('Y-m-d H:i:s'),
                'ipaddress'=> $_SERVER['REMOTE_ADDR']

            );
            $this->db->where('aid', $chk->aid);
            $this->db->update('tblauthentication', $update_data);
            $respo_login = 1;
        } 
        else{
        $respo_login=$this->loginclass->get_Authentication($its_id,$this->input->post('password'));
        }
        if($respo_login!=1){
            $respo_login = $this->dbhandle->get_whereall('tblusers', array('itsId'=>$its_id,'password'=>$password,'status'=>1));
        } 
        //$respo_login = $this->dbhandle->get_whereall('tblusers', array('itsId'=>$its_id,'itsId'=>$password));
        return $respo_login;
    }
    
    //authenticate superadmin============================
    public function auth_sadminlogin($data=''){	
        $this->load->library('loginclass');
        $email=$this->input->post('emailid'); 
        $password=$this->input->post('password');
        $respo_login = $this->dbhandle->get_whereall('tblusers', array('email'=>$email,'password'=>md5($password)));
        return $respo_login;
    }
    
    //authenticate student============================
    public function auth_studentlogin($data=''){	
        $this->load->library('loginclass');
        $its_id=$this->input->post('its_id'); 
        $password=$this->input->post('password');
        $respo_login=$this->loginclass->get_Authentication($its_id,$this->input->post('password'));
        
        
        
        //if($respo_login!=1){
        
        if($respo_login){
            
            $respo_login = $this->master->getStudentlogin(array('tblstudents.studentitsId'=>$its_id,'status'=>1,'alumni'=>0));
        }
        //$respo_login = $this->master->getStudentlogin(array('tblstudents.studentitsId'=>$its_id,'status'=>1,'alumni'=>0));
        
       
        return $respo_login;
    }
    
    //authenticate parent============================
    public function auth_parentlogin($data=''){	
        $this->load->library('loginclass');
        $its_id=$this->input->post('its_id'); 
        $password=$this->input->post('password');
        $respo_login=$this->loginclass->get_Authentication($its_id,$this->input->post('password'));
        // _pa($respo_login);
        // die();
        if($respo_login){
           $respo_login = $this->master->getStudentlogin("(tblstudents.fatheritsId=$its_id or tblstudents.motheristId=$its_id) and status=1 and alumni=0");
        }
        //$respo_login = $this->master->getStudentlogin("(tblstudents.fatheritsId=$its_id or tblstudents.motheristId=$its_id) and status=1 and alumni=0");
        return $respo_login;
    }
    
       
     //authentication guest user
    public function auth_guestuserlogin($its_id)
    {        
         $this->load->library('loginclass');
         //$its_id=$this->input->post('its_id'); 
        //  $password=$this->input->post('password');
        //  $respo_login=$this->loginclass->get_Authentication($its_id,$this->input->post('password'));
        
        //  if($respo_login){
          $respo_login = $this->loginclass->get_MSB_MuminDetail($its_id);
          $respo_login =  simplexml_load_string($respo_login);
          $respo_login =   (array) $respo_login->NewDataSet->Table;
          $respo_login =   (object) $respo_login;
          $respo_login->status = 1;
        //  }
        // //   _pa($respo_login);
        // // die(); 
        return $respo_login; 
    }
    
    

    function generateUserToken($its_id,$role) {
        $permitted_chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $tokenStr = substr(str_shuffle($permitted_chars), 0, 24);
        $token = $tokenStr."-". base64_encode(time()."_".$its_id);//random string + date-time + itsid; 
        $this->storeToken($token,$its_id,$role);
        return $token;
    }
    
    function storeToken($token,$its_id,$role){
        
        //tblusers_token
        $currentDate = date('Y-m-d H:i:s');
        $dateOneYearAdded = date("Y-m-d", strtotime(date("Y-m-d", strtotime($currentDate)) . " +1 year"));
        $user_logs = array('user_id'=>$its_id, 'token'=>$token, 'login_as'=>$role, 'login_date'=>$currentDate, 'expiry_date'=>$dateOneYearAdded, 'status'=>'active');
        $exist = $this->db->where('user_id',$its_id)->where('status','active')->get('tblusers_token')->row();
        if(!empty($exist)){
            $udateddata = array('expiry_date'=> $currentDate , 'status'=>'expired');
            $expire_pre =  $this->db->where('log_id',$exist->log_id)->update('tblusers_token',$udateddata);
            if($expire_pre){
                 $this->db->insert('tblusers_token',$user_logs);
            }
            
        }else{
          $this->db->insert('tblusers_token',$user_logs);  
        }
    }
    
    
    function expireToken($its_id){
        $exist = $this->db->where('user_id',$its_id)->where('status','active')->get('tblusers_token')->row();
        if(!empty($exist)){
          $udateddata = array('expiry_date'=> date('Y-m-d H:i:s') , 'status'=>'expired');
            $expire_pre =  $this->db->where('log_id',$exist->log_id)->update('tblusers_token',$udateddata); 
            if($expire_pre){
                return true;
            }
        }
        return false;
    }
    
    function verifyToken($token){
        
        $tokenarray = explode('-',$token);
        $userstr = base64_decode($tokenarray[1]);
        $userstrarray = explode('_',$userstr);
        $its_id = $userstrarray[1];
        $exist = $this->db->where('user_id',$its_id)->where('status','active')->get('tblusers_token')->row();
         if(!empty($exist)){
          if($exist->token == $token){
              return array('status'=>true ,'message'=>'valid token'); 
          }else{
             return array('status'=>false ,'message'=>'Token is invalid'); 
          }  
        }else{
             return array('status'=>false ,'message'=>'Token is invalid'); 
        }
    }
    
    function check_auth($itsId,$password)
  {
     $chk = $this->db->select('aid')->from('tblauthentication')->where('itsId',$itsId)->where('password',md5($password))->get()->row();
     
    //  _pa($chk);die;
        if(!empty($chk))
        {
           
            $update_data=  array(
              
                'last_login_time'=>date('Y-m-d H:i:s'),
                'ipaddress'=> $_SERVER['REMOTE_ADDR']

            );
            $this->db->where('aid', $chk->aid);
            $this->db->update('tblauthentication', $update_data);
           return 1;
        } 
        else{
           
         
                $insert_data=  array(
                    'itsId' =>$itsId,
                    'password' =>md5($password),
                    'last_login_time'=>date('Y-m-d H:i:s'),
                    'ipaddress'=> $_SERVER['REMOTE_ADDR']

                );
                $this->db->insert("tblauthentication", $insert_data);
            
        }
  }

    
    
}
