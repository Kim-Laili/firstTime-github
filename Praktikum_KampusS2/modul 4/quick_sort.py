def decimal_to_binary(n):
    return bin(n).replace("0b", "")

def binary_to_decimal(b):
    return int(b, 2)

def binary_addition(b1, b2):
    decimal_sum = binary_to_decimal(b1) + binary_to_decimal(b2)
    return decimal_to_binary(decimal_sum)

def binary_subtraction(b1, b2):
    decimal_difference = binary_to_decimal(b1) - binary_to_decimal(b2)
    return decimal_to_binary(decimal_difference)

def binary_multiplication(b1, b2):
    decimal_product = binary_to_decimal(b1) * binary_to_decimal(b2)
    return decimal_to_binary(decimal_product)

def binary_division(b1, b2):
    decimal_quotient = binary_to_decimal(b1) // binary_to_decimal(b2)
    return decimal_to_binary(decimal_quotient)

# Contoh penggunaan
num1 = 25
num2 = 13

bin1 = decimal_to_binary(num1)
bin2 = decimal_to_binary(num2)

print(f"Desimal {num1} ke biner: {bin1}")
print(f"Desimal {num2} ke biner: {bin2}")

print(f"Penjumlahan biner: {bin1} + {bin2} = {binary_addition(bin1, bin2)}")
print(f"Pengurangan biner: {bin1} - {bin2} = {binary_subtraction(bin1, bin2)}")
print(f"Perkalian biner: {bin1} * {bin2} = {binary_multiplication(bin1, bin2)}")
print(f"Pembagian biner: {bin1} / {bin2} = {binary_division(bin1, bin2)}")
