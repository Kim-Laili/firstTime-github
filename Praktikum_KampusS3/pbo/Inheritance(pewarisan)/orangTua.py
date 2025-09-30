class OrangTUa:
    def __init__(self, nama, usia):
        self._nama = nama
        self._usia = usia

    def info(self):
        print (f"Nama : {self._nama}, Usia {self._usia} tahun")
    
    def pekerjaan(slf):
        print("Orang tua saya seorang karyawan swasta")
        
class Anak(OrangTUa):
    def __init__(self, nama, usia, sekolah):
        super().__init__(nama, usia)
        self._sekolah = sekolah

    def info(self):
        print(f"Nama : {self._nama}, Usia : {self._usia} tahun, Sekolah : {self._sekolah}")

    def hobi(self, hobi):
        print(f"{self._nama} memiliki hobi {hobi}.")

orang_tua = OrangTUa("Sudar", 42)
orang_tua.info()
orang_tua.pekerjaan()
anak = Anak("Laili", 18, "SMKN 3 Pamekasan")
anak.info()
anak.hobi("Nonton Drakor")