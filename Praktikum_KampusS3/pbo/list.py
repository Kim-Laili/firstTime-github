class Mahasiswa:
    def __init__(self, nama):
        self.nama = nama
        self.mata_kuliah = []  # Properti list kosong untuk menyimpan mata kuliah

    def tambah_mata_kuliah(self, nama_mk):
        self.mata_kuliah.append(nama_mk)  # Menambahkan data ke dalam list
        print(f"Mata kuliah '{nama_mk}' berhasil ditambahkan.")

    def tampilkan_mata_kuliah(self):
        if not self.mata_kuliah:
            print("Belum ada mata kuliah yang diambil.")
        else:
            print(f"Mata kuliah yang diambil oleh {self.nama}:")
            for mk in self.mata_kuliah:
                print(f"- {mk}")


# Contoh penggunaan
mahasiswa1 = Mahasiswa("Andi")
mahasiswa1.tambah_mata_kuliah("Matematika")
mahasiswa1.tambah_mata_kuliah("Fisika")
mahasiswa1.tampilkan_mata_kuliah()

mahasiswa2 = Mahasiswa("Budi")
mahasiswa2.tampilkan_mata_kuliah()  # Mahasiswa belum mengambil mata kuliah