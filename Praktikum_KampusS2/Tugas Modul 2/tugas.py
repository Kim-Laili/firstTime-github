def hitung_vokal(string):
    vokal = 'aeiouAEIOU'
    jumlah_vokal = 0
    for huruf in string:
        if huruf in vokal:
            jumlah_vokal += 1
    return jumlah_vokal

kalimat = "Hallo, Nama saya LAILI ROMADONA dari PAMEKASAN MADURA"
print((kalimat) + " memiliki:", hitung_vokal(kalimat) , "karakter vokal")