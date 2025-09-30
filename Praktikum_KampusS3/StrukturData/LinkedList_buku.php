<?php
// Kelas untuk mewakili node tugas dalam linked list
class TaskNode {
    public $id;           // ID tugas
    public $description;  // Deskripsi tugas
    public $date;         // Tanggal atau waktu pembuatan tugas
    public $next;         // Referensi ke node tugas berikutnya

    // Konstruktor untuk inisialisasi node tugas
    public function __construct($id, $description, $date) {
        $this->id = $id;
        $this->description = $description;
        $this->date = $date;
        $this->next = null;
    }
}

// Kelas untuk mengelola linked list tugas di aplikasi
class ToDoList {
    private $head; // Kursi pertama dalam linked list

    // Konstruktor untuk menginisialisasi linked list tugas
    public function __construct() {
        $this->head = null;
    }

    // Fungsi untuk menambah tugas baru
    public function addTask($id, $description, $date) {
        $newTask = new TaskNode($id, $description, $date);

        if ($this->head === null) {
            $this->head = $newTask; // Jika linked list kosong, tugas baru menjadi kepala
        } else {
            $current = $this->head;
            while ($current->next !== null) {
                $current = $current->next;
            }
            $current->next = $newTask; // Tambahkan tugas di akhir linked list
        }
        echo "Tugas '$description' berasil ditambahkan.\n"; // Pesan konfirmasi
    }

    // Fungsi untuk menampilkan semua tugas
    public function displayTasks() {
        if ($this->head === null) {
            echo "Tidak ada tugas .\n"; // Jika tidak ada tugas
            return;
        }

        $current = $this->head;
        while ($current !== null) {
            echo "ID: " . $current->id . ", Deskripsi: " . $current->description . ", Date: " . $current->date . "\n"; // Menampilkan detail tugas
            $current = $current->next;
        }
    }

    // Fungsi untuk mencari tugas berdasarkan ID
    public function searchTask($id) {
        $current = $this->head;

        while ($current !== null) {
            if ($current->id === $id) {
                echo "Task found: ID: " . $current->id . ", Description: " . $current->description . ", Date: " . $current->date . "\n"; // Tugas ditemukan
                return;
            }
            $current = $current->next;
        }
        echo "Task with ID '$id' not found.\n"; // Jika tugas tidak ditemukan
    }

    // Fungsi untuk menghapus tugas berdasarkan ID
    public function deleteTask($id) {
        if ($this->head === null) {
            echo "No tasks available to delete.\n"; // Jika tidak ada tugas yang bisa dihapus
            return;
        }

        if ($this->head->id === $id) {
            $this->head = $this->head->next; // Hapus tugas pertama
            echo "Task with ID '$id' successfully deleted.\n"; // Konfirmasi penghapusan
            return;
        }

        $current = $this->head;
        while ($current->next !== null) {
            if ($current->next->id === $id) {
                $current->next = $current->next->next; // Hapus tugas dari tengah atau akhir
                echo "Task with ID '$id' successfully deleted.\n"; // Konfirmasi penghapusan
                return;
            }
            $current = $current->next;
        }
        echo "Task with ID '$id' not found.\n"; // Jika tugas tidak ditemukan
    }
}

// Contoh Penggunaan
$toDoList = new ToDoList();
$toDoList->addTask(1, "Read book", "2024-12-10 10:00:00");
$toDoList->addTask(2, "Write article", "2024-12-10 12:00:00");
$toDoList->addTask(3, "Send email", "2024-12-10 14:00:00");

echo "\nTask List:\n";
$toDoList->displayTasks();

echo "\nSearch Task:\n";
$toDoList->searchTask(2);
$toDoList->searchTask(4);

echo "\nDelete Task:\n";
$toDoList->deleteTask(2);
$toDoList->displayTasks();
?>
