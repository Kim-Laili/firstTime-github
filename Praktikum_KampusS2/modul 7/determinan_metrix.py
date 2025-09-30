matrixA = [
    [1, 2, 12],
    [4, 5, 10],
    [2, 4, 9]
]
def determinant_matrix(A):
    if len(A) == 2:
        return A[0][0] * A[1][1] - A[0][1] * A[1][0]
    else:
        det = 0
        for i in range(len(A)):
            minor = [row[:i] + row[i+1:] for row in A[1:]]
            det += (-1) ** i * A[0][i] * determinant_matrix(minor)
        return det
print(determinant_matrix(matrixA))