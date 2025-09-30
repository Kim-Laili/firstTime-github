import timeit
import random
def bubble_sort(arr):
    n = len(arr)
    for i in range(n):
        for j in range(0, n-i-1):
            if arr[j] > arr[j+1]:
                arr[j], arr[j+1] = arr[j+1], arr[j]
    return arr

arr = [random.randint(1,100) for _ in range(50)]
print("pengerjaan bubble_sort")
print(f"sebelum diurutkan \n{arr}")
format = bubble_sort(arr)
print(f"setelah diurutkan\n{format}")

bubble_sort_time = timeit.timeit(stmt="bubble_sort(arr)", globals=globals(), number=100)
print("waktu pengerjaan Bubble Sort :", bubble_sort_time)

def selection_sort(arr):
    n = len (arr)
    for i in range(n):
        idk_min = i
        for j in range(i+1, n):
            if arr[j] < arr[idk_min]:
                idk_min = j
        arr[i], arr[idk_min] = arr[idk_min], arr[i]
    return arr

arr = [random.randint(1,100) for _ in range(50)]
print("pengerjaan selection_sort")
print(f"sebelum diurutkan \n{arr}")
format = selection_sort(arr)
print(f"setelah diurutkan\n{format}")

selection_sort_time = timeit.timeit(stmt="selection_sort(arr)", globals=globals(), number=100)
print("waktu pengerjaan Selection Sort :", selection_sort_time)
