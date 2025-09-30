from abc import ABC, abstractmethod
class Profesi(ABC):
    def __init__(self, nama):
        self._nama = nama

    @abstractmethod
    def profesi(self):
        pass
class Pekerjaan(ABC):
    @abstractmethod
    def pekerjaan(self):
        pass

class Ayah(Profesi, Pekerjaan):
    def __init__(self, nama, pekerjaan):
        super().__init__(nama)
        self._pekerjaan = pekerjaan
    
    def pekerjaan(self):
        return f"{self._nama} bekerja sebagai {self._pekerjaan}"
    def profesi(self):
        return f"Bekerja membantu istri mengurus rumah"

class Suami(Profesi, Pekerjaan):
    def __init__(self, nama, pekerjaan):
        super().__init__(nama)
        self._pekerjaan = pekerjaan
    
    def pekerjaan(self):
        return f"{self._nama} bekerja sebagai {self._pekerjaan}"
    def profesi(self):
        return f"Bekerja mencari nafkah"
sudar = Ayah("Bapak Sudar", "Servis")
sonar = Suami("Bapak Sonar", "Pegawai Negeri Sipil")
def pria(peran):
    print(peran.profesi())
    print(peran.pekerjaan())
pria(sudar)
pria(sonar)