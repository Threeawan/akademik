<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property Mahasiswa_model $mahasiswa_model
 * @property CI_Session $session
 * @property CI_output $output
 */
class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }

        $this->load->model('Mahasiswa_model', 'mahasiswa_model');
    }

    public function index()
    {
        $data['title'] = 'Dashboard';
        $data['jumlah_mahasiswa'] = $this->mahasiswa_model->count_mahasiswa();

        $this->load->view('templates/navbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('dashboard/index', $data);
        $this->load->view('templates/footer', $data);
    }
}


