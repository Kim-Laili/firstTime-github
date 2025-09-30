class Prodi:
    nama_nama_prodi = {
        11: "HUKUM",
        21: "MANAJEMEN",
        22: "AKUNTANSI",
        31: "ADMINISTRASI PUBLIK",
        41: "PETERNAKAN",
        51: "TEKNIK SIPIL",
        52: "INFORMATIKA",
        53: "TEKNIK INDUSTRI",
        61: "PENDIDIKAN BAHASA INDONESIA",
        62: "PENDIDIKAN MATEMATIKA",
        63: "PENDIDIKAN BAHASA INGGRIS"
    }
    
    @staticmethod
    def get_nama_prodi(kode):
        return Prodi.nama_nama_prodi.get(kode, "Maaf Prodi tersebut tidak ditemukan")

class Mahasiswa:
    kampus = "Universitas Madura"

    def __init__(self, nama, nim, alamat, email, nomor_hp, kode_prodi):
        self.nama = nama
        self.nim = nim
        self.alamat = alamat
        self.email = email
        self.nomor_hp = nomor_hp
        self.kode_prodi = kode_prodi
        self.nama_nama_prodi = Prodi.get_nama_prodi(kode_prodi)

    def tampilkan_data(self):
        print(f"Nama: {self.nama}")
        print(f"NIM: {self.nim}")
        print(f"Alamat: {self.alamat}")
        print(f"Email: {self.email}")
        print(f"Nomor HP: {self.nomor_hp}")
        print(f"Kampus: {self.kampus}")
        print(f"Prodi: {self.nama_nama_prodi}")


while True:
    nama = input("Masukkan Nama Mahasiswa: ")
    nim = input("Masukkan NIM: ")
    alamat = input("Masukkan Alamat: ")
    email = input("Masukkan Email: ")
    nomor_hp = input("Masukkan Nomor HP: ")
    kode_prodi = int(input("Masukkan Kode Prodi: "))

    mahasiswa = Mahasiswa(nama, nim, alamat, email, nomor_hp, kode_prodi)
    mahasiswa.tampilkan_data()

    lagi = input("Apakah ingin memasukkan data mahasiswa lagi? (ya/tidak): ")
    if lagi.lower() != 'ya':
        break