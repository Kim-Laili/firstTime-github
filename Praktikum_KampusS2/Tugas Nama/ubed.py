def bubble_sort(arr):
    n = len(arr)
    for i in range(n):
        for j in range(0, n-i-1):
            if arr[j] > arr[j+1]:
                arr[j], arr[j+1] = arr[j+1], arr[j]
    return arr
arr = [12,52,21,31,54,28,49,20,50,22,70]
bubble_arr = bubble_sort(arr)
print(bubble_arr)

def selection_sort(arr):
    n = len (arr)
    for i in range(n):
        idk_min = i
        for j in range(i+1, n):
            if arr[j] < arr[idk_min]:
                idk_min = j
        arr[i], arr[idk_min] = arr[idk_min], arr[i]
    return arr
arr = [12,52,21,31,54,28,49,20,50,22,70]
print (selection_sort(arr))
