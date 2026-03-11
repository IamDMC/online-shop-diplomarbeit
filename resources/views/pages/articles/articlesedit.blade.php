@extends('layouts.main')
@section('content')
<div class="container">
    <div class="row">
        <div class="col">
            <br/>
            <br/>
            <h1>Artikel bearbeiten</h1>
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
            <form method="post" action="/admin/articles/update" enctype="multipart/form-data" class="needs-validation" novalidate>
                {{ csrf_field() }}
                <input type="hidden" value="{{ $product->id }}" name="id" />
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="articleName">Artikelname</label>
                        <input type="text" class="form-control" id="articleName" name="articleName" value="{{ $product->name }}" required>
                    </div>

                    @if ($product->active)
                    <div class="form-group col-md-6">
                        <label for="articleActive">Aktiv</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="articleActiveRadios" id="articleActive" value="1" checked>
                            <label class="form-check-label" for="articleActive">ja</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="articleActiveRadios" id="articleInactive" value="0">
                            <label class="form-check-label" for="articleInactive">nein</label>
                        </div>
                    </div>
                    @else
                    <div class="form-group col-md-6">
                        <label for="articleActive">Aktiv</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="articleActiveRadios" id="articleActive" value="1">
                            <label class="form-check-label" for="articleActive">ja</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="articleActiveRadios" id="articleInactive" value="0" checked>
                            <label class="form-check-label" for="articleInactive">nein</label>
                        </div>
                    </div>
                    @endif
                </div>
                <div class="form-group">
                    <label for="articleDescription">Beschreibung</label>
                    <input type="textarea" class="form-control" id="articleDescription" name="articleDescription" value="{{ $product->description }}">
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="articleColor">Farbe</label>
                        <input type="text" class="form-control" id="articleColor" name="articleColor" value="{{ $product->color }}">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="articleSize">Größe</label>
                        <input type="text" class="form-control" id="articleSize" name="articleSize" value="{{ $product->size }}">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label for="articleAmount">Menge</label>
                        <input type="text" class="form-control" id="articleAmount" name="articleAmount" value="{{ $product->quantity }}" required>
                        <div class="invalid-feedback">Bitte geben Sie eine Menge ein!</div>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="articlePrice">Preis</label>
                        <input type="text" class="form-control" id="articlePrice" name="articlePrice" value="{{ $product->price }}" required>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="articleCategory">Kategorie</label>
                        <select id="articleCategory" class="form-control" name="articleCategory" required>
                            @foreach ($categories as $category)
                            <option value="{{ $category->category }}" add-val="{{ $category->category }}">{{ $category->category }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label for="articlePic">Bild</label>
                    <input type="file" class="form-control-file" id="articlePic" name="articlePic">
                </div>

                <button type="submit" class="btn btn-primary" name="editArticleButton" id="editArticleButton">Artikel speichern</button>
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
    });

</script>
    @stop
