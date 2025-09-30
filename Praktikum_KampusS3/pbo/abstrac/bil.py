from abc import ABC, abstractmethod

class operasiBilangan(ABC):
    def __init__(self, bil1, bil2):
        self._bilangan1 = bil1
        self._bilangan2 = bil2

    @abstractmethod
    def setBil1(self, bil1):
        pass

    @abstractmethod
    def setBil2(self, bil2):
        pass

    def setBil1Bil2(self, bil1, bil2):
        self._bilangan1 = bil1
        self._bilangan2 = bil2

class Penjumlahan(operasiBilangan):
    def setBil1(self, bil1):
        self._bilangan1 = bil1

    def setBil2(self, bil2):
        self._bilangan2 = bil2

    def hasilPenjumlahan(self):
        return self._bilangan1 + self._bilangan2

    def tampilkanHasil(self):
        return (f"Hasil Penjumlahan: {self.hasilPenjumlahan()}")

penjumlahan = Penjumlahan(5, 10) 
print(penjumlahan.tampilkanHasil())
