@extends('layouts.master')
@section('content')
    <div class="container mx-auto">
        <div class="row w-50 mx-auto border rounded border-secondary bg-light">
            <div class="col-6 mx-auto">
                <div class="form-row mx-auto bg-warning ">
                    <div class="col border">
                        <h5 class="center"><b>Passwort vergessen</b></h5>
                    </div>
                </div>
                <div class="mt-5 mx-auto pb-4">
                    <form id="form-signin" action="{{route('postPasswordReset')}}" method="post">
                        {{csrf_field()}}
                        <input type="hidden" name="token" value="{{$token}}">
                        <div class="form-group">
                            <label for="email"><b>Email Adresse:</b></label>
                            <input type="email" class="form-control thick" id="email" name="email" value="{{$email}}">
                            @if ($errors->has('email'))
                                <div class="alert-danger p-2">
                                        {{ $errors->first('email') }}
                                    </div>
                            @endif
                            <label for="password"><b>Neues Passwort:</b></label>
                            <input type="password" class="form-control thick" id="password" name="password">
                            @if ($errors->has('password'))
                                <div class="alert-danger p-2">
                                        {{ $errors->first('password') }}
                                    </div>
                            @endif
                            <label for="password_confirmation"><b>Passwort bestätigen:</b></label>
                            <input type="password" class="form-control thick" id="password_confirmation" name="password_confirmation">
                            @if ($errors->has('password_confirmation'))
                                <div class="alert-danger p-2">
                                        <strong>{{ $errors->first('password_confirmation') }}</strong>
                                    </div>
                            @endif
                        </div>
                        <input type="submit" class="btn btn-primary thick mx-auto" value="Passwort zurücksetzen">
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection