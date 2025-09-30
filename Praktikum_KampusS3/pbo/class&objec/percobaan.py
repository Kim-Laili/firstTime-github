class BangunDatar:
    panjang = 0
    lebar = 0
    def LuarBangunDatar(self):
        return self.panjang * self.lebar
    
hitung = BangunDatar()
hitung.panjang = 35
hitung.lebar = 50
hasil = hitung.LuarBangunDatar()
print(f"Hasil hitung panjang lebar bagun datar ialahh {hasil} ")
print(f"Hasil hitung panjang lebar bagun datar ialahh", hitung.LuarBangunDatar ())