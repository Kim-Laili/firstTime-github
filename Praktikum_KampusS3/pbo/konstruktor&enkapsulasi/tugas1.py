class Matakuliah:
    def __init__(self, kode, nama, sks, dosen):
        self.__kode = kode
        self.__nama = nama
        self.__sks = sks
        self.__dosen = dosen
    
    def getkode(self):
        return self.__kode
    
    def setkode(self, kode):
        self.__kode = kode
    
    def getnama(self):
        return self.__nama
    
    def setnama(self, nama):
        self.__nama = nama
    
    def getsks(self):
        return self.__sks
    
    def setsks(self, sks):
        if sks >= 0:
            self.__sks = sks
        else:
            self.__sks = 0
    
    def getdosen(self):
        return self.__dosen
    
    def setdosen(self, dosen):
        self.__dosen = dosen
    
MKPBO = Matakuliah("INF_21523007", "Pemrograman Berorientasi Objek", 3, "VINA ALVIONITA, S.KOM.")
MKSIMBADA = Matakuliah("INF_21523006", "Sistem Basis Data", 4, "ABD WAHAB SYAHRONI, S.KOM, M.KOM.")
MKJARKOM = Matakuliah("INF_21523004", "Jaringan Komputer", 3, "SHOIRUDDIN, S.KOM.")
MKSTRUKTUR_DATA = Matakuliah("INF_21523005", "Struktur Data", 3, "MUHAMMAD UMAR MANSYUR, S.KOM.")

print("=== Data Mata Kuliah PBO ===")
print("Kode:", MKPBO.getkode())
print("Nama:", MKPBO.getnama())
print("SKS:", MKPBO.getsks())
print("Dosen:", MKPBO.getdosen())
print()

print("=== Data Mata Kuliah Sistem Basis Data ===")
print("Kode:", MKSIMBADA.getkode())
print("Nama:", MKSIMBADA.getnama())
print("SKS:", MKSIMBADA.getsks())
print("Dosen:", MKSIMBADA.getdosen())
print()

print("=== Data Mata Kuliah Jaringan Komputer ===")
print("Kode:", MKJARKOM.getkode())
print("Nama:", MKJARKOM.getnama())
print("SKS:", MKJARKOM.getsks())
print("Dosen:", MKJARKOM.getdosen())
print()

print("=== Data Mata Kuliah Struktur Data ===")
print("Kode:", MKSTRUKTUR_DATA.getkode())
print("Nama:", MKSTRUKTUR_DATA.getnama())
print("SKS:", MKSTRUKTUR_DATA.getsks())
print("Dosen:", MKSTRUKTUR_DATA.getdosen())
            