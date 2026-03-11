@extends('layouts.main')
@section('content')
<div class="container">
    <div class="row">
        <div class="col">
            <br/>
            <br/>
            <h1>Artikel suchen</h1>
            <br/>
            <br/>
        </div>
    </div>
    <div class="row">
        <div class="col">
            <form action="/articles/searchgo" method="post">
                {{ csrf_field() }}
                <div class="form-row">
                    <div class="form-group col-md-2">
                        <label for="articleSearchOpt1">Suchen nach:</label>
                        <select class="form-control" id="articleSearchOpt1" name="articleSearchOpt1" required>
                            <option selected>Auswählen...</option>
                            <option>Artikelname</option>
                            <option>Artikelbeschreibung</option>
                            <option>Artikelfarbe</option>
                            <option>Artikelgröße</option>
                            <option>Artikelmenge</option>
                            <option>Artikelpreis</option>
                            <option>Kategorie</option>
                        </select>
                    </div>
                    <div class="form-group col-md-10">
                        <label for="articleSearchPar1">Suchbegriff</label>
                        <input type="text" class="form-control" id="articleSearchPar1" name="articleSearchPar1" placeholder="Suchbegriff eingeben" required>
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
                                    <label for="articleSearchOpt2">Suchen nach:</label>
                                    <select class="form-control" id="articleSearchOpt2" required>
                                        <option selected>Auswählen...</option>
                                        <option>Artikelname</option>
                                        <option>Artikelbeschreibung</option>
                                        <option>Artikelfarbe</option>
                                        <option>Artikelgröße</option>
                                        <option>Artikelmenge</option>
                                        <option>Artikelpreis</option>
                                        <option>Kategorie</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-8">
                            <div class="card">
                                <div class="card-body">
                                    <label for="articleSearchPar2">Suchbegriff</label>
                                    <input type="text" class="form-control" id="articleSearchPar2" name="articleSearchPar2" placeholder="Suchbegriff eingeben" required>                        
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
                                        <label for="articleSearchOpt3">Suchen nach:</label>
                                        <select class="form-control" id="articleSearchOpt3" name="articleSearchOpt3" required>
                                            <option selected>Auswählen...</option>
                                            <option>Artikelname</option>
                                            <option>Artikelbeschreibung</option>
                                            <option>Artikelfarbe</option>
                                            <option>Artikelgröße</option>
                                            <option>Artikelmenge</option>
                                            <option>Artikelpreis</option>
                                            <option>Kategorie</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-8">
                                <div class="card">
                                    <div class="card-body">
                                        <label for="articleSearchPar3">Suchbegriff</label>
                                        <input type="text" class="form-control" id="articleSearchPar3" name="articleSearchPar3" placeholder="Suchbegriff eingeben" required>                        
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
                                            <label for="articleSearchOpt4">Suchen nach:</label>
                                            <select class="form-control" id="articleSearchOpt4" name="articleSearchOpt4" required>
                                                <option selected>Auswählen...</option>
                                                <option>Artikelname</option>
                                                <option>Artikelbeschreibung</option>
                                                <option>Artikelfarbe</option>
                                                <option>Artikelgröße</option>
                                                <option>Artikelmenge</option>
                                                <option>Artikelpreis</option>
                                                <option>Kategorie</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-8">
                                    <div class="card">
                                        <div class="card-body">
                                            <label for="articleSearchPar4">Suchbegriff</label>
                                            <input type="text" class="form-control" id="articleSearchPar4" name="articleSearchPar4" placeholder="Suchbegriff eingeben" required>                        
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <button id="articleSearchGo" name="articleSearchGo" type="submit" class="btn btn-primary">Suchen</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    $(document).ready(function(){
        $('select').change(function(data){
            
            var val = $(this).val();
            var selectedSelect = this;
            
            //Alle optionen einblenden
            $('select').children('option').each(function(i, o){
                $(o).removeAttr('hidden');
            });

            //Alle ausblenden die bereits selektiert sind
            $('select').children('option').each(function(i, option){
                
                var selectValue = $(option).parent().val();
                if(selectValue !== 'Auswählen...'){
                    
                    $('select').children('option').each(function(i, o1){
                        if($(o1).val() === selectValue) {
                            $(o1).attr('hidden', 'hidden');
                        }
                    });
                }
            });
            
            //Neuen option bei allen anderen Selectes ausblenden.
            $('select').not(selectedSelect).children('option').each(function(i, o){
                if($(o).val() === val && val !== 'Auswählen...') {
                    $(o).attr('hidden', 'hidden');
                }
            });
                 
        });
    });
</script>
@stop
