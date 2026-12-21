<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk_kategori_model extends CI_Model
{
    private $_table = 'kategori';

    public function get_all()
    {
        return $this->db->get($this->_table)->result_array();
    }

    public function tambah($data)
    {
        return (bool) $this->db->insert($this->_table, $data);
    }

    public function get_by_id($id)
    {
        return $this->db
            ->where('id_kategori', (int) $id)
            ->get($this->_table)
            ->row_array();
    }

    public function ubah($id, $data)
    {
        $this->db->where('id_kategori', (int) $id);
        return (bool) $this->db->update($this->_table, $data);
    }

    public function hapus($id)
    {
        $this->db->delete($this->_table, ['id_kategori' => (int) $id]);
        return $this->db->affected_rows() > 0;
    }
}