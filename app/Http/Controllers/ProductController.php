<?php

namespace App\Http\Controllers;

use App\Shoppingcart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use \App\Product;
use \App\Cart;
use \App\Adress;
use \App\Customer;
use \App\Category;
use \App\Order;
use Session;
use Auth;
use \Stripe\Stripe;
use \Stripe\Charge;


class ProductController extends Controller
{
    public function index(Request $request){
        //checks if any category got selected
        if(isset($request->id)){
            $category_id = $request->id;
            //select products by selected category
            $products = DB::table('products')->select('products.id', 'name','title')
                        ->join('pictures', 'pictures.id' ,'=' ,'products.picture_id')
                        ->where('category_id', $category_id)
                        ->where('active', '1')
                        ->get();
        }else{
            //selects all products
            $products = DB::table('products')->select('products.id', 'name','title')
                            ->join('pictures', 'pictures.id' , '=', 'products.picture_id')
                            ->where('active', '1')
                            ->get();
        }
        //data for the category list in blade
        $categories = DB::table('categories')->select('id','category')->distinct()->get();

        return view('products.index',['products' => $products, 'categories' => $categories]);
    }

    public function show(Request $request){
        //select all id from table products, which are active
        $p_ids = DB::table('products')->select('id')->where('active', '1')->get();
        $id = request('id');

        //check if id exist in table products
        foreach($p_ids as $ids){
            //dd($ids->id);
            if($ids->id == $id){
                $save = true;
            }
        }

        //id exist in table products
        if(isset($save) && $save == true){
            //needed data for blade output
            $products = DB::table('products')
                ->select('products.id', 'name', 'price', 'description', 'color', 'size', 'title', 'category_id')
                ->join('pictures', 'pictures.id', '=', 'products.picture_id')
                ->where('products.id', $id)
                ->where('active', 1)
                ->get();

            //get next higher id
            $nextID = DB::table('products')
                ->select('id')
                ->where('id', '>', $id)
                ->where('active', 1)
                ->orderBy('id', 'asc')
                ->first();

            //get lower id
            $previousID = DB::table('products')
                ->select('id')
                ->where('id', '<', $id)
                ->where('active', 1)
                ->orderBy('id','desc')
                ->first();

            $category =Category::find($products[0]->category_id);

            //overflow or underflow...if null get first or last id
            if($previousID == null){
                $previousID = DB::table('products')->select('id')->where('active', 1)->orderBy('id', 'desc')->first();
            }elseif ($nextID == null){
                $nextID = DB::table('products')->select('id')->where('active', 1)->orderBy('id', 'asc')->first();
            }

            //return data
            return view('products.show', [
                'product' => $products,
                'category' => $category,
                'id' => $id,
                'next'=> $nextID->id,
                'previous' => $previousID->id
            ]);
        }else{
            //requested id doesnt exist..->redirect
            return redirect()->route('products.index');
        }
    }
    
    public function postAddToCart(Request $request){
        $id = request('id');
        if($id == null){
            return redirect()->back();
        }
        //checks is there is more than 1 item(same item) added
        if(isset($request->quantity)){
            $quantity = request('quantity');
        }else{
            $quantity = 1;
        }
        $product = DB::table('products')
            ->select('products.id', 'name', 'price', 'description', 'color', 'size', 'title', 'category_id')
            ->join('pictures', 'pictures.id' ,'=' ,'products.picture_id')
            ->where('products.id', $id)
            ->get();
        //$product = $product->toArray();
        $category =Category::select('category')->where('id', $product[0]->category_id)->get();
        //dd($product);
        $product[0]->category = $category[0]->category;

        //if a session has a cart use that cart otherwise null
        $old_cart = Session::has('cart')?$request->session()->get('cart'):null;
        //create new Cart object, either fill it with old car or null
        $cart = new Cart($old_cart);
        $cart ->add($product, $id, $quantity);

        //put "updatet" cart into session and save it
        $request->session()->put('cart', $cart);
        $request->session()->save();

        return redirect()->back();            
    }

    public function getSubFromCart(Request $request){
        $id = request('id');
        $old_cart = Session::has('cart')?$request->session()->get('cart'):null;
        if($old_cart == null || $id == null){
            return redirect()->back();
        }
        $product = DB::table('products')
            ->join('pictures', 'pictures.id' ,'=' ,'products.picture_id')
            ->join('categories', 'products.category_id', '=','categories.id')
            ->where('products.id', $id)
            ->get();



        $cart = new Cart($old_cart);
        //subtract 1 from quantity of selected item of the Cart object
        $cart ->sub($product, $id);

        //put cart back into session
        $request->session()->put('cart', $cart);
        $request->session()->save();

        return redirect()->back();

    }

    public function getDeleteItem(Request $request){
        $id = request('id');
        $old_cart = Session::has('cart')?$request->session()->get('cart'):null;

        if($old_cart == null || $id == null){
            return redirect()->back();
        }
        $cart = new Cart($old_cart);

        $product = DB::table('products')
            ->join('pictures', 'pictures.id' ,'=' ,'products.picture_id')
            ->join('categories', 'products.category_id', '=','categories.id')
            ->where('products.id', $id)
            ->get();



        //delete(subtract total quantity so quantity= 0) item from cart object
        $cart ->del($product, $id);
        //put cart object back into session and save it
        $request->session()->put('cart', $cart);
        $request->session()->save();

        //delete selected id from session
        $request->session()->forget($id);
        //if all items are deleted...delete the whole cart
        if(empty($cart->items))
            $request->session()->forget('cart');
        return redirect()->back();
    }

    public function getCart(Request $request){
        //if Cart doesnt exist redirect to view without data
        if(!Session::has('cart')){
            return view('shopping-cart.index');
        }
        //"reload" cart
        $old_cart = Session::get('cart');
        $cart = new Cart($old_cart);

        //return to blade with cart items
        return view('shopping-cart.index', ['products' => $cart->items, 'total_price' => $cart->total_price]);
    }

    public function getCheckOut(){
        if(!Session::has('cart'))
            return redirect()->route('product.getcart');
        $old_cart = Session::get('cart');
        $cart = new Cart($old_cart);
        //get cart price of bought products
        $total_price= $cart->total_price;

        //get user shipping information
        $user_id= \Auth::user()->id;
        $adress_data= Adress::find($user_id);
        $customer_data= Customer::find($user_id);

        //find out shipping price
        if($adress_data['country'] == 'austria')
            $shipping_price = 8;
        elseif($adress_data['country'] == 'swiss')
            $shipping_price = 12;
        elseif($adress_data['country'] == 'germany')
            $shipping_price = 12;

        $total_price_w_shipping = $total_price + $shipping_price;

        return view('check-out.card_info',
            ['total_price' => $total_price, 'total_price_w_shipping' => $total_price_w_shipping,
                'shipping_price' =>$shipping_price, 'products' => $cart->items,
                'adress' => $adress_data, 'customer' => $customer_data]);
            
    }
    
    public function postCheckOut(Request $request){
        //get cart and price
        $old_cart = Session::get('cart');
        $cart = new Cart($old_cart);
        $total_price= $cart->total_price;

        //get customer shipping information
        $user_id= \Auth::user()->id;
        $adress_data= Adress::find($user_id);

        if($adress_data['country'] == 'austria')
            $shipping_price = 8;
        elseif($adress_data['country'] == 'swiss')
            $shipping_price = 12;
        elseif($adress_data['country'] == 'germany')
            $shipping_price = 12;

        $total_price_w_shipping = $total_price + $shipping_price;

       //billing process needs to be put in try catch
       try{
            //stripe public test-key
            \Stripe\Stripe::setApiKey("enter_your_key_here");

            // Token is created using Checkout or Elements!
            // Get the payment token ID submitted by the form:

            // Charge the user's card:
            $charge = \Stripe\Charge::create(array(
              "amount" => $total_price_w_shipping * 100,
              "currency" => "eur",
              "description" => "Lebenskreis-Shop",
              "source" => $request->stripeToken
            ));

            //save the customers order to the customer table
            $order= new Order;
            $order ->user_id = $user_id;
            $order->cart = serialize($cart);
            //$order->cart_json = json_encode($cart);
            //credit card payment reference for stripe account
            $order->payment_id= $charge->id;
            $order->total_price=$total_price_w_shipping;
            //$order->status_id = 1;      //für backend status= neu
            $order->save();

            }catch(\Exception $e){
                return redirect()->route('checkout')->with('errors', $e->getMessage());
            }
            //delete cart from session
            Session::forget('cart');

            return redirect()->route('user.myOrders')->with('status' ,'Bestellung war erfolgreich! Vielen Dank!');
    }

}


