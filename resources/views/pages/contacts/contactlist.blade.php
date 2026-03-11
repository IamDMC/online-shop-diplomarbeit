@extends('layouts.main')
@section('content')
<div class="container">
    <div class="row">
        <div class="col">
            <br/>
            <br/>
            <h1>Kontaktanfragen</h1>
            <br/>
            <br/>
        </div>
    </div>
    <div class="row">
        <div class="col">
            <form>
                <table class="table table-hover">
                    <thead class="thead-light">
                        
                        @if ($direction == 'desc')
                        <tr>
                            <th scope="col"><a href="?column=id&direction=asc">ID</a></th>
                            <th scope="col"><a href="?column=name&direction=asc">Name</a></th>
                            <th scope="col"><a href="?column=email&direction=asc">email</a></th>
                            <th scope="col"><a href="?column=phone&direction=asc">Telefonnr.</a></th>
                            <th scope="col">Kontaktanfrage</th>
                            <th scope="col"><a href="?column=status_id&direction=asc">Status</a></th>
                            <th scope="col"><a href="?column=created_at&direction=asc">erstellt am</a></th>
                            <th></th>
                        </tr>
                        @else
                        <tr>
                            <th scope="col"><a href="?column=id&direction=desc">ID</a></th>
                            <th scope="col"><a href="?column=name&direction=desc">Name</a></th>
                            <th scope="col"><a href="?column=email&direction=desc">email</a></th>
                            <th scope="col"><a href="?column=phone&direction=desc">Telefonnr.</a></th>
                            <th scope="col">Kontaktanfrage</th>
                            <th scope="col"><a href="?column=status_id&direction=desc">Status</a></th>
                            <th scope="col"><a href="?column=created_at&direction=desc">erstellt am</a></th>
                            <th></th>
                        </tr>
                        @endif
                    </thead>
                    <tbody>
                        @foreach ($contacts as $contact)
                        <tr>
                            <td>{{ $contact->id }}</td>
                            <td>{{ $contact->name }}</td>
                            <td>{{ $contact->email }}</td>
                            <td>{{ $contact->phone }}</td>
                            <td>{{ str_limit($contact->question, $limit = 35, $end = '...') }}</td>
                            <td>
                                @foreach ($stati as $status)
                                @if ($status->id == $contact->status_id)
                                {{ $status->status }}
                                @endif
                                @endforeach
                            </td>
                            
                            <td>
                                @if ($contact->created_at)
                                {{ $contact->created_at }}
                                @endif
                            </td>
                            <td><a class="btn btn-primary btn-sm" href="{{ URL::route('contacts.show', ['id' => $contact->id]) }}" type="submit">Bearbeiten</a></td>
                    
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $contacts->links() }}
            </form>
        </div>

    </div>
</div>

@stop
