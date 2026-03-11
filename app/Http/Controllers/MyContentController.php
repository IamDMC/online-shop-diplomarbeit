<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use \Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use App\Product;

class MyContentController extends Controller {

    //zeigt Liste der vorhandenen Contents an
    public function index() {
        $errors = collect([]);
        $contents = DB::table('contents')
            ->where('positionname', 'home')
            ->paginate(15);
        $pictures = DB::table('pictures')->get();

        return view('pages.myContent.mycontentedit', [
            'pictures' => $pictures,
            'contents' => $contents,
            'errors' => $errors,
            'mode' => 'home',
            'direction' => 'desc'
        ]);
    }

    //zeigt Seite zur Neuerstellung von Content an
    public function create() {
        return view('pages.myContent.mycontentnew');
    }

    //Neuerstellter Content wird gespeichert:
    public function store(Request $request) {
        if ($request->has('newContentButton')) {
            $validatedData = $request->validate([
                'myContentTitle' => 'required|min:3|max:64',
                'myContentPic' => 'required|mimes:jpeg,jpg,bmp,png',
            ]);
            //speichert ausgewählte file im internen filesystem ab
            $path = $request->file('myContentPic')
                ->store('/public');
            //echo $path;
            $path_id = DB::table('pictures')
                ->insertGetId(['title' => str_replace('public/', '', $path)]);


            DB::table('contents')->insert(
                    ['texttitle' => request('myContentTitle'),
                        'textbody' => request('myContentText'),
                        'positionname' => request('posRadios'),
                        'picture_id' => $path_id]
            );

            return redirect()->route('myContent.index');
        }
        return view('pages.oops');
    }

    public function show($id) {

    }

    public function edit($id) {

    }

    public function update(Request $request, $id) {

    }

    public function destroy($id) {

    }

    public function mycontentmode(Request $request) {
        $errors = collect([]);
        $id = request('id');
        $mode = request('mode');

        if ($mode === 'home') {
            if ($request->has('column') && (request('column') === 'id' || request('column') === 'active')) {
                $column = request('column');
            } else {
                $column = 'id';
            }
        } else if ($mode === 'staff'){
            if ($request->has('column') && (request('column') === 'id' || request('column') === 'active' || request('column') === 'texttitle' || request('column') === 'textbody')){
                $column = request('column');
            } else {
                $column = 'id';
            }
        } else if ($mode === 'product'){
            if ($request->has('column') && (request('column') === 'id' || request('column') === 'active' || request('column') === 'texttitle')){
                $column = request('column');
            } else {
                $column = 'id';
            }
        } else {
            $column = 'id';
        }
        if ($request->has('direction') && ((request('direction') === 'asc') || request('direction') === 'desc')) {
            $direction = request('direction');
        } else {
            $direction = 'asc';
        }

        if ($id > 0) {
            $content = DB::table('contents')->where('id', $id)->first();
            $activeContentRecords = DB::table('contents')->where([
                        ['active', 1],
                        ['positionname', $content->positionname]
                    ])->get();

            if ($content->active) {
                DB::table('contents')->where('id', $id)->update(['active' => 0]);
            } else {
                if (count($activeContentRecords) >= 6 && $content->positionname === 'staff') {
                    $errors->push("Maximal 6 aktive Einträge möglich");
                } else if (count($activeContentRecords) >= 2 && $content->positionname === 'product') {
                    $errors->push("Maximal 2 aktive Einträge möglich");
                } else if (count($activeContentRecords) >= 1 && $content->positionname === 'home') {
                    $errors->push("Maximal ein aktiver Eintrag möglich");
                } else {
                    $active = $content->active ? 0 : 1;
                    DB::table('contents')->where('id', $id)->update(['active' => $active]);
                }
            }
            $mode = $content->positionname;
        }

        $contents = DB::table('contents')->where('positionname', $mode)->orderBy($column, $direction)->paginate(15);
        $pictures = DB::table('pictures')->get();

        return view('pages.myContent.mycontentedit', [
            'pictures' => $pictures,
            'contents' => $contents,
            'errors' => $errors,
            'mode' => $mode,
            'direction' => $direction
        ]);
    }

}
