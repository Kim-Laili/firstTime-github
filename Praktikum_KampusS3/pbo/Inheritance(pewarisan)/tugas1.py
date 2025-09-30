class Kendaraan:
    def __init__(self, jumlah_penumpang):
        self.jenis = ""
        self.jumlah_penumpang = jumlah_penumpang
        self.biaya_tiket_kendaraan = 0
        self.biaya_tiket_perorang = 25000 
        
    def hitung_total(self):
        return self.biaya_tiket_kendaraan + (self.biaya_tiket_perorang * self.jumlah_penumpang)

class Bus(Kendaraan):
    def __init__(self, jumlah_penumpang):
        super().__init__(jumlah_penumpang)
        self.jenis = "Bus"
        self.biaya_tiket_kendaraan = 50000  
        
    def hitung_total(self):
        total = super().hitung_total()
        pajak = total * 0.05  
        return total + pajak

class Minibus(Kendaraan):
    def __init__(self, jumlah_penumpang):
        super().__init__(jumlah_penumpang)
        self.jenis = "Minibus"
        self.biaya_tiket_kendaraan = 40000 
        
    def hitung_total(self):
        total = super().hitung_total()
        pajak = total * 0.02  
        return total + pajak

class Mobil(Kendaraan):
    def __init__(self, jumlah_penumpang):
        super().__init__(jumlah_penumpang)
        self.jenis = "Mobil"
        self.biaya_tiket_kendaraan = 25000  

class SepedaMotor(Kendaraan):
    def __init__(self, jumlah_penumpang):
        super().__init__(jumlah_penumpang)
        self.jenis = "Sepeda Motor"
        self.biaya_tiket_kendaraan = 10000 


bus = Bus(40) 
minibus = Minibus(20) 
mobil = Mobil(4)  
motor = SepedaMotor(2)  

print(f"Total biaya {bus.jenis}: Rp {(bus.hitung_total())}")
print(f"Total biaya {minibus.jenis}: Rp {(minibus.hitung_total())}")
print(f"Total biaya {mobil.jenis}: Rp {(mobil.hitung_total())}")
print(f"Total biaya {motor.jenis}: Rp {(motor.hitung_total())}")
