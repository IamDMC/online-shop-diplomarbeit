@extends('layouts.master')
@section('title')
Willkommen!
@endsection
@section('content')
    <div class="row">
        <div id="carouselExampleControls" class="carousel slide col-8 mx-auto" data-ride="carousel">

            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="d-block w-50 h-50 mx-auto" src="{{asset('pic/poststelle.jpg')}}" alt="Second slide">
                </div>
                @foreach($contents as $content)
                    <div class="carousel-item ">
                        <img class="d-block w-50 h-50 mx-auto" src="{{ URL::to('storage/') . '/' .  $content->title}} " >
                    </div>
                @endforeach
            </div>
            <a class="carousel-control-prev btn-dark" href="#carouselExampleControls" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next btn-dark" href="#carouselExampleControls" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
            </a>
        </div>
    </div>
@endsection
{{--
@section('content')
<div class="mx-auto" style="max-width:500px">
  <img class="mySlides border-top-0 border-primary" src="" style="width:100%">
  <img class="mySlides border-top-0 border-primary" src="" style="width:100%">
  <img class="mySlides border-top-0 border-primary" src="" style="width:100%">
</div>
<script>
var myIndex = 0;
carousel();

function carousel() {
    var i;
    var x = document.getElementsByClassName("mySlides");
    for (i = 0; i < x.length; i++) {
       x[i].style.display = "none";
    }
    myIndex++;
    if (myIndex > x.length) {myIndex = 1}
    x[myIndex-1].style.display = "block";
    setTimeout(carousel, 4500); // Change image every 4,5 seconds
}
</script>
@endsection
--}}