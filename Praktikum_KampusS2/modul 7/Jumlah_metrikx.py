matrixA = [
    [1, 2],
    [3, 4]
]
matrixB = [
    [5, 6],
    [7, 8]
]
def penjumlahan_metrikx(A,B):
    C =[]
    for i in range(len(A)):
        row = []
        for j in range(len(A[0])):
            row.append(A[i][j] + B[i][j])
        C.append(row)
    return C
C = penjumlahan_metrikx(matrixA, matrixB)
print(C)