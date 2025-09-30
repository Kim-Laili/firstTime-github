import json
data = {
"nama": "Vina Alvionita", 
"kampus": "Universitas Madura", 
"alamat": "Pamekasan"
}

data["email"] = "lailiRomadona@gmail.com" 


file = open("data.json", "w") 
json.dump(data, file, indent=4)

print(data)