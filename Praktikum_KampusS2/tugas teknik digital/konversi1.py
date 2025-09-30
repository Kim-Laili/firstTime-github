def decimal_to_binary(decimal):
    """KONVERSI DESIMAL KE BINER."""
    binary = ''
    while decimal > 0:
        binary = str(decimal % 2) + binary
        decimal //= 2
    return binary if binary else '0'
def main():
    """Fungsi utama untuk menjalankan program."""
    while True: 
        print("Menu:")
        print("1. Proses Penjumlahan")
        print("2. Proses Pengurangan")
        print("3. Proses Perkalian")
        print("4. Proses Pembagian")
        print("5. Keluar")
        choice = input("Pilihlah salah satu operasi (1-5): ")
        if choice in ('1', '2', '3', '4'):
            try:
                num1 = int(input("Masukkan angka pertama: "))
                num2 = int(input("Masukkan angka kedua: "))
            except ValueError:
                print("Input tidak valid. Masukkan angka saja.")
                continue
            if choice == '1':
                result = num1 + num2
                print(f"{num1} + {num2} = {result}")
            elif choice == '2':
                result = num1 - num2
                print(f"{num1} - {num2} = {result}")
            elif choice == '3':
                result = num1 * num2
                print(f"{num1} * {num2} = {result}")
            elif choice == '4':
                if num2 == 0:
                    print("Tidak dapat membagi dengan nol.")
                    continue
                result = num1 / num2
                print(f"{num1} / {num2} = {result}")
            print("Hasil dalam biner:")
            print(f"{num1} dalam biner: {decimal_to_binary(num1)}")
            print(f"{num2} dalam biner: {decimal_to_binary(num2)}")
            print(f"Hasil dalam biner: {decimal_to_binary(result)}")
        elif choice == '5':
            break
        else:
            print("Pilihan tidak valid. Silahkan pilih 1-5.")
if __name__ == "__main__":
    main()