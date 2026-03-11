@extends('layouts.main')
@section('content')
<form action="/admin/articles/categories" method="get" >
    {{ csrf_field() }}

    <div class="container">
        <div class="row">
            <div class="col">
                <br/>
                <br/>
                <h1>Kategorien bearbeiten</h1>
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

                <div class="form-row">
                    <div class="col-auto">
                        <input type="text" readonly class="form-control-plaintext" id="categorySearch" name="categorySearch" value="Kategorie suchen: ">
                    </div>
                    <div class="col-sm-4">
                        <input type="text" class="form-control" id="categorySearchText" name="categorySearchText" value="{{ $categorySearchText }}">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary mb-2" name="categorySearchButton" id="categorySearchButton">Suchen</button>               
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary mb-2" name="categorySearchClear" id="categorySearchClear">Alle anzeigen</button>               
                    </div>
                </div>
                <div class="form-row">
                    <div class="col-auto">
                        <input type="text" readonly class="form-control-plaintext" id="categoryList" name="categoryList" value="Kategorien: ">
                    </div>
                    <div class="col-sm-4">
                        <select id="categoryName" class="form-control" name="categoryName">
                            @foreach ($categories as $category)
                            @if ($catName === $category->category)
                            <option selected>{{ $category->category }}</option>
                            @endif
                            <option value="{{ $category->category }}">{{ $category->category }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary mb-2" name="categoryEditButton" id="categoryEditButton">Bearbeiten</button>
                    </div>
                    <div class="col-auto">
                    </div>
                </div>
                @if ($categoryFlag)
                <div class="form-row">
                    <div class="col-auto">
                        <input type="text" readonly class="form-control-plaintext" id="categoryList" name="categoryList" value="'{{ $catName }}' ändern in: ">
                        <input type="hidden" id="catName" name="catName" value="{{ $catName }}">
                    </div>
                    <div class="col-sm-4">
                        <input type="text" class="form-control" id="categorySaveText" name="categorySaveText">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary mb-2" name="categorySaveButton" id="categorySaveButton">Speichern</button>               
                    </div>
                    <div class="col-auto">
                    </div>
                </div>
                @endif

            </div>
        </div>
        <div class="row">
            <div class="col">
                <br/>
                <br/>
                <h1>Kategorie hinzufügen</h1>
                <br/>
                <br/>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-row">
                    <div class="col-auto">
                        <input type="text" readonly class="form-control-plaintext" id="categoryAdd" name="categoryAdd" value="Kategorie hinzufügen: ">
                    </div>
                    <div class="col-sm-4">
                        <input type="text" class="form-control" id="categoryAddText" name="categoryAddText">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary mb-2" name="categoryAddButton" id="categoryAddButton">Hinzufügen</button>               
                    </div>
                    <div class="col-auto">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</form>

@stop
