def selection_sort(arr, mode):
    if mode == 'ascending':
        for i in range(len(arr)):
            min_idx = i
            for j in range(i+1, len(arr)):
                if arr[j] < arr[min_idx]:
                    min_idx = j
            arr[i], arr[min_idx] = arr[min_idx], arr[i]
    elif mode == 'descending':
        for i in range(len(arr)):
            max_idx = i
            for j in range(i+1, len(arr)):
                if arr[j] > arr[max_idx]:
                    max_idx = j
            arr[i], arr[max_idx] = arr[max_idx], arr[i]
    else:
        print("Mode tidak valid. Silakan pilih 'ascending' atau 'descending'.")
    return arr

# Contoh penggunaan
arr = [64, 34, 25, 12, 22, 11, 90]

print("List awal:", arr)
print("List diurutkan secara ascending:", selection_sort(arr[:], 'ascending'))
print("List diurutkan secara descending:", selection_sort(arr[:], 'descending'))