class Stack:
  def _init_(self) -> None:
    self.array = []
    self.head = -1
    self.tail = -1
    self.height = 0
    self.limit  = 0
  
  def is_head(self) -> bool:
    return self.height == self.head
  
  def is_tail(self) -> bool:
    return self.tail == self.height
  
  def push(self, value) -> None:
    if(self.is_head()):
      self.head = value
    
    if(self.is_tail()):
      self.limit = value
      
    if(self.is_full()):
      return 'Stack Penuh'
    else:
      self.array.append(value)
      self.height += 1
    
  def pop(self) -> None:
    if(self.head < 0 ):
      return 'Stack masih kosong'
    else:
      self.array.pop()
      self.height -= 1
    
  def is_empty(self) -> bool:
    return self.height == 0
  
  def is_full(self) -> bool:
    if self.height > self.limit:
      return 'Stack Penuh'
    
  def clear_stack(self):
    self.array = []
    self.height = 0
  
  def print_array(self):
    print(self.array)
