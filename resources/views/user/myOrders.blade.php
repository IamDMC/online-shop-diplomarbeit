@extends('layouts.master')
@section('title')
Profil
@endsection

@section('content')
<div class="cotainer mb-5 ">
    <div class="row">
        <div class="col mx-auto">
            <h1 class="center">Meine Bestellungen</h1>
        </div>
    </div>
    <div class="row">
        @if (session('status'))
            <div class="alert alert-success col-4 mx-auto text-center">
                {{ session('status') }}
            </div>
        @endif
    </div>
    <div class="row">
        <div class="col-8 mx-auto">
        <div id="accordion">
            @php
                $i=2;
                $a=3;
            @endphp
            @foreach($bills as $bill)
                @php
                    $ts= strtotime($bill->created_at);
                    $date= date("d.m.y", $ts )
                @endphp
            <div class="card">
                <div class="card-header " id="{{$i}}">
                    <div class="row">
                        <div class="col-9">
                            <button class="btn  btn-link" data-toggle="collapse" data-target="#{{$a}}"
                                    aria-expanded="false" aria-controls="{{$a}}">
                                <p class="number">Bestellung: {{$date}}</p>
                            </button>
                        </div>
                        <div class="col-3 text-right">

                                @if($bill->status_id == 1 ||$bill->status_id == 2 )
                                    <span class="badge badge-warning"><h5 class="thick">In Bearbeitung</h5></span>
                                @elseif($bill->status_id == 3)
                                    <span class="badge badge-primary"><h5 class="thick">Wurde Versand</h5></span>
                                @elseif($bill->status_id == 4)
                                    <span class="badge badge-success"><h5 class="thick">Abgeschlossen</h5></span>
                                @endif

                        </div>
                    </div>
                    <div class="text-right number">{{$bill->total_price}}€</div>
                </div>
                <div id="{{$a}}" class="collapse" aria-labelledby="{{$i}}" data-parent="#accordion">
                    @php
                    $i = $i +2;
                    $a = $a +3;
                    @endphp
                    <div class="card-body">
                        @foreach($bill->cart->items as $item)
                        <div class="row pt-2 pb-2 border border-top">
                            <div class="col-3">
                                <img style="width: 100px; height: 100px" class="mx-auto my-auto" src="{{ URL::to('storage/') . '/' .  $item['item']->title}}">
                            </div>
                            <div class="col-4 number">
                                <table>
                                    <tr><th>{{$item['item']->name}}</th></tr>
                                    <tr><td>Größe: {{$item['item']->size}}</td></tr>
                                    <tr><td>Farbe: {{$item['item']->color}}</td></tr>

                                </table>

                            </div>
                            <div class="col-2 text-right number">
                                <h4 class="my-auto">{{$item['quantity']}} Stück</h4>

                            </div>
                            <div class="col-2 text-right number">
                                <h4>{{$item['price']}}€</h4>

                            </div>
                        </div>
                        @endforeach
                        <div class="row border-top mt-3 pt-2">
                            <div class="col my-auto">
                                Betellnummer: {{$bill->id}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection