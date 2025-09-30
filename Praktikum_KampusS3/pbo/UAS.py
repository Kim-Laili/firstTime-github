class Perpustakaan:
    def __init__(self, nama, alamat):
        self._instance = isinstance
        self._nama = nama
        self._alamat = alamat
        self._transaksi = []
        self._pustakawan = []

    def getInstance(self):
        pass

    def tambahPustakawan(self, pustakawan):
        self._pustakawan.append(pustakawan)

    def tambahTransaksi(self, transaksi):
        self._transaksi.append(transaksi)

    def buatLaporan(self):
        return (f"Perpustakaan: {self._nama} berlokasi di {self._alamat} Jumlah pustakawan: {(self._pustakawan)} Jumlah transaksi: {(self._transaksi)}")

class Pustakawan(Perpustakaan):
    def __init__(self, id, nama, email, maksimumPinjamPerhari, transaksi):
        self._id = id
        self._nama = nama
        self._email = email
        self._maksimumPinjamPerhari = ''
        self._transaksi = []

def prosesPinjamBuku(self, pengguna, buku):
    pass
def prosesKembalikanBuku(self, transaksi):
    pass

class Buku:
    def __init__(self, id, judul, pengarang, isbn, katagori, tersedia=True):
        self._id = id
        self._judul = judul
        self._pengarang = pengarang
        self._isbn = isbn
        self._katagori = katagori
        self._tersedia = tersedia

    def lihatDetail(self):
        return f"ID {self._id} Judulnya {self._judul} Pengarang {self._pengarang} ISBN {self._isbn} Kategori {self._katagori} Tersedia {self._tersedia}"

    def getTersedia(self):
        pass

    def getJudul(self):
        return self._judul

    def getIsbn(self):
        return self._isbn

    def getKatagori(self):
        return self._katagori
    
    def getPengarang(self):
        pass

class Katalog(Buku):
    def __init__(self, buku):
        self._buku = []

def cariMenurutJudul(self, judul):
    pass
def cariMenurutPengarang(self, pengarang):
    pass
def cariMenurutKatagori(self, katagori):
    pass
def tambahBuku(self, buku):
    pass
def hapusBuku(self, buku):
    pass

class Pengguna(Pustakawan):
    _id_Pengguna = ""
    _nama = ""
    _email = ""
    _maksimumPinjam = 0
    _transaksi = []

def cekStatusKeanggotaan(self):
    pass
def lihatInformasi(self):
    pass
def bukuDipinjam(self):
    pass
def bukuDikembalikan(self):
    pass
def GetmaksimumPinjamPerhari(self):
    pass
def tambahTransaksi(self, transaksi):
    pass
def hapusTransaksi(self, transaksi):
    pass

class Transaksi(Pengguna):
    _id = 0
    _pengguna = Pengguna
    _buku = []
    _pustakawan = Pustakawan
    _tanggalPinjam = ""
    _tanggalBatasKembali = ""
    _tanggalKembali = ""
    _denda = ''
    _dikembalikan = ""

    def __init__(self, id, pengguna, pustakawan, buku):
        self.id = id
        self.pengguna = pengguna
        self.pustakawan = pustakawan
        self._buku = buku

def generateld(self):
    pass

class Mahasiswa():
    def __init__(self, idSiswa, jurusan):
        self._idSiswa = ""
        self._jurusan = ""



perpus1 = Perpustakaan("Unira", "Jl. Panglegur Pamekasan")
print(perpus1.buatLaporan())
buku1 = Buku(1, "Pemrograman Python", "Imron", "12345678910", "Teknik Informatika")
print(buku1.lihatDetail())