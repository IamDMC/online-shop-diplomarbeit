@extends('layouts.main')
@section('content')
<div class="container">
    <div class="row">
        <div class="col">
            <br/>
            <br/>
            <h1>Kundeninformation bearbeiten</h1>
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
            <form method="post" action="/admin/customers/update" class="needs-validation" novalidate>
                {{ csrf_field() }}
                <input type="hidden" value="{{ $customer->id }}" name="id" />
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label for="customerFirstname">Vorname</label>
                        <input type="text" class="form-control" id="customerFirstname" name="customerFirstname" value="{{ $customer->firstname }}" required>
                        <div class="invalid-feedback">Bitte geben Sie einen Vornamen ein!</div>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="customerLastname">Nachname</label>
                        <input type="text" class="form-control" id="customerLastname" name="customerLastname" value="{{ $customer->lastname }}" required>
                        <div class="invalid-feedback">Bitte geben Sie einen Nachnamen ein!</div>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="customerPhone">Telefonnummer</label>
                        <input type="text" class="form-control" id="customerPhone" name="customerPhone" value="{{ $customer->phone }}">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-8">
                        <label for="customerStreetname">Straßenname</label>
                        <input type="text" class="form-control" id="customerStreetname" name="customerStreetname" value="{{ $adress->streetname }}" required>
                        <div class="invalid-feedback">Bitte geben Sie einen Straßennamen ein!</div>
                    </div>
                    @if ($customer->active)
                    <div class="form-group col-md-4">
                        <label for="customerActive">Aktiv</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="customerActiveRadios" id="customerActive" value="1" checked>
                            <label class="form-check-label" for="customerActive">ja</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="customerActiveRadios" id="customerInactive" value="0">
                            <label class="form-check-label" for="customerInactive">nein</label>
                        </div>
                    </div>
                    @else
                    <div class="form-group col-md-4">
                        <label for="customerActive">Aktiv</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="customerActiveRadios" id="customerActive" value="1">
                            <label class="form-check-label" for="customerActive">ja</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="customerActiveRadios" id="customerInactive" value="0" checked>
                            <label class="form-check-label" for="customerInactive">nein</label>
                        </div>
                    </div>
                    @endif
                </div>
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label for="customerNumber">Hausnummer</label>
                        <input type="text" class="form-control" id="customerNumber" name="customerNumber" value="{{ $adress->housenumber }}" required>
                        <div class="invalid-feedback">Bitte geben Sie eine Hausnummer ein!</div>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="customerFloor">Stock</label>
                        <input type="text" class="form-control" id="customerFloor" name="customerFloor" value="{{ $adress->floor }}">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="customerDoornumber">Türnummer</label>
                        <input type="text" class="form-control" id="customerDoornumber" name="customerDoornumber" value="{{ $adress->door }}">

                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label for="customerPLZ">Postleitzahl</label>
                        <input type="text" class="form-control" id="customerPLZ" name="customerPLZ" value="{{ $adress->plz }}" required>
                        <div class="invalid-feedback">Bitte geben Sie eine Postleitzahl ein!</div>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="customerCity">Stadt</label>
                        <input type="text" class="form-control" id="customerCity" name="customerCity" value="{{ $adress->city }}" required>
                        <div class="invalid-feedback">Bitte geben Sie eine Stadt ein!</div>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="customerCountry">Land</label>
                        <input type="text" class="form-control" id="customerCountry" name="customerCountry" value="{{ $adress->country }}" required>
                        <div class="invalid-feedback">Bitte geben Sie ein Land ein!</div>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary" name="editCustomerButton">Kundeninformationen speichern</button>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function(){
          var forms = $('.needs-validation');
            var validation = Array.prototype.filter.call(forms, function (form) {
                form.addEventListener('submit', function (event) {
                    if (form.checkValidity() === false) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
    });
</script>
@stop
