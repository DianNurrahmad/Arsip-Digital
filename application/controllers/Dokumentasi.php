<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dokumentasi extends CI_Controller 
{
    public function __construct() {
        parent::__construct();
        $this->load->model('Dokumentasi_model');
        $this->load->helper(array('form', 'url'));
    }

    public function index(){
        $data['title'] = 'Dokumentasi';
        $data['user'] = $this->db->get_where('user',['email' => 
        $this->session->userdata('email')])->row_array();

        $data['surat'] = $this->Dokumentasi_model->get_all();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('letter/dokumentasi', $data);
        $this->load->view('templates/footer');
    }
    public function tambah() {
    // Simpan data surat masuk
    $data = [
        'nama_kegiatan'        => $this->input->post('nama_kegiatan'),
        'tgl_kegiatan' => date('Y-m-d H:i:s'),
        'deskripsi'        => $this->input->post('deskripsi'),
        'upload'       => $this->input->post('upload'),
        'retensi'     => date('Y-m-d', strtotime("+1 year")),
    ];

    $this->Dokumentasi_model->insert($data);
    $this->session->set_flashdata('message', '<div class="alert alert-success">Surat berhasil ditambahkan!</div>');
    redirect('Dokumentasi');
}


    public function delete($id) {
        $this->Dokumentasi_model->delete($id);
        redirect('Dokumentasi');
    }

    public function view($id) {
        $data['surat'] = $this->Dokumentasi_model->get_by_id($id);
        $this->load->view('surat_masuk/view', $data);
    }

    public function edit($id) {
        $data['surat'] = $this->Dokumentasi_model->get_by_id($id);
        $this->load->view('surat_masuk/edit', $data);
    }

    public function update($id) {
        $data = $this->input->post();
        $this->Dokumentasi_model->update($id, $data);
        redirect('Dokumentasi');
    }
    
}