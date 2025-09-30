class Penjual:
    nama =""
    pensil = 0
    bolpoin = 0
    penghapus = 0
    harga_pensil = 1500
    harga_bolpoin = 25000
    harga_penghapus = 1000
    def hitung_total_pendapatan(self):
        total_pensil = self.pensil * self.harga_pensil
        total_bolpoin = self.bolpoin * self.bolpoin
        total_penghapus = self.penghapus * self.penghapus
        return total_pensil + total_bolpoin + total_penghapus
PejualAhmad = Penjual()
PejualAhmad.nama = "Ahmad"
PejualAhmad.pensil = 10
PejualAhmad.bolpoin = 10
PejualAhmad.penghapus = 20
print(f"Total dari penjualan bang  {PejualAhmad.nama} adalah {PejualAhmad.hitung_total_pendapatan()}")
PejualBudi = Penjual()
PejualBudi.nama = "Budi"
PejualBudi.pensil = 30
PejualBudi.bolpoin = 5
PejualBudi.penghapus = 2
print(f"Total dari penjualan bang {PejualBudi.nama} adalah {PejualBudi.hitung_total_pendapatan()}")