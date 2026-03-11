@extends('layouts.main')
@section('content')
<div class="container">
    <div class="row">
        <div class="col">
            <br/>
            <br/>
            <h1>Neuen Kunden hinzufügen</h1>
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
            <form method="post" action="/admin/customers" class="needs-validation" novalidate>
                {{ csrf_field() }}
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label for="customerFirstname">Vorname</label>
                        <input type="text" class="form-control" id="customerFirstname" name="customerFirstname" value="{{ old('customerFirstname') }}" required>
                        <div class="invalid-feedback">Bitte geben Sie einen Vornamen ein!</div>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="customerLastname">Nachname</label>
                        <input type="text" class="form-control" id="customerLastname" name="customerLastname" value="{{ old('customerLastname') }}" required>
                        <div class="invalid-feedback">Bitte geben Sie einen Nachnamen ein!</div>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="customerPhone">Telefonnummer</label>
                        <input type="text" class="form-control" id="customerPhone" name="customerPhone" value="{{ old('customerPhone') }}">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col">
                        <label for="customerStreetname">Straßenname</label>
                        <input type="text" class="form-control" id="customerStreetname" name="customerStreetname" value="{{ old('customerStreetname') }}" required>
                        <div class="invalid-feedback">Bitte geben Sie einen Straßennamen ein!</div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label for="customerNumber">Hausnummer</label>
                        <input type="text" class="form-control" id="customerNumber" name="customerNumber" value="{{ old('customerNumber') }}" required>
                        <div class="invalid-feedback">Bitte geben Sie eine Hausnummer ein!</div>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="customerFloor">Stock</label>
                        <input type="text" class="form-control" id="customerFloor" name="customerFloor" value="{{ old('customerFloor') }}">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="customerDoornumber">Türnummer</label>
                        <input type="text" class="form-control" id="customerDoornumber" name="customerDoornumber" value="{{ old('customerDoornumber') }}">

                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label for="customerPLZ">Postleitzahl</label>
                        <input type="text" class="form-control" id="customerPLZ" name="customerPLZ" value="{{ old('customerPLZ') }}" required>
                        <div class="invalid-feedback">Bitte geben Sie eine Postleitzahl ein!</div>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="customerCity">Stadt</label>
                        <input type="text" class="form-control" id="customerCity" name="customerCity" value="{{ old('customerCity') }}" required>
                        <div class="invalid-feedback">Bitte geben Sie eine Stadt ein!</div>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="customerCountry">Land</label>
                        <input type="text" class="form-control" id="customerCountry" name="customerCountry" value="{{ old('customerCountry') }}" required>
                        <div class="invalid-feedback">Bitte geben Sie ein Land ein!</div>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary" name="newCustomerButton">Kunde hinzufügen</button>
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
