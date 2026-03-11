@extends('layouts.master')
@section('title')
    Team:{{$content[0]->texttitle}}
@endsection

@section('content')
<div class="container mb-5 ">
    <div class="row">
        <div class="col">

        </div>
    </div>
    <div class="row mt-5">
        <div class="col-12 mx-auto">
            <div class="center col-10 mx-auto" >
                <img class="" style="width: 700px; height: 500;" src="{{ URL::to('storage/') . '/' .  $content[0] ->title}}">
            </div>
        </div>
    </div>
    <div class="row mt-5 mb-5">
        <div class="col-8 mx-auto">
            <div>
                <div class="pb-3">
                    <h1>{{$content[0]->texttitle}}</h1>
                </div>
                <div>
                    <p>{{$content[0] ->textbody}}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection