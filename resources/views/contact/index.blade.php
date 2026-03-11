@extends('layouts.master')
@section('title')
Kontakt
@endsection

@section('content')
<div class="container mb-5 ">
    <div class="row">
        <div class="col py-4 bg-light border rounded border-secondary">
            <div class="row mx-auto w-50">
                <div class="col">
                    @if (session('status'))
                        <div class="alert alert-success col-6 mx-auto text-center">
                            {{ session('status') }}
                        </div>
                    @endif
                    <h1 class="mb-3">Lebenshilfe-Feldbach Shop</h1>
                    <table>
                        <tr>
                            <td><i class="fas fa-map-marker-alt"></i></td>
                            <td>B&uuml;rgergasse 11</td>
                        </tr>
                         <tr>
                            <td></td>
                            <td>8330, Feldbach</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>Austria</td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-phone-square"></i></td>
                            <td>0664/1234567</td>
                        </tr>
                        <tr>
                            <td><i class="far fa-envelope"></i></td>
                            <td>shop@shop.at</td>
                        </tr>
                    </table>
                </div>
            </div>
            @if(count($errors) > 0)
                <div class="alert alert-danger w-50 mx-auto pt-2">
                    @foreach($errors->all() as $error)
                        <p><b >{{$error}}</b></p>
                    @endforeach
                </div>
            @endif
            <form id="form-contact" action="{{route('contact.store')}}" method="post">
                {{csrf_field()}}
                <div class="row mx-auto w-50 p-3 mt-5">
                    <div class="col">
                        <input type="text" id="name" name="name" class="form-control thick" placeholder="Name" required>
                    </div>
                </div>
                <div class="row mx-auto w-50 p-3">
                    <div class="col">
                        <input type="text" id="email" name="email" class="form-control thick" placeholder="E-Mail" required>
                    </div>
                </div>
                <div class="row mx-auto w-50 p-3">
                    <div class="col">
                        <input type="text" id="phone" name="phone" class="form-control thick" placeholder="Telefonnummer" required>
                    </div>
                </div>
                <div class="row mx-auto w-50 p-3">
                    <div class="col">
                        <textarea id="question" name="question" class="form-control thick" placeholder="Ihr Anliegen" required>

                        </textarea>
                        <input class="btn mt-5 btn-info thick" type="submit" value="senden" />
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection