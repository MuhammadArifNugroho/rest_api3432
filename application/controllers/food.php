<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require APPPATH . 'libraries/REST_Controller.php';

class Food extends REST_Controller {

    // Declare constructor
    public function __construct() {
        parent::__construct();
        // Load model Food_model
        $this->load->model('Food_model');
    }

    // Function GET untuk menampilkan data food
    public function index_get() {
        // Memanggil function getFood dari model
        $data = $this->Food_model->getFood();
        
        // Menampilkan response dalam format JSON (default REST_Controller)
        $this->response($data, REST_Controller::HTTP_OK);
    }
}