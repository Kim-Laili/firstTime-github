jadwal_mataKuliah = [
  {
    "Kode": "21522009",
    "Dosen Pengampu": "Mahsun Ismail, S.H., M.H",
    "Nama Mata Kuliah": "KEWARGANEGARAAN",
    "SKS": 2,
    "Kelas": "A",
    "Hari": "SENIN",
    "Jam": "08:00 - 09:40",
    "Ruangan": "FT3"
  },
  {
    "Kode": "21522002",
    "Dosen Pengampu": "Sandy Vikki Ariyanto, M.Si",
    "Nama Mata Kuliah": "KALKULUS II",
    "SKS": 2,
    "Kelas": "A",
    "Hari": "SENIN",
    "Jam": "09:40 - 11:20",
    "Ruangan": "FT3"
  },
  {
    "Kode": "21522001",
    "Dosen Pengampu": "Syaiful Anam, S.Pd.I, M.Pd.I",
    "Nama Mata Kuliah": "PENDIDIKAN AGAMA ISLAM II",
    "SKS": 2,
    "Kelas": "A",
    "Hari": "SELASA",
    "Jam": "08:00 - 09:40",
    "Ruangan": "FT3"
  },
  {
    "Kode": "21522005",
    "Dosen Pengampu": "irwan Darmawan, M.Kom",
    "Nama Mata Kuliah": "TEKNIK DIGITAL",
    "SKS": 3,
    "Kelas": "A",
    "Hari": "SELASA",
    "Jam": "09:40 - 12:10",
    "Ruangan": "FT3"
  },
  {
    "Kode": "21522004",
    "Dosen Pengampu": "Badar Said, S.Kom., M.Kom.",
    "Nama Mata Kuliah": "ALGORITMA & PEMOGRAMAN II",
    "SKS": 3,
    "Kelas": "A",
    "Hari": "RABU",
    "Jam": "08:00 - 10:30",
    "Ruangan": "FT3"
  },
  {
    "Kode": "21522006",
    "Dosen Pengampu": "H. Nilam Ramadhani, S.kom., M.Kom.",
    "Nama Mata Kuliah": "SISTEM BERKAS",
    "SKS": 3,
    "Kelas": "A",
    "Hari": "KAMIS",
    "Jam": "08:00 - 09:40",
    "Ruangan": "FT3"
  },
  {
    "Kode": "21522003",
    "Dosen Pengampu": "Matsaini, ST, MT.",
    "Nama Mata Kuliah": "STATISTIKA & PROBABILITAS",
    "SKS": 3,
    "Kelas": "A",
    "Hari": "KAMIS",
    "Jam": "10:30 - 13:00",
    "Ruangan": "FT3"
  },
  {
    "Kode": "21522008",
    "Dosen Pengampu": "Jamilatiul Badriyah, S.Kom., M.Tr.Kom.",
    "Nama Mata Kuliah": "SISTEM BERKAS",
    "SKS": 3,
    "Kelas": "A",
    "Hari": "JUMAT",
    "Jam": "14:40 - 17:10",
    "Ruangan": "FT3"
  }
];
for mk in jadwal_mataKuliah:
  print(f"Kode: {mk['Kode']}, Nama: {mk['Nama Mata Kuliah']}, Dosen: {mk['Dosen Pengampu']}, SKS: {mk['SKS']}, Kelas: {mk['Kelas']}, Hari: {mk['Hari']}, Jam: {mk['Jam']}, Ruangan: {mk['Ruangan']}")