<?php
 namespace App;
 
 class Cart
 {
     //member variables of Class: Cart
    public $items;
    public $total_quantity =0;
    public $total_price=0;

    //contructor filled either with null old or old cart object
    public function __construct($old_cart){
        if($old_cart){
            $this->items = $old_cart -> items;
            $this->total_price = $old_cart -> total_price;
            $this->total_quantity = $old_cart -> total_quantity;
        }else{
            $items = null;
        }
    }
    
    public function add($item, $id, $quantity){
        $item = $item[0];
        //dd($this->items);
        $stored_item = ['quantity' => 0,'item' => $item, 'price' => 0];
        if($this->items){
            //check if produkt id, already exists for this object

            if(array_key_exists($id, $this->items)){               
                $stored_item = $this->items[$id];                       
            }
        }        
        $stored_item['quantity'] += $quantity;     
        $stored_item['price'] = $item->price * $stored_item['quantity'];
        $this->items[$id] = $stored_item;
        $this->total_quantity += $quantity;
        $this->total_price = $this->total_price + ($item->price * $quantity);            
    }
    
    public function sub($item, $id){
        $item = $item[0];
        $stored_item = ['quantity' => 0,'item' => $item, 'price' => 0];
        if($this->items){
        //pr�ft ob die produkt id, bereits im Objekt vorhanden ist
            if(array_key_exists($id, $this->items)){
                $stored_item = $this->items[$id];
            }
        }
        //dd($stored_item);
        if($stored_item['quantity'] > 1){
            $stored_item['quantity'] -= 1;
            //$stored_item['quantity'] = 1;
            $stored_item['price'] = $item->price * $stored_item['quantity'];
            $this->items[$id] = $stored_item;
            $this->total_quantity -= 1;
            $this->total_price = $this->total_price - $item->price;
        }
    }

     public function del($item, $id){
         $item = $item[0];
         $stored_item = ['quantity' => 0,'item' => $item, 'price' => 0];
         if($this->items){
             if(array_key_exists($id, $this->items)){
                 $stored_item = $this->items[$id];
             }
         }
         $this->total_quantity -= $stored_item['quantity'];
         $this->total_price = $this->total_price - ($item->price * $stored_item['quantity']);
         unset($this->items[$id]);
     }
 }




