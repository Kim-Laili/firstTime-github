<?php
class CircularQueue {
    private $queue; // Menyimpan elemen-elemen dalam antrian
    private $front = 0; // Inisialisasi front
    private $rear = -1; // Inisialisasi rear
    private $maxSize; // Ukuran maksimum antrian
    private $currentSize = 0; // Inisialisasi currentSize // Jumlah elemen saat ini

    public function __construct($size) {
        $this->maxSize = $size;
        $this->queue = array_fill(0, $size, null); // Inisialisasi array dengan ukuran yang diberikan
        echo "Circular Queue dibuat dengan ukuran: $size\n";
    }

    public function tambahData($item) {
        echo "Mencoba menambah data: $item\n";

        if ($this->isFull()) {
            echo "GAGAL: Queue sudah penuh! Memperbesar ukuran queue.\n";
            $this->resize(); // Memperbesar ukuran queue jika penuh
        }

        $this->rear = ($this->rear + 1) % $this->maxSize; // Update rear dengan sirkular
        $this->queue[$this->rear] = $item; // Tambahkan item ke posisi rear
        $this->currentSize++; // Increment currentSize
        echo "BERHASIL: Data " . $item . " ditambahkan\n";
        echo "- Posisi rear sekarang: " . $this->rear . "\n";
        echo "- Jumlah data saat ini: " . $this->currentSize . "\n\n";
    }

    public function hapusData() {
        echo "Mencoba menghapus data\n";

        if ($this->isEmpty()) {
            echo "GAGAL: Queue masih kosong!\n";
            return; // Tidak ada data untuk dihapus
        }

        $item = $this->queue[$this->front]; // Ambil item dari front
        $this->queue[$this->front] = null; // Menghapus data
        $this->front = ($this->front + 1) % $this->maxSize; // Update front dengan sirkular
        $this->currentSize--; // Decrement currentSize
        echo "BERHASIL: Data " . $item . " dihapus\n";
        echo "- Posisi front sekarang: " . $this->front . "\n";
        echo "- Sisa data: " . $this->currentSize . "\n\n";
    }

    public function isFull() {
        return $this->currentSize == $this->maxSize; // Memeriksa apakah queue penuh
    }

    public function isEmpty() {
        return $this->currentSize == 0; // Memeriksa apakah queue kosong
    }

    public function tampilkanData() {
        echo "Status Queue:\n";

        if ($this->isEmpty()) {
            echo "Queue kosong!\n";
            echo "- Front: " . $this->front . "\n";
            echo "- Rear: " . $this->rear . "\n";
            return; // Tidak ada data untuk ditampilkan
        }

        echo "Isi Queue:\n";
        for ($i = 0; $i < $this->currentSize; $i++) {
            $index = ($this->front + $i) % $this->maxSize; // Menghitung indeks dengan sirkular
            echo "[$index] => " . $this->queue[$index] . "\n"; // Menampilkan elemen
        }
        echo "- Front: " . $this->front . "\n";
        echo "- Rear: " . $this->rear . "\n";
        echo "- Jumlah data: " . $this->currentSize . "\n\n";
    }

    private function resize() {
        $newSize = $this->maxSize * 2; // Menggandakan ukuran
        $newQueue = array_fill(0, $newSize, null); // Membuat queue baru dengan ukuran baru

        for ($i = 0; $i < $this->currentSize; $i++) {
            $newQueue[$i] = $this->queue[($this->front + $i) % $this->maxSize]; // Menyalin elemen ke queue baru
        }

        $this->queue = $newQueue; // Mengganti queue lama dengan queue baru
        $this->front = 0; // Reset front ke 0
        $this->rear = $this->currentSize - 1; // Set rear ke elemen terakhir yang ada
        $this->maxSize = $newSize; // Update ukuran maksimum antrian

        echo "Queue diperbesar menjadi ukuran: $newSize\n";
    }
}

// Demonstrasi penggunaan CircularQueue
echo "=== DEMOSTRASI CIRCULAR QUEUE ===\n\n";

$antrian = new CircularQueue(5); // Membuat antrian dengan ukuran 5

// Menambahkan data ke antrian
$antrian->tambahData(12);
$antrian->tambahData(23);
$antrian->tambahData(34);
$antrian->tambahData(45);
$antrian->tambahData(56);

$antrian->tampilkanData(); // Menampilkan status antrian

// Menghapus beberapa data dari antrian
$antrian->hapusData();
$antrian->hapusData();

$antrian->tampilkanData(); // Menampilkan status antrian setelah penghapusan

// Menambahkan lebih banyak data untuk menguji resize
$antrian->tambahData(67);
$antrian->tambahData(78);
$antrian->tampilkanData(); // Menampilkan status antrian setelah penambahan
?>