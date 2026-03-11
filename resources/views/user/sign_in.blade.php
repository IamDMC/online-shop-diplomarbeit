@extends('layouts.master')
@section('title')
Anmelden
@endsection

@section('content')
<div class="container mx-auto mb-5 ">

    <div class="row w-50 mx-auto border rounded border-secondary bg-light">
        <div class="col-6 mx-auto">
            <div class="form-row mx-auto bg-warning ">
                <div class="col border">
                    <h3 class="center"><b>Anmelden</b></h3>
                </div>
            </div>
            <div class="mt-5 mx-auto pb-3">
               <form id="form-signin" action="{{route('user.sign_in')}}" method="post">
               {{csrf_field()}}
                   @if(session('errors'))
                       <div class="alert alert-danger">
                           {{session('errors')}}
                       </div>
                   @endif
                  <div class="form-group">
                        <label for="email"><b>Email</b></label>
                        <input type="email" class="form-control thick" id="email" name="email"  required placeholder="Email">
                  </div>
                  <div class="form-group ">
                        <label for="password"><b>Passwort</b></label>
                        <input type="password" class="form-control thick" id="password" name="password" required placeholder="Passwort">
                   </div>
                   <div class="form-group mx-auto">
                       <button type="submit" class="btn btn-success"><b>Anmelden</b></button>
                   </div>

                   <p>Noch keinen Account? <a href="{{route('user.register')}}">Jetzt Registrieren</a></p>
                   <p><a href="{{route('password.request')}}">Passwort vergessen?</a></p>
                </form>
            </div>
        </div>    
    </div>
</div>
@endsection