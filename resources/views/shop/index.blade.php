@extends('layouts.master')

@section('title')
    Vorort!
@endsection

@section('content')
<div class="container mb-5 bg-light px-5 border rounded border-secondary">
    <div class="row mx-auto mb-5">
        <div class="col-6 mx-auto">
            <div class="mx-auto">
                <h1 class="text-center">Jetzt im Shop!</h1>
            </div>
        </div>
    </div>
    @foreach($content->chunk(4) as $contentChunk)
        <div class="row mx-auto">
            @foreach($contentChunk as $shopItem)
                <div class="col-6 mx-auto">
                    <div class="center m-3">
                        <img src="{{ URL::to('storage/') . '/' .  $shopItem->title}} ">
                        <div>{{ $shopItem->texttitle}}</div>
                    </div>
                </div>
            @endforeach
        </div>
    @endforeach
</div>

@endsection