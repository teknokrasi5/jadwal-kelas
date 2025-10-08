<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dosen_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('dosen')) {
            $this->session->set_userdata('dosen', array());
        }
    }

    public function get_all() {
        return $this->session->userdata('dosen');
    }

    public function get_by_id($id) {
        $dosen = $this->get_all();
        return isset($dosen[$id]) ? $dosen[$id] : null;
    }

    public function insert($data) {
        $dosen = $this->get_all();
        $id = $this->generate_id();
        $data['id'] = $id;
        $data['created_at'] = date('Y-m-d H:i:s');
        $dosen[$id] = $data;
        $this->session->set_userdata('dosen', $dosen);
        return $id;
    }

    public function update($id, $data) {
        $dosen = $this->get_all();
        if (isset($dosen[$id])) {
            $data['updated_at'] = date('Y-m-d H:i:s');
            $dosen[$id] = array_merge($dosen[$id], $data);
            $this->session->set_userdata('dosen', $dosen);
            return true;
        }
        return false;
    }

    public function delete($id) {
        $dosen = $this->get_all();
        if (isset($dosen[$id])) {
            unset($dosen[$id]);
            $this->session->set_userdata('dosen', $dosen);
            return true;
        }
        return false;
    }

    private function generate_id() {
        return 'dsn_' . time() . '_' . rand(1000, 9999);
    }

    public function get_mata_kuliah_count($dosen_id) {
        $jadwal = $this->session->userdata('jadwal');
        $count = 0;
        if ($jadwal) {
            foreach ($jadwal as $j) {
                if (isset($j['dosen_id']) && $j['dosen_id'] == $dosen_id) {
                    $count++;
                }
            }
        }
        return $count;
    }
}