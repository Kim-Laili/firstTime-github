class Kpop:
    def __init__(self, nama, umur, nonton_kpop, fans):
        self.__nama = nama
        self.__umur = umur
        self.__nonton_kpop = nonton_kpop
        self.__fans = fans
    
    def set_nama(self, nama):
        self.__nama = nama
    
    def set_umur(self, umur):
        self.__umur = umur
    
    def set_nonton_kpop(self, nonton):
        self.__nonton_kpop = nonton
    
    def set_fans(self, fans):
        self.__fans = fans

    def hadir(self):
        print(f"Saya {self.__nama} berumur {self.__umur} sedang melihat {self.__nonton_kpop} dan saya ada fans dari {self.__fans}")

laili = Kpop("Laili", 19, "nonton konser BTS", "BTS")
laili.set_nama("Laili")        
laili.set_umur(19)            
laili.set_nonton_kpop("Nonton Konser BTS")  
laili.set_fans("BTS")         
laili.hadir()