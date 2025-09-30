class Login:
    username = "Rohil"
    password = "040404"
    def masuk_login(self):
        username = input("Masukan username kalian!!! =")
        if username == "Rohil":
            password = input("Masukan password kalian!!! =")
            if password == "040404":
                print("Username Benar")
            else:
                print("password salah")
        else:
            print("Username Salah")    
inputan = Login()
inputan.masuk_login()