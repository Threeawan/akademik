<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Form_Validation $form_validation
 * @property CI_Input $input
 * @property Mahasiswa_model $mahasiswa_model
 */

class Mahasiswa extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('mahasiswa_model');
    }

    public function index()
    {
        $data ['title'] = 'Mahasiswa';
        $data ['mahasiswa'] = $this->mahasiswa_model->get_data('mahasiswa')->result();

        $this->load->view('templates/navbar',$data);
        $this->load->view('templates/sidebar',$data);
        $this->load->view('mahasiswa/index', $data);
        $this->load->view('templates/footer',$data);
    }

    public function tambah()
    {
        $data['title'] = 'Tambah Data';

        $this->load->view('templates/navbar',$data);
        $this->load->view('templates/sidebar',$data);
        $this->load->view('mahasiswa/tambah');
        $this->load->view('templates/footer',$data);
    }

    public function _rules()
    {
        $this->form_validation->set_rules('nama_mahasiswa', 'Nama Mahasiswa', 'required',[
            'required'=>'%s harus diisi!'
        ]);

        $this->form_validation->set_rules('fakultas', 'Nama Fakultas', 'required',[
            'required'=>'%s harus diisi!'
        ]);

        $this->form_validation->set_rules('jurusan', 'Nama Jurusan', 'required',[
            'required'=>'%s harus diisi!'
        ]);

        $this->form_validation->set_rules('kelas', 'Nama Kelas', 'required',[
            'required'=>'%s harus diisi!'
        ]);   
    }

    public function tambah_aksi()
    {
        $this->_rules();
        if($this->form_validation->run() == FALSE){
            $this->tambah();
        }else{
            $data = array(
                'nama_mahasiswa'=>$this->input->post('nama_mahasiswa'),
                'fakultas'=>$this->input->post('fakultas'),
                'jurusan'=>$this->input->post('jurusan'),
                'kelas'=>$this->input->post('kelas')
            );

            $this->mahasiswa_model->simpan($data, 'mahasiswa');
            redirect('mahasiswa');
        }
    }

    public function ubah()
    {
        $data ['title'] = 'Ubah Data';
        $data ['mahasiswa'] = $this->mahasiswa_model->get_data('mahasiswa')->result();

        $this->load->view('templates/navbar',$data);
        $this->load->view('templates/sidebar',$data);
        $this->load->view('mahasiswa/ubah',$data);
        $this->load->view('templates/footer',$data);
    }

    public function edit($id_mahasiswa)
    {
        $this->_rules();
        if($this->form_validation->run() == FALSE){
            $this->ubah();
        }else{
            $data = array(
                'id_mahasiswa'=>$id_mahasiswa,
                'nama_mahasiswa'=>$this->input->post('nama_mahasiswa'),
                'fakultas'=>$this->input->post('fakultas'),
                'jurusan'=>$this->input->post('jurusan'),
                'kelas'=>$this->input->post('kelas')
            );

            $this->mahasiswa_model->ubah($id_mahasiswa, $data, 'mahasiswa');
            redirect('mahasiswa');
        }
      
    }

    public function hapus($id_mahasiswa)
    {
        $where = array('id_mahasiswa'=>$id_mahasiswa);
        
        $this->mahasiswa_model->hapus($where, 'mahasiswa');
        redirect('mahasiswa');
    }
}


