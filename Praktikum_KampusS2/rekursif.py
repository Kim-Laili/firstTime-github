#def rekursif(angka):
    #if angka > 0:
        #print(angka)
        #angka = angka - 1
        #rekursif(angka)
    #else:
        #print(angka)

#masukan = int(input("Masukkan angka: "))
#rekursif(masukan)

#def factorial(n):
    #if n == 0:
        #return 1
    #else:
        #return n * factorial(n-1)

# Contoh penggunaan fungsi rekursif untuk menghitung faktorial
#number = 5
#result = factorial(number)
#print(f"Faktorial dari {number} adalah {result}")

#def tampilkanAngka(batas, i=1):
    #if i <= batas:
        #tampilkanAngka(batas, i + 1)
        #print(f'Perulangan ke {i}')

#tampilkanAngka(5)


def perulangan_rekursif(n):
    if n <= 0:
        return
    else:
        print("Ini adalah perulangan ke-", n)
        perulangan_rekursif(n - 1)

perulangan_rekursif(7)

