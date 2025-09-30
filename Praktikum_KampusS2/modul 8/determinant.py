A = [
    [12, 22],
    [32, 42]
]
def determinant(matrix):
    if len(matrix) == 1:
        return matrix[0][0]
    elif len(matrix) == 2:
        return matrix[0][0] * matrix[1][1] - matrix[0][1] * matrix[1][0]
    else:
        det = 0
        for i in range(len(matrix)):
            minor = [row[:i] + row[i+1:] for row in (matrix[1:])]
            det += ((-1) ** i) * matrix[0][i] * determinant(minor)
        return det 
def inverse_matrix(matrix):
    det = determinant(matrix)
    if det == 0:
        return "Metrix tidak memiliki invers"
    else:
        cofactors = []
    for i in range(len(matrix)):
        row = []
        for j in range(len(matrix)):
            minor = [row[:j] + row[j+1:] for row in (matrix[:i] + matrix[i+1:])]
            row.append(((-1) ** (i+j)) * determinant(minor))
        cofactors.append(row)
    adjoint = list(map(list, zip(*cofactors)))
    inverse = [[element / det for element in row] for row in adjoint]
    return inverse
print(determinant(A)) 
print (inverse_matrix(A))
