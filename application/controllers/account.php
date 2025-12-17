<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require APPPATH . 'libraries/REST_Controller.php';

class Account extends REST_Controller{
    // FIX 1: Ganti construct() menjadi __construct()
    function __construct(){
        parent::__construct();
        $this->load->model('account_model');
    }

    function index_post(){
        // Isi value parameter username dan password
        $username = $this->post('username');
        $password = $this->post('password');
        
        // Load model -> login function
        $data = $this->account_model->login($username, $password);

        // Response
        if(empty($data)){
            $output = array(
                'success' => false,
                'message' => 'Login failed, Please check your username/password',
                'data' => null
            );
            $this->response($output, REST_Controller:: HTTP_OK);
            
            // FIX 2: Hapus $this->output->_display(); dan exit();
            
        }else{
            // FIX 3: Hapus $result = $data;
            $output = array(
                'success' => true,
                'message' => 'Login success',
                'data' => $data
            );
            $this->response ($output, REST_Controller::HTTP_OK);
        }
    }
    
    // TAMBAHAN: Tambahkan index_get() untuk menangani permintaan GET dan menghindari TypeError
    function index_get()
    {
        $this->response([
            'success' => false,
            'message' => 'Endpoint ini hanya mendukung metode POST untuk login.'
        ], REST_Controller::HTTP_METHOD_NOT_ALLOWED);
    }
}