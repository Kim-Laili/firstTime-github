def cari_matakuliah(data_mahasiswa, Hari): 
    for i in data_mahasiswa:
        if i[1] == Hari: 
            return i
    return "Data tidak ditemukan" 
data_mahasiswa = [
["Nama", "Hari", "Matakuliah"],
["Ubed", "Senin", "PKN"],
["Ubed", "Selasa", "Teknik Digital"],
["Ubed", "Rabu", "Algoritma Pemograman 2"],
["Ubed", "Kamis", "Statistik"],
["Ubed", "Jum`at", "Sistem Berkas"],
["Ubed", "Sabtu", "Sistem Operasi"]

]
print(cari_matakuliah(data_mahasiswa, "Rabu"))
