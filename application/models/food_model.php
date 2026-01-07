<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Food_model extends CI_Model {

    // Declare constructor
    public function __construct() {
        parent::__construct();
        // Akses database
        $this->load->database();
    }

    // Function untuk show data makanan (GET)
    public function getFood() {
        $data = $this->db->get('food');
        return $data->result_array();
    }
}