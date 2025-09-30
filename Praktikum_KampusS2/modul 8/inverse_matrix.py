def transpose_matrix(matrix):
    """
    Fungsi untuk melakukan transpose matriks.

    Args:
        matrix: Matriks yang akan ditranspose.

    Returns:
        Matriks hasil transpose.
    """

    # Menentukan dimensi matriks
    rows = len(matrix)
    cols = len(matrix[0])

    # Membuat matriks baru untuk menampung hasil transpose
    transposed_matrix = [[0 for _ in range(rows)] for _ in range(cols)]

    # Melakukan transpose
    for i in range(rows):
        for j in range(cols):
            # Mengisi elemen matriks transpose dengan elemen matriks asli yang diputar
            transposed_matrix[j][i] = matrix[i][j]

    # Mengembalikan matriks hasil transpose
    return transposed_matrix

# Matriks contoh
matrix = [
    [1, 2, 3],
    [4, 5, 6],
    [7, 8, 9]
]

# Memanggil fungsi transpose_matrix untuk melakukan transpose
transposed_matrix = transpose_matrix(matrix)

# Mencetak hasil matriks transpose
print("Matriks Asli:")
for row in matrix:
    print(row)

print("\nMatriks Transpose:")
for row in transposed_matrix:
    print(row)