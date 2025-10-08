<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('MataKuliah_model');
        $this->load->model('Dosen_model');
        $this->load->model('Ruangan_model');
        $this->load->model('Jadwal_model');
    }

    public function index() {
        $data['title'] = 'Dashboard - Sistem Jadwal Kelas';
        $data['total_mata_kuliah'] = count($this->MataKuliah_model->get_all());
        $data['total_dosen'] = count($this->Dosen_model->get_all());
        $data['total_ruangan'] = count($this->Ruangan_model->get_all());
        $data['total_jadwal'] = count($this->Jadwal_model->get_all());
        $data['total_sks'] = $this->MataKuliah_model->get_total_sks();
        $data['kapasitas_ruangan'] = $this->Ruangan_model->get_kapasitas_total();

        // Ambil jadwal hari ini
        $hari_ini = date('l'); // Menggunakan format bahasa Inggris
        $hari_mapping = array(
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu'
        );
        $hari_indonesia = isset($hari_mapping[$hari_ini]) ? $hari_mapping[$hari_ini] : $hari_ini;
        $data['jadwal_hari_ini'] = $this->Jadwal_model->get_by_hari($hari_indonesia);

        $this->load->view('templates/header', $data);
        $this->load->view('dashboard/index', $data);
        $this->load->view('templates/footer');
    }

    public function jadwal_mingguan() {
        $data['title'] = 'Jadwal Mingguan - Sistem Jadwal Kelas';
        $data['jadwal_minggu'] = $this->Jadwal_model->get_jadwal_minggu();

        $this->load->view('templates/header', $data);
        $this->load->view('jadwal/mingguan', $data);
        $this->load->view('templates/footer');
    }

    public function cetak_jadwal() {
        $data['title'] = 'Cetak Jadwal - Sistem Jadwal Kelas';
        $data['jadwal_minggu'] = $this->Jadwal_model->get_jadwal_minggu();

        // Load view tanpa template untuk cetak
        $this->load->view('jadwal/cetak', $data);
    }

    public function statistik() {
        $data['title'] = 'Statistik - Sistem Jadwal Kelas';

        // Hitung statistik penggunaan dosen
        $dosen_list = $this->Dosen_model->get_all();
        $statistik_dosen = array();
        foreach ($dosen_list as $dosen) {
            $jadwal_count = $this->Dosen_model->get_mata_kuliah_count($dosen['id']);
            $statistik_dosen[] = array(
                'nama' => $dosen['nama'],
                'jadwal_count' => $jadwal_count
            );
        }

        // Hitung statistik penggunaan ruangan
        $ruangan_list = $this->Ruangan_model->get_all();
        $statistik_ruangan = array();
        foreach ($ruangan_list as $ruangan) {
            $jadwal_count = $this->Ruangan_model->get_jadwal_count($ruangan['id']);
            $statistik_ruangan[] = array(
                'nama' => $ruangan['nama'],
                'kapasitas' => $ruangan['kapasitas'],
                'jadwal_count' => $jadwal_count
            );
        }

        $data['statistik_dosen'] = $statistik_dosen;
        $data['statistik_ruangan'] = $statistik_ruangan;

        $this->load->view('templates/header', $data);
        $this->load->view('dashboard/statistik', $data);
        $this->load->view('templates/footer');
    }
}