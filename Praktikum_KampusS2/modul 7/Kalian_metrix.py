matrixA = [
    [1, 2, 3],
    [4, 5, 6]
]
matrixB = [
    [7, 8, 9],
    [10, 11, 12]
]
def perkallian_matrix(A, B):
    C =[]
    for i in range(len(A)):
        row = []
        for j in range(len(B[0])):
            total = 0
            for k in range(len(B)):
                total += A[i][k] * B[k][j]
            row.append(total)
        C.append(row)
    return  C
print(perkallian_matrix(matrixA, matrixB))