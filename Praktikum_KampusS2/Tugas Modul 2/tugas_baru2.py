#2A
contoh_list = [10, 21, 89, 35, 33, 87, 86, 100, 231, 651, 980, 729, 256, 71, 1, 8, 9999, 1110, 986541]
print (contoh_list[0:3])
#Elemen Slicing 2B
contoh_list = [10, 21, 89, 35, 33, 87, 86, 100, 231, 651, 980, 729, 256, 71, 1, 8, 9999, 1110, 986541]
slicing_elemen = contoh_list[0:3]
print(slicing_elemen)
#Elemen Append 2C
contoh_list = [10, 21, 89, 35, 33, 87, 86, 100, 231, 651, 980, 729, 256, 71, 1, 8, 9999, 1110, 986541]
contoh_list.append(6)
print (contoh_list)
#Elemen Remove 2D
contoh_list = [10, 21, 89, 35, 33, 87, 86, 100, 231, 651, 980, 729, 256, 71, 1, 8, 9999, 1110, 986541]
contoh_list.remove(3)
print (contoh_list)
#Elemen Pop 2E
contoh_list = [10, 21, 89, 35, 33, 87, 86, 100, 231, 651, 980, 729, 256, 71, 1, 8, 9999, 1110, 986541]
elemen_yang_dihapus = contoh_list.pop(19)
print (contoh_list)
#2F
contoh_list = [10, 21, 89, 35, 33, 87, 86, 100, 231, 651, 980, 729, 256, 71, 1, 8, 9999, 1110, 986541]
panjang_list =len(contoh_list)
print("Panjang List :", panjang_list)
print("Isi List :", contoh_list)