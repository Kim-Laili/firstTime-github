from abc import ABC, abstractmethod
class Hewan:
    @abstractmethod
    def suara(self):
        pass

class Kucing(Hewan):
    def suara(self):
        return "Meow"
    
class Anjing(Hewan):
    def suara(self):
        return "Guk Guk"

def hewan_bersuara(hewan):
    print(hewan.suara())

kucing = Kucing()
anjing = Anjing()
hewan_bersuara(kucing)
hewan_bersuara(anjing)