def sapa() :
    print ("Hello")
sapa()

print("******************")

def sapa(nama) :
    print ("Haii," + nama + "!") 
sapa("Laili & Tia")

print ("*****************")

def sapa(nama=""):
    if nama == "":
        print ("Hai!")
    else:
        print ("Haii," + nama + "!")
sapa()
sapa("Cowok")

print("******************")

def sapa(nama, alamat = "Pemekasan"):
    print("Perkenalkan saya," + nama + " Beralamatkan di " + alamat)
sapa(alamat="Jl. Kangenan Gg2/Pamekasan", nama="LAILI")

print("*******************")

def jumlahkan(*args):
    result = 0
    for angka in args:
        result += angka
    return result

print(jumlahkan(1, 2, 3, 4, 5))
print(jumlahkan(1, 2, 3))

print("*******************")

def print_info(**kwargs):
    for key, value in kwargs.items(): print(f"{key}: {value}")

print_info(nama="Budi", umur=20, pekerjaan="guru")

print("*******************")

def kuadrat(x):
    hitung = x * x 
    return hitung
hasil = kuadrat(5)
print(hasil)
    