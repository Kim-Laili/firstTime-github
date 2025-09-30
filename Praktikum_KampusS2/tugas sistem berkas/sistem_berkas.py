def interpolation_search(arr, target):
    left = 0
    right = len(arr) - 1
    while left <= right and arr[left] <= target <= arr[right]:
        if left == right:
            if arr[left] == target:
                return left
            return -1
        pos = left + ((target - arr[left]) * (right - left) // (arr[right] - arr[left]))
        if arr[pos] == target:
            return pos
        elif arr[pos] < target:
            left = pos + 1
        else:
            right = pos - 1
    return -1  # Jika target tidak ditemukan dalam array

# Contoh penggunaan:
arr = [2, 4, 6, 8, 10, 12, 14, 16, 78, 21, 87,61]
target = 61
result = interpolation_search(arr, target)
if result != -1:
    print(f"Elemen {target} ditemukan di indeks ke-{result}")
else:
    print("Elemen tidak ditemukan dalam array")