class Sepeda():
    __merk = "Polygon"
    __warna = "Putih"
    def setmerk(self, merk):
        self.__merk = merk
    def getmerk(self):
        return self.__merk
    def setwarna(self, warna):
        self.__warna = warna
    def getwarna(self):
        return self.__warna
    def dikayuh(self):
        print(f"Sepeda dengan merk {self.__merk} dan berwarna {self.__warna} jika dikayuh akan berjalan ke depan")
laili = Sepeda()
laili.setwarna = ("pink")
print(laili.getmerk()) #untuk memanggil get, kenapa pakai print? karena ada fungsi return
laili.dikayuh()