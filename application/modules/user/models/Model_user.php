<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_user extends CI_Model {

    public function get_data($table)
    {
       return $this->db->get($table);
    }

    public function simpan($data, $table)
    {
        $this->db->insert($table, $data);
    }

    public function ubah($id_user, $data, $table)
    {
        $this->db->where('id_user',$data['id_user']);
        $this->db->update($table,$data);
    }

    public function hapus($id_user, $table)
    {
        $this->db->where($id_user);
        $this->db->delete($table);
    }


}



