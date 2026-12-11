<?php

namespace App\Models;

use CodeIgniter\Model;

class MBrand extends Model
{
    protected $dbs;
    protected $table = 'msbrand as br';
    protected $primaryKey = 'brandid';
    protected $returnType = 'array';
    protected $allowedFields = [
        'brandname',
        'description'
    ];

    public function __construct()
    {
        parent::__construct();

        $this->dbs = db_connect();
        $this->builder = $this->dbs->table($this->table);
    }

    public function searchable()
    {
        return [
            null,
            "br.brandname",
            "br.description",
            null
        ];
    }

    public function datatable()
    {
        return $this->builder;
    }

    public function getByName($name)
    {
        return $this->builder
            ->where("LOWER(br.brandname)", strtolower($name))
            ->get()
            ->getRowArray();
    }

    public function getOne($id)
    {
        return $this->builder
            ->where("br.brandid", $id)
            ->get()
            ->getRowArray();
    }

    public function store($data)
    {
        return $this->builder->insert($data);
    }

    public function edit($data, $id)
    {
        return $this->builder->update(
            $data,
            ['brandid' => $id]
        );
    }

    public function destroy($column, $value)
    {
        return $this->builder->delete([
            $column => $value
        ]);
    }
}
