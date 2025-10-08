<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MataKuliah_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('mata_kuliah')) {
            $this->session->set_userdata('mata_kuliah', array());
        }
    }

    public function get_all() {
        return $this->session->userdata('mata_kuliah');
    }

    public function get_by_id($id) {
        $mata_kuliah = $this->get_all();
        return isset($mata_kuliah[$id]) ? $mata_kuliah[$id] : null;
    }

    public function insert($data) {
        $mata_kuliah = $this->get_all();
        $id = $this->generate_id();
        $data['id'] = $id;
        $data['created_at'] = date('Y-m-d H:i:s');
        $mata_kuliah[$id] = $data;
        $this->session->set_userdata('mata_kuliah', $mata_kuliah);
        return $id;
    }

    public function update($id, $data) {
        $mata_kuliah = $this->get_all();
        if (isset($mata_kuliah[$id])) {
            $data['updated_at'] = date('Y-m-d H:i:s');
            $mata_kuliah[$id] = array_merge($mata_kuliah[$id], $data);
            $this->session->set_userdata('mata_kuliah', $mata_kuliah);
            return true;
        }
        return false;
    }

    public function delete($id) {
        $mata_kuliah = $this->get_all();
        if (isset($mata_kuliah[$id])) {
            unset($mata_kuliah[$id]);
            $this->session->set_userdata('mata_kuliah', $mata_kuliah);
            return true;
        }
        return false;
    }

    private function generate_id() {
        return 'mk_' . time() . '_' . rand(1000, 9999);
    }

    public function get_total_sks() {
        $mata_kuliah = $this->get_all();
        $total = 0;
        foreach ($mata_kuliah as $mk) {
            $total += isset($mk['sks']) ? (int)$mk['sks'] : 0;
        }
        return $total;
    }
}