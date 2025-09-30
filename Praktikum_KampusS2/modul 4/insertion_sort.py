arr = [8, 9, 2, 5, 1, 10]
def insertion_sort(arr):
    for l in range(1, len(arr)):
        key = arr[l]
        a = l-1
        while a >= 0 and key < arr [a]:
            arr[a+1] = arr[a]
            a -= 1
        arr[a+1] = key
    return arr
print(insertion_sort(arr))