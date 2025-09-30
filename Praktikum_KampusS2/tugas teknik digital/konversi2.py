def binary_multiplication(bin1, bin2):
    int1 = int(bin1, 2)
    int2 = int(bin2, 2)
    mul_int = int1 * int2
    mul_bin = bin(mul_int)[2:]
    return mul_bin
bin1 = '1111000100111000'
bin2 = '111011101001000'
result = binary_multiplication(bin1, bin2)
print (f"hasil perkalian biner = {bin1} dikali {bin2} adalah {result}")
