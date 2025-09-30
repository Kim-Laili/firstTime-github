arr = [12, 20, 21, 30, 40, 70, 80, 100,]
target = 21
def binary_search(arr, target):
    left = 0
    right = len(arr) - 1
    mid = 0
    while left <= right:
        mid = (right + left) // 2
        if arr[mid] < target:
            left = mid + 1
        elif arr[mid] > target:
            right = mid - 1
        else:
            return mid
    return -1
print (binary_search(arr, target))