class Profesi:

    nama = "Laili Romadona & Siti Fathiar Rohmah & Ubaidillah Solichin"
    alamat = "Madutra"
    profesi = "Programmer"
    umur = 20

    @staticmethod
    def infoProfesi():
        return f"Saya adalah {Profesi.nama} yang bertempat tinggal di {Profesi.alamat} berusia {Profesi.umur} dan bekerja sebagai {Profesi.profesi}"

print(Profesi.infoProfesi())
Profesi.nama = "Ahmad"
print(Profesi.infoProfesi())