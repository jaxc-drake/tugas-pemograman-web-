<?php

namespace App\Models;

use CodeIgniter\Model;

class Buku extends Model
{
    protected $table = 'tbl_buku';

    public function getDataBuku($where = false)
    {
        if ($where === false) {
            $builder = $this->db->table($this->table);
            $builder->select('*');
            $builder->orderBy('judul_buku', 'ASC');
            return $builder->get(); // ← ini yang kurang di blok if
        } else {
            $builder = $this->db->table($this->table);
            $builder->select('*');
            $builder->where($where);
            $builder->orderBy('judul_buku', 'ASC');
            return $builder->get();
        }
    }

    public function getDataBukuJoin($where = false)
    {
        $builder = $this->db->table($this->table);
        $builder->select('tbl_buku.*, tbl_kategori.nama_kategori, tbl_rak.nama_rak');
        
        if ($where !== false) {
            $builder->where($where);
        }
        
        $builder->join('tbl_kategori', 'tbl_buku.id_kategori = tbl_kategori.id_kategor', 'LEFT');
        $builder->join('tbl_rak', 'tbl_buku.id_rak = tbl_rak.id_rak', 'LEFT');
        $builder->orderBy('tbl_buku.judul_buku', 'ASC');
        return $builder->get();
    }

    public function saveDataBuku($data)
    {
        $builder = $this->db->table($this->table);
        return $builder->insert($data);
    }

    public function updateDataBuku($data, $where)
    {
        $builder = $this->db->table($this->table);
        $builder->where($where);
        return $builder->update($data);
    }

    public function autoNumber()
    {
        $builder = $this->db->table($this->table);
        $builder->select("id_buku");
        $builder->orderBy("id_buku", "DESC");
        $builder->limit(1);
        return $query = $builder->get();
    }

}
