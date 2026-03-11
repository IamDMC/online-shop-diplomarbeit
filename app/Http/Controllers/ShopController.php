<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Facades\Storage;

class ShopController extends Controller
{
    //Lebenshilfe-Feldbach: get staff information and return to blade with data
    public function index(){
        $content_staff = DB::table('contents')->select('contents.id','texttitle', 'textbody', 'title')
                    ->join('pictures', 'pictures.id', '=', 'contents.picture_id')
                    ->where('positionname', 'staff')
                    ->where('active', 1)
                    ->get();
        //dd($content_staff);
        //

        return view('lebenshilfe-feldbach.index', ['content_staff' => $content_staff]);
    }

    //Lebenshilfe-Feldbach: show single departments with information
    public function show(Request $request){
        $id = request('id');

        $content_id = DB::table('contents')->select('id')
                    ->where('positionname', 'staff')
                    ->where('active', 1)
                    ->get();

        $save = false;

        //if the requestet id threw URL exists set flag to true
        foreach($content_id as $ids){
            if($ids->id == $id){
                $save = true;
            }
        }
        //if save= true get department information and return to show.blade
        if($save == true) {
            $content = DB::table('contents')->select('contents.id', 'texttitle', 'textbody', 'title')
                ->join('pictures', 'contents.picture_id', '=', 'pictures.id')
                ->where('contents.id', $id)
                ->get();
            return view('lebenshilfe-feldbach.show', ['content' => $content]);
        }
        //else return to index.show
        return redirect()->route('index.staff');
    }

    //Vorort erhätlich:
    public function indexShop(){
        $content = DB::table('contents')->select('texttitle',  'title')
            ->join('pictures', 'pictures.id', '=', 'contents.picture_id')
            ->where('positionname', 'product')
            ->where('active', 1)
            ->get();

        return view('shop.index', ['content' => $content]);
    }

    //welcome-page(root): get 'carusel' picture
    public function indexHome(){
        $contents = DB::table('contents')->select('title')
                ->join('pictures', 'pictures.id', '=', 'contents.picture_id')
                ->where('positionname', 'home')
                ->where('active', 1)
                ->get();

        return view('welcome.index', ['contents' => $contents]);
    }

}
