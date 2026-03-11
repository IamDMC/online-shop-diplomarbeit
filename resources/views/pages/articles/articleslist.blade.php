@extends('layouts.main')
@section('content')
<div class="container">
    <div class="row">
        <div class="col">
            <br/>
            <br/>
            <h1>Artikelliste</h1>
            <br/>
            <br/>
        </div>
    </div>
    <div class="row">
        <div class="col">
            <form>
                <table class="table table-hover">
                    <thead class="thead-light">
                        @if ($direction == 'desc')
                        <tr>
                            <th scope="col"><a href="?column=id&direction=asc">ID</a></th>
                            <th scope="col"><a href="?column=name&direction=asc">Artikelname</a></th>
                            <th scope="col"><a href="?column=description&direction=asc">Artikelbeschreibung</a></th>
                            <th scope="col"><a href="?column=quantity&direction=asc">Anzahl</a></th>
                            <th scope="col"><a href="?column=color&direction=asc">Farbe</a></th>
                            <th scope="col"><a href="?column=size&direction=asc">Größe</a></th>
                            <th scope="col"><a href="?column=category&direction=asc">Kategorie</a></th>
                            <th scope="col"><a href="?column=price&direction=asc">Preis</a></th>
                            <th scope="col"><a href="?column=active&direction=asc">Aktiv</a></th>
                            <th></th>
                        </tr>
                        @else
                        <tr>
                            <th scope="col"><a href="?column=id&direction=desc">ID</a></th>
                            <th scope="col"><a href="?column=name&direction=desc">Artikelname</a></th>
                            <th scope="col"><a href="?column=description&direction=desc">Artikelbeschreibung</a></th>
                            <th scope="col"><a href="?column=quantity&direction=desc">Anzahl</a></th>
                            <th scope="col"><a href="?column=color&direction=desc">Farbe</a></th>
                            <th scope="col"><a href="?column=size&direction=desc">Größe</a></th>
                            <th scope="col"><a href="?column=category&direction=desc">Kategorie</a></th>
                            <th scope="col"><a href="?column=price&direction=desc">Preis</a></th>
                            <th scope="col"><a href="?column=active&direction=desc">Aktiv</a></th>
                            <th></th>
                        </tr>
                        @endif
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->description }}</td>
                            <td>{{ $product->quantity }}</td>
                            <td>{{ $product->color }}</td>
                            <td>{{ $product->size }}</td>
                            <td>
                                @foreach ($categories as $category)
                                @if ($category->id == $product->category_id)
                                {{ $category->category }}
                                @endif
                                @endforeach
                            </td>
                            <td>€ {{ $product->price }}</td>
                            @if ($product->active)
                            <td>ja</td>
                            @else
                            <td>nein</td>
                            @endif
                            <td><a class="btn btn-primary btn-sm" href="{{ URL::route('articles.edit', ['id' => $product->id]) }}" type="submit">Bearbeiten</a></td>
                    
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $products->links() }}
            </form>
        </div>

    </div>
</div>

@stop
