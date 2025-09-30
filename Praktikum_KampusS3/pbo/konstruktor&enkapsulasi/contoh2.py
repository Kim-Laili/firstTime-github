class bangundatar:
    def __init__(self, panjang, lebar):
        self.__panjang = panjang
        self.__lebar = lebar
    
    def getlebar(self):
        return self.__lebar
    
    def setlebar(self, lebar):
        if lebar >= 0:
            self.__lebar = lebar
        else:
            self.__lebar = 0

    def getpanjang(self):
        return self.__panjang
    
    def setpanjang(self, panjang):
        if panjang >= 0:
            self.__panjang = panjang
        else:
            self.__panjang = 0

    def luasbangundatar(self):
        return self.__panjang * self.__lebar
    
persegipanjang = bangundatar(10,2)
persegipanjang.setpanjang(2)
persegipanjang.setlebar(2)
print(persegipanjang.getlebar())
print(persegipanjang.getpanjang())
print("Hasil dari luas bangun datar persegi panjang adalah", persegipanjang.luasbangundatar())