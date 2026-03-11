@extends('layouts.main')
@section('content')
<div class="container">
    <div class="row">
        <div class="col">
            <br/>
            <br/>
            <h1>Neuen Artikel hinzufügen</h1>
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
            <form method="post" action="/admin/articles" enctype="multipart/form-data" class="needs-validation" novalidate>
                {{ csrf_field() }}
                <div class="form-group">
                    <label for="articleName">Artikelname</label>
                    <input type="text" class="form-control" id="articleName" name="articleName" value="{{ old('articleName') }}" placeholder="Artikel xyz" required>
                    <div class="invalid-feedback">Bitte geben Sie einen Artikelnamen ein!</div>
                </div>
                <div class="form-group">
                    <label for="articleDescription">Beschreibung</label>
                    <input type="textarea" class="form-control" id="articleDescription" name="description" value="{{ old('description') }}" placeholder="Beschreibung des Artikels" required>
                    <div class="invalid-feedback">Bitte geben Sie eine Artikelbeschreibung ein!</div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="articleColor">Farbe</label>
                        <input type="text" class="form-control" id="articleColor" name="color" value="{{ old('color') }}" placeholder="Farbe">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="articleSize">Größe</label>
                        <input type="text" class="form-control" id="articleSize" name="size" value="{{ old('size') }}" placeholder="Größe">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label for="articleAmount">Menge</label>
                        <input type="text" class="form-control" id="articleAmount" name="amount" value="{{ old('amount') }}" placeholder="Menge" required>
                        <div class="invalid-feedback">Bitte geben Sie eine Menge ein!</div>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="articlePrice">Preis</label>
                        <input type="text" class="form-control" id="articlePrice" name="price" value="{{ old('price') }}" placeholder="Preis" required>
                        <div class="invalid-feedback">Bitte geben Sie einen Preis ein!</div>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="articleCategory">Kategorie</label>
                        <select id="articleCategory" class="form-control" name="category" required>
                            <option selected></option>
                            @foreach ($categories as $category)
                            <option value="{{ $category->category }}">{{ $category->category }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback">Bitte wählen Sie eine Kategorie aus!</div>

                        <a href="#" class="small" data-toggle="modal" tabindex="-1" data-target="#editCategory">Kategorie hinzufügen</a>
                    </div>
                </div>

                <div class="form-group">
                    <label for="articlePic">Bild</label>
                    <input type="file" class="form-control-file" id="articlePic" name="articlePic" required>
                </div>

                <button type="submit" class="btn btn-primary" name="newArticleButton" id="newArticleButton" disabled>Artikel anlegen</button>
            </form>
            <div class="modal fade" id="editCategory" tabindex="-1" role="dialog" aria-labelledby="editCategory" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editCategoryTitle">Kategorie hinzufügen</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form action="/admin/articles/create/category" method="post" class="modalForm-newCategory">

                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="newCategory">Neue Kategorie</label>
                                    <input name="newCategory" type="text" class="form-control" id="newCategory" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Schliessen</button>
                                <button type="submit" class="btn btn-primary" name="saveCategory" value="saveCategory">Speichern</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $('form.modalForm-newCategory').on('submit', function (e) {
        e.preventDefault();
        $.ajax({
            url: $(this).attr('action'),
            type: $(this).attr('method'),
            data: JSON.stringify({newCategoryName: $('input#newCategory').val()}), //$(this).serialize(),
            dataType: 'json',
            contentType: 'application/json',
            headers: {
                'X-CSRF-TOKEN': $('input[name="_token"]').val()
            },
            success: function (data) {


                $.each(data, function (index, subCatObj) {
                    if (!$('#articleCategory option[value="' + subCatObj.id + '"]').length) {
                        $('#articleCategory').append('<option value="' + subCatObj.category + '">' + subCatObj.category + '</option>');
                    }
                });
                $('#editCategory').modal('hide');
                $('#newCategory').val('');


            },
            error: function (data) {
                alert(data);
            }
        });
    });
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
    });

    $('#select').change(function () {
        var newCatName = $(this).find('option:selected').attr('add-val');

        $('#newCatName').val(newCatName);
    });
    
    //Hochladen-Button wird erst aktiv, wenn eine File ausgewählt wurde
        $('input[type="file"]').change(function () {
            //alert($(this).val());
            if ($(this).val() === '') {
                $('#newArticleButton').attr('disabled', true);
            } else {
                $('#newArticleButton').removeAttr('disabled');
            }
        });</script>

@stop
