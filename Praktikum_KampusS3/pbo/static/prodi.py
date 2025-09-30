class Prodi:
    informatika = 52
    teknik_sipi = 51
    teknik_industri = 53

    @staticmethod
    def tampilkan_prodi(kode_prodi):
        if kode_prodi == Prodi.informatika:
            return "Informatika"
        elif kode_prodi == Prodi.teknik_sipi:
            return "Teknik Sipil"
        elif kode_prodi == Prodi.teknik_industri:
            return "Teknik Industri"
        else:
            return "Bukan Mahasiswa Teknik"
class Mahasiswa:
    kampus = "Universitas Madura"

    def __init__(self, Nama, Nim, Alamat):
        self.__nama = Nama
        self.__nim = Nim
        self.__alamat = Alamat
        self.__prodi = 0

    def setProdi(self, kode_prodi):
        self.__prodi = kode_prodi

    def tampil(self):
        return f"{self.__nama} - {self.__nim} - {Prodi.tampilkan_prodi(self.__prodi)} - {self.__alamat} - {Mahasiswa.kampus}"

Laili = Mahasiswa("Laili Romadona", "2023520009", "Jl. Kangenan Gg2")
Laili.setProdi(51)
print(Laili.tampil())
Tiar = Mahasiswa("Siti Fathiar Rohmah", "2023520012", "Jl. Bazar")
Tiar.setProdi(52)
print(Tiar.tampil())
print(Mahasiswa.kampus)
print(Prodi.tampilkan_prodi(53))