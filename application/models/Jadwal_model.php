<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwal_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('jadwal')) {
            $this->session->set_userdata('jadwal', array());
        }
    }

    public function get_all() {
        return $this->session->userdata('jadwal');
    }

    public function get_by_id($id) {
        $jadwal = $this->get_all();
        return isset($jadwal[$id]) ? $jadwal[$id] : null;
    }

    public function get_by_hari($hari) {
        $jadwal = $this->get_all();
        $result = array();
        foreach ($jadwal as $j) {
            if (isset($j['hari']) && $j['hari'] == $hari) {
                $result[] = $j;
            }
        }
        return $result;
    }

    public function get_by_dosen($dosen_id) {
        $jadwal = $this->get_all();
        $result = array();
        foreach ($jadwal as $j) {
            if (isset($j['dosen_id']) && $j['dosen_id'] == $dosen_id) {
                $result[] = $j;
            }
        }
        return $result;
    }

    public function get_by_ruangan($ruangan_id) {
        $jadwal = $this->get_all();
        $result = array();
        foreach ($jadwal as $j) {
            if (isset($j['ruangan_id']) && $j['ruangan_id'] == $ruangan_id) {
                $result[] = $j;
            }
        }
        return $result;
    }

    public function insert($data) {
        // Validasi konflik sebelum insert
        if ($this->cek_konflik($data)) {
            return array('error' => 'Konflik jadwal terdeteksi');
        }

        $jadwal = $this->get_all();
        $id = $this->generate_id();
        $data['id'] = $id;
        $data['created_at'] = date('Y-m-d H:i:s');
        $jadwal[$id] = $data;
        $this->session->set_userdata('jadwal', $jadwal);
        return array('success' => true, 'id' => $id);
    }

    public function update($id, $data) {
        $jadwal = $this->get_all();
        if (!isset($jadwal[$id])) {
            return array('error' => 'Jadwal tidak ditemukan');
        }

        // Validasi konflik sebelum update
        if ($this->cek_konflik($data, $id)) {
            return array('error' => 'Konflik jadwal terdeteksi');
        }

        $data['updated_at'] = date('Y-m-d H:i:s');
        $jadwal[$id] = array_merge($jadwal[$id], $data);
        $this->session->set_userdata('jadwal', $jadwal);
        return array('success' => true);
    }

    public function delete($id) {
        $jadwal = $this->get_all();
        if (isset($jadwal[$id])) {
            unset($jadwal[$id]);
            $this->session->set_userdata('jadwal', $jadwal);
            return true;
        }
        return false;
    }

    private function generate_id() {
        return 'jdl_' . time() . '_' . rand(1000, 9999);
    }

    private function cek_konflik($data, $exclude_id = null) {
        $jadwal = $this->get_all();

        foreach ($jadwal as $id => $j) {
            // Skip jika ini adalah jadwal yang sedang diupdate
            if ($exclude_id && $id == $exclude_id) {
                continue;
            }

            // Cek konflik berdasarkan hari, waktu, dosen, dan ruangan
            if ($j['hari'] == $data['hari']) {
                // Cek konflik waktu
                if ($this->is_time_overlap($j['jam_mulai'], $j['jam_selesai'], $data['jam_mulai'], $data['jam_selesai'])) {
                    // Cek konflik dosen
                    if ($j['dosen_id'] == $data['dosen_id']) {
                        return true; // Konflik dengan dosen
                    }
                    // Cek konflik ruangan
                    if ($j['ruangan_id'] == $data['ruangan_id']) {
                        return true; // Konflik dengan ruangan
                    }
                }
            }
        }
        return false;
    }

    private function is_time_overlap($start1, $end1, $start2, $end2) {
        return ($start1 < $end2 && $start1 > $start2) ||
               ($end1 > $start2 && $end1 < $end2) ||
               ($start1 <= $start2 && $end1 >= $end2) ||
               ($start2 <= $start1 && $end2 >= $end1);
    }

    public function get_konflik_info($data, $exclude_id = null) {
        $jadwal = $this->get_all();
        $konflik = array();

        foreach ($jadwal as $id => $j) {
            if ($exclude_id && $id == $exclude_id) {
                continue;
            }

            if ($j['hari'] == $data['hari']) {
                if ($this->is_time_overlap($j['jam_mulai'], $j['jam_selesai'], $data['jam_mulai'], $data['jam_selesai'])) {
                    if ($j['dosen_id'] == $data['dosen_id']) {
                        $konflik[] = array(
                            'type' => 'dosen',
                            'jadwal' => $j,
                            'message' => 'Dosen bentrok dengan jadwal lain'
                        );
                    }
                    if ($j['ruangan_id'] == $data['ruangan_id']) {
                        $konflik[] = array(
                            'type' => 'ruangan',
                            'jadwal' => $j,
                            'message' => 'Ruangan bentrok dengan jadwal lain'
                        );
                    }
                }
            }
        }
        return $konflik;
    }

    public function get_jadwal_minggu() {
        $jadwal = $this->get_all();
        $hari_indonesia = array(
            'Senin' => 'Senin',
            'Selasa' => 'Selasa',
            'Rabu' => 'Rabu',
            'Kamis' => 'Kamis',
            'Jumat' => 'Jumat',
            'Sabtu' => 'Sabtu',
            'Minggu' => 'Minggu'
        );

        $jadwal_minggu = array();
        foreach ($hari_indonesia as $hari) {
            $jadwal_minggu[$hari] = array();
        }

        foreach ($jadwal as $j) {
            if (isset($jadwal_minggu[$j['hari']])) {
                $jadwal_minggu[$j['hari']][] = $j;
            }
        }

        // Sort berdasarkan jam mulai untuk setiap hari
        foreach ($jadwal_minggu as $hari => $jadwal_hari) {
            usort($jadwal_minggu[$hari], function($a, $b) {
                return strtotime($a['jam_mulai']) - strtotime($b['jam_mulai']);
            });
        }

        return $jadwal_minggu;
    }
}