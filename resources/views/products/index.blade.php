@extends('layouts.master')
@section('title')
Produkte
@endsection
@section('content')
    <div class=" besidesTable ml-5 mr-3">
        <div class="list-group">
              <a href="#" class="list-group-item list-group-item-action bg-warning">
               <b>Kategorien</b> 
              </a>
              @foreach($categories as $category)          
              <a href="{{URL::to('produkte/kategorie') . '/' . $category->id}}"
                 class="list-group-item list-group-item-action">
                  <b>{{$category -> category}}</b>
              </a>
              @endforeach
        </div>
    </div>
    <div class="container besidesTable bg-light mb-5  border rounded border-secondary">
        @foreach($products->chunk(4) as $productChunk)
                <div class="row">
                    @foreach($productChunk as $product)              
                        <div class="col-md-3 col-sm-5 mx-auto my-5 pb-5">
                            <div class="center">
                                <a href="{{URL::to('produkte') . '/' . $product->id}}">
                                    <img style="max-height: 200px; max-weidth:200 " src="{{ URL::to('storage/') . '/' .  $product->title}} " />
                                </a>
                                <div>{{$product->name}}</div>
                            </div>
                        </div>    
                    @endforeach
                </div>
        @endforeach
    </div>
@endsection