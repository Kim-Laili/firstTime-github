#1A
contoh_list = [1, 2, 3, 4, 5]
print (contoh_list  [0:3])
#Elemen Slicing 1B
contoh_list = [1, 2, 3, 4, 5]
slicing_elemen = contoh_list[0:3]
slicing_elemen2 = contoh_list[:3]
print(slicing_elemen)
print(slicing_elemen2)
#Elemen Append 1C
contoh_list = [1, 2, 3, 4, 5]
contoh_list.append(6)
print (contoh_list)
#Elemen Remove 1D
contoh_list = [1, 2, 3, 4, 5]
contoh_list.remove(3)
print (contoh_list)
#Elemen Pop 1E
contoh_list = [1, 2, 3, 4, 5]
elemen_yang_dihapus = contoh_list.pop(4)
print (contoh_list)
#1F
contoh_list = [1, 2, 3, 4, 5]
panjang_list =len(contoh_list)
print("Panjang List :", panjang_list)
print("Isi List :", contoh_list)