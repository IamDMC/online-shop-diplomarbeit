<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use \Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class PagesController extends Controller {

    public function start() {
        //Flags, damit auf View nur Bestellungen bzw.
        //Kontaktanfragen angezeigt werden, wenn welche Vorhanden sind
        $orderFlag = 0;
        $contactsFlag = 0;
        //Arrays für die ids
        $customer_ids = array();
        $adress_ids = array();
        $user_ids = array();


        //neue Bestellungen
        $orders = DB::table('orders')
            ->where('status_id', 1)
            ->paginate(5);
        if ($orders->count() === 0){
            $orderFlag = 1;
        }
        if ($orderFlag === 0){
            foreach ($orders as $order){
                array_push($user_ids, $order->user_id);
            }
            $users = DB::table('users')
                ->where('id', $user_ids)->get();
            foreach ($users as $user){
                array_push($customer_ids, $user->customer_id);
            }
            $customers = DB::table('customers')
                ->where('id', $customer_ids)->get();
            foreach ($customers as $customer){
                array_push($adress_ids, $customer->adress_id);
            }
            $adresses = DB::table('adresses')
                ->where('id', $customer_ids)->get();
        }


        //neue Kontaktanfragen
        $contacts = DB::table('contacts')
            ->where('status_id', 1)
            ->paginate(5);
        if ($contacts->count() === 0){
            $contactsFlag = 1;
        }

        if ($orderFlag === 0 && $contactsFlag === 0){
            return view('pages.start',
                ['orderFlag' => $orderFlag,
                    'contactsFlag' => $contactsFlag,
                    'contacts' => $contacts,
                    'orders' => $orders,
                    'customers' => $customers,
                    'users' => $users,
                    'adresses' => $adresses]);
        } else if ($orderFlag === 0){
            return view('pages.start',
                ['orderFlag' => $orderFlag,
                    'contactsFlag' => $contactsFlag,
                    'contacts' => $contacts,
                    'orders' => $orders,
                    'customers' => $customers,
                    'users' => $users,
                    'adresses' => $adresses]);
        } else{
            return view('pages.start',
                ['orderFlag' => $orderFlag,
                    'contactsFlag' => $contactsFlag,
                    'contacts' => $contacts,
                    'orders' => $orders,]);


        }

    }

    public function articlesPage() {
        return redirect()->route('start');
    }

    public function customersPage() {
        return redirect()->route('start');
    }

    public function ordersPage() {
        return redirect()->route('start');
    }

    public function myContentPage() {
        return redirect()->route('start');
    }

    public function contacts() {
        return redirect()->route('start');
    }

}
