def cetak_semuanya(**kwargs):
    for key, value in kwargs.items():
        print(f"{key}: {value}")

cetak_semuanya (nama="TIAR", umur=20, pekerjaan="streaming mv BTS")