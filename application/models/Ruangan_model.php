<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ruangan_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('ruangan')) {
            $this->session->set_userdata('ruangan', array());
        }
    }

    public function get_all() {
        return $this->session->userdata('ruangan');
    }

    public function get_by_id($id) {
        $ruangan = $this->get_all();
        return isset($ruangan[$id]) ? $ruangan[$id] : null;
    }

    public function insert($data) {
        $ruangan = $this->get_all();
        $id = $this->generate_id();
        $data['id'] = $id;
        $data['created_at'] = date('Y-m-d H:i:s');
        $ruangan[$id] = $data;
        $this->session->set_userdata('ruangan', $ruangan);
        return $id;
    }

    public function update($id, $data) {
        $ruangan = $this->get_all();
        if (isset($ruangan[$id])) {
            $data['updated_at'] = date('Y-m-d H:i:s');
            $ruangan[$id] = array_merge($ruangan[$id], $data);
            $this->session->set_userdata('ruangan', $ruangan);
            return true;
        }
        return false;
    }

    public function delete($id) {
        $ruangan = $this->get_all();
        if (isset($ruangan[$id])) {
            unset($ruangan[$id]);
            $this->session->set_userdata('ruangan', $ruangan);
            return true;
        }
        return false;
    }

    private function generate_id() {
        return 'rg_' . time() . '_' . rand(1000, 9999);
    }

    public function get_kapasitas_total() {
        $ruangan = $this->get_all();
        $total = 0;
        foreach ($ruangan as $r) {
            $total += isset($r['kapasitas']) ? (int)$r['kapasitas'] : 0;
        }
        return $total;
    }

    public function get_jadwal_count($ruangan_id) {
        $jadwal = $this->session->userdata('jadwal');
        $count = 0;
        if ($jadwal) {
            foreach ($jadwal as $j) {
                if (isset($j['ruangan_id']) && $j['ruangan_id'] == $ruangan_id) {
                    $count++;
                }
            }
        }
        return $count;
    }
}