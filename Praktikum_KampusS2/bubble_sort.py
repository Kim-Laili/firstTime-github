#def bubble_sort(arr):
    #n = len (arr)
    #for i in range(n):
        #for j in range(0, n-i-1):
            #if arr[j] > arr[j+1]:
                #arr[j], arr[j+1] = arr[j+1], arr[j]
    #return arr

#def selection_sort(arr):
    #n = len (arr)
    #for i in range(n):
        #idk_min = i
        #for j in range(i+1, n):
            #if arr[j] > arr[idk_min]:
                #idk_min = j
        #arr[i], arr[idk_min] = arr[idk_min], arr[i]
    #return arr
arr= [17, 23, 8, 1, 10, 5, 9, 20]
def selection_sort(arr):
    n = len (arr)
    for i in range(n):
        idk_min = i
        for j in range(i+1, n):
            if arr[j] < arr[idk_min]:
                idk_min = j
        arr[i], arr[idk_min] = arr[idk_min], arr[i]
    return arr
print (selection_sort(arr))