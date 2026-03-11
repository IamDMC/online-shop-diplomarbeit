<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use \Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use App\Product;

class ContactsController extends Controller
{

public function index(Request $request)
{
    if ($request->has('column') &&
        (request('column') == 'id' ||
            request('column') == 'name' ||
            request('column') == 'email' ||
            request('column') == 'phone' ||
            request('column') == 'status_id' ||
            request('column') == 'created_at')) {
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

    $contacts = DB::table('contacts')
        ->orderBy($column, $direction)
        ->paginate(15);
    $stati = DB::table('statuses')->get();
    return view('pages.contacts.contactlist',
        ['contacts' => $contacts,
            'stati' => $stati,
            'direction' => $direction]);
    }

public function create()
{
//
}

public function store(Request $request)
{
//
}


public function show($id)
{
    $contact = DB::table('contacts')
        ->where('id', $id)->first();
    $stati = DB::table('statuses')->get();
    $rows = explode("\n", $contact->question);
    $rowcount = count($rows) + 10;
    return view('pages.contacts.contactshow',
        ['contact' => $contact,
            'stati' => $stati,
            'rowcount' => $rowcount]);
}

public function edit($id)
{
    //
}

public function update(Request $request)
{
    if ($request->has('contactDoneButton')) {
        DB::table('contacts')
            ->where('id', request('id'))
            ->update(
                ['status_id' => 5]
            );
        return redirect()->route('contacts.index');
    } else if ($request->has('contactUndoneButton')) {
        DB::table('contacts')
            ->where('id', request('id'))
            ->update(
                ['status_id' => 1]
            );
        return redirect()->route('contacts.index');
    }
   return view('pages.oops');
}

public function destroy($id)
{
//
}

}