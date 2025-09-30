from abc import ABC, abstractmethod
class BangunDatar:
    @abstractmethod
    def luas(self):
        pass

class BangunRuang(ABC):
    def __init__(self, bil1, bil2):
        self._bilangan1 = bil1
        self._bilangan2 = bil2

    @abstractmethod
    def setBil1(self, bil1):
        pass

    @abstractmethod
    def setBil2(self, bil2):
        pass

    @abstractmethod
    def setBilangan(self, bil1, bil2):
        pass

    @abstractmethod
    def volumePermukaan(self):
        pass

    # @abstractmethod
    # def luasPermukaan(self):
    #     pass

class Lingkaran (BangunDatar): 
    def luas(bil1):
        return f"Luas Lingkarannya ialah: {3.14 * (bil1 ** 2)}" 
    
class Tabung (BangunRuang, BangunDatar):
    def __init__(self, bil1, bil2):
        super().__init__(bil1, bil2)

    def setBil1(self, bil1):
        self._bilangan1 = bil1


    def setBil2(self, bil2):
        self._bilangan2 = bil2

    def setBilangan(self, bil1, bil2):
        self._bilangan1 = bil1
        self._bilangan2 = bil2

    def volumePermukaan(self):  
        return f"Volume Permukaan Tabung: {3.14 * (self._bilangan1 ** 2) * self._bilangan2}" 
    
    def luas(self):    
        return f"Luas Permukaan Tabung: {2 * 3.14 * self._bilangan1 * (self._bilangan1 + self._bilangan2)}"

class Kerucut (BangunRuang, BangunDatar):
    def __init__(self, bil1, bil2, bil3):
        super().__init__(bil1, bil2)
        self._bilangan3 = bil3

    def setBil1(self, bil1):
        self._bilangan1 = bil1


    def setBil2(self, bil2):
        self._bilangan2 = bil2

    def setBil2(self, bil3):
        self._bilangan3 = bil3

    def setBilangan(self, bil1, bil2, bil3):
        self._bilangan1 = bil1
        self._bilangan2 = bil2
        self._bilangan3 = bil3

    def volumePermukaan(self):  
        return f"Volume Permukaan Kerucut: {0.33 * 3.14 * (self._bilangan1 ** 2) * self._bilangan2}" 
        
    def luas(self):    
        return f"Luas Permukaan Kerucut: {3.14 * self._bilangan1 * (self._bilangan1 + self._bilangan3)}"

tabung = Tabung(4, 4)
kerucut = Kerucut(2, 3, 4)
print(Lingkaran.luas(4))
def iniRuang(hitungRuang):
    print(hitungRuang.luas())
    print(hitungRuang.volumePermukaan())
iniRuang(tabung)
iniRuang(kerucut)