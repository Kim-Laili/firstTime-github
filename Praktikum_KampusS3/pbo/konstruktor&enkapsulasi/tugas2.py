class Bus:
    __jumlah_penumpang = 0
    __kapasitas = 0
    
    def atur_kapasitas(self, kapasitas_baru):
        self.__kapasitas = kapasitas_baru
    
    def lihat_penumpang(self):
        return self.__jumlah_penumpang

    def lihat_kapasitas(self):
        return self.__kapasitas
    

    def naik(self, jumlah):
        if self.__jumlah_penumpang + jumlah <= self.__kapasitas and jumlah > 0:
            self.__jumlah_penumpang += jumlah
            print(f"Penumpang naik. Sekarang ada {self.__jumlah_penumpang} orang")
        else:
            print("Bus penuh! Tidak bisa menambah penumpang")

    def turun(self, jumlah):
        if self.__jumlah_penumpang - jumlah >= 0 and jumlah > 0:
            self.__jumlah_penumpang -= jumlah
            print(f"Penumpang turun. Sekarang ada {self.__jumlah_penumpang} orang")
        else:
            print("Jumlah penumpang tidak valid!")

print("=== Bus Kota 1 ===")
bus_kota = Bus()
bus_kota.atur_kapasitas(9)
bus_kota.naik(7)
print(f"Kapasitas bus: {bus_kota.lihat_kapasitas()}")
print(f"Jumlah penumpang: {bus_kota.lihat_penumpang()}")

print("=== Bus Kota 1 Menurunkan Penumpang ===")
bus_kota.turun(2)
print(f"Kapasitas bus: {bus_kota.lihat_kapasitas()}")
print(f"Jumlah penumpang: {bus_kota.lihat_penumpang()}")

print("=== Bus Kota 2 ===")
bus_antarkota = Bus()
bus_antarkota.atur_kapasitas(9)
bus_antarkota.naik(12)
print(f"Kapasitas bus: {bus_antarkota.lihat_kapasitas()}")
print(f"Jumlah penumpang: {bus_antarkota.lihat_penumpang()}")

print("=== Bus Kota 2 Menurunkan Penumpang ===")
bus_antarkota.turun(1)
print(f"Kapasitas bus: {bus_antarkota.lihat_kapasitas()}")
print(f"Jumlah penumpang: {bus_antarkota.lihat_penumpang()}")
