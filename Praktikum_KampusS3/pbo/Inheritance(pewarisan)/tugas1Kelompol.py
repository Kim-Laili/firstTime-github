class Personal:
    def __init__(self, nik, nama, nomerBPJS):
        self.nik = nik
        self.nama = nama
        self.nomorBPJS = nomerBPJS

    def getNama(self):
        return self.nama

    def getNIK(self):
        return self.nik

    def setNomorBPJS(self, nomor):
        self.nomorBPJS = nomor

    def getNomorBPJS(self):
        return self.nomorBPJS

    def isBPJS(self):
        return self.nomorBPJS is not None and self.nomorBPJS != ""

class Pasien(Personal):
    def __init__(self, nik, nama, nomerBPJS):
        super().__init__(nik, nama, nomerBPJS)

class Staff(Personal):
    def __init__(self, nik, nama, nomerBPJS, gaji):
        super().__init__(nik, nama, nomerBPJS)
        self._gaji = gaji

    def setGaji(self, gaji):
        self._gaji = gaji

    def getGaji(self):
        return self._gaji
    
class Dokter(Staff):
    def __init__(self, nik, nama):
        super().__init__(nik, nama) 
        self._spesialisasi = None

    def setSpesialisasi(self, spesialisasi):
        self._spesialisasi = spesialisasi

    def getSpesialisasi(self):
        return self._spesialisasi

    def isSpesialis(self):
        return self._spesialisasi is not None and self._spesialisasi != ""

    def hitungGaji(self):
        if self.isSpesialis():
            return self._gaji 
        return self._gaji

class Pegawai(Staff):
    def __init__(self, nik, nama, nomerBPJS, gaji):
        super().__init__(nik, nama, nomerBPJS, gaji)
