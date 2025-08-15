<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_login extends CI_Model {

     public function get_by_username($username)
    {
        return $this->db->get_where('user', ['username' => $username])->row();
    }
}
