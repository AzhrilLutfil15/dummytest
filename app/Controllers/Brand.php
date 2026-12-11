<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Helpers\Datatables\Datatables;
use App\Models\MBrand;
use CodeIgniter\HTTP\ResponseInterface;
use Exception;

class Brand extends BaseController
{
    protected $brandModel;
    protected $bc;
    protected $db;

    public function __construct()
    {
        $this->brandModel = new MBrand();
        $this->db = db_connect();

        $this->bc = [
            [
                'Setting',
                'Brand'
            ]
        ];
    }

    // Menampilkan halaman utama Brand
    public function index()
    {
        return view('master/brand/v_brand', [
            'title' => 'Brand',
            'akses' => null,
            'breadcrumb' => $this->bc,
            'section' => 'Setting User',
        ]);
    }

    // Mengambil data Brand untuk DataTables
    public function datatable()
    {
        $table = Datatables::method(
            [MBrand::class, 'datatable'],
            'searchable'
        )->make();

        $table->updateRow(function ($db, $no) {

            $brandId = encrypting($db->brandid);

            $btn_edit = "<button type='button'
                class='btn btn-sm btn-warning'
                onclick=\"modalForm(
                    'Update Brand',
                    'modal-lg',
                    '" . getURL('brand/form/' . $brandId) . "',
                    {identifier: this}
                )\">
                <i class='bx bx-edit-alt'></i>
            </button>";

            $btn_hapus = "<button type='button'
                class='btn btn-sm btn-danger'
                onclick=\"modalDelete(
                    'Delete Brand',
                    {
                        'link':'" . getURL('brand/delete') . "',
                        'id':'" . $brandId . "',
                        'pagetype':'table'
                    }
                )\">
                <i class='bx bx-trash'></i>
            </button>";

            return [
                $no,
                htmlspecialchars($db->brandname, ENT_QUOTES, 'UTF-8'),
                htmlspecialchars($db->description ?? '', ENT_QUOTES, 'UTF-8'),
                "<div style='display:flex;align-items:center;justify-content:center;'>
                    $btn_edit&nbsp;$btn_hapus
                </div>"
            ];
        });

        $table->toJson();
    }

    // Menampilkan form tambah atau edit
    public function forms($brandid = '')
    {
        $form_type = empty($brandid) ? 'add' : 'edit';
        $row = [];

        if (!empty($brandid)) {
            $brandid = decrypting($brandid);
            $row = $this->brandModel->getOne($brandid);

            if (empty($row)) {
                return $this->response->setStatusCode(404)
                    ->setJSON(['pesan' => 'Data Brand tidak ditemukan.']);
            }
        }

        $dt['view'] = view('master/brand/v_form', [
            'form_type' => $form_type,
            'row' => $row,
            'id' => $brandid
        ]);

        $dt['csrfToken'] = csrf_hash();

        return $this->response->setJSON($dt);
    }

    // Menambahkan Brand baru
    public function addData()
    {
        $brandname = trim($this->request->getPost('brandname') ?? '');
        $description = trim($this->request->getPost('description') ?? '');

        $this->db->transBegin();

        try {
            if ($brandname === '') {
                throw new Exception('Nama Brand harus diisi!');
            }

            if (mb_strlen($brandname) > 100) {
                throw new Exception('Nama Brand maksimal 100 karakter!');
            }

            if (!preg_match('/^[\p{L}\p{N}\s&().,_-]+$/u', $brandname)) {
                throw new Exception('Nama Brand mengandung karakter yang tidak diperbolehkan!');
            }

            if (mb_strlen($description) > 255) {
                throw new Exception('Deskripsi maksimal 255 karakter!');
            }

            // Cek apakah nama Brand sudah digunakan
            $cekBrand = $this->brandModel->getByName($brandname);

            if (!empty($cekBrand)) {
                throw new Exception('Nama Brand sudah terdaftar!');
            }

            $this->brandModel->store([
                'brandname' => $brandname,
                'description' => $description
            ]);

            if ($this->db->transStatus() === false) {
                throw new Exception('Gagal menyimpan data Brand ke database!');
            }

            $this->db->transCommit();

            $res = [
                'sukses' => '1',
                'pesan' => 'Brand berhasil ditambahkan!',
                'csrfToken' => csrf_hash()
            ];

        } catch (Exception $e) {
            $this->db->transRollback();

            $res = [
                'sukses' => '0',
                'pesan' => $e->getMessage(),
                'csrfToken' => csrf_hash()
            ];
        }

        return $this->response->setJSON($res);
    }

    // Mengubah data Brand
    public function updateData()
    {
        $brandid = $this->request->getPost('brandid');
        $brandname = trim($this->request->getPost('brandname') ?? '');
        $description = trim($this->request->getPost('description') ?? '');

        $this->db->transBegin();

        try {
            if (empty($brandid)) {
                throw new Exception('ID Brand tidak ditemukan!');
            }

            if ($brandname === '') {
                throw new Exception('Nama Brand harus diisi!');
            }

            if (mb_strlen($brandname) > 100) {
                throw new Exception('Nama Brand maksimal 100 karakter!');
            }

            if (!preg_match('/^[\p{L}\p{N}\s&().,_-]+$/u', $brandname)) {
                throw new Exception('Nama Brand mengandung karakter yang tidak diperbolehkan!');
            }

            if (mb_strlen($description) > 255) {
                throw new Exception('Deskripsi maksimal 255 karakter!');
            }

            // Pastikan data Brand memang tersedia
            $row = $this->brandModel->getOne($brandid);

            if (empty($row)) {
                throw new Exception('Data Brand tidak ditemukan!');
            }

            // Cek nama Brand agar tidak sama dengan data lain
            $cekBrand = $this->brandModel->getByName($brandname);

            if (!empty($cekBrand) && $cekBrand['brandid'] != $brandid) {
                throw new Exception('Nama Brand sudah digunakan oleh Brand lain!');
            }

            $this->brandModel->edit([
                'brandname' => $brandname,
                'description' => $description
            ], $brandid);

            if ($this->db->transStatus() === false) {
                throw new Exception('Gagal memperbarui data Brand!');
            }

            $this->db->transCommit();

            $res = [
                'sukses' => '1',
                'pesan' => 'Data Brand berhasil diperbarui!',
                'csrfToken' => csrf_hash()
            ];

        } catch (Exception $e) {
            $this->db->transRollback();

            $res = [
                'sukses' => '0',
                'pesan' => $e->getMessage(),
                'csrfToken' => csrf_hash()
            ];
        }

        return $this->response->setJSON($res);
    }

    // Menghapus data Brand
    public function deleteData()
    {
        $id = $this->request->getPost('id');

        $this->db->transBegin();

        try {
            if (empty($id)) {
                throw new Exception('ID Brand tidak ditemukan!');
            }

            // Membuka kembali ID yang sebelumnya dienkripsi
            $brandid = decrypting($id);

            $row = $this->brandModel->getOne($brandid);

            if (empty($row)) {
                throw new Exception('Data Brand tidak ditemukan!');
            }

            $this->brandModel->destroy('brandid', $brandid);

            if ($this->db->transStatus() === false) {
                throw new Exception('Gagal menghapus data Brand!');
            }

            $this->db->transCommit();

            $res = [
                'sukses' => '1',
                'pesan' => 'Data Brand berhasil dihapus!',
                'csrfToken' => csrf_hash()
            ];

        } catch (Exception $e) {
            $this->db->transRollback();

            $res = [
                'sukses' => '0',
                'pesan' => $e->getMessage(),
                'csrfToken' => csrf_hash()
            ];
        }

        return $this->response->setJSON($res);
    }
}
