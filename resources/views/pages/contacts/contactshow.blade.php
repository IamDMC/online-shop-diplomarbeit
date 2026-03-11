@extends('layouts.main')
@section('content')
<div class="container">
    <div class="row">
        <div class="col">
            <br/>
            <br/>
            <h1>Kontaktanfrage</h1>
            <br/>
            <br/>
        </div>
    </div>
    <div class="row">
        <div class="col">
            <form method="post" action="/admin/contacts/update">
                {{ csrf_field() }}
                <input type="hidden" value="{{ $contact->id }}" name="id" id="id" />
                <div class="form-row">
                    <div class="form-group col-md-6"> 
                        <label for="contactName">Name</label>
                        <input type="text" readonly class="form-control" id="contactName" value="{{ $contact->name }}">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="contactEmail">E-Mail Adresse</label>
                        <input type="text" readonly class="form-control" id="contactEmail" value="{{ $contact->email }}">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="contactDate">erstellt am</label>
                        <input type="text" readonly class="form-control" id="contactDate" value="{{ $contact->created_at }}">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="contactPhone">Telefonnummer</label>
                        <input type="text" readonly class="form-control" id="contactPhone" value="{{ $contact->phone }}">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label for="contactMessage">Nachricht</label>
                        <textarea readonly class="form-control" rows="{{ $rowcount }}" id="contactMessage" name="contactMessage">{{ $contact->question }}</textarea>

                    </div>
                </div>

                <button type="submit" class="btn btn-primary" name="contactDoneButton" id="contactDoneButton">als erledigt markieren</button>
                <button type="submit" class="btn btn-primary" name="contactUndoneButton" id="contactDoneButton">als ungelesen markieren</button>
                <a class="btn btn-primary" id="contactBreakButton" href="{{ URL::route('start') }}" type="submit">Startseite</a>

            </form>
        </div>
    </div>
</div>

@stop
