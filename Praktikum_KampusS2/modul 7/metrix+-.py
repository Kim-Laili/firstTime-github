# Contoh matrix 2x2
A = [[12, 4], [5, 7]]
B = [[9, 7], [3, 2]]

# Penjumlahan matrix 2x2
def add_matrix(A, B):
    result = [[0, 0], [0, 0]]
    for i in range(2):
        for j in range(2):
            result[i][j] = A[i][j] + B[i][j]
    return result

print("Hasil penjumlahan matrix 2x2:")
print(add_matrix(A, B))

# Pengurangan matrix 2x2
def sub_matrix(A, B):
    result = [[0, 0], [0, 0]]
    for i in range(2):
        for j in range(2):
            result[i][j] = A[i][j] - B[i][j]
    return result

print("Hasil pengurangan matrix 2x2:")
print(sub_matrix(A, B))

# Contoh matrix 5x5
C = [[6, 5, 4, 3, 2], [1, 7, 11, 9, 8], [14, 16, 13, 10, 17], [11, 12, 19, 18, 20], [23, 21, 22, 24, 30]]
D = [[56, 57, 58, 59, 50], [71, 72, 73, 74, 75], [76, 77, 78, 79, 70], [61, 62, 63, 64, 65], [66, 67, 68, 69, 60]]

# Penjumlahan matrix 5x5
def add_matrix_5x5(A, B):
    result = [[0, 0, 0, 0, 0], [0, 0, 0, 0, 0], [0, 0, 0, 0, 0], [0, 0, 0, 0, 0], [0, 0, 0, 0, 0]]
    for i in range(5):
        for j in range(5):
            result[i][j] = A[i][j] + B[i][j]
    return result

print("Hasil penjumlahan matrix 5x5:")
print(add_matrix_5x5(C, D))

# Pengurangan matrix 5x5
def sub_matrix_5x5(A, B):
    result = [[0, 0, 0, 0, 0], [0, 0, 0, 0, 0], [0, 0, 0, 0, 0], [0, 0, 0, 0, 0], [0, 0, 0, 0, 0]]
    for i in range(5):
        for j in range(5):
            result[i][j] = A[i][j] - B[i][j]
    return result

print("Hasil pengurangan matrix 5x5:")
print(sub_matrix_5x5(C, D))