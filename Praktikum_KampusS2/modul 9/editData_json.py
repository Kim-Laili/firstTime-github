import json
data = {
"nama": "Vina Alvionita", 
"kampus": "Universitas Madura", 
"alamat": "Pamekasan"
}

data["kampus"] = "IAIN Madura" 
data["alamat"] = "Gazali"

file = open("data.json", "w") 
json.dump(data, file, indent=4)

print(data)