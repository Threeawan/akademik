<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model {

    public function get_data($table)
    {
        return $this->db->get($table);
    }

    public function simpan($data, $table)
    {
        $this->db->insert($table, $data);
    }

    public function ubah($id_mahasiswa, $data, $table)
    {
        $this->db->where('id_mahasiswa',$data['id_mahasiswa']);
        $this->db->update($table, $data);
    }

    public function hapus($id_mahasiswa, $table)
    {
        $this->db->where($id_mahasiswa);
        $this->db->delete($table);
    }

    public function count_mahasiswa()
    {
        return $this->db->count_all('mahasiswa');
    }

}

