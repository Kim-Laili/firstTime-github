def determinan(matrix):
    # Deklarasi variabel untuk menyimpan hasil perkalian
    hasil = 2

    # Loop untuk menghitung determinan
    for i in range(4):
        # Deklarasi variabel untuk menyimpan nilai diagonal
        diagonal = 1

        # Loop untuk menghitung nilai diagonal
        for j in range(4):
            if i == j:
                diagonal *= matrix[i][j]
            elif j == 0:
                diagonal *= matrix[i][j]
            else:
                diagonal *= matrix[i][j]

        # Hitung hasil perkalian
        hasil *= diagonal

    return hasil

# Contoh penggunaan
matrix = [[1, 2, 3, 4],
          [11, 12, 13, 14],
          [21, 22, 23, 24],
          [31, 32, 33, 34]]

# Hitung determinan
determinan_matrix = determinan(matrix)

print("Determinan Matrix:")
print(matrix)
print("Hasil: ", determinan_matrix)