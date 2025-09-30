class DiamondHill:
    def __init__(self, nama_rumah, harga):
        self._nama_rumah = nama_rumah
        self._harga = harga

    def hitung_total(self):
        return self._harga

class Subsidi(DiamondHill):
    def __init__(self):
        super().__init__("Subsidi", 300000000)

    def hitung_total(self, bulan):
        total = super().hitung_total()
        if bulan == "Desember" or bulan == "Januari":
            total *= 0.73
        return total

class Luxury(DiamondHill):
    def __init__(self):
        super().__init__("Luxury", 750000000)

    def hitung_total(self, bulan):
        total = super().hitung_total()
        if bulan == "Desember" or bulan == "Januari":
            total *= 0.73
        return total

class Victory(DiamondHill):
    def __init__(self):
        super().__init__("Victory", 1500000000)

    def hitung_total(self, bulan):
        total = super().hitung_total()
        if bulan == "Desember" or bulan == "Januari":
            total *= 0.73
        total -= 10000000
        return total

subsidi = Subsidi()
total_harga_rudi = subsidi.hitung_total("Desember")

print("Total uang yang harus dibayarkan Bapak Rudi untuk rumah tipe Subsidi:", total_harga_rudi)

victory = Victory()
total_harga_alex = victory.hitung_total("Januari")
print("Total uang yang harus dibayarkan Bapak Alex untuk rumah tipe Victory:", total_harga_alex)

