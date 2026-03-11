<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use \Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class CustomersController extends Controller {

    public function index(Request $request) {
        if ($request->has('column') &&
            ((request('column') == 'id' ||
                request('column') == 'lastname' ||
                request('column') == 'firstname' ||
                request('column') == 'phone' ||
                request('column') == 'streetname' ||
                request('column') == 'housenumber' ||
                request('column') == 'floor' ||
                request('column') == 'door' ||
                request('column') == 'plz' ||
                request('column') == 'city' ||
                request('column') == 'country' ||
                request('column') == 'active'))) {
            $column = request('column');
        } else {
            $column = 'id';
        }

        if ($request->has('direction') &&
            ((request('direction') == 'asc') ||
                request('direction') == 'desc')) {
            $direction = request('direction');
        } else {
            $direction = 'desc';
        }

        if ($column == 'streetname' ||
            $column == 'housenumber' ||
            $column == 'door' ||
            $column == 'floor' ||
            $column == 'plz' ||
            $column == 'city' ||
            $column == 'country') {
            $adresses = DB::table('adresses')
                ->orderBy($column, $direction)->get();
            $customers = DB::table('customers')
                ->paginate(15);
        } else {
            $customers = DB::table('customers')
                ->orderBy($column, $direction)
                ->paginate(15);
            $adresses = DB::table('adresses')->get();
        }

        return view('pages.customers.customerslist',
            ['customers' => $customers,
                'adresses' => $adresses,
                'direction' => $direction]);
    }

    public function create() {
        return view('pages.customers.customersnew');
    }

    public function store(Request $request) {
        //validation
        $validatedData = $request->validate([
            'customerFirstname' => 'required|max:32|',
            'customerLastname' => 'required|max:32|',
            'customerPhone' => 'max:32',
            'customerStreetname' => 'required|max:32|',
            'customerNumber' => 'required|max:8',
            'customerFloor' => 'max:8',
            'customerDoornumber' => 'max:8',
            'customerPLZ' => 'required|max:8',
            'customerCity' => 'required|max:32',
            'customerCountry' => 'required|max:32'
        ]);

        $firstname = request('customerFirstname');
        $lastname = request('customerLastname');
        $phone = request('customerPhone');
        $streetname = request('customerStreetname');
        $housenumber = request('customerNumber');
        $floor = request('customerFloor');
        $door = request('customerDoornumber');
        $plz = request('customerPLZ');
        $city = request('customerCity');
        $country = request('customerCountry');
        $adress_id = 0;
        $customerFlag = 0;

        if ($request->has('newCustomerButton')) {
            //überprüfen, ob adresse schon vorhanden
            $adresses = DB::table('adresses')->get();
            foreach ($adresses as $adress) {
                if ($streetname == $adress->streetname &&
                    $housenumber == $adress->housenumber &&
                    $floor == $adress->floor &&
                    $door == $adress->door &&
                    $plz == $adress->plz &&
                    $city == $adress->city &&
                    $country == $adress->country) {
                    $adress_id = $adress->id;
                }
            }

            if ($adress_id == 0) {
                $adress_id = DB::table('adresses')->insertGetId(
                        ['streetname' => request('customerStreetname'),
                            'housenumber' => request('customerNumber'),
                            'floor' => request('customerFloor'),
                            'door' => request('customerDoornumber'),
                            'plz' => request('customerPLZ'),
                            'city' => request('customerCity'),
                            'country' => request('customerCountry')]
                );
            }
            //überprüfen, ob customer schon vorhanden
            $customers = DB::table('customers')->get();
            foreach ($customers as $customer){
                if ($firstname == $customer->firstname &&
                    $lastname == $customer->lastname &&
                    $adress_id == $customer->adress_id &&
                    $phone == $customer->phone){
                    $customerFlag = 1;
                }
            }
            
            if ($customerFlag == 0) {
                DB::table('customers')->insert(
                        ['lastname' => $lastname,
                            'firstname' => $firstname,
                            'phone' => $phone,
                            'adress_id' => $adress_id]);
            }
        }
        return redirect()->route('customers.index');
    }

    public function show($id) {
        //
    }

    public function edit($id) {
        $customer = DB::table('customers')
            ->where('id', $id)->first();
        $adress = DB::table('adresses')
            ->where('id', $customer->adress_id)->first();
        return view('pages.customers.customersedit',
            ['customer' => $customer,
                'adress' => $adress]);
    }

    public function update(Request $request) {
        //validation
        $validatedData = $request->validate([
            'customerFirstname' => 'required|max:32',
            'customerLastname' => 'required|max:32',
            'customerPhone' => 'max:32',
            'customerStreetname' => 'required|max:32',
            'customerNumber' => 'required|max:8',
            'customerFloor' => 'max:8',
            'customerDoornumber' => 'max:8',
            'customerPLZ' => 'required|max:8',
            'customerCity' => 'required|max:32',
            'customerCountry' => 'required|max:32'
        ]);
        
        if ($request->has('editCustomerButton')) {
            $adress_id = 0;
            $adresses = DB::table('adresses')->get();
            $customer = DB::table('customers')
                ->where('id', request('id'))->first();
            foreach ($adresses as $adress) {
                if (request('customerStreetname') === $adress->streetname &&
                    request('customerNumber') === $adress->housenumber &&
                    request('customerFloor') == $adress->floor &&
                    request('customerDoornumber') === $adress->door &&
                    request('customerPLZ') == $adress->plz &&
                    request('customerCity') == $adress->city &&
                    request('customerCountry') == $adress->country) {
                    $adress_id = $adress->id;
                }
            }

            if ($adress_id === 0) {
                $adress_id = DB::table('adresses')->insertGetId(
                        ['streetname' => request('customerStreetname'),
                            'housenumber' => request('customerNumber'),
                            'floor' => request('customerFloor'),
                            'door' => request('customerDoornumber'),
                            'plz' => request('customerPLZ'),
                            'city' => request('customerCity'),
                            'country' => request('customerCountry')]
                );
            }
            if ($customer->active !== request('customerActiveRadios')){
                $active = request('customerActiveRadios');
            }
            DB::table('customers')
                    ->where('id', request('id'))
                    ->update(
                            ['firstname' => request('customerFirstname'),
                                'lastname' => request('customerLastname'),
                                'phone' => request('customerPhone'),
                                'adress_id' => $adress_id,
                                'active' => $active]
            );
            return redirect()->route('customers.index');
        }
        return view('pages.oops');
    }
    
    private function getSearchArgument(Request $request, $index) {
        $searchOpt = 'customerSearchOpt' . $index;
        $searchPar = 'customerSearchPar' . $index;
        if ($request->has($searchOpt) && $request->has($searchPar)) {
            $customerSearchOpt = request($searchOpt);
            $customerSearchPar = request($searchPar);
            if ($customerSearchOpt === 'Nachname') {
                return ['lastname', 'like', "%" . $customerSearchPar . "%"];
            }
            if ($customerSearchOpt === 'Vorname') {
                return ['firstname', 'like', "%" . $customerSearchPar . "%"];
            }
            if ($customerSearchOpt === 'Postleitzahl') {
                $adress = DB::table('adresses')
                    ->where('plz', 'like', '%' . $customerSearchPar . '%')
                    ->first();
                if ($adress) {
                    return ['adress_id', '=', $adress->id];
                }
            }
            if ($customerSearchOpt === 'Stadt') {
                $adress = DB::table('adresses')
                    ->where('city', 'like', '%' . $customerSearchPar . '%')
                    ->first();
                if ($adress) {
                    return ['adress_id', '=', $adress->id];
                }
            }
            if ($customerSearchOpt === 'Land') {
                $adress = DB::table('adresses')
                    ->where('country', 'like', '%' . $customerSearchPar . '%')
                    ->first();
                if ($adress) {
                    return ['adress_id', '=', $adress->id];
                }
            }
            if ($customerSearchOpt === 'Straßenname') {
                $adress = DB::table('adresses')
                    ->where('streetname', 'like', '%' . $customerSearchPar . '%')
                    ->first();
                if ($adress) {
                    return ['adress_id', '=', $adress->id];
                }
            }
        }
    }
    public function customerssearchgo(Request $request) {
        $search = [];

        for ($i = 1; $i <= 4; $i++) {
            $arg = $this->getSearchArgument($request, $i);
            if (is_array($arg)) {
                $search[] = $arg;
            }
        }

        $customers = DB::table('customers')->where($search)->get();
        $adresses = DB::table('adresses')->get();

        return view('pages.customers.customerslist',
            ['customers' => $customers,
                'adresses' => $adresses,
                'direction' => 'desc']);

    }

    public function destroy($id) {
        //
    }

    public function customerssearch() {
        return view('pages.customers.customerssearch');
    }

}
