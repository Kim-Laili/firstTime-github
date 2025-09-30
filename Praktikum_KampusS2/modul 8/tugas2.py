def transpose_matrix(matrix):
    """
    Fungsi untuk melakukan operasi transpose matrix

    Args:
        matrix (list of lists): Matriks yang ingin di-transpose

    Returns:
        list of lists: Matriks yang telah di-transpose
    """
    # Buat matriks baru dengan jumlah baris dan kolom yang terbalik
    transposed_matrix = [[0 for _ in range(len(matrix))] for _ in range(len(matrix[0]))]

    # Lakukan iterasi pada setiap elemen matriks
    for i in range(len(matrix)):
        for j in range(len(matrix[0])):
            # Tukar nilai elemen matriks dengan elemen matriks yang terbalik
            transposed_matrix[j][i] = matrix[i][j]

    return transposed_matrix

# Contoh penggunaan
matrix = [[1, 2, 3], [4, 5, 6], [7, 8, 9]]
print("Matriks asli:")
print(matrix)

transposed_matrix = transpose_matrix(matrix)
print("Matriks yang telah di-transpose:")
print(transposed_matrix)