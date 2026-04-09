<?php
/**
 * Model Kategori
 * Mengelola data kategori pengaduan
 */

require_once __DIR__ . '/Model.php';

class Kategori extends Model {
    protected $table = 'kategori';
    protected $primaryKey = 'id_kategori';
    
    /**
     * Membuat kategori baru
     * @param string $ketKategori
     * @return bool
     */
    public function create($ketKategori) {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (ket_kategori) VALUES (?)");
        return $stmt->execute([$ketKategori]);
    }
    
    /**
     * Mengupdate kategori
     * @param int $id
     * @param string $ketKategori
     * @return bool
     */
    public function update($id, $ketKategori) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET ket_kategori = ? WHERE id_kategori = ?");
        return $stmt->execute([$ketKategori, $id]);
    }
}
