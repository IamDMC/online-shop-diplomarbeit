@extends('layouts.main')
@section('content')

<div class="container">
    <div class="row">
        <div class="col">
            <br/>
            <br/>
            <h1>Kundenliste</h1>
            <br/>
            <br/>
        </div>
    </div>
    <div class="row">
        <div class="col">
            <table class="table table-hover">
                <thead class="thead-light">
                    @if ($direction == 'desc')
                    <tr>
                        <th scope="col"><a href="?column=id&direction=asc">ID</a></th>
                        <th scope="col"><a href="?column=lastname&direction=asc">Nachname</a></th>
                        <th scope="col"><a href="?column=firstname&direction=asc">Vorname</a></th>
                        <th scope="col"><a href="?column=phone&direction=asc">Telefonnr.</a></th>
                        <th scope="col">Straßenname</th>
                        <th scope="col">Hausnr.</th>
                        <th scope="col">Stock</th>
                        <th scope="col">Türnr.</th>
                        <th scope="col">PLZ</th>
                        <th scope="col">Stadt</th>
                        <th scope="col">Land</th>
                        <th scope="col"><a href="?column=active&direction=asc">aktiv</a></th>
                        <th></th>
                    </tr>
                    @else
                    <tr>
                        <th scope="col"><a href="?column=id&direction=desc">ID</a></th>
                        <th scope="col"><a href="?column=lastname&direction=desc">Nachname</a></th>
                        <th scope="col"><a href="?column=firstname&direction=desc">Vorname</a></th>
                        <th scope="col"><a href="?column=phone&direction=desc">Telefonnr.</a></th>
                        <th scope="col">Straßenname</th>
                        <th scope="col">Hausnr.</th>
                        <th scope="col">Stock</th>
                        <th scope="col">Türnr.</th>
                        <th scope="col">PLZ</th>
                        <th scope="col">Stadt</th>
                        <th scope="col">Land</th>
                        <th scope="col"><a href="?column=active&direction=desc">aktiv</a></th>
                        <th></th>
                    </tr>
                    @endif
                </thead>
                <tbody>
                    @foreach ($customers as $customer)
                    @foreach ($adresses as $adress)
                    @if ($customer->adress_id == $adress->id)
                    <tr>
                        <td>{{ $customer->id }}</td>
                        <td>{{ $customer->lastname }}</td>
                        <td>{{ $customer->firstname }}</td>
                        <td>{{ $customer->phone }}</td>
                        <td>{{ $adress->streetname }}</td>
                        <td>{{ $adress->housenumber }}</td>
                        <td>{{ $adress->floor }}</td>
                        <td>{{ $adress->door }}</td>
                        <td>{{ $adress->plz }}</td>
                        <td>{{ $adress->city }}</td>
                        <td>{{ $adress->country }}</td>
                        @if ($customer->active)
                        <td>ja</td>
                        @else 
                        <td>nein</td>
                        @endif
                        <td><a class="btn btn-primary  btn-sm" href="{{ URL::route('customers.edit', ['id' => $customer->id]) }}" type="submit">Bearbeiten</a></td>
                    </tr>
                    @endif
                    @endforeach
                    @endforeach

                </tbody>
            </table>
            {{ $customers->links() }}
        </div>
    </div>
</div>

@stop
