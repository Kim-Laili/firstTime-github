data = [
    {
        'nim' : 2023520009,
        'nama' : 'Laili Romadona',
        'mata_kuliah' : 'Algoritma Pemrograman 2'
    },
    {
        'nim' : 2023520012,
        'nama' : 'Siti Fathiar Rohmah',
        'mata_kuliah' : 'Algoritma Pemrograman 2'
    }
]
del data[0]
def hapusdata(datamahasiswa) :
    for datahapus in datamahasiswa:
        if datahapus['nim'] == 201852007:
            a = datahapus
            datamahasiswa.remove(datahapus)
            return a
        else:
            return "Data tidak ada"
print(data)