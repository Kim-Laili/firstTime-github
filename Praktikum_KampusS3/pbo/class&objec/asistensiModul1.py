class Belanja:
    nama =""
    permen = 0
    parfum = 0
    susu = 0
    selai = 0
    mie = 0
    harga_permen = 15500
    harga_parfum = 23000
    harga_susu = 3600
    harga_selai = 17000
    harga_mie = 5500
    diskon_ovo = "18%"
    diskon_spy ="9%"
    def hitung_pendapatan (self):
        totalan = (self.permen * self.harga_permen +
        self.parfum * self.harga_parfum +
        self.susu * self.harga_susu +
        self.selai * self.harga_selai +
        self.mie * self.harga_mie)
        return totalan
    def hitung_totalan(self):
        totalan = self.hitung_pendapatan()
        totalan_ovo = totalan * 0.18
        return totalan_ovo
    def hitung_total(self):
        totalan = self.hitung_pendapatan()
        total_spy = totalan * 0.9
        return totalan - total_spy
pembeli = Belanja()
pembeli.nama = "Danti"
pembeli.permen = 2
pembeli.parfum = 1
pembeli.selai = 4
print(f"Jadi apabila membayar di ovo maka akan mendapatkan diskon{pembeli.diskon_ovo} dan total yang mau dibayar ialah {pembeli.hitung_totalan()}")
print(f"Jadi apabila membayar di spy maka akan mendapatkan diskon{pembeli.diskon_spy} dan total yang mau dibayar ialah {pembeli.hitung_total()}")
print(f"Jadi apabila membayar jadi total yang mau dibayar ialah {pembeli.hitung_pendapatan()}")