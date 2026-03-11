@extends('layouts.main')
@section('content')
<div class="container">
    <div class="row">
        <div class="col">
            <br/>
            <br/>
            <h2>Inhalte administrieren</h2>
            <br/>
            <br/>
        </div>
    </div>
    @if ($errors->count() > 0)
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
            <form method="get">
                {{ csrf_field() }}
                <div class="form-inline">
                    <a href="{{ URL::route('mycontentmode', ['id' => 0, 'mode' => 'home']) }}" class="btn btn-primary btn-sm active" role="button" aria-pressed="true" type="submit">Startseite</a>
                    <a href="{{ URL::route('mycontentmode', ['id' => 0, 'mode' => 'staff']) }}" class="btn btn-primary btn-sm active" role="button" aria-pressed="true" type="submit">Lebenshilfe Feldbach</a>
                    <a href="{{ URL::route('mycontentmode', ['id' => 0, 'mode' => 'product']) }}" class="btn btn-primary btn-sm active" role="button" aria-pressed="true" type="submit">Vorort erhältlich!</a>
                </div>
                @if ($mode === 'home')
                <table class="table table-hover" name="tableHome" id="tableHome">
                    <thead class="thead-light">
                        @if ($direction === 'desc')
                        <tr>
                            <th scope="col"><a href="?column=id&direction=asc">ID</a></th>
                            <th scope="col"><a href="?column=texttitle&direction=asc">Titel</a></th>
                            <th scope="col"><a href="?column=active&direction=asc">Aktiv</a></th>
                            <th></th>
                        </tr>
                        @elseif ($direction === 'asc')
                        <tr>
                            <th scope="col"><a href="?column=id&direction=desc">ID</a></th>
                            <th scope="col"><a href="?column=texttitle&direction=desc">Titel</a></th>
                            <th scope="col"><a href="?column=active&direction=desc">Aktiv</a></th>
                            <th></th>
                        </tr>
                        @endif
                    </thead>
                    <tbody>
                        @foreach ($contents as $content)
                        @foreach ($pictures as $picture)
                        @if ($content->picture_id == $picture->id)
                        <tr>
                            <td>{{ $content->id }}</td>
                            <td>{{ $content->texttitle }}</td>
                            @if ($content->active)
                            <td>ja</td>
                            @else
                            <td>nein</td>
                            @endif
                            @if ($content->active && $content->positionname === 'staff')
                            <td><a class="btn btn-primary btn-sm" id="staffDeactButton" href="{{ URL::route('mycontentmode', ['id' => $content->id, 'mode' => $content->positionname]) }}" type="submit">Deaktivieren</a></td>
                            @elseif ($content->active === 0 && $content->positionname === 'staff')
                            <td><a class="btn btn-primary btn-sm" id="staffActButton" href="{{ URL::route('mycontentmode', ['id' => $content->id, 'mode' => $content->positionname]) }}" type="submit">Aktivieren</a></td>
                            @elseif ($content->active && $content->positionname === 'product')
                            <td><a class="btn btn-primary btn-sm" id="productDeactButton" href="{{ URL::route('mycontentmode', ['id' => $content->id, 'mode' => $content->positionname]) }}" type="submit">Deaktivieren</a></td>
                            @elseif ($content->active === 0 && $content->positionname === 'product')
                            <td><a class="btn btn-primary btn-sm" id="productActButton" href="{{ URL::route('mycontentmode', ['id' => $content->id, 'mode' => $content->positionname]) }}" type="submit">Aktivieren</a></td>
                            @elseif ($content->active && $content->positionname === 'home')
                            <td><a class="btn btn-primary btn-sm" id="homeDeactButton" href="{{ URL::route('mycontentmode', ['id' => $content->id, 'mode' => $content->positionname]) }}" type="submit">Deaktivieren</a></td>
                            @elseif ($content->active === 0 && $content->positionname === 'home')
                            <td><a class="btn btn-primary btn-sm" id="homeActButton" href="{{ URL::route('mycontentmode', ['id' => $content->id, 'mode' => $content->positionname]) }}" type="submit">Aktivieren</a></td>
                            @endif
                        </tr>
                        @endif
                        @endforeach
                        @endforeach

                    </tbody>
                </table>
                @elseif ($mode === 'staff')
                <table class="table table-hover" name="tableStaff" id="tableStaff">
                    <thead class="thead-light">
                        @if ($direction === 'asc')
                        <tr>
                            <th scope="col"><a href="?column=id&direction=desc">ID</a></th>
                            <th scope="col"><a href="?column=texttitle&direction=desc">Titel</a></th>
                            <th scope="col"><a href="?column=textbody&direction=desc">Text</a></th>
                            <th scope="col"><a href="?column=active&direction=desc">Aktiv</a></th>                           
                            <th></th>
                        </tr>
                        @elseif ($direction === 'desc')
                        <tr>
                            <th scope="col"><a href="?column=id&direction=asc">ID</a></th>
                            <th scope="col"><a href="?column=texttitle&direction=asc">Titel</a></th>
                            <th scope="col"><a href="?column=textbody&direction=asc">Text</a></th>
                            <th scope="col"><a href="?column=active&direction=asc">Aktiv</a></th>                           
                            <th></th>
                        </tr>
                        @endif
                    </thead>
                    <tbody>
                        @foreach ($contents as $content)
                        @foreach ($pictures as $picture)
                        @if ($content->picture_id == $picture->id)
                        <tr>
                            <td>{{ $content->id }}</td>
                            <td>{{ $content->texttitle }}</td>
                            <td>{{ $content->textbody }}</td>
                            @if ($content->active)
                            <td>ja</td>
                            @else
                            <td>nein</td>
                            @endif
                            @if ($content->active && $content->positionname === 'staff')
                            <td><a class="btn btn-primary btn-sm" id="staffDeactButton" href="{{ URL::route('mycontentmode', ['id' => $content->id, 'mode' => $content->positionname]) }}" type="submit">Deaktivieren</a></td>
                            @elseif ($content->active === 0 && $content->positionname === 'staff')
                            <td><a class="btn btn-primary btn-sm" id="staffActButton" href="{{ URL::route('mycontentmode', ['id' => $content->id, 'mode' => $content->positionname]) }}" type="submit">Aktivieren</a></td>
                            @elseif ($content->active && $content->positionname === 'product')
                            <td><a class="btn btn-primary btn-sm" id="productDeactButton" href="{{ URL::route('mycontentmode', ['id' => $content->id, 'mode' => $content->positionname]) }}" type="submit">Deaktivieren</a></td>
                            @elseif ($content->active === 0 && $content->positionname === 'product')
                            <td><a class="btn btn-primary btn-sm" id="productActButton" href="{{ URL::route('mycontentmode', ['id' => $content->id, 'mode' => $content->positionname]) }}" type="submit">Aktivieren</a></td>
                            @elseif ($content->active && $content->positionname === 'home')
                            <td><a class="btn btn-primary btn-sm" id="homeDeactButton" href="{{ URL::route('mycontentmode', ['id' => $content->id, 'mode' => $content->positionname]) }}" type="submit">Deaktivieren</a></td>
                            @elseif ($content->active === 0 && $content->positionname === 'home')
                            <td><a class="btn btn-primary btn-sm" id="homeActButton" href="{{ URL::route('mycontentmode', ['id' => $content->id, 'mode' => $content->positionname]) }}" type="submit">Aktivieren</a></td>
                            @endif
                        </tr>
                        @endif
                        @endforeach
                        @endforeach

                    </tbody>
                </table>
                @elseif ($mode === 'product')
                <table class="table table-hover" name="tableProduct" id="tableProduct">
                    <thead class="thead-light">
                        @if ($direction === 'asc')
                        <tr>
                            <th scope="col"><a href="?column=id&direction=desc">ID</a></th>
                            <th scope="col"><a href="?column=texttitle&direction=desc">Titel</a></th>
                            <th scope="col"><a href="?column=active&direction=desc">Aktiv</a></th>                           
                            <th></th>
                        </tr>
                        @elseif ($direction === 'desc')
                        <tr>
                            <th scope="col"><a href="?column=id&direction=asc">ID</a></th>
                            <th scope="col"><a href="?column=texttitle&direction=asc">Titel</a></th>
                            <th scope="col"><a href="?column=active&direction=asc">Aktiv</a></th>                           
                            <th></th>
                        </tr>
                        @endif
                    </thead>
                    <tbody>
                        @foreach ($contents as $content)
                        @foreach ($pictures as $picture)
                        @if ($content->picture_id == $picture->id)
                        <tr>
                            <td>{{ $content->id }}</td>
                            <td>{{ $content->texttitle }}</td>
                            @if ($content->active)
                            <td>ja</td>
                            @else
                            <td>nein</td>
                            @endif
                            @if ($content->active && $content->positionname === 'staff')
                            <td><a class="btn btn-primary btn-sm" id="staffDeactButton" href="{{ URL::route('mycontentmode', ['id' => $content->id, 'mode' => $content->positionname]) }}" type="submit">Deaktivieren</a></td>
                            @elseif ($content->active === 0 && $content->positionname === 'staff')
                            <td><a class="btn btn-primary btn-sm" id="staffActButton" href="{{ URL::route('mycontentmode', ['id' => $content->id, 'mode' => $content->positionname]) }}" type="submit">Aktivieren</a></td>
                            @elseif ($content->active && $content->positionname === 'product')
                            <td><a class="btn btn-primary btn-sm" id="productDeactButton" href="{{ URL::route('mycontentmode', ['id' => $content->id, 'mode' => $content->positionname]) }}" type="submit">Deaktivieren</a></td>
                            @elseif ($content->active === 0 && $content->positionname === 'product')
                            <td><a class="btn btn-primary btn-sm" id="productActButton" href="{{ URL::route('mycontentmode', ['id' => $content->id, 'mode' => $content->positionname]) }}" type="submit">Aktivieren</a></td>
                            @elseif ($content->active && $content->positionname === 'home')
                            <td><a class="btn btn-primary btn-sm" id="homeDeactButton" href="{{ URL::route('mycontentmode', ['id' => $content->id, 'mode' => $content->positionname]) }}" type="submit">Deaktivieren</a></td>
                            @elseif ($content->active === 0 && $content->positionname === 'home')
                            <td><a class="btn btn-primary btn-sm" id="homeActButton" href="{{ URL::route('mycontentmode', ['id' => $content->id, 'mode' => $content->positionname]) }}" type="submit">Aktivieren</a></td>
                            @endif
                        </tr>
                        @endif
                        @endforeach
                        @endforeach

                    </tbody>
                </table>
                @endif
            </form>
        </div>

    </div>

</div>

<script>

    $(document).ready(function () {
        
    });


</script>

@stop
