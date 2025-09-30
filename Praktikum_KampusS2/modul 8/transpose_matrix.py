A = [
    [1, 2],
    [3, 4],
    [5, 6]
]
def transpose_matrix(matrix):
    num_rows = len(matrix)
    num_cols = len(matrix[0])
    transpose_matrix = []
    for i in range(num_cols):
        new_row = []
        for j in range(num_rows):
            new_row.append(matrix[j][i])
        transpose_matrix.append(new_row)
    return transpose_matrix

print(transpose_matrix(A)) 