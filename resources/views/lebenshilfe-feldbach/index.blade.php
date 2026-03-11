@extends('layouts.master')
@section('title')
Lebenshilfe-Feldbach
@endsection

@section('content')
<div class="container mb-5 bg-light px-5 border rounded border-secondary">
    <div class="row mx-auto mb-5">
        <div class="col-6 mx-auto">
            <div class="mx-auto">
                    <h1 class="text-center">Unser Team!</h1>
               </div>
        </div>
    </div>
    @foreach($content_staff->chunk(2) as $staffChunk)
    <div class="row mx-auto">
        @foreach($staffChunk as $staff_info)
        <div class="col-6 mx-auto">
            <div class="center m-3">
                <a href="{{URL::to('lebenshilfe-feldbach') . '/' . $staff_info->id}}">
                    <img style="width:450px; height:400px;" src="{{ URL::to('storage/') . '/' . $staff_info->title}}">
                </a>
                <div>{{$staff_info->texttitle}}</div>
            </div>
        </div>
        @endforeach
    </div>
    @endforeach
</div>
@endsection