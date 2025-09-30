class Stadion:
    def __init__(self, nama_stadion, kapasitas_penonton, harga_tiket_masuk):
        self.nama_stadion = nama_stadion
        self.kapasitas_penonton = kapasitas_penonton
        self.harga_tiket_masuk = harga_tiket_masuk

    def hitung_pendapatan(self):
        if self.kapasitas_penonton > 7000:
            pajak = 0.1
        else:
            pajak = 0 
        pendapatan = self.kapasitas_penonton * self.harga_tiket_masuk * (1 - pajak)
        return pendapatan

stadion_a = Stadion("Stadion A", 5000, 50000)
stadion_b = Stadion("Stadion B", 7500, 100000)
stadion_c = Stadion("Stadion C", 10000, 500000)

print("Pendapatan DiStadion A:", stadion_a.hitung_pendapatan())
print("Pendapatan DiStadion B:", stadion_b.hitung_pendapatan())
print("Pendapatan DiStadion C:", stadion_c.hitung_pendapatan())