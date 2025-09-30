<?php
// Class Node
class Node {
    public $data; // Data yang disimpan dalam node
    public $next; // Pointer ke node berikutnya

    public function __construct($data) {
        $this->data = $data;
        $this->next = null;
    }
}

// Class LinkedList
class LinkedList {
    private $head; // Pointer ke elemen pertama dalam linked list
    private $tail; // Pointer ke elemen terakhir dalam linked list
    private $size; // Menyimpan jumlah elemen dalam linked list

    public function __construct() {
        $this->head = null;
        $this->tail = null;
        $this->size = 0;
    }

    // Menambahkan elemen ke akhir linked list
    public function append($data) {
        $newNode = new Node($data); // Buat node baru

        if ($this->tail === null) { // Jika linked list kosong
            $this->head = $newNode;
            $this->tail = $newNode;
        } else {
            $this->tail->next = $newNode; // Tambahkan node baru di akhir
            $this->tail = $newNode; // Ubah tail ke node baru
        }

        $this->size++; // Tambahkan ukuran linked list
        echo "Data '$data' telah ditambahkan ke linked list.\n";
    }

    // Menghapus elemen dari linked list
    public function remove($data) {
        if ($this->head === null) { // Jika linked list kosong
            echo "Linked list kosong! Tidak ada elemen yang dapat dihapus.\n";
            return null;
        }

        if ($this->head->data === $data) { // Jika elemen yang dihapus adalah head
            $temp = $this->head;
            $this->head = $this->head->next;

            if ($this->head === null) { // Jika setelah menghapus, linked list kosong
                $this->tail = null;
            }

            $this->size--; // Kurangi ukuran linked list
            echo "Data '{$temp->data}' telah dihapus dari linked list.\n";
            return $temp->data;
        }

        $current = $this->head;
        while ($current->next !== null && $current->next->data !== $data) {
            $current = $current->next;
        }

        if ($current->next === null) { // Elemen tidak ditemukan
            echo "Data '{$data}' tidak ditemukan dalam linked list.\n";
            return null;
        }

        $temp = $current->next;
        $current->next = $current->next->next;

        if ($temp === $this->tail) { // Jika yang dihapus adalah tail
            $this->tail = $current;
        }

        $this->size--; // Kurangi ukuran linked list
        echo "Data '{$temp->data}' telah dihapus dari linked list.\n";
        return $temp->data;
    }

    // Menampilkan semua elemen dalam linked list
    public function display() {
        if ($this->head === null) { // Jika linked list kosong
            echo "Linked list kosong.\n";
            return;
        }

        $current = $this->head;
        echo "Linked list saat ini: ";
        while ($current !== null) {
            echo $current->data . " -> ";
            $current = $current->next;
        }
        echo "NULL\n"; // Penanda akhir linked list
    }

    // Mendapatkan ukuran linked list
    public function getSize() {
        return $this->size;
    }

    // Mengecek apakah linked list kosong
    public function isEmpty() {
        return $this->head === null;
    }
}

// Fungsi untuk menampilkan menu interaktif
function showMenu() {
    echo "\n=== Sistem Pengelolaan Linked List ===\n";
    echo "1. Tambah Data ke Linked List\n";
    echo "2. Hapus Data dari Linked List\n";
    echo "3. Tampilkan Linked List\n";
    echo "4. Tampilkan Total Elemen dalam Linked List\n";
    echo "5. Periksa Apakah Linked List Kosong\n";
    echo "6. Keluar\n";
    echo "Pilih opsi: ";
}

// Simulasi Operasi Linked List
$linkedList = new LinkedList();
do {
    showMenu();
    $choice = trim(fgets(STDIN)); // Ambil input dari pengguna

    switch ($choice) {
        case 1:
            echo "Masukkan data: ";
            $data = trim(fgets(STDIN));
            $linkedList->append($data);
            break;
        case 2:
            echo "Masukkan data yang ingin dihapus: ";
            $data = trim(fgets(STDIN));
            $linkedList->remove($data);
            break;
        case 3:
            $linkedList->display();
            break;
        case 4:
            echo "Total elemen dalam linked list: " . $linkedList->getSize() . "\n";
            break;
        case 5:
            if ($linkedList->isEmpty()) {
                echo "Linked list kosong.\n";
            } else {
                echo "Linked list tidak kosong.\n";
            }
            break;
        case 6:
            echo "Keluar dari sistem pengelolaan linked list.\n";
            break;
        default:
            echo "Pilihan tidak valid. Silakan coba lagi.\n";
    }
} while ($choice != 6);

?>
