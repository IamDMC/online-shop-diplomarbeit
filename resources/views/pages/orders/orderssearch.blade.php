@extends('layouts.main')
@section('content')
<div class="container">
    <div class="row">
        <div class="col">
            <br/>
            <br/>
            <h1>Bestellung suchen</h1>
            <br/>
            <br/>
        </div>
    </div>
    <div class="row">
        <div class="col">
            <form action="/orders/searchgo" method="post">
                {{ csrf_field() }}
                <div class="form-row">
                    <div class="form-group col-md-2">
                        <label for="orderSearchOpt">Suchen nach:</label>
                        <select class="form-control" id="orderSearchOpt" name="orderSearchOpt">
                            <option selected>Auswählen...</option>
                            <option value="lastname">Nachname</option>
                            <option value="streetname">Straßenname</option>
                            <option value="plz">Postleitzahl</option>
                            <option value="city">Stadt</option>
                            <option value="country">Land</option>
                            <option value="date">Datum</option>
                        </select>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="orderSearchPar">Suchbegriff</label>
                        <input type="text" class="form-control" id="orderSearchPar" name="orderSearchPar" placeholder="Suchbegriff eingeben">
                    </div>
                    <div class="form-group col-md-2">
                        <label for="orderSearchDay">TT</label>
                        <select class="form-control" id="orderSearchDay" name="orderSearchDay">
                            <option></option>
                            @for ($i = 1; $i <= 31; $i++)
                            <option>{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="form-group col-md-2">
                        <label for="orderSearchMonth">MM</label>
                        <select class="form-control" id="orderSearchMonth" name="orderSearchMonth">
                            @for ($i = 1; $i <= 12; $i++)
                            <option>{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="form-group col-md-2">
                        <label for="orderSearchYear">JJJJ</label>
                        <select class="form-control" id="orderSearchYear" name="orderSearchYear">
                            @for ($i = 2017; $i < 2150; $i++)
                            <option>{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <button id="orderSearchGo" name="orderSearchGo" type="submit" class="btn btn-primary">Suchen</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    $(document).ready(function () {
        $('#orderSearchDay').hide();
        $('label[for=orderSearchDay]').hide();
        $('#orderSearchMonth').hide();
        $('label[for=orderSearchMonth]').hide();
        $('#orderSearchYear').hide();
        $('label[for=orderSearchYear]').hide();
        $('#orderSearchPar').show();
        $('label[for=orderSearchPar]').show();

        $('select[name=orderSearchOpt]').change(function () {
            //alert($(this).val());
            if ($(this).val() === 'date') {
                $('#orderSearchDay').show();
                $('label[for=orderSearchDay]').show();
                $('#orderSearchMonth').show();
                $('label[for=orderSearchMonth]').show();
                $('#orderSearchYear').show();
                $('label[for=orderSearchYear]').show();
                $('#orderSearchPar').hide();
                $('label[for=orderSearchPar]').hide();
            } else {
                $('#orderSearchDay').hide();
                $('label[for=orderSearchDay]').hide();
                $('#orderSearchMonth').hide();
                $('label[for=orderSearchMonth]').hide();
                $('#orderSearchYear').hide();
                $('label[for=orderSearchYear]').hide();
                $('#orderSearchPar').show();
                $('label[for=orderSearchPar]').show();
            }
        });
    });

</script>
@stop