<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use \App\User;
use \App\Customer;
use \App\Adress;
use \App\Order;
use DB;

use Auth;
use Illuminate\Support\Facades\Session;



class UserController extends Controller
{
    //----------------------------------------------------------------show sign up blade
    public function getSignUp(){
        return view('user.sign_up');
    }
    //----------------------------------------------------------------show sign in blade
    public function getSignIn(){
        if(Session::has('_previous')) {
            $URL = Session::get('_previous');
            $oldURL = $URL['url'];
            Session::put('oldUrl', $oldURL);
        }
        return view('user.sign_in');
    }
    //----------------------------------------------------------------sign in
    public function postSignIn(Request $request){
        $this->validate($request,[
             'email' => 'required|email',
             'password'=> 'required'
        ]);
        
        if(Auth::attempt(['email' => $request->input('email'), 'password' => $request->input('password')])){
            if(Session::has('oldUrl')){
                $URL = Session::get('oldUrl');
                //dd($URL);
                Session::forget('oldUrl');
                if($URL == 'http://localhost:8000/benutzer/anmelden')
                    return redirect()->route('user.data');
                else
                    return redirect()->to($URL);
            }
            return \redirect()->intended();
        }else{                    
            return redirect()->route('user.sign_in')->with('errors', 'Angegebene Email oder Passwort ist falsch!');
        }    
    }
    //----------------------------------------------------------------logout profile
    public function getSignOut(){
        Auth::logout();
        return redirect()->back();
    }
    
    //---------------------------------------------------------------show my Orders blade
    public function getProfile(){
        $id = Auth::user()->id;
        $orders = Order::where('user_id', $id)->orderBy('created_at', 'desc')->get();
        //dd($bills);
        $orders->transform(function ($orders, $key){
            $orders->cart = unserialize($orders->cart);
            return $orders;
        });
        //dd($orders);
        return view('user.myOrders', ['bills' => $orders]);
    }

    //---------------------------------------------------------------show user Data blade
    public function getUserData(){
        $id = Auth::user()->id;
        //dd($id);
        $user_adress = Adress::find($id);
        $user = Customer::find($id);

        return view('user.myData', ['user_a' => $user_adress, 'user' => $user]);
    }

    //-------------------------------------------------------------save user data
    public function postSignUp(Request $request){
        $this->validate($request, [
             'email' => 'email|required|unique:users',
             'password'=> 'required|min:5 max:16',
             'lastname'=> 'required|alpha',
             'firstname' => 'required|alpha',
             'streetname' => 'required|alpha_spaces',
             'housenumber' => 'required|alpha_num',
             'plz' => 'required|alpha_num|digits_between:3,6',
             'city' => 'required|alpha_spaces|min:2',
             'country' => 'required|alpha_spaces',
        ]);
        if(request('phone') != null){
            $this->validate($request, [
                'phone' => 'required|numeric|digits_between: 8, 12'
            ]);
        }
        if(request('floor') != null)
        {
            $this->validate($request, [
                 'floor'    => 'alpha_num',
            ]);
        }
        if (request('door') != null)
        {
            $this->validate($request, [
                'door'    => 'alpha_num',
            ]);
        }

        $adress = new Adress;
        $adress-> streetname = request('streetname');
        $adress-> housenumber = request('housenumber');
        $adress-> floor = request('floor');
        $adress-> door = request('door');
        $adress-> plz = request('plz');
        $adress-> city = request('city');
        $adress-> country = request('country');
        $adress->save();

        $user_id = Adress::select('id')->orderBy('id', 'DESC')->first();


        $customer = new Customer;
        $customer-> lastname = request('lastname');
        $customer-> firstname = request('firstname');
        $customer-> phone = request('phone');
        $customer->active = '1';
        $customer->adress_id = $user_id->id;
        $customer->save();

        $user = new User;
        $user->email = request('email');
        $user->password = bcrypt(request('password'));
        $user->customer_id = $user_id->id;
        $user->save();

        Auth::login($user);
        return redirect()->route('user.data');
    }

    //----------------------------------------------------------------update user data
    public function postUpdateUserData(Request $request){
        $this->validate($request, [
            'lastname'=> 'required|alpha',
            'firstname' => 'required|alpha',
            'streetname' => 'required|alpha_spaces',
            'housenumber' => 'required|alpha_num',
            'plz' => 'required|numeric|digits_between:3,6',
            'city' => 'required|alpha_spaces|min:2',
            'country' => 'required|alpha_spaces',
        ]);
        if(request('floor') != null || request('door') != null)
        {
            $this->validate($request, [
                'floor'    => 'required_with:floor|alpha_num',
                'door' => 'required_with:door|alpha_num'
            ]);
        }

        $id = Auth::user()->id;
        //dd($id);
        //try{
            DB::table('customers')
                ->where('id', $id)
                ->update([
                    'lastname' => request('lastname'),
                    'firstname' => request('firstname')
                ]);
            if(request('floor') == null || request('door') == null){
                DB::table('adresses')
                    ->where('id', $id)
                    ->update([
                        'streetname' => request('streetname'),
                        'housenumber' => request('housenumber'),
                        'plz' => request('plz'),
                        'city' => request('city'),
                        'country' => request('country')
                    ]);
            }else{
                DB::table('adresses')
                    ->where('id', $id)
                    ->update([
                        'streetname' => request('streetname'),
                        'housenumber' => request('housenumber'),
                        'plz' => request('plz'),
                        'city' => request('city'),
                        'country' => request('country'),
                        'floor' => request('floor'),
                        'door'  => request('door')
                    ]);
            }

        //}catch(\Exception $e){
          //  return redirect()->back()->with('error', $e->getMessage());
        //}

        return redirect()->back()->with('success','Ihre Lieferdaten wurden geändert!');
    }
               
} 