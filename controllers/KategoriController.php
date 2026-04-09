<?php
/**
 * KategoriController
 * Mengelola kategori pengaduan
 */

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Kategori.php';

class KategoriController extends Controller {
    private $kategoriModel;
    
    public function __construct() {
        $this->kategoriModel = new Kategori();
    }
    
    /**
     * Daftar kategori
     */
    public function index() {
        $this->requireLogin('admin');
        
        $kategori = $this->kategoriModel->getAll();
        $flash = $this->getFlash();
        
        $this->view('admin/kategori', [
            'kategori' => $kategori,
            'flash' => $flash
        ]);
    }
    
    /**
     * Simpan kategori baru
     */
    public function store() {
        $this->requireLogin('admin');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ketKategori = $_POST['ket_kategori'] ?? '';
            
            if (empty($ketKategori)) {
                $this->setFlash('error', 'Nama kategori tidak boleh kosong');
                $this->redirect('?page=kategori');
                return;
            }
            
            $this->kategoriModel->create($ketKategori);
            $this->setFlash('success', 'Kategori berhasil ditambahkan');
            $this->redirect('?page=kategori');
        }
    }
    
    /**
     * Update kategori
     */
    public function update() {
        $this->requireLogin('admin');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id_kategori'] ?? '';
            $ketKategori = $_POST['ket_kategori'] ?? '';
            
            if (empty($id) || empty($ketKategori)) {
                $this->setFlash('error', 'Data tidak lengkap');
                $this->redirect('?page=kategori');
                return;
            }
            
            $this->kategoriModel->update($id, $ketKategori);
            $this->setFlash('success', 'Kategori berhasil diupdate');
            $this->redirect('?page=kategori');
        }
    }
    
    /**
     * Hapus kategori
     */
    public function delete() {
        $this->requireLogin('admin');
        
        $id = $_GET['id'] ?? '';
        
        if (empty($id)) {
            $this->setFlash('error', 'ID kategori tidak ditemukan');
            $this->redirect('?page=kategori');
            return;
        }
        
        $this->kategoriModel->delete($id);
        $this->setFlash('success', 'Kategori berhasil dihapus');
        $this->redirect('?page=kategori');
    }
}
