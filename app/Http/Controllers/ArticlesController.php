<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use \Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use App\Product;

class ArticlesController extends Controller {

    //Zeigt Liste an:
    public function index(Request $request) {
        //Tabellensortierung nach Column
        if ($request->has('column') &&
            (request('column') === 'id' ||
                request('column') === 'name' ||
                request('column') === 'description' ||
                request('column') === 'color' ||
                request('column') === 'size' ||
                request('column') === 'price')) {
            $column = request('column');
        } else if (request('column') === 'category'){
            $column = 'category_id';
        } else {
            $column = 'id';
        }

        if ($request->has('direction') &&
            ((request('direction') === 'asc')
                || request('direction') === 'desc')) {
            $direction = request('direction');
        } else {
            $direction = 'desc';
        }
        //Artikel sortiert aus DB
        $products = DB::table('products')
            ->orderBy($column, $direction)
            ->paginate(15);
        $categories = DB::table('categories')->get();

        return view('pages.articles.articleslist',
            ['products' => $products,
                'categories' => $categories,
                'direction' => $direction]);
    }

    //Zeigt die View an, um neue Artikel anzulegen
    public function create() {
        $categories = DB::table('categories')
            ->orderBy('category')
            ->get();
        return view('pages.articles.articlesnew', ['categories' => $categories]);
    }

    //Speichert neue Artikel in die Datenbank
    public function store(Request $request) {

        //validation
        $validatedData = $request->validate([
            'articleName' => 'required|alphanum_comma_dot|min:3|max:32',
            'description' => 'alphanum_comma_dot|max:190',
            'color' => 'alpha_num|max:32',
            'size' => 'alpha_num|max:32',
            'amount' => 'required|numeric|max:1000000',
            'price' => 'required|num_comma|max:1000000',
            'category' => 'required|alphanum_comma_dot',
            'articlePic' => 'required|mimes:jpeg,jpg,bmp,png'
        ]);

        
        //button anlegen gedrückt
        if ($request->has('newArticleButton')) {
            //cat_id = 9999 wenn categorie neu hinzugefügt wurde
            $cat = request('category');
            $catflag = 0;
            $categories = DB::table('categories')->get();
            //geht alle Kategorien durch.
            //Wenn die eingegebene noch nicht vorhanden ist,
            // wird sie in die DB geschrieben
            foreach ($categories as $category) {
                if ($cat == $category->category) {
                    $catflag = 1;
                    $cat_id = $category->id;
                }
            }
            if ($catflag == 0) {
                $cat_id = DB::table('categories')
                    ->insertGetId(['category' => $cat]);
            }
        
            //Preis wird vorher ausgelesen, weil , durch . ersetzt wird
            $price = request('price');

            //speichert ausgewählte file im internen filesystem ab
            $path = $request->file('articlePic')
                ->store('public');
            //echo $path;

            //ganzer path wird als title eingefügt
            $path_id = DB::table('pictures')
                ->insertGetId(['title' => str_replace('public/', '', $path)]);

            DB::table('products')->insert(
                    ['name' => request('articleName'),
                        'description' => request('description'),
                        'color' => request('color'),
                        'size' => request('size'),
                        'quantity' => request('amount'),
                        'price' => str_replace(',', '.', $price),
                        'picture_id' => $path_id,
                        'category_id' => $cat_id]
            ); 
            return redirect()->route('articles.create');
        }   
       return view('pages.oops');
    }

    public function show($id) {
        
    }

    public function edit($id) {
        $product = DB::table('products')->where('id', $id)->first();
        $categories = DB::table('categories')->get();
        return view('pages.articles.articlesedit', ['product' => $product, 'categories' => $categories]);
    }
    
    public function update(Request $request) {
        $validatedData = $request->validate([
            'articleName' => 'alpha_spaces|min:3|max:32',
            'description' => 'alpha_spaces|max:190',
            'color' => 'alpha_num|max:32',
            'size' => 'alpha_num|max:32',
            'amount' => 'numeric|max:1000000',
            'price' => 'num_comma|max:1000000',
            'category' => 'alpha_spaces',
        ]);
        //Button gedrückt
        if ($request->has('editArticleButton')) {
            $update = [];
            $catFlag = 0;
            $article = DB::table('products')
                ->where('id', request('id'))
                ->first();

            if ($article->name !== request('articleName')){
                $update['name'] = request('articleName');
            }
            if ($article->description !== request('articleDescription')){
                $update['description'] = request('articleDescription');
            }
            if ($article->color !== request('articleColor')){
                $update['color'] = request('articleColor');
            }
            if ($article->size !== request('articleSize')){
                $update['size'] = request('articleSize');
            }
            if ($article->quantity !== (int)request('articleAmount')){
                $update['quantity'] = request('articleAmount');
            }
            if ($article->price !== request('articlePrice')){
                $update['price'] = request('articlePrice');
            }
            if ($article->active !== request('articleActiveRadios')){
                $update['active'] = request('articleActiveRadios');
            }
            if (request('articlePic')){
                //var_dump(request('articlePic'));
                $path = $request->file('articlePic')->store('public');
                $path_id = DB::table('pictures')
                    ->insertGetId(['title' => str_replace('public/', '', $path)]);
                $update['picture1_id'] = $path_id;
            }
            if (request('articleCategory')){
                $categories = DB::table('categories')->get();
                foreach ($categories as $category){
                    if ($category->category === request('articleCategory')){
                        $cat_id = $category->id;
                        $catFlag = 1;
                    }
                }
                if ($catFlag === 0){
                    $cat_id = DB::table('categories')
                        ->insertGetId(['category' =>
                            request('articleCategory')]);
                }
                if ($article->category_id !== $cat_id){
                    $update['category_id'] = $cat_id;
                }
            }
            //var_dump($update);
            if (count($update) > 0) {
                DB::table('products')
                    ->where('id', request('id'))
                    ->update($update);
            return redirect()->route('articles.index');
          }
        }   
        return view('pages.oops');
    }

    public function destroy($id) {
        //
    }

    public function articlessearch() {
        return view('pages.articles.articlessearch');
    }

    private function getSearchArgument(Request $request, $index) {
        $searchOpt = 'articleSearchOpt' . $index;
        $searchPar = 'articleSearchPar' . $index;
        if ($request->has($searchOpt) && $request->has($searchPar)) {
            $articleSearchOpt = request($searchOpt);
            $articleSearchPar = request($searchPar);
            if ($articleSearchOpt === 'Artikelname') {
                return ['name', 'like', "%" . $articleSearchPar . "%"];
            }
            if ($articleSearchOpt === 'Artikelbeschreibung') {
                return ['description', 'like', "%" . $articleSearchPar . "%"];
            }
            if ($articleSearchOpt === 'Artikelfarbe') {
                return ['color', 'like', "%" . $articleSearchPar . "%"];
            }
            if ($articleSearchOpt === 'Artikelgröße') {
                return ['size', 'like', "%" . $articleSearchPar . "%"];
            }
            if ($articleSearchOpt === 'Artikelmenge') {
                return ['quantity', '=', $articleSearchPar];
            }
            if ($articleSearchOpt === 'Artikelpreis') {
                return ['price', '=', $articleSearchPar];
            }
            if ($articleSearchOpt === 'Kategorie') {
                $category = DB::table('categories')
                    ->where('category', 'like',
                        '%' . $articleSearchPar . '%')
                    ->get()->first();
                if ($category) {
                    return ['category_id', '=', $category->id];
                }
            }
        }
    }

    public function articlessearchgo(Request $request) {
        $search = [];

        for ($i = 1; $i <= 4; $i++) {
            $arg = $this->getSearchArgument($request, $i);
            if (is_array($arg)) {
                $search[] = $arg;
            }
        }

        $products = DB::table('products')->where($search)->get();
        $categories = DB::table('categories')->get();

        return view('pages.articles.articleslist',
            ['products' => $products,
                'categories' => $categories,
                'direction' => 'desc']);

    }

    public function articlescategories(Request $request) {
        $categoryFlag = 0;
        $catName = '';
        $categorySearchText = '';
        $categorySearchText = request('categorySearchText');
        if ($request->has('categorySearchButton')){     
            $categories = DB::table('categories')
                ->where('category', 'like',
                    '%' . $categorySearchText . '%')->get();
            if (count($categories) === 0){
                $categories = DB::table('categories')->get();
            }
        } else if ($request->has('categoryEditButton')){
            $categoryFlag = 1;
            $catName = request('categoryName');
            $categories = DB::table('categories')->get();
        } else if ($request->has('categorySaveButton')){
            $catName = request('catName');
            DB::table('categories')
                    ->where('category', $catName)
                    ->update(
                            ['category' => request('categorySaveText')]
            );
            $categories = DB::table('categories')->get();
            $categoryFlag = 0;
            $catName = '';
            $categorySearchText = '';
        } else if ($request->has('categoryAddButton')){
            if (request('categoryAddText')){
                $categories = DB::table('categories')->get();
                foreach ($categories as $category){
                    if ($category->category == request('categoryAddText'))
                        return view('pages.articles.articlescategories',
                            ['categories' => $categories,
                                'categoryFlag' => $categoryFlag,
                                'catName' => $catName,
                                'categorySearchText' => $categorySearchText]);
                }
                DB::table('categories')
                    ->insert(['category' => request('categoryAddText')]);
            }   
            $categories = DB::table('categories')->get();
        } else {
            $categorySearchText = '';
            $categories = DB::table('categories')->get();
        }
        return view('pages.articles.articlescategories',
            ['categories' => $categories,
                'categoryFlag' => $categoryFlag,
                'catName' => $catName,
                'categorySearchText' => $categorySearchText]);
    }

    public function newcategory(Request $request) {

        $payload = $request->json();
        $newCategoryName = $payload->all()['newCategoryName'];

        //Wenn kateorie noch nicht vorhanden neu

        $data = DB::table('categories')->get();
        //In db einfügen simuliert
        $data->push((object) array(
                    'id' => 999999,
                    'category' => $newCategoryName
        ));
        return response()->json($data);
    }

}
