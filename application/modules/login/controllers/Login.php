<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property Model_login $model_login
 * @property CI_Input $input
 */
class Login extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_login', 'model_login'); // model untuk login
        $this->load->library('session');
    }

    public function index()
    {
        $this->load->view('login/index');
    }

    public function proses_login()
    {
        $username = $this->input->post('username', TRUE);
        $password = $this->input->post('password', TRUE);

        $user = $this->model_login->get_by_username($username);

        if ($user) {
            if (password_verify($password, $user->password)) {
                // Set session login
                $this->session->set_userdata([
                    'id_user'  => $user->id_user,
                    'nama'     => $user->nama,
                    'username' => $user->username,
                    'role'     => $user->role,
                    'email'    => $user->email,
                    'logged_in'=> TRUE
                ]);
                redirect('dashboard');
            } else {
                $this->session->set_flashdata('error', 'Password salah.');
                redirect('login');
            }
        } else {
            $this->session->set_flashdata('error', 'Username tidak ditemukan.');
            redirect('login');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('login');
    }
}
