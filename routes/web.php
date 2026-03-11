<?php

// DMC WORK

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('admin', ['middleware' => ['auth', 'admin'], function() {
    return view('user.admin');
}]);

/*-------------------Simple_Main---Routes-------------------------------------*/
Route::get('/', [
    'uses' => 'ShopController@indexHome',
    'as'   => 'home'
]);

Route::get('/agb', function(){
    return view('agb.index');
})->name('agb');

Route::get('/lebenshilfe-feldbach',[
    'uses'  => 'ShopController@index',
    'as'    => 'index.staff'
]);
Route::get('/lebenshilfe-feldbach/{id}',[
    'uses'  => 'ShopController@show',
    'as'    => 'show.staff'
]);


Route::get('/vorort', [
    'uses'  => 'ShopController@indexShop',
    'as'    => 'index.shop'
]);

/*---------------------------------------------------------------------*/




/*-------------------Kontakt---Way-------------------------------------*/
Route::get('/kontakt', [
    'uses' => 'ContactController@index',
    'as'   => 'contact.index'
]);
Route::post('/kontakt',[
    'uses' =>   'ContactController@store',
    'as'   =>   'contact.store'
]);

/*---------------------------------------------------------------------*/
/*
Route::get('/warenkorb/{id}/{action}', [
    'uses' => 'ProductController@getCart',
    'as'   => 'product.action'
]);
*/
Route::get('/warenkorb', [
    'uses' => 'ProductController@getCart',
    'as'   => 'product.getcart'
]);

Route::get('/warenkorb/kasse', [
    'uses' => 'ProductController@getCheckOut',
    'as'   => 'checkout',
    'middleware' => 'auth'
]);

Route::post('/warenkorb/kasse', [
    'uses' => 'ProductController@postCheckOut',
    'as'   => 'checkout',
    'middleware' => 'auth'
]);
/*
Route::get('/warenkorb/kasse/kundeniformation', [
    'uses' => 'UserController@postGuestInfo',
    'as'  => 'postGuestInfo'
]);      */
/*--------------------Add/Subt/erase item shopping-cart -------------------------------------*/

Route::post('/postAddToCart',[
    'uses' => 'ProductController@postAddToCart',
    'as'   => 'product.addToCart'
]);
Route::get('/warenkorb/hinzufügen',[
    'uses' => 'ProductController@postAddToCart',
    'as'   => 'product.addOneToCart'
]);

Route::get('/warenkorb/entfernen',[
    'uses' => 'ProductController@getSubFromCart',
    'as'   => 'product.subFromCart'
]);

Route::get('/warenkorb/loeschen',[
    'uses' => 'ProductController@getDeleteItem',
    'as'   => 'product.delFromCart'
]);

/*---------------------------------------------------------------------*/


Route::get('password/reset', [
    'uses' => 'Auth\ForgotPasswordController@showLinkRequestForm',
    'as'   => 'password.request'
]);
Route::post('password/reset', 'Auth\ResetPasswordController@reset')->name('postPasswordReset');

Route::get('password/reset/{token?}', [
    'uses' => 'Auth\ResetPasswordController@showResetForm',
    'as'   => 'password.reset'
]);

Route::post('password/email',[
    'uses' => 'Auth\ForgotPasswordController@sendResetLinkEmail',
    'as'   => 'password.email'
]);


/*-------------------User--- Routes -------------------------------------*/

Route::group(['prefix' => 'benutzer'], function(){
    //--------------------- R_outs for guest---------
        Route::group(['middleware' => 'guest'], function(){
    
            Route::get('/registrieren',[
                         'uses' =>  'UserController@getSignUp',
                         'as'   =>  'user.register'                       
            ]);
            Route::get('/anmelden',[
                         'uses' =>  'UserController@getSignIn',
                         'as'   =>  'user.sign_in'
            ]);
            Route::post('/registrieren',[
                         'uses' =>  'UserController@postSignUp',
                         'as'   =>  'user.register'
            ]);
            Route::post('/anmelden',[
                         'uses' =>  'UserController@postSignIn',
                         'as'   =>  'user.sign_in'
            ]);
        });
    
    //--------------------- R_outs for authenitcated users---------
        Route::group(['middleware' => 'auth'], function(){
        
            Route::get('/meine-bestellungen',[
                         'uses' =>  'UserController@getProfile',
                         'as'   =>  'user.myOrders'
            
            ]);
            Route::get('/meine-daten',[
                'uses' =>  'UserController@getUserData',
                'as'   =>  'user.data'

            ]);
            Route::post('/meine-daten/speichern',[
                'uses' =>  'UserController@postUpdateUserData',
                'as'   =>  'user.updateData'

            ]);
            Route::get('/abmelden',[
                        'uses' =>   'UserController@getSignOut',
                        'as'   =>   'user.sign_out'                        
            ]);
        });
});



/*---------------------------------------------------------------------*/


/*-------------------Product---Routes-------------------------------------*/
Route::get('/produkte', [
    'uses' =>'ProductController@index',
    'as'   => 'products.index'
]);
Route::get('/produkte/kategorie/{id}', [
    'uses' =>'ProductController@index',
    'as'   => 'products.indexCategory'
]);

Route::get('/produkte/{id}',[
    'uses' => 'ProductController@show',
    'as' => 'products.show' 
]);
/*---------------------------------------------------------------------*/


// PARTNER WORK
/*-------------------------------------------------Backend Routen --------------*/

Route::group(['prefix' => 'admin'], function() {

    Route::group(['middleware' => ['auth', 'admin']], function() {

        //---Routen zu ContactsController
        Route::resource('contacts', 'ContactsController');
        Route::post('/contacts/update', 'ContactsController@update')->name('contacts.update');


        //---Routen zu ArticlesController
        Route::get('/articles/categories', 'ArticlesController@articlescategories')->name('articlescategories');
        Route::get('/articles/search', 'ArticlesController@articlessearch')->name('articlessearch');
        Route::post('/articles/searchgo', 'ArticlesController@articlessearchgo')->name('articlessearchgo');
        Route::post('/articles/create/category', 'ArticlesController@newcategory')->name('newcategory');
        Route::post('/articles/sort', 'ArticlesController@indexsort')->name('indexsort');
        Route::resource('articles', 'ArticlesController');
        Route::post('/articles/update', 'ArticlesController@update')->name('articles.update');


        //--Routen zu CustomerController
        Route::get('/customers/search', 'CustomersController@customerssearch')->name('customerssearch');
        Route::post('/customers/searchgo', 'CustomersController@customerssearchgo')->name('customerssearchgo');
        Route::resource('customers', 'CustomersController');
        Route::post('/customers/update', 'CustomersController@update')->name('customers.update');


        //--Routen MyContentController
        Route::resource('myContent', 'MyContentController');
        Route::get('/myContent/{id?}/{mode?}', 'MyContentController@mycontentmode')->name('mycontentmode');

        //---Routen OrdersController
        Route::get('/orders/search', 'OrdersController@orderssearch')->name('orderssearch');
        Route::post('/orders/searchgo', 'OrdersController@orderssearchgo')->name('orderssearchgo');
        Route::resource('orders', 'OrdersController');
        Route::post('/orders/update', 'OrdersController@update')->name('orders.update');

        //---Routen PagesController
        Route::get('/', 'PagesController@start')->name('start');

        Route::get('/articlesPage', 'PagesController@articles')->name('articlesPage');
        Route::get('/customersPage', 'PagesController@customers')->name('customersPage');
        Route::get('/ordersPage', 'PagesController@orders')->name('ordersPage');
        Route::get('/contactsPage', 'PagesController@contacts')->name('contactsPage');
        Route::get('/myContentPage', 'PagesController@myContent')->name('myContentPage');
    });

});
