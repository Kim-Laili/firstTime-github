class Bus:
    def __init__(self, kapasitas):
        self.__kapasitas = kapasitas
        self.__jumlah_penumpang = 0

    def setkapasitas(self, kapasitas):
        self.__kapasitas = kapasitas

    def getjumlah_penumpang(self):
        return self.__jumlah_penumpang

    def getkapasitas(self):
        return self.__kapasitas
    
    def settambah_penumpang(self, jumlah):
        if self.__jumlah_penumpang + jumlah <= self.__kapasitas:
            self.__jumlah_penumpang += jumlah
            print(f"Penumpang berhasil ditambah, Jumlah penumpang sekarang: {self.__jumlah_penumpang}", "Orang")
        else:
            print("Tidak bisa menambah penumpang, karena melebihi kapasitas bus!")

    def setkurangi_penumpang(self, jumlah):
        if self.__jumlah_penumpang - jumlah >= 0:
            self.__jumlah_penumpang -= jumlah
            print(f"Penumpang berhasil dikurangi, Jumlah penumpang sekarang: {self.__jumlah_penumpang}",  "Orang")
        else:
            print("Tidak bisa mengurangi penumpang, karena jumlah penumpang saat ini tidak cukup!")

print("=== Bus 1 ===")
bus1 = Bus(9)
print("Tambah Penumpang"), bus1.settambah_penumpang(8)
print("jumlah total kapasitas yang bisa ditampung: ", bus1.getkapasitas(), "Orang")
print("Kurangi Penumpang"),  bus1.setkurangi_penumpang(2)
print("jumlah total kapasitas yang bisa ditampung: ", bus1.getkapasitas(), "Orang")

print("=== Bus 2 ==="), 
bus2 = Bus(9)
print("Tambah Penumpang"), bus2.settambah_penumpang(10)
print("jumlah total kapasitas yang bisa ditampung: ", bus2.getkapasitas())