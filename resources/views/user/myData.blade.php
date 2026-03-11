@extends('layouts.master')
@section('content')
    <div class="container mx-auto mb-5 ">

        <div class="row w-75 mx-auto border rounded border-secondary bg-light">
            <div class="col-6 mx-auto">
                <div class="form-row mx-auto bg-warning ">
                    <div class="col border">
                        <h3 class="center"><b>Meine Lieferdaten</b></h3>
                    </div>
                </div>
                <div class="row mt-4" id="div1">
                    <div class="col-6 mx-auto">
                        <table class="mx-auto" >
                            <tr>
                                <td >Nachname:</td>
                                <td class="pl-4">{{$user->lastname}}</td>
                            </tr>
                            <tr>
                                <td>Vorname:</td>
                                <td class="pl-4">{{$user->firstname}}</td>
                            </tr>
                            <tr >
                                <td>Straße:</td>
                                <td class="pl-4">{{$user_a->streetname}}</td>
                            </tr>
                            <tr>
                                <td>Hausnummer:</td>
                                <td class="pl-4">{{$user_a->housenumber}}</td>
                            </tr>
                            @if($user_a->floor != null)
                                <tr>
                                    <td>Stock:</td>
                                    <td class="pl-4">{{$user_a->floor}}</td>
                                </tr>
                                <tr>
                                    <td>Tür:</td>
                                    <td class="pl-4">{{$user_a->door}}</td>
                                </tr>
                            @endif
                            <tr>
                                <td>Stadt:</td>
                                <td class="pl-4">{{$user_a->city}}</td>
                            </tr>
                            <tr>
                                <td>PLZ:</td>
                                <td class="pl-4">{{$user_a->plz}}</td>
                            </tr>
                            <tr>
                                <td>Land:</td>
                                <td class="pl-4">{{$user_a->country}}</td>
                            </tr>
                        </table>
                        <div class="col mt-5 mx-auto text-center">
                            <button class="btn btn-info thick" id="button1">Adresse ändern</button><br><br>
                        </div>
                    </div>
                </div>
                <div class="row mt-4" id="div2" style="display:none;">
                    <div class="col-10 mx-auto">
                        <form  action="{{route('user.updateData')}}" method="post">
                            {{csrf_field()}}
                            <table class="mx-auto" >
                                <tr>
                                    <td >Nachname:</td>
                                    <td class="pl-4">
                                        <input type="text" name="lastname" class="form-control thick" value="{{$user->lastname}}" />
                                    </td>
                                </tr>
                                <tr>
                                    <td>Vorname:</td>
                                    <td class="pl-4">
                                        <input type="text" name="firstname" class="form-control thick" value="{{$user->firstname}}"  />
                                    </td>
                                </tr>
                                <tr >
                                    <td>Straße:</td>
                                    <td class="pl-4">
                                        <input type="text" name="streetname" class="form-control thick"
                                               value="{{$user_a->streetname}}" />
                                    </td>
                                </tr>
                                <tr>
                                    <td>Hausnummer:</td>
                                    <td class="pl-4"> <input type="text" name="housenumber"
                                                             class="form-control thick" value="{{$user_a->housenumber}}" />
                                    </td>
                                </tr>
                                @if($user_a->floor != null)
                                    <tr>
                                        <td>Stock:</td>
                                        <td class="pl-4">
                                            <input type="text" name="floor" class="form-control thick" value="{{$user_a->floor}}" />
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Tür:</td>
                                        <td class="pl-4">
                                            <input type="text" name="door" class="form-control thick" value="{{$user_a->door}}" />
                                        </td>
                                    </tr>
                                @else
                                    <tr>
                                        <td>Stock:</td>
                                        <td class="pl-4">
                                            <input type="text" name="floor" class="form-control thick" placeholder="-" />
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Tür:</td>
                                        <td class="pl-4">
                                            <input type="text" name="door" class="form-control thick" placeholder="-" />
                                        </td>
                                    </tr>
                                @endif
                                <tr>
                                    <td>Stadt:</td>
                                    <td class="pl-4">
                                        <input type="text" name="city" class="form-control thick" value="{{$user_a->city}}" />
                                    </td>
                                </tr>
                                <tr>
                                    <td>PLZ:</td>
                                    <td class="pl-4">
                                        <input type="text" name="plz" class="form-control thick" value="{{$user_a->plz}}" />
                                    </td>
                                </tr>
                                <tr>
                                    <td>Land:</td>
                                    <td class="pl-4">
                                        <select class="form-control thick" name="country" id="country">
                                            <option class="thick" value="austria">&Ouml;sterreich</option>
                                            <option class="thick" value="germany">Deutschland</option>
                                            <option class="thick" value="swiss">Schweiz</option>
                                        </select>
                                    </td>
                                </tr>
                            </table>
                            <div class="col-6 mt-5 mx-auto text-center">
                                <input type="submit" class="btn btn-success thick " value="speichern" />
                            </div>
                        </form>
                        <div class="col-6 mt-1 mx-auto text-center">
                            <button class="btn btn-info thick" id="button2">zurück</button><br><br>
                        </div>
                    </div>
            </div>
        </div>
    </div>
@endsection

@section('jQuery')
    <script>
        $(document).ready(function(){
            $("#button1").click(function(){
                $("#div1").hide();
                $("#div2").show();
            });
            $("#button2").click(function(){
                $("#div1").show();
                $("#div2").hide();
            });
        });

    </script>
@endsection

