class PersergiPanjang:
    def __init__(self, panjang, lebar):
        self._panjang = panjang
        self._lebar = lebar
    
    def Luas(self):
        return self._panjang * self._lebar
    
class Balok(PersergiPanjang):
    def __init__(self, panjang, lebar, tinggi):
        super().__init__(panjang, lebar)
        self._tinggi = tinggi
    
    def Volume(self):
        return super().Luas() * self._tinggi
    
obj = Balok(2, 3, 4)
print(obj.Luas())
print(obj.Volume())