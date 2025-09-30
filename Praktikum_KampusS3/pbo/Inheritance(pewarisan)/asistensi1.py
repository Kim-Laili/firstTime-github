class Hewan:
    def __init__(self, nama, jumlah_kaki, tempat_hidup, makan):
        self._nama = nama
        self._jumlah_kaki = jumlah_kaki
        self._tempat_hidup = tempat_hidup
        self._makan = makan

    def tampilkan_data(self):
        pass

class Herbivora(Hewan):
    def __init__(self, nama, jumlah_kaki, tempat_hidup, makan):
        super().__init__(nama, jumlah_kaki, tempat_hidup, makan)

    def tampilkan_data(self):
        return f"{self._nama} adalah hewan Herbivora dengan {self._jumlah_kaki} kaki yang hidup di tempat {self._tempat_hidup} suka memakan {self._makan}."

class Karnivora(Hewan):
    def __init__(self, nama, jumlah_kaki, tempat_hidup, makan):
        super().__init__(nama, jumlah_kaki, tempat_hidup, makan)

    def tampilkan_data(self):
        return f"{self._nama} adalah hewan Karnivora dengan {self._jumlah_kaki} kaki yang hidup di tempat {self._tempat_hidup} suka memakan {self._makan}."

class Omnivora(Hewan):
    def __init__(self, nama, jumlah_kaki, tempat_hidup, makan):
        super().__init__(nama, jumlah_kaki, tempat_hidup, makan)

    def tampilkan_data(self):
        return f"{self._nama} adalah hewan Omnivora dengan {self._jumlah_kaki}kaki yang hidup di tempat {self._tempat_hidup} suka memakan {self._makan}."

herbivora = Herbivora("Kuda", 4, "Padang", "Rumput")
karnivora = Karnivora("Singa", 4, "Savana", "Daging")
omnivora = Omnivora("Beruang", 4, "Hutan", "Buah dan Daging")

print(herbivora.tampilkan_data())
print(karnivora.tampilkan_data())
print(omnivora.tampilkan_data())  
        
