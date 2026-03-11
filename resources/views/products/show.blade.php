@extends('layouts.master')
@section('title')
Produkt
@endsection

@section('content')
<div class="mt-5 pt-5">
    <div class="container mb-5 ">
        <div class="row mx-auto border-bottom">
            <h1><b>{{$product[0]->name}}</b></h1>
        </div>
        <div class="row mt-5 mx-auto border-bottom pb-3">
            <div class="col">
                <img style="max-height: 200px; max-weidth:200" class="p-2" src="{{ URL::to('storage/') . '/' .  $product[0]->title}} " />
            </div>        
            <div class="col-6">
                <table style="width:100%">
                    <tr>
                        <td class="underlined">Produktname:</td>
                        <td><h3 class="show-grey"><b>{{$product[0]->name}}</b></h3></td>
                    </tr>
                    <tr>
                        <td class="underlined">Preis:</td>
                        <td><h3 class="number show-grey"><b>{{$product[0]->price}}&euro;</b></h3></td>
                    </tr>
                    <tr>
                        <td class="underlined">Kategory:</td>
                        <td class="show-grey"><h5><b>{{$category->category}}</b></h5></td>
                    </tr>
                    <tr class="underlined">
                        <td valign="top" style="width:50%" class="pr-3">Produktbeschreibung:</td>
                    </tr>
                    <tr class="mt-5">
                        <td class="show-grey" style="width:50%" ><b>{{$product[0]->description}}</b></td>
                    </tr>
                </table>
            </div>
            <form action="{{route('product.addToCart')}}" method="post">
                {{csrf_field()}}
                <input type="hidden" name="id" value="{{$product[0]->id}}" />
                <input type="hidden" name="" value="" />
                <div class="col">
                    <div class="mb-3">
                        <select class="custom-select thick bg-light "  id="quantity" name="quantity">
                            @php($i=1)
                            @while($i<=5)
                                <option class="thick" value="{{$i}}">{{$i}} Stück</option>
                                @php($i++)
                            @endwhile
                        </select>
                    </div>
                    <div class="input-group mb-5 pb-5">

                    </div>
                    <input type="submit" name="" value="Zum Warenkorb hinzuf&uuml;gen"
                           class="btn thick btn-success float-right mt-4 " />
                </div>
            </form>
        </div>
        <div class="row mx-auto float-right mt-3 mb-5">
            <div class="px-5">
                <a href="{{URL::to('produkte'). '/' . $previous}}"><i class="fas fa-angle-left"></i> <b>vorheriges Produkt</b></a>
            </div>
            <div>
                <a href="{{URL::to('produkte'). '/' . $next}}"><b>n&auml;chstes Produkt <i class="fas fa-angle-right"></i></b></a>
            </div>
        </div>
    </div>
</div>
@endsection