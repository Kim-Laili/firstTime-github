from abc import ABC, abstractmethod

class Sekolah(ABC):
    def __init__(self, nama_siswa, nama_sekolah, jenjang):
        self.nama_siswa = nama_siswa
        self.nama_sekolah = nama_sekolah
        self.jenjang = jenjang
    
    @abstractmethod
    def totalBiaya(self):
        pass
    
    @abstractmethod
    def keterangan(self):
        pass

class SD(Sekolah):
    def __init__(self, nama_siswa, nama_sekolah, kelas):
        super().__init__(nama_siswa, nama_sekolah, "SD")
        self.kelas = kelas
    
    def totalBiaya(self):
        biaya_sekolah_tahunan = 100000
        uang_buku = 250000
        uang_seragam = 550000
        
        if self.kelas == 1:
            return biaya_sekolah_tahunan + uang_seragam
        elif self.kelas >= 2 and self.kelas <= 5:
            return biaya_sekolah_tahunan + uang_buku
        else:  
            biaya_lepas_pisah = 200000
            return biaya_sekolah_tahunan + uang_buku + biaya_lepas_pisah
    
    def keterangan(self):
        return (f"siswa dengan {self.nama_siswa} dengan {self.jenjang} bersekolah di {self.nama_sekolah}, kelas {self.kelas} membayar biaya tahunan sebesar {self.totalBiaya()}")
    
class SMP(Sekolah):
    def __init__(self, nama_siswa, nama_sekolah, kelas):
        super().__init__(nama_siswa, nama_sekolah, "SD")
        self.kelas = kelas
    
    def totalBiaya(self):
        biaya_sekolah_tahunan = 150000
        uang_buku = 300000
        uang_seragam = 850000
        biaya_lepas_pisah = 200000
        
        if self.kelas == 1:
            return uang_buku + biaya_sekolah_tahunan + uang_seragam
        elif self.kelas == 2 :
            return uang_buku + biaya_sekolah_tahunan
        elif self.kelas == 3 :
            return uang_buku + biaya_sekolah_tahunan + biaya_lepas_pisah

    
    def keterangan(self):
        return f"siswa dengan {self.nama_siswa} dengan {self.jenjang} bersekolah di {self.nama_sekolah}, kelas {self.kelas} membayar biaya tahunan sebesar {self.totalBiaya()}"
    
class SMA(Sekolah):
    def __init__(self, nama_siswa, nama_sekolah, kelas):
        super().__init__(nama_siswa, nama_sekolah, "SD")
        self.kelas = kelas
    
    def totalBiaya(self):
        biaya_sekolah_tahunan = 200000
        uang_buku = 350000
        uang_seragam = 1050000
        biaya_lepas_pisah = 500000
        
        if self.kelas == 1:
            return uang_buku + biaya_sekolah_tahunan + uang_seragam
        elif self.kelas == 2 :
            return uang_buku + biaya_sekolah_tahunan
        elif self.kelas == 3 :
            return uang_buku + biaya_sekolah_tahunan + biaya_lepas_pisah

    
    def keterangan(self):
        return f"siswa dengan {self.nama_siswa} dengan {self.jenjang} bersekolah di {self.nama_sekolah}, kelas {self.kelas} membayar biaya tahunan sebesar {self.totalBiaya()}"

dio = SD("Dio", "SDN Barurambat kota 1", 3)
def anggota(hasil):
    print(hasil.keterangan())
    print(hasil.totalBiaya())

anggota(dio)
sinta = SMP("Sinta","SMPN1 Pamekasan","1")
def anggota(hasil):
    print(hasil.keterangan())
    print(hasil.totalBiaya())

anggota(sinta)
mario = SMA("Mario","SMA 4 Pamekasan",3)
def anggota(hasil):
    print(hasil.keterangan())
    print(hasil.totalBiaya())

anggota(mario)