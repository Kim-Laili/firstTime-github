arr = [12, 40, 100, 30, 21, 70, 20, 80,]
target = 21
def sequential_search(arr, target):
    for i in range(len(arr)):
        if arr[i] == target:
            return i
    return -1
print (sequential_search(arr, target))