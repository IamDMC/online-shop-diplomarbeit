@extends('layouts.main')
@section('content')
<div class="container">
    @if ($orderFlag === 0)
    <div class="row">
        <div class="col">
            <br/>
            <br/>
            <h2>Neue Bestellungen</h2>
            <br/>
            <br/>
        </div>
    </div>
    
    <div class="row">
        <div class="col">
            <form>
                <table class="table table-hover table-sm">
                    <thead class="thead-light">
                        <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Adresse</th>
                            <th scope="col">Gesamtpreis</th>
                            <th scope="col">bestellt am</th>
                            <th></th>
                        </tr>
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
    @endif
    @if ($contactsFlag === 0)
    <div class="row">
        <div class="col">
            <br/>
            <br/>
            <h2>Neue Kontaktanfragen</h2>
            <br/>
            <br/>
        </div>
    </div>
    <div class="row">
        <div class="col">
            <form>
                <table class="table table-hover table-sm">
                    <thead class="thead-light">
                        <tr>
                            <th scope="col">Name</th>
                            <th scope="col">email</th>
                            <th scope="col">Nachricht</th>
                            <th scope="col">erstellt am</th>

                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($contacts as $contact)
                        <tr>
                            <td>{{ $contact->name }}</td>
                            <td>{{ $contact->email }}</td>
                            <td>{{ str_limit($contact->question, $limit = 35, $end = '...') }}</td>
                            <td>{{ $contact->created_at }}</td>
                            <td><a class="btn btn-primary btn-sm" href="{{ URL::route('contacts.show', ['id' => $contact->id]) }}" type="submit">Bearbeiten</a></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $contacts->links() }}
            </form>
        </div>
    </div>
        @endif
        @if ($contactsFlag != 0 && $orderFlag != 0)
    <div class="row">
        <div class="col">
            <br/>
            <br/>
            <h2>Keine neuen Bestellungen oder Kontaktanfragen vorhanden</h2>
            <br/>
            <br/>
        </div>
    </div>
            @endif


    
</div>

@stop
