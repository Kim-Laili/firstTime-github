import random

def selection_sort(arr):
    n = len (arr)
    for i in range(n):
        idk_min = i
        for j in range(i+1, n):
            if arr[j] < arr[idk_min]:
                idk_min = j
        arr[i], arr[idk_min] = arr[idk_min], arr[i]
    return arr

list_random = [random.randint(1,100) for _ in range(50)]
print(f"sebelum diurutkan \n{list_random}")
format = selection_sort(list_random)
print(f"setelah diurutkan\n{format}")