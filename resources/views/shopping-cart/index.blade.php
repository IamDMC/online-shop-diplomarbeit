@extends('layouts.master')
@section('title')
@endsection
@section('content')
    @if(Session::has('cart'))
        <div class="container mb-5 bg-light px-5 border rounded border-secondary">
            <div class="row">
                <div class="col mt-4">
                    <div ><h1 class="align-bottom thick">Warenkorb</h1></div>
               </div>
            </div>
            @foreach($products as $product)
            <div class="row border-bottom border-secondary">
            <div class="col-3">
                    <div></div>
               </div>
               <div class="col-5">
                    <div></div>
               </div>
               <div class="col-2 mt-5">
                    <div><h3>Preis</h3></div>
               </div>
               <div class="col-2 mt-5">
                    <div><h3>Menge</h3></div>
               </div>
            </div>
                 <div class="row  mb-2 pb-5 pt-3" >
                       <div class="col-3">
                            <div ><img class="w-75 h-75" src="{{ URL::to('storage/') . '/' .  $product['item']->title}}" /></div>
                       </div>
                       <div class="col-5">
                            <div>
                            <table>
                                <tr class="pb-5">
                                    <td><b>Produktname: </b>{{ $product['item']->name}}</td>
                                    <td><h3><b></b></h3></td>
                                </tr>
                                <tr class="py-5">
                                    <td class="price"><b>Preis/St&uuml;ck: </b>{{$product['item']->price}}€</td>
                                    <td><h3><b></b></h3></td>
                                </tr>                                
                                <tr class="py-5">
                                    <td><b>Hersteller: </b>{{$product['item']->category}}</td>
                                    <td><h3><b></b></h3></td>
                                </tr>
                                <tr class="py-5">
                                    
                                     <td valign="top" class="pr-3"><b>Produktbeschreibung: </b></td>
                                </tr>
                                <tr>   
                                    <td>{{$product['item']->description}}</td>
                                </tr>
                            </table>
                            </div>
                       </div>
                       <div class="col-2">
                            <div><h3 class="number">{{$product['price']}}&euro;</h3></div>
                       </div>
                       <div class="col-2">
                            <div><h3>{{$product['quantity']}} St&uuml;ck</h3></div>
                            <div class="top-right-delete-product">
                                <a href="{{route('product.delFromCart', ['id' => $product['item']->id])}}">
                                    <i class="fas fa-times-circle text-dark"></i>
                                </a>
                            </div>
                            <div class="row mx-auto">
                                <div class="col-1">
                                   <a href="{{route('product.addOneToCart', ['id' => $product['item']->id])}}">
                                       <i class="fas fa-plus text-success mx-auto"></i>
                                   </a>
                                </div>
                                <div class="col-1">
                                   <a href="{{route('product.subFromCart', ['id' => $product['item']->id])}}" >
                                       <i class="fas fa-minus text-danger"></i>
                                   </a>
                                </div>
                            </div>
                       </div>                       
            </div>
            @endforeach
            <div class="row border-top border-secondary">
                <div class="col-8">
                    <h3 class="float-right p-3"><b>Gesamtpreis:</b></h3>
                </div>
                <div class="col-2">
                    <h1 class="price p-3"><b>{{$total_price}}&euro;</b></h1>
                </div>
                <div class="col-2"> 
                    <div class="p-3">
                        <a href="{{route('checkout')}}" class="btn btn-primary p-3"><b>Zur Kassa</b></a>
                    </div>                    
                </div>            
            </div>                    
        </div>
    @else
        <div>
            <h1 class="center bg-warning w-75 mx-auto"><b>Ihr Warenkorb ist leer!</b></h1>
        </div>
    @endif
@endsection

