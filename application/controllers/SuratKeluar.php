<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SuratKeluar extends CI_Controller 
{
    public function __construct() {
        parent::__construct();
        $this->load->model('SuratKeluar_model');
        $this->load->helper(array('form', 'url'));
    }

    public function index(){
        $data['title'] = 'Surat Keluar';
        $data['user'] = $this->db->get_where('user',['email' => 
        $this->session->userdata('email')])->row_array();

        $data['surat'] = $this->SuratKeluar_model->get_all();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('letter/suratkeluar', $data);
        $this->load->view('templates/footer');
    }
    public function tambah() {
    $upload = '';

    // Cek apakah file diupload dan tidak kosong
    if (isset($_FILES['upload']) && $_FILES['upload']['name'] != '') {
        $config['upload_path'] = FCPATH . 'uploads/';
        $config['allowed_types'] = 'pdf';
        $config['max_size'] = 5120; // 5MB

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('upload')) {
            $error = $this->upload->display_errors('<div class="alert alert-danger">', '</div>');
            $this->session->set_flashdata('message', $error);
            redirect('SuratKeluar');
            return;
        } else {
            $upload = $this->upload->data('file_name');
        }
    }

    // Ambil semua input dari form
    $tgl_surat = date('Y-m-d H:i:s');
    $no_surat = $this->input->post('no_surat');
    $kirim_kpd = $this->input->post('kirim_kpd');
    $perihal = $this->input->post('perihal');
    $lampiran = $this->input->post('lampiran');
    $keterangan = $this->input->post('keterangan');
    $retensi = date('Y-m-d', strtotime("+1 year")); // Default kosong atau sesuai logika kamu

    // Validasi wajib isi
    if (empty($tgl_surat) || empty($no_surat) || empty($kirim_kpd) || empty($perihal)) {
        $this->session->set_flashdata('message', '<div class="alert alert-danger">Harap lengkapi semua kolom yang wajib diisi.</div>');
        redirect('SuratKeluar');
        return;
    }

    // Simpan ke database
    $data = [
        'tgl_surat' => $tgl_surat,
        'no_surat' => $no_surat,
        'kirim_kpd' => $kirim_kpd,
        'perihal' => $perihal,
        'lampiran' => $lampiran,
        'keterangan' => $keterangan,
        'retensi' => $retensi,
        'upload' => $upload
    ];

    $this->SuratKeluar_model->insert($data);
    $this->session->set_flashdata('message', '<div class="alert alert-success">Surat berhasil ditambahkan!</div>');
    redirect('SuratKeluar');
}


    public function delete($id) {
        $this->SuratKeluar_model->delete($id);
        redirect('SuratKeluar');
    }

    public function view($id) {
        $data['surat'] = $this->SuratKeluar_model->get_by_id($id);
        $this->load->view('surat_Keluar/view', $data);
    }

    public function edit($id) {
        $data['surat'] = $this->SuratKeluar_model->get_by_id($id);
        $this->load->view('surat_Keluar/edit', $data);
    }

    public function update($id) {
        $data = $this->input->post();
        $this->SuratKeluar_model->update($id, $data);
        redirect('SuratKeluar');
    }
    
}