<?php
class Peminjaman {
    public $kodePinjam;
    public $judulBuku;
    public $peminjam;
    public $tanggalPinjam;
    public $next;
    
    public function __construct($kode, $judul, $peminjam, $tanggal) {
        $this->kodePinjam = $kode;
        $this->judulBuku = $judul;
        $this->peminjam = $peminjam;
        $this->tanggalPinjam = $tanggal;
        $this->next = null;
    }
}

class PerpustakaanLinkedList {
    private $head;
    private $jumlahPeminjaman = 0;
    
    public function tambahPeminjaman($judul, $peminjam, $tanggal) {
        $this->jumlahPeminjaman++;
        $kode = "P" . str_pad($this->jumlahPeminjaman, 3, "0", STR_PAD_LEFT);
        $peminjamanBaru = new Peminjaman($kode, $judul, $peminjam, $tanggal);
        
        if ($this->head == null) {
            $this->head = $peminjamanBaru;
            return;
        }
        
        $current = $this->head;
        while ($current->next != null) {
            $current = $current->next;
        }
        $current->next = $peminjamanBaru;
    }
    
    public function kembalikanBuku($kodePinjam) {
        if ($this->head == null) {
            return "Tidak ada peminjaman yang tercatat!";
        }
        
        // Jika yang dikembalikan adalah buku pertama
        if ($this->head->kodePinjam == $kodePinjam) {
            $peminjaman = $this->head;
            $this->head = $this->head->next;
            return "Buku '{$peminjaman->judulBuku}' telah dikembalikan oleh {$peminjaman->peminjam}";
        }
        
        // Mencari buku yang akan dikembalikan
        $current = $this->head;
        while ($current->next != null && $current->next->kodePinjam != $kodePinjam) {
            $current = $current->next;
        }
        
        // Jika buku ditemukan
        if ($current->next != null) {
            $peminjaman = $current->next;
            $current->next = $current->next->next;
            return "Buku '{$peminjaman->judulBuku}' telah dikembalikan oleh {$peminjaman->peminjam}";
        }
        
        return "Kode peminjaman tidak ditemukan!";
    }
    
    public function tampilkanPeminjaman() {
        if ($this->head == null) {
            echo "Tidak ada peminjaman yang tercatat!\n";
            return;
        }
        
        $current = $this->head;
        while ($current != null) {
            echo "Kode: " . $current->kodePinjam . 
                 "\nJudul: " . $current->judulBuku . 
                 "\nPeminjam: " . $current->peminjam .
                 "\nTanggal: " . $current->tanggalPinjam . "\n\n";
            $current = $current->next;
        }
    }
    
    public function cariBuku($judulBuku) {
        if ($this->head == null) {
            return "Tidak ada peminjaman yang tercatat!";
        }
        
        $current = $this->head;
        $hasil = [];
        
        while ($current != null) {
            if (stripos($current->judulBuku, $judulBuku) !== false) {
                $hasil[] = [
                    'kode' => $current->kodePinjam,
                    'judul' => $current->judulBuku,
                    'peminjam' => $current->peminjam,
                    'tanggal' => $current->tanggalPinjam
                ];
            }
            $current = $current->next;
        }
        
        return count($hasil) > 0 ? $hasil : "Buku tidak ditemukan dalam daftar peminjaman";
    }
    
    public function getJumlahPeminjaman() {
        $count = 0;
        $current = $this->head;
        while ($current != null) {
            $count++;
            $current = $current->next;
        }
        return $count;
    }
}

// Contoh penggunaan
$perpus = new PerpustakaanLinkedList();

// Menambah beberapa peminjaman
$perpus->tambahPeminjaman("Harry Potter", "Andi", "2024-01-20");
$perpus->tambahPeminjaman("Lord of the Rings", "Budi", "2024-01-20");
$perpus->tambahPeminjaman("Clean Code", "Citra", "2024-01-20");

// Menampilkan semua peminjaman
echo "=== Daftar Peminjaman ===\n";
$perpus->tampilkanPeminjaman();

// Mencari buku
echo "=== Mencari Buku 'Harry' ===\n";
print_r($perpus->cariBuku("Harry"));

// Mengembalikan buku
echo "\n=== Pengembalian Buku ===\n";
echo $perpus->kembalikanBuku("P001") . "\n";

// Menampilkan peminjaman setelah pengembalian
echo "\n=== Daftar Peminjaman Setelah Pengembalian ===\n";
$perpus->tampilkanPeminjaman();

echo "Jumlah peminjaman saat ini: " . $perpus->getJumlahPeminjaman() . "\n";
?>