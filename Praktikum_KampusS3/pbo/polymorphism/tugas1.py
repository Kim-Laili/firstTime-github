class WahanaHiburan:
    def __init__(self, nama: str, durasi: int, biaya: int, usia_minimal: int):
        self.nama = nama
        self.durasi = durasi  
        self.biaya = biaya
        self.usia_minimal = usia_minimal
        self.total_pendapatan = 0
    
    def tampilkan_info(self):
        return f"Atraksi {self.nama}\nDurasi: {self.durasi} menit\nBiaya: Rp{self.biaya:,}\nUsia minimal: {self.usia_minimal} tahun"
    
    def beroperasi(self, cuaca):
        pass
    
    def hitung_pendapatan(self, jml_orang):
        pass

class RollerCoaster(WahanaHiburan):
    def __init__(self):
        super().__init__("Roller Coaster", 10, 100000, 10)
        self.tinggi_minimal = 130
    
    def beroperasi(self, cuaca):
        return cuaca.kondisi == "Cerah"
    
    def hitung_pendapatan(self, jml_orang):
        return self.biaya * jml_orang

class RumahHantu(WahanaHiburan):
    def __init__(self):
        super().__init__("Rumah Hantu", 30, 50000, 5)
        self.kapasitas_maksimal = 10
    
    def beroperasi(self, cuaca):
        return True
    
    def hitung_pendapatan(self, jml_orang):
        if jml_orang > self.kapasitas_maksimal:
            return self.biaya * self.kapasitas_maksimal
        return self.biaya * jml_orang

class BungeeJump(WahanaHiburan):
    def __init__(self):
        super().__init__("Bungee Jump", 15, 100000, 18)
        self.biaya_safety = 10000
    
    def beroperasi(self, cuaca):
        return cuaca.kondisi == "Cerah"
    
    def hitung_pendapatan(self, jml_orang):
        return (self.biaya + self.biaya_safety) * jml_orang

class Pengunjung:
    def __init__(self, nama, usia, tinggi, riwayat_penyakit):
        self.nama = nama
        self.usia = usia
        self.tinggi = tinggi
        self.riwayat_penyakit = riwayat_penyakit
        self.riwayat_atraksi = []
        self.total_biaya = 0
    
    def cek_kelayakan(self, atraksi):
        if self.usia < atraksi.usia_minimal:
            return False
        if isinstance(atraksi, RollerCoaster) and self.tinggi < atraksi.tinggi_minimal:
            return False
        if isinstance(atraksi, BungeeJump) and "Jantung" in self.riwayat_penyakit:
            return False
        return True
    
    def main_atraksi(self, atraksi, cuaca):
        if not atraksi.beroperasi(cuaca):
            print(f"Maaf, {atraksi.nama} tidak beroperasi karena cuaca {cuaca.kondisi}")
            return
        
        if not self.cek_kelayakan(atraksi):
            print(f"Maaf, {self.nama} tidak memenuhi syarat untuk {atraksi.nama}")
            return
            
        self.riwayat_atraksi.append(atraksi.nama)
        pendapatan = atraksi.hitung_pendapatan(1)
        atraksi.total_pendapatan += pendapatan
        self.total_biaya += pendapatan
        print(f"{self.nama} bermain {atraksi.nama} - Biaya: Rp{pendapatan:,}")

class Cuaca:
    def __init__(self, nama, kondisi):
        self.nama = nama
        self.kondisi = kondisi

if __name__ == "__main__":

    cuaca_cerah = Cuaca("Siang", "Cerah")
    cuaca_hujan = Cuaca("Sore", "Hujan")
    

    roller_coaster = RollerCoaster()
    rumah_hantu = RumahHantu()
    bungee_jump = BungeeJump()
    
    Laili = Pengunjung("Laili", 20, 170, [])
    Ubed = Pengunjung("Ubed", 8, 120, [])
    Tiar = Pengunjung("Tiar", 25, 165, ["Jantung"])
    
    print("=== Info Atraksi ===")
    print(roller_coaster.tampilkan_info())
    print("\n" + rumah_hantu.tampilkan_info())
    print("\n" + bungee_jump.tampilkan_info())
    

    print("\n=== Simulasi Wahana Hiburan ===")
    
    print("\nAktivitas Laili:")
    Laili.main_atraksi(roller_coaster, cuaca_cerah)  
    Laili.main_atraksi(bungee_jump, cuaca_cerah)     
    print(f"Total biaya Laili: Rp{Laili.total_biaya:,}")
    
    print("\nAktivitas Ubed:")
    Ubed.main_atraksi(roller_coaster, cuaca_cerah)   
    Ubed.main_atraksi(rumah_hantu, cuaca_cerah)     
    print(f"Total biaya Ubed: Rp{Ubed.total_biaya:,}")
    
    print("\nAktivitas Tiar:")
    Tiar.main_atraksi(bungee_jump, cuaca_cerah)     
    Tiar.main_atraksi(roller_coaster, cuaca_hujan)   
    print(f"Total biaya Tiar: Rp{Tiar.total_biaya:,}")

    print("\n=== Total Pendapatan per Wahana ===")
    print(f"Roller Coaster: Rp{roller_coaster.total_pendapatan:,}")
    print(f"Rumah Hantu: Rp{rumah_hantu.total_pendapatan:,}")
    print(f"Bungee Jump: Rp{bungee_jump.total_pendapatan:,}")
    
    total_semua = roller_coaster.total_pendapatan + rumah_hantu.total_pendapatan + bungee_jump.total_pendapatan
    print(f"\nTotal Pendapatan Keseluruhan: Rp{total_semua:,}")