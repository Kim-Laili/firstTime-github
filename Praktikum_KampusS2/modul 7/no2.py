def multiply_matrices(A, B):
    # Mengambil dimensi dari matriks A dan B
    n_rows_A = len(A)
    n_cols_A = len(A[0])
    n_rows_B = len(B)
    n_cols_B = len(B[0])

    # Memeriksa apakah matriks dapat dikalikan
    if n_cols_A != n_rows_B:
        raise ValueError("Matriks tidak dapat dikalikan")

    # Membuat matriks hasil dengan semua elemennya nol
    C = [[0 for _ in range(n_cols_B)] for _ in range(n_rows_A)]

    # Melakukan perkalian matriks
    for i in range(n_rows_A):
        for j in range(n_cols_B):
            for k in range(n_cols_A):
                C[i][j] += A[i][k] * B[k][j]

    return C

# Contoh matriks
A = [[6, 5, 4], [3, 2, 1]]
B = [[12, 13], [14, 15], [16, 17]]

# Melakukan perkalian matriks
C = multiply_matrices(A, B)

# Menampilkan hasil perkalian matriks
for row in C:
    print(row)