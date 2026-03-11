@extends('layouts.master')
@section('title')
Registrieren
@endsection
@section('content')
    <div class="container mx-auto mb-5 pb-5">
        @if(count($errors) > 0)
            <div class="alert alert-danger w-50 mx-auto">
                @foreach($errors->all() as $error)
                    <p><b>{{$error}}</b></p>
                @endforeach
            </div>
        @endif
        <form action="{{route('user.register')}}" method="post" class="bg-light w-50 mx-auto border border-secondary
        rounded" autocomplete="on">
            {{csrf_field()}}
            <div class="form-row w-50 mx-auto bg-warning">
                <div class="col border-bottom">
                    <h3 class="center"><b>Registrieren</b></h3>
                </div>
            </div>
            <div class=" mx-auto">
                <div class="form-row mx-auto pt-5 ">
                    <div class="col-8 mx-auto form-group ">
                        <label for="email"><b>E-Mail</b></label>
                        <input type="email" class="form-control thick" id="email" name="email" aria-describedby="emailHelp"
                               value="{{old('email')}}" required>
                    </div>
                </div>
                <div class="form-row mx-auto">
                    <div class="col-8 mx-auto form-group ">
                        <label for="password"><b>Passwort</b></label>
                        <input type="password" class="form-control thick" id="password" name="password" required>
                    </div>
                </div>
                <div class="form-row mx-auto">
                    <div class="col-8 mx-auto form-group ">
                        <label for="password"><b>Passwort bestätigen</b></label>
                        <input type="password" class="form-control thick" id="password_confirm"
                               onkeyup="validatePassword()"  required>
                    </div>
                </div>
                <div class="form-row mx-auto">
                    <div class="col-4 ml-auto form-group">
                        <label for="firstname"><b>Vorname</b></label>
                        <input type="text" class="form-control thick" id="firstname"
                               name="firstname" value="{{old('firstname')}}"  required>
                    </div>
                    <div class="col-4 mr-auto form-group">
                        <label for="lastname"><b>Nachname</b></label>
                        <input type="text" class="form-control thick" id="lastname" name="lastname"
                               value="{{old('lastname')}}" required>
                    </div>
                </div>
                <div class="form-row mx-auto">
                    <div class="col-8 mx-auto form-group ">
                        <label for="phone"><b>Telefonnummer</b></label>
                        <input type="text" class="form-control thick" id="phone" name="phone"
                               placeholder="(optional)" value="{{old('phone')}}" >
                    </div>
                </div>
                <div class="form-row mx-auto">
                    <div class="col-4 ml-auto form-group">
                        <label for="streetname"><b>Stra&szlig;e</b></label>
                        <input type="text" class="form-control thick" id="streetname"
                               value="{{old('streetname')}}" name="streetname"required>
                    </div>
                    <div class="col-4 mr-auto form-group">
                        <label for="housenumber"><b>Hausnummer</b></label>
                        <input type="text" class="form-control thick" id="housenumber"
                               value="{{old('housenumber')}}"  name="housenumber" required>
                    </div>
                </div>
                <div class="form-row mx-auto">
                    <div class="col-4 ml-auto form-group">
                        <label for="floor"><b>Stiege</b></label>
                        <input type="text" class="form-control thick" id="floor" name="floor"
                               value="{{old('floor')}}" placeholder="(optional)">
                    </div>
                    <div class="col-4 mr-auto form-group">
                        <label for="door"><b>T&uuml;r</b></label>
                        <input type="text" class="form-control thick" id="door" name="door"
                               value="{{old('door')}}" placeholder="(optional)">
                    </div>
                </div>
                <div class="form-row mx-auto">
                    <div class="col-3 ml-auto form-group">
                        <label for="country"><b>Land</b></label>
                        <select class="form-control thick" name="country" id="country">
                            <option class="thick" value="austria">&Ouml;sterreich</option>
                            <option class="thick" value="germany">Deutschland</option>
                            <option class="thick" value="swiss">Schweiz</option>
                        </select>
                    </div>
                    <div class="col-3 form-group">
                        <label for="city"><b>Stadt</b></label>
                        <input type="text" class="form-control thick" id="city" name="city" value="{{old('city')}}" required>
                    </div>
                    <div class="col-2 mr-auto form-group">
                        <label for="plz"><b>Postleitzahl</b></label>
                        <input type="text" class="form-control thick" id="plz" name="plz"  value="{{old('plz')}}" required>
                    </div>
                </div>
                <div class="form-row mt-5 mb-5">
                    <div class="colw-50 mx-auto">
                        <input type="submit" class="btn btn-success font-weight-bold" value="Registrieren" />
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        var password = document.getElementById("password")
            , password_confirm = document.getElementById("password_confirm");

        function validatePassword(){
            if(password.value != password_confirm.value) {
                password_confirm.setCustomValidity("Passwort stimmt nicht überein!");
            } else {
                password_confirm.setCustomValidity('');
            }
        }

        password.onchange = validatePassword;
        password_confirm.onkeyup = validatePassword;
    </script>
@endsection
