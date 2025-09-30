def check_balance(expression):
    stack = []
    unbalanced_count = 0

    for char in expression:
        if char == '(' or char == '[':
            stack.append(char)
        elif char == ')' or char == ']':
            if not stack:
                unbalanced_count += 1  # Tanda tutup tanpa tanda buka
            else:
                top = stack.pop()
                if (char == ')' and top != '(') or (char == ']' and top != '['):
                    unbalanced_count += 1  # Tanda tutup tidak sesuai

    # Menambahkan sisa elemen yang ada di stack
    unbalanced_count += len(stack)

    # Menampilkan hasil
    if unbalanced_count == 0:
        print("Semua tanda seimbang.")
    else:
        print(f"Tanda tidak seimbang ditemukan: {unbalanced_count} tanda.")

# Contoh penggunaan
expression = input("Masukkan ekspresi: ")
check_balance(expression)