daftar_drakor = [
    {"Nama" : "Goblin", "Aktor": "Goen Yoo"},
    {"Nama" : "Crash Landing On You", "Aktor": "Hyun Bin"},
    {"Nama" : "The Legend Of The Blue Sea", "Harga": "Lee Minho"},
    {"Nama" : "Start Up", "Aktor": "Nam Joon Hyuk"},
    {"Nama" : "True Beauty", "Aktor": "Cha Eunwoo"},
    {"Nama" : "Vicenzo", "Aktor": "Song Jungki"},
    {"Nama" : "Sweet Home", "Aktor": "Songkang"},
    {"Nama" : "Lovely Runner", "Aktor": "Byun Woseok"}
]
def binary_search_drakor(drakor, daftar_drakor):
    for i in drakor:
        if i ['Nama'] == daftar_drakor:
            return i
    return -1

print (binary_search_drakor(daftar_drakor, "Lovely Runner"))

"""Namun perlu diingat bahwa binary search hanya dapat digunakan
pada list yang sudah diurutkan. Jika list tidak diurutkan, maka 
hasilnya tidak akan akurat."""

daftar_drakor = [
    {"Nama" : "Crash Landing On You", "Aktor": "Hyun Bin"},
    {"Nama" : "Goblin", "Aktor": "Goen Yoo"},
    {"Nama" : "Lovely Runner", "Aktor": "Byun Woseok"},
    {"Nama" : "Start Up", "Aktor": "Nam Joon Hyuk"},
    {"Nama" : "Sweet Home", "Aktor": "Songkang"},
    {"Nama" : "The Legend Of The Blue Sea", "Aktor": "Lee Minho"},
    {"Nama" : "True Beauty", "Aktor": "Cha Eunwoo"},
    {"Nama" : "Vicenzo", "Aktor": "Song Jungki"}
]

def binary_search_drakor(daftar_drakor, target):
    daftar_drakor.sort(key=lambda x: x['Nama'])
    low = 0
    high = len(daftar_drakor) - 1
    while low <= high:
        mid = (low + high) // 2
        if daftar_drakor[mid]['Nama'] == target:
            return daftar_drakor[mid]['Aktor']
        elif daftar_drakor[mid]['Nama'] < target:
            low = mid + 1
        else:
            high = mid - 1
    return -1

print(binary_search_drakor(daftar_drakor, "Lovely Runner"))