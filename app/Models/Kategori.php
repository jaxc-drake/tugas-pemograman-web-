<?php

namespace App\Models;

use CodeIgniter\Model;

class Kategori extends Model
{
    protected $table = 'tbl_kategori';

    public function getDataKategori($where = false)
    {
        if ($where == false) {
            $builder = $this->db->table($this->table);
            $builder->select('*');
            $builder->orderBy('nama_kategori', 'ASC');
            return $query = $builder->get();

        } else {
            $builder = $this->db->table($this->table);
            $builder->select('*');
            $builder->where($where);
            $builder->orderBy('nama_kategori', 'ASC');
            return $query = $builder->get();
        }
    }

    public function saveDataKategori($data)
    {
        $builder = $this->db->table($this->table);
        $builder->insert($data);
    }

    public function updateDataKategori($data, $where)
    {
        $builder = $this->db->table($this->table);
        $builder->where($where);
        return $builder->update($data);
    }

    public function autoNumber()
    {
        $builder = $this->db->table($this->table);
        $builder->select('id_kategor');
        $builder->orderBy('id_kategor', 'DESC');
        $builder->limit(1);
        return $query = $builder->get();
    }

}
