import numpy as np

def inverse_matrix(matrix):
    # 1. Cek apakah matrix adalah square matrix (jumlah baris = jumlah kolom)
    if matrix.shape[0] != matrix.shape[1]:
        raise ValueError("Matrix harus berbentuk square")

    # 2. Cek apakah matrix memiliki determinan nol
    det = np.linalg.det(matrix)
    if det == 0:
        raise ValueError("Matrix tidak memiliki invers karena determinannya nol")

    # 3. Hitung invers matrix menggunakan fungsi `np.linalg.inv`
    inverse = np.linalg.inv(matrix)

    return inverse

# Contoh penggunaan
matrix = np.array([[1, 2], [3, 4]])
inverse = inverse_matrix(matrix)
print("Inverse matrix:")
print(inverse)