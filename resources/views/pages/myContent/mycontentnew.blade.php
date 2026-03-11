@extends('layouts.main')
@section('content')
<div class="container">
    <div class="row">
        <div class="col">
            <br/>
            <br/>
            <h1>Neuen Inhalt hinzufügen</h1>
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
            <form method="post" action="{{URL::to('/admin/myContent')}}" enctype="multipart/form-data" class="needs-validation" novalidate>
                {{ csrf_field() }}
                <div class="form-row">
                    <div class="form-group col-md-3">
                        <label for="myContentPos"><p class="font-weight-bold">Position</p></label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="posRadios" id="posRadio1" value="home" checked>
                            <label class="form-check-label" for="posRadio1">Startseite</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="posRadios" id="posRadio2" value="staff">
                            <label class="form-check-label" for="posRadio2">Lebenshilfe Feldbach</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="posRadios" id="posRadio3" value="product">
                            <label class="form-check-label" for="posRadio3">Vorort erhältlich!</label>
                        </div>
                    </div>
                    <div class="form-group col-md-9">
                        <label for="myContentTitle"><p class="font-weight-bold">Titel</p></label>
                        <input type="text" class="form-control" id="myContentTitle" name="myContentTitle" value="{{ old('myContentTitle') }}">
                    </div>
                </div>
                <div class="form-group">
                    <label for="myContentText"><p class="font-weight-bold">Text</p></label>
                    <textarea rows="10" class="form-control" id="myContentText" name="myContentText" value="{{ old('myContentText') }}"></textarea>
                </div>

                <div class="form-group">
                    <label for="myContentPic"><p class="font-weight-bold">Bild</p></label>
                    <input type="file" class="form-control-file" id="myContentPic" name="myContentPic" required>
                </div>
                <button type="submit" class="btn btn-primary" name="newContentButton" id="newContentButton" disabled>Inhalt hochladen</button>
            </form>
        </div>
    </div>

</div>


<script>

    $(document).ready(function () {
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

        //Hochladen-Button wird erst aktiv, wenn eine File ausgewählt wurde
        $('input[type="file"]').change(function () {
            //alert($(this).val());
            if ($(this).val() === '') {
                $('#newContentButton').attr('disabled', true)
            } else {
                $('#newContentButton').removeAttr('disabled');
            }
        });

        $('#myContentText').hide();
        $('label[for=myContentText]').hide();
        $('#myContentTitle').show();
        $('label[for=myContentTitle]').show();

        $('input:radio[name=posRadios]').change(function () {
            //alert($(this).val());
            if ($(this).val() === 'product') {
                $('#myContentText').hide();
                $('label[for=myContentText]').hide();
                $('#myContentTitle').show();
                $('label[for=myContentTitle]').show();
            } else if ($(this).val() === 'staff') {
                $('#myContentText').show();
                $('label[for=myContentText]').show();
                $('#myContentTitle').show();
                $('label[for=myContentTitle]').show();
            } else {
                $('#myContentText').hide();
                $('label[for=myContentText]').hide();
                $('#myContentTitle').show();
                $('label[for=myContentTitle]').show();
            }
        });
        /*
         var $submit = $('#newContentButton');
         var $file = $('#myContentPic');
         
         $file.change(function(){
         $submit.attr('disabled', ($(this).val() ? false : true));
         });
         */
    });


</script>

@stop

