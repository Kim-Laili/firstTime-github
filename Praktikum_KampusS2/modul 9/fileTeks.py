import json
data = {
"nama": "Vina Alvionita", 
"kampus": "Universitas Madura", 
"alamat": "Pamekasan"
}

file = open("data.json", "w") 
json.dump(data, file, indent=4)

print(data)