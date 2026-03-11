@extends('layouts.main')
@section('content')
<div class="container">
    <div class="row">
        <div class="col">
            <br/>
            <br/>
            <h1>Bestellungen</h1>
            <br/>
            <br/>
        </div>
    </div>
    <div class="row">
        <div class="col">
            <form>
                <table class="table table-hover">
                    <thead class="thead-light">
                        @if ($direction === 'desc')
                        <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Adresse</th>
                            <th scope="col"><a href="?column=total_price&direction=asc">Gesamtpreis</a></th>
                            <th scope="col"><a href="?column=created_at&direction=asc">bestellt am</a></th>
                            <th scope="col"><a href="?column=status_id&direction=asc">Status</a></th>
                            <th></th>
                        </tr>
                        @elseif ($direction === 'asc')
                        <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Adresse</th>
                            <th scope="col"><a href="?column=total_price&direction=desc">Gesamtpreis</a></th>
                            
                            <th scope="col"><a href="?column=created_at&direction=desc">bestellt am</a></th>
                            <th scope="col"><a href="?column=status_id&direction=desc">Status</a></th>
                            <th></th>
                        </tr>
                        @endif
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                        @foreach ($users as $user)
                        @foreach ($customers as $customer)
                        @foreach ($adresses as $adress)
                        @if ($order->user_id == $user->id && $user->customer_id == $customer->id && $customer->adress_id == $adress->id)
                        <tr>
                            <td>{{ $customer->lastname }} {{ $customer->firstname }}</td>
                            <td>{{ $adress->streetname }} {{ $adress->housenumber }} {{ $adress->plz }} {{ $adress->city }}</td>
                            <td>€ {{ $order->total_price }}</td>
                            
                            <td>{{ $order->created_at }}</td>
                            @if ($order->status_id === 1)
                            <td>neu</td>
                            @elseif ($order->status_id === 2)
                            <td>in Bearbeitung</td>
                            @elseif ($order->status_id === 3)
                            <td>verschickt</td>
                            @elseif ($order->status_id === 4)
                            <td>abgeschlossen</td>
                            @else
                            <td>{{ $order->status_id }}</td>
                            @endif
                            <td><a class="btn btn-primary btn-sm" href="{{ URL::route('orders.show', ['id' => $order->id]) }}" type="submit">Bearbeiten</a></td>

                        </tr>
                        @endif
                        @endforeach
                        @endforeach
                        @endforeach
                        @endforeach
                    </tbody>
                </table>
                {{ $orders->links() }}
            </form>
        </div>

    </div>
</div>

@stop


