@extends('layouts.main')
@section('content')
<div class="container">
    <div class="row">
        <div class="col">
            <br/>
            <br/>
            <h1>Kunden suchen</h1>
            <br/>
            <br/>
        </div>
    </div>
    <div class="row">
        <div class="col">
            <form action="/customers/searchgo" method="post" class="needs-validation" novalidate>
                {{ csrf_field() }}
                <div class="form-row">
                    <div class="form-group col-md-2">
                        <label for="customerSearchOpt1">Suchen nach:</label>
                        <select class="form-control" id="customerSearchOpt1" name="customerSearchOpt1" required>
                            <option selected>Auswählen...</option>
                            <option>Nachname</option>
                            <option>Vorname</option>
                            <option>Straßenname</option>
                            <option>Postleitzahl</option>
                            <option>Stadt</option>
                            <option>Land</option>
                        </select>
                    </div>
                    <div class="form-group col-md-10">
                        <label for="customerSearchPar1">Suchbegriff</label>
                        <input type="text" class="form-control" id="customerSearchPar1" name="customerSearchPar1" placeholder="Suchbegriff eingeben" required>
                    </div>
                </div>
                <div class="form-row">
                    <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseSearch2" aria-expanded="false" aria-controls="collapseSearch2">
                        Weiterer Suchparameter
                    </button>    
                </div>
                <div class="collapse" id="collapseSearch2">
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="card">
                                <div class="card-body">
                                    <label for="customerSearchOpt2">Suchen nach:</label>
                                    <select class="form-control" id="customerSearchOpt2" name="customerSearchOpt2" required>
                                        <option selected>Auswählen...</option>
                                        <option>Nachname</option>
                                        <option>Vorname</option>
                                        <option>Straßenname</option>
                                        <option>Postleitzahl</option>
                                        <option>Stadt</option>
                                        <option>Land</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-8">
                            <div class="card">
                                <div class="card-body">
                                    <label for="customerSearchPar2">Suchbegriff</label>
                                    <input type="text" class="form-control" id="customerSearchPar2" name="customerSearchPar2" placeholder="Suchbegriff eingeben" required>                        
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseSearch3" aria-expanded="false" aria-controls="collapseSearch3">
                            Weiterer Suchparameter
                        </button>    
                    </div>

                    <div class="collapse" id="collapseSearch3">
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="card">
                                    <div class="card-body">
                                        <label for="customerSearchOpt3">Suchen nach:</label>
                                        <select class="form-control" id="customerSearchOpt3" name="customerSearchOpt3" required>
                                            <option selected>Auswählen...</option>
                                            <option>Nachname</option>
                                            <option>Vorname</option>
                                            <option>Straßenname</option>
                                            <option>Postleitzahl</option>
                                            <option>Stadt</option>
                                            <option>Land</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-8">
                                <div class="card">
                                    <div class="card-body">
                                        <label for="customerSearchPar3">Suchbegriff</label>
                                        <input type="text" class="form-control" id="customerSearchPar3" name="customerSearchPar3" placeholder="Suchbegriff eingeben" required>                        
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-row">
                            <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseSearch4" aria-expanded="false" aria-controls="collapseSearch4">
                                Weiterer Suchparameter
                            </button>    
                        </div>
                        <div class="collapse" id="collapseSearch4">
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="card">
                                        <div class="card-body">
                                            <label for="customerSearchOpt4">Suchen nach:</label>
                                            <select class="form-control" id="customerSearchOpt4" name="customerSearchOpt4" required>
                                                <option selected>Auswählen...</option>
                                                <option>Nachname</option>
                                                <option>Vorname</option>
                                                <option>Straßenname</option>
                                                <option>Postleitzahl</option>
                                                <option>Stadt</option>
                                                <option>Land</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-8">
                                    <div class="card">
                                        <div class="card-body">
                                            <label for="customerSearchPar4">Suchbegriff</label>
                                            <input type="text" class="form-control" id="customerSearchPar4" name="customerSearchPar4" placeholder="Suchbegriff eingeben" required>                        
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <button id="customerSearchGo" name="customerSearchGo" type="submit" class="btn btn-primary">Suchen</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    (function () {
        'use strict';
        window.addEventListener('load', function () {
            var forms = document.getElementByClassName('needs-validation');
            var validation = Array.prototype.filter.call(forms, function (form) {
                form.addEventListener('submit', function (event) {
                    if (form.checkValidity() === false) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        }, false);
    })();
</script>
@stop
