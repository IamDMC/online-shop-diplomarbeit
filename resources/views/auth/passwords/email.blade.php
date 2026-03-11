@extends('layouts.master')
@section('content')
    <div class="container mx-auto">
        @if(count($errors) > 0)
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <p><b>{{$error}}</b></p>
                @endforeach
            </div>
        @endif
        <div class="row w-50 mx-auto border rounded border-secondary bg-light">
            <div class="col-6 mx-auto">
                <div class="form-row mx-auto bg-warning ">
                    <div class="col border">
                        <h5 class="center"><b>Passwort zurücksetzen</b></h5>
                    </div>
                </div>
                <div class="mt-5 mx-auto pb-4">
                    <form id="form-signin" action="{{route('password.email')}}" method="post">
                        {{csrf_field()}}
                        @if (session('status'))
                            <div class="alert alert-success">
                                {{ session('status') }}
                            </div>
                        @endif
                        <div class="form-group">
                            <label for="email"><b>Email Adresse:</b></label>
                            <input type="email" class="form-control thick"
                                   id="email" name="email"  required placeholder="Email">
                        </div>
                        <input type="submit" class="btn btn-primary thick mx-auto" value="Passwort zurücksetzen">
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection