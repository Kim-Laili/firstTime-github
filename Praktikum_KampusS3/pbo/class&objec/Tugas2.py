class Listrik:
    def hitung_biaya(self):
        if self.daya <= 900:
            tarif = 1352
        elif self.daya <= 1300:
            tarif = 1444.70
        elif self.daya <= 2200:
            tarif = 1444.70
        elif self.daya <= 5500:
            tarif = 1669.53
        else:
            tarif = 1669.53
        self.total_tagihan = tarif * self.pemakaian
        return self.total_tagihan

total = Listrik()
total.nama = "Andri"
total.daya = 1300
total.pemakaian = 65
print(f"Total tagihan listrik bang {total.nama} adalah {total.hitung_biaya()}")