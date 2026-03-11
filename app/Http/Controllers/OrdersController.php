<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use \Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\stdClass;
use App\Cart;

class OrdersController extends Controller {

    public function index(Request $request) {

        if ($request->has('column') &&
            (request('column') === 'total_price' ||
                request('column') === 'status_id' ||
                request('column') === 'created_at')) {
            $column = request('column');
        } else {
            $column = 'id';
        }

        if ($request->has('direction') &&
            ((request('direction') === 'asc') ||
                request('direction') === 'desc')) {
            $direction = request('direction');
        } else {
            $direction = 'asc';
        }

        $orders = DB::table('orders')
            ->orderBy($column, $direction)
            ->paginate(15);
        $products = DB::table('products')->get();
        $customers = DB::table('customers')->get();
        $adresses = DB::table('adresses')->get();
        $users = DB::table('users')->get();
        $stati = DB::table('statuses')->get();

        return view('pages.orders.orderslist',
            ['products' => $products,
            'direction' => $direction,
            'orders' => $orders,
            'customers' => $customers,
            'adresses' => $adresses,
            'users' => $users]);
    }

    public function create() {
        //
    }

    public function store(Request $request) {
        //
    }

    public function show($id) {
        $order = DB::table('orders')
            ->where('id', $id)->first();
        $user = DB::table('users')
            ->where('id', $order->user_id)->first();
        $customer = DB::table('customers')
            ->where('id', $user->customer_id)->first();
        $adress = DB::table('adresses')
            ->where('id', $customer->adress_id)->first();
        $stati = DB::table('statuses')->get();

        $cart = unserialize($order->cart);
        $cartdummy = array();
        $cartdumdum = array();
        $total = array();
        foreach ($cart as $key => $val) {
            $total[$key] = $val;
        }
        foreach ($cart->items as $key => $val) {
            $cartdummy[$key] = $val;
        }
        foreach ($cartdummy as $key => $val) {
            $cartdumdum[$key] = $val;
        }
        $products = array();
        $index = 0;
        foreach ($cartdumdum as $cartdum) {
            $products[$index] = [$cartdum['quantity'], $cartdum['item']];
            $index++;
        }
        for ($i = 0, $totalPriceWith = 0.00, $mwst = 0.00;
             $i < count($products); $i++) {
            foreach ($products[$i][1] as $key => $val) {
                $products[$i][$key] = $val;
            }
            $totalPriceWith += $products[$i][0] * $products[$i]['price'];
        }  
        $mwst = $totalPriceWith / 6;
        $mwst = number_format($mwst, 2);

        //var_dump ($product);

        return view('pages.orders.ordersedit',
            ['products' => $products,
            'mwst' => $mwst,
            'totalPriceWith' => $totalPriceWith,
            'order' => $order,
            'customer' => $customer,
            'adress' => $adress,
            'user' => $user]);

        return redirect()->route('orders.index');

    }

    public function edit($id) {
        //
    }

    public function update(Request $request) {

        if ($request->has('orderInWorkButton')) {
            DB::table('orders')
                    ->where('id', request('id'))
                    ->update(['status_id' => 2]);
        } else if ($request->has('orderSentButton')) {
            DB::table('orders')
                    ->where('id', request('id'))
                    ->update(['status_id' => 3]);
        } else if ($request->has('orderDoneButton')) {
            DB::table('orders')
                    ->where('id', request('id'))
                    ->update(['status_id' => 4]);
        }
        return redirect()->route('orders.index');
    }

    public function destroy($id) {
        //
    }

    public function orderssearch() {
        return view('pages.orders.orderssearch');
    }

    private function is_leap_year($year) {
        return ((($year % 4) == 0) &&
            ((($year % 100) != 0) ||
                (($year % 400) == 0)));
    }

    public function orderssearchgo(Request $request) {
        if ($request->has('orderSearchGo')) {
            if ($request->has('orderSearchOpt') &&
                    $request->has('orderSearchPar') &&
                    (request('orderSearchOpt') === 'lastname' ||
                    request('orderSearchOpt') === 'streetname' ||
                    request('orderSearchOpt') === 'city' ||
                    request('orderSearchOpt') === 'country' ||
                    request('orderSearchOpt') === 'plz')) {
                $orderSearchPar = request('orderSearchPar');
                $orderSearchOpt = request('orderSearchOpt');
                $indexCustomers = array();
                $indexUsers = array();
                $indexAdresses = array();
                if ($orderSearchOpt === 'lastname') {
                    $customers = DB::table('customers')
                        ->where('lastname', 'like',
                            "%" . $orderSearchPar . "%")->get();
                    foreach ($customers as $customer) {
                        array_push($indexCustomers, $customer->id);
                    }
                    $users = DB::table('users')
                        ->whereIn('customer_id', $indexCustomers)->get();
                    foreach ($users as $user) {
                        array_push($indexUsers, $user->id);
                    }
                    $orders = DB::table('orders')
                        ->whereIn('user_id', $indexUsers)->get();
                    $adresses = DB::table('adresses')->get();
                } else if ($orderSearchOpt === 'streetname' ||
                    $orderSearchOpt === 'city' ||
                    $orderSearchOpt === 'country') {
                    $adresses = DB::table('adresses')
                        ->where($orderSearchOpt, 'like',
                            "%" . $orderSearchPar . "%")->get();
                    foreach ($adresses as $adress) {
                        array_push($indexAdresses, $adress->id);
                    }
                    $customers = DB::table('customers')
                        ->whereIn('adress_id', $indexAdresses)->get();
                    foreach ($customers as $customer) {
                        array_push($indexCustomers, $customer->id);
                    }
                    $users = DB::table('users')
                        ->whereIn('customer_id', $indexCustomers)->get();
                    foreach ($users as $user) {
                        array_push($indexUsers, $user->id);
                    }
                    $orders = DB::table('orders')
                        ->whereIn('user_id', $indexUsers)->get();
                } else if ($orderSearchOpt === 'plz') {
                    $adresses = DB::table('adresses')
                        ->where($orderSearchOpt, $orderSearchPar)->get();
                    foreach ($adresses as $adress) {
                        array_push($indexAdresses, $adress->id);
                    }
                    $customers = DB::table('customers'
                    )->whereIn('adress_id', $indexAdresses)->get();
                    foreach ($customers as $customer) {
                        array_push($indexCustomers, $customer->id);
                    }
                    $users = DB::table('users')
                        ->whereIn('customer_id', $indexCustomers)->get();
                    foreach ($users as $user) {
                        array_push($indexUsers, $user->id);
                    }
                    $orders = DB::table('orders')
                        ->whereIn('user_id', $indexUsers)->get();
                }
            } else if ($request->has('orderSearchOpt') &&
                    ($request->has('orderSearchDay') ||
                    $request->has('orderSearchMonth') ||
                    $request->has('orderSearchYear')) &&
                    request('orderSearchOpt') === 'date') {

                $dateStrBegin = '';
                $dateStrEnd = '';
                $customers = DB::table('customers')->get();
                $users = DB::table('users')->get();
                $adresses = DB::table('adresses')->get();
                if ($request->has('orderSearchYear') &&
                        $request->has('orderSearchDay') &&
                        $request->has('orderSearchMonth') &&
                        request('orderSearchDay') <= 12 &&
                        request('orderSearchDay') >= 1) {
                    $year = request('orderSearchYear');
                    $month = request('orderSearchMonth');
                    $day = request('orderSearchDay');
                    $dateStrBegin = $year . '.' . $month . '.' . $day . ' ' . '00:00:00';
                    $dateStrEnd = $year . '.' . $month . '.' . $day . ' ' . '23:59:59';
                } else if ($request->has('orderSearchMonth') &&
                    $request->has('orderSearchYear')) {
                    $month = request('orderSearchMonth');
                    $year = request('orderSearchYear');
                    $dateStrBegin = $year . "." . $month . ".01 00:00:00";
                    if ($month == 2) {
                        if (is_leap_year($year)) {
                            $dateStrEnd = $year . "." . $month . ".29 23:59:59";
                        } else {
                            $dateStrEnd = $year . "." . $month . ".28 23:59:59";
                        }
                    } else if ($month == 1 ||
                        $month == 3 ||
                        $month == 5 ||
                        $month == 7 ||
                        $month == 8 ||
                        $month == 10 ||
                        $month == 12) {
                        $dateStrEnd = $year . "." . $month . ".31 23:59:59";
                    } else if ($month == 4 ||
                        $month == 6 ||
                        $month == 11) {
                        $dateStrEnd = $year . "." . $month . ".30 23:59:59";
                    }
                }
                $orders = DB::table('orders')
                    ->whereBetween('created_at', [$dateStrBegin, $dateStrEnd])->get();
            } else {
                return view('pages.oops');
            }
              return view('pages.orders.orderslist', ['orders' => $orders,
              'users' => $users,
              'adresses' => $adresses,
              'customers' => $customers,
              'direction' => 'desc']);
        }//EOif

        return view('pages.oops');
    }

//EOfunction
}

//EOclass
