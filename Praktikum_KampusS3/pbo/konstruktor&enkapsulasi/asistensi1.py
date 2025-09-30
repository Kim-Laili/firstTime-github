class TiketWahana:
    def __init__(self):
        self.__nama =""
        self.__umur = 0
        self.__harga = 0
        self.__kategori = ""
    
    def set_umur(self, umur):
        self.__umur = umur
        
    def hitung_tiket(self):
        if self.__umur <= 5:
            self.__harga = 0
            self.__kategori = "Balita"
        elif self.__umur <= 13:
            self.__harga = 15000
            self.__kategori = "Anak-anak"
        elif self.__umur <= 19:
            self.__harga = 25000
            self.__kategori = "Remaja"
        else:
            self.__harga = 40000
            self.__kategori = "Dewasa"
        return self.__harga, self.__kategori

ayah = TiketWahana()
ibu = TiketWahana()
nisa = TiketWahana()
adam = TiketWahana()

ayah.set_umur(30)
ibu.set_umur(27)
nisa.set_umur(6)
adam.set_umur(3)

harga_ayah, kategori_ayah = ayah.hitung_tiket()
harga_ibu, kategori_ibu = ibu.hitung_tiket()
harga_nisa, kategori_nisa = nisa.hitung_tiket()
harga_adam, kategori_adam = adam.hitung_tiket()

total_bayar = harga_ayah + harga_ibu + harga_nisa + harga_adam

print(f"Detail Pembayaran:")
print(f"Ayah ({kategori_ayah}): Rp {harga_ayah}")
print(f"Ibu ({kategori_ibu}): Rp {harga_ibu}")
print(f"Nisa ({kategori_nisa}): Rp {harga_nisa}")
print(f"Adam ({kategori_adam}): Rp {harga_adam}")
print(f"Total yang harus dibayar: Rp {total_bayar}")
