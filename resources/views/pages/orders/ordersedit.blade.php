@extends('layouts.main')
@section('content')
<div class="container">
    <div class="row">
        <div class="col">
            <br/>
            <br/>
            <h1>Bestellung {{ $order->id }}</h1>
            <br/>
            <br/>
        </div>
    </div>
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <div class="row">
        <div class="col">
            <form method="post" action="/admin/orders/update">
                {{ csrf_field() }}
                <input type="hidden" value="{{ $order->id }}" name="id" id="id"/>
                <div class="form-row">
                    <div class="col-auto">
                        <small class="form-text text-muted">Nachname</small>
                        <p class="font-weight-bold">{{ $customer->lastname }}</p>
                    </div>
                    <div class="col-auto">
                        <small class="form-text text-muted">Vorname</small>
                        <p class="font-weight-bold">{{ $customer->firstname }}</p>
                    </div>
                    <div class="col-auto">
                        <small class="form-text text-muted">email</small>
                        <p class="font-weight-bold">{{ $user->email }}</p>
                    </div>
                </div>
                <div class="form-row">
                    <div class="col-auto">
                        <small class="form-text text-muted">Straße</small>
                        <p class="font-weight-bold">{{ $adress->streetname }}</p>
                    </div>
                    <div class="col-auto">
                        <small class="form-text text-muted">Hausnummer</small>
                        <p class="font-weight-bold">{{ $adress->housenumber }}</p>
                    </div>
                    <div class="col-auto">
                        <small class="form-text text-muted">Stock</small>
                        <p class="font-weight-bold">{{ $adress->floor }}</p>
                    </div>
                    <div class="col-auto">
                        <small class="form-text text-muted">Türnummer</small>
                        <p class="font-weight-bold">{{ $adress->door }}</p>

                    </div>
                </div>
                <div class="form-row">
                    <div class="col-auto">
                        <small class="form-text text-muted">Postleitzahl</small>
                        <p class="font-weight-bold">{{ $adress->plz }}</p>  
                    </div>
                    <div class="col-auto">
                        <small class="form-text text-muted">Stadt</small>
                        <p class="font-weight-bold">{{ $adress->city }}</p>
                    </div>
                    <div class="col-auto">
                        <small class="form-text text-muted">Land</small>
                        <p class="font-weight-bold">{{ $adress->country }}</p>
                    </div>
                    <div class="col-auto">
                        <small class="form-text text-muted">Telefonnummer</small>
                        <p class="font-weight-bold">{{ $customer->phone }}</p>
                    </div>
                </div>
                <div class="form-row">
                    <table class="table table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Artikelname</th>
                            <th scope="col">Anzahl</th>
                            <th scope="col">Farbe</th>
                            <th scope="col">Größe</th>
                            <th scope="col">Preis pro Stück</th>
                            <th scope="col">Preis</th>
                        </tr>
                    </thead>
                    <tbody>
                        @for ($i = 0; $i < count($products); $i++)
                        <tr>
                            <td>{{ $products[$i]['id'] }}</td>
                            <td>{{ $products[$i]['name'] }}</td>
                            <td>{{ $products[$i][0] }}</td>
                            <td>{{ $products[$i]['color'] }}</td>
                            <td>{{ $products[$i]['size'] }}</td>
                            <td>€ {{ $products[$i]['price'] }}</td>
                            <td>€ {{ $products[$i][0] * $products[$i]['price'] }}</td>  
                        </tr>
                        @endfor
                        <tr class="table-secondary">
                            <th colspan="6" scope="row">Gesamtpreis</td>
                            <th scope="row">€ {{ $totalPriceWith }}</td>
                        </tr>
                        <tr class="table-secondary">
                            <th colspan="6" scope="row">inkl. 20% MwSt</td>
                            <th scope="row">€ {{ $mwst }}</td>
                        </tr>
                        <tr class="table-secondary">
                            <th colspan="6" scope="row">Gesamtpreis inkl. Versand</td>
                            <th scope="row">€ {{ $order->total_price }}</td>
                        </tr>
                    </tbody>
                </table>
                </div>
                <button type="submit" class="btn btn-primary" name="orderInWorkButton" id="orderInWorkButton" >in Bearbeitung</button>
                <button type="submit" class="btn btn-primary" name="orderSentButton" id="orderSentButton" >als versendet markieren</button>
                <button type="submit" class="btn btn-primary" name="orderDoneButton" id="orderDoneButton">als abgeschlossen markieren</button>
                <a class="btn btn-primary" id="orderBreakButton" name="orderBreakButton"  href="{{ URL::route('start') }}" type="submit">Startseite</a>
            </form>
        </div>
    </div>
</div>

@stop
