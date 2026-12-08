<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kota2422500022_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_admin_logged_in();
        $this->load->model('Kota2422500022_model');
    }

    public function index()
    {
        $data['title'] = 'Kota';
        $data['mode'] = 'list';
        $data['list_kota'] = $this->Kota2422500022_model->get_all();

        $this->load->view('administrator/templates/header', $data);
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/Kota2422500022/index', $data);
        $this->load->view('administrator/templates/footer');
    }

    public function tambah_kota()
    {
        $data['title'] = 'Tambah Kota';
        $data['mode'] = 'tambah';

        $this->form_validation->set_rules('nama_kota022', 'Nama Kota', 'required');
        $this->form_validation->set_rules('jenis_kota022', 'Jenis Kota', 'required');
        $this->form_validation->set_rules('provinsi022', 'Provinsi', 'required');
        $this->form_validation->set_rules('status022', 'Status', 'required');

        if ($this->input->server('REQUEST_METHOD') === 'POST' && $this->form_validation->run() !== FALSE) {
            $this->__simpan_kota();
            return;
        }

        $this->load->view('administrator/templates/header', $data);
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/Kota2422500022/tambah_kota', $data);
        $this->load->view('administrator/templates/footer');
    }

    private function __simpan_kota()
    {
        $data = [
            'nama_kota022' => ucwords($this->input->post('nama_kota022')),
            'jenis_kota022' => $this->input->post('jenis_kota022'),
            'provinsi022' => ucfirst($this->input->post('provinsi022')),
            'status022' => $this->input->post('status022')
        ];

        $simpan = $this->Kota2422500022_model->tambah($data);

        if ($simpan) {
            $this->session->set_flashdata('message', '<div class="alert alert-success">Berhasil menambahkan Kota!!</div>');
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Gagal menambahkan Kota!!</div>');
        }

        redirect('admin/kota');
    }

    public function hapus_kota($id)
    {
        $kota = $this->Kota2422500022_model->get_by_id($id);

        if ($kota) {
            $hapus = $this->Kota2422500022_model->hapus($id);

            if ($hapus) {
                $this->session->set_flashdata('message', '<div class="alert alert-success">Berhasil menghapus Kota!!</div>');
            } else {
                $this->session->set_flashdata('message', '<div class="alert alert-danger">Gagal menghapus Kota!!</div>');
            }
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Kota tidak ditemukan!!</div>');
        }

        redirect('admin/kota');
    }

    public function ubah_kota($id)
    {
        $kota = $this->Kota2422500022_model->get_by_id($id);

        if (!$kota) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Kota tidak ditemukan!!</div>');
            redirect('admin/kota');
        }

        $data['title'] = 'Ubah Kota';
        $data['mode'] = 'ubah';
        $data['kota_edit'] = $kota;

        $this->form_validation->set_rules('nama_kota022', 'Nama Kota', 'required');
        $this->form_validation->set_rules('jenis_kota022', 'Jenis Kota', 'required');
        $this->form_validation->set_rules('provinsi022', 'Provinsi', 'required');
        $this->form_validation->set_rules('status022', 'Status', 'required');

        if ($this->input->server('REQUEST_METHOD') === 'POST' && $this->form_validation->run() !== FALSE) {
            $this->__ubah_kota($id);
        } else {
            $this->load->view('administrator/templates/header', $data);
            $this->load->view('administrator/templates/sidebar');
            $this->load->view('administrator/Kota2422500022/ubah_kota', $data);
            $this->load->view('administrator/templates/footer');
        }
    }

    private function __ubah_kota($id)
    {
        $data = [
            'nama_kota022' => ucwords($this->input->post('nama_kota022')),
            'jenis_kota022' => $this->input->post('jenis_kota022'),
            'provinsi022' => ucfirst($this->input->post('provinsi022')),
            'status022' => $this->input->post('status022')
        ];

        $ubah = $this->Kota2422500022_model->ubah($data, $id);

        if ($ubah) {
            $this->session->set_flashdata('message', '<div class="alert alert-success">Berhasil mengubah Kota!!</div>');
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Gagal mengubah Kota!!</div>');
        }

        redirect('admin/kota');
    }
}
?>