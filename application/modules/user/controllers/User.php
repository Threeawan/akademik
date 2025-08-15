<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Form_Validation $form_validation
 * @property CI_Input $input
 * @property Model_user $model_user
 */


class User extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_user');
    }
    
    public function index()
    {
        $data ['title'] = 'User';
        $data ['user'] = $this->model_user->get_data('user')->result();

        $this->load->view('templates/navbar',$data);
        $this->load->view('templates/sidebar',$data);
        $this->load->view('user/index',$data);
        $this->load->view('templates/footer',$data);
    }

    public function tambah()
    {
        $data ['title'] = 'Tambah User';

        $this->load->view('templates/navbar',$data);
        $this->load->view('templates/sidebar',$data);
        $this->load->view('user/tambah',$data);
        $this->load->view('templates/footer',$data);
    }

    public function _rules()
    {
        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required',[
            'required'=>'%s harus diisi'
        ]);

        $this->form_validation->set_rules('username', 'Nama Username', 'required',[
            'required'=>'%s harus diisi'
        ]);

        $this->form_validation->set_rules('password', 'Password', 'required',[
            'required'=>'%s harus diisi'
        ]);

        $this->form_validation->set_rules('role', 'Nama Role', 'required',[
            'required'=>'%s harus diisi'
        ]);

        $this->form_validation->set_rules('email', 'Nama Email', 'required',[
            'required'=>'%s harus diisi'
        ]);
    }

    public function tambah_aksi()
    {
       $this->_rules();
        if ($this->form_validation->run() == FALSE) {
            $this->tambah();
        } else {
            $data = array(
                'nama'     => $this->input->post('nama'),
                'username' => $this->input->post('username'),
                'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
                'role'     => $this->input->post('role'),
                'email'    => $this->input->post('email')
            );

            $this->model_user->simpan($data, 'user');
            redirect('user');
        }
    }

    public function ubah()
    {
        $data ['title'] = 'Ubah Data';
        $data ['user'] = $this->model_user->get_data('user')->result();

        $this->load->view('templates/navbar',$data);
        $this->load->view('templates/sidebar',$data);
        $this->load->view('user/ubah',$data);
        $this->load->view('templates/footer',$data);
    }

    public function edit($id_user)
    {
        $this->_rules();
        if($this->form_validation->run() == FALSE){
            $this->ubah();
        }else{
            $data = array(
                'id_user'=>$id_user,
                'nama'=>$this->input->post('nama'),
                'username'=>$this->input->post('username'),
                'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
                'role'=>$this->input->post('role'),
                'email'=>$this->input->post('email')
            );
        }
            $this->model_user->ubah($id_user, $data, 'user');
            redirect('user');
    }

    public function hapus($id_user)
    {
        $where = array('id_user'=>$id_user);

        $this->model_user->hapus($where, 'user');
        redirect('user');
    }

}

