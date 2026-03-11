@extends('layouts.master')

@section('title')
Kasse
@endsection

@section('stripe')
<script  src="https://js.stripe.com/v3/"></script>
@endsection

@section('content')
<div class="container bg-light  border rounded border-secondary bg-light mb-5 ">
    <div class="row mb-4">
        <div class="col bg-warning border-secondary border-bottom "><h1 class="text-center"><b>Bezahlung!</b></h1></div>
    </div>
    @if(session('errors'))
        <div id="charge-error" class="alert alert-danger">
            {{Session::get('errors')}}
        </div>
    @endif

    <div class="row">
        <div class="col-5 border-right border-secondary  mb-5">
            <table class="mb-5">
                <tr>
                    <td>
                        <h3 class="thick border-bottom border-secondary">Lieferadresse:</h3>
                    </td>
                </tr>
                <tr>
                    <td>
                        <h3 class="thick">{{$customer['lastname']}} {{$customer['firstname']}}</h3>
                    </td>
                </tr>
                <tr>
                    <td class="number">{{$adress['streetname']}} {{$adress['housenumber']}}</td>
                </tr>
                @isset($adress['floor'])
                    <tr>
                        <td>Stock: {{$adress['floor']}} Tür: {{$adress['door']}}</td>
                    </tr>
                @endisset
                <tr>
                    <td class="number">
                        {{$adress['plz']}}, {{$adress['city']}}
                    </td>
                </tr>
                <tr>
                    <td>
                        @if($adress['country']== 'austria')
                            Österreich
                        @elseif($adress['country']== 'swiss')
                            Schweiz
                        @else
                            Deutschland
                        @endif
                    </td>
                </tr>
                <tr><td><a href="{{route('user.data')}}">Adressse ändern</a></td></tr>
            </table>
            <form action="{{route('checkout')}}" method="post" id="payment-form">
            {{csrf_field()}}
                <div class="form-group">
                    <h3 class="thick  border-bottom border-secondary mb-3">Kreditkarteninhaber</h3>
                    <label for="name_on_card"><b>Name</b></label>
                    <input type="text" class="form-control thick" id="name_on_card"  placeholder="Name" required>
                                       
                    <label for="adress"><b>Adresse</b></label>
                    <input type="text" class="form-control thick" id="adress"  placeholder="Adresse">
                    <div class="row">
                        <div class="col-8 ">
                            <label for="city"><b>Stadt</b></label>
                            <input type="text" class="form-control thick" id="city"  placeholder="Stadt">
                        </div> 
                        <div class="col-4 ">
                            <label for="plz"><b>Postleitzahl</b></label>
                            <input  type="text" class="form-control thick number"  id="plz" placeholder="PLZ">
                        </div> 
                    </div>
                    <label for="card-element">Kreditkarte</label>
                    <div id="card-element">
                      <!-- A Stripe Element will be inserted here. -->
                    </div>
                
                    <!-- Used to display form errors. -->
                    <div id="card-errors" role="alert"></div>
                  </div>
                  <button type="submit" class="btn btn-success thick">Bezahlen</button>
            </form>   
        </div>
        <div class="col-1">

        </div>
        <div class="col-6">
            <div class="row mb-2">
                <div class="col">
                    <h3 class="thick">Im Warenkorb enthalten:</h3>
                </div>
            </div>
            @foreach($products as $product)
            <div class="row border-bottom border-secondary pb-3 ml-3 pt-3">
                <div class="col-3 mx-auto my-auto">
                    <img style="width: 100px; height: 100px" class="mx-auto my-auto" src="{{ URL::to('storage/') . '/' .  $product['item']->title}}">
                </div>
                <div class="col-5">
                    <table>
                        <tr><th>{{$product['item']->name}}</th></tr>
                        <tr><td>Größe: {{$product['item']->size}}</td></tr>
                        <tr><td>Farbe: {{$product['item']->color}}</td></tr>
                        <tr><td class="number">Betrag: {{$product['price']}}€</td></tr>
                    </table>
                </div>
                <div class="col-1 my-auto mx-auto ">
                    <div class="center myCheckoutdiv  border border-secondary">
                        <h3 class="font-weight-bold">{{$product['quantity']}}</h3>
                    </div>
                </div>
            </div>
            @endforeach
            <div class="row mt-3 ml-3">
                <div class="col">
                    <table class="table">
                        <tr>
                            <td scope="col" class="border-0"><h4><b>Zwischensumme:</b></h4></td>
                            <td scope="col" class="number border-0"><h4 class="text-right"><b>{{$total_price}}€</b></h4></td>
                        </tr>
                        <tr>
                            <td scope="col" class="border-0 " ><h4><b>Verpackung & Versand:</b></h4></td>
                            <td scope="col" class="number border-0"><h4 class="text-right"><b>+{{$shipping_price}}€</b></h4></td>
                        </tr>
                        <tr>
                            <td scope="col" class="border-bottom border-secondary" ><h4><b>Gesamtpreis:</b></h4></td>
                            <td scope="col" class="number border-bottom border-secondary">
                                <h4 class="text-right">
                                    <b>{{$total_price_w_shipping}}€</b>
                                </h4>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection



@section('scripts')
<script>
(function(){
// Create a Stripe client.
var stripe = Stripe('pk_test_VYyfLBGVFxAqkInMeI4kQcQ1');

// Create an instance of Elements.
var elements = stripe.elements();

// Custom styling can be passed to options when creating an Element.
// (Note that this demo uses a wider set of styles than the guide below.)
var style = {
  base: {
    color: '#32325d',
    lineHeight: '18px',
    fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
    fontSmoothing: 'antialiased',
    fontSize: '16px',
    '::placeholder': {
      color: '#aab7c4'
    }
  },
  invalid: {
    color: '#fa755a',
    iconColor: '#fa755a'
  }
};

// Create an instance of the card Element.
var card = elements.create('card', {
    style: style,
    hidePostalCode: true
    });

// Add an instance of the card Element into the `card-element` <div>.
card.mount('#card-element');

// Handle real-time validation errors from the card Element.
card.addEventListener('change', function(event) {
  var displayError = document.getElementById('card-errors');
  if (event.error) {
    displayError.textContent = event.error.message;
  } else {
    displayError.textContent = '';
  }
});

// Handle form submission.
var form = document.getElementById('payment-form');
form.addEventListener('submit', function(event) {
  event.preventDefault();
  
var options = {
    name: document.getElementById('name_on_card').value,
    address_line1: document.getElementById('adress').value,
    address_city: document.getElementById('city').value,
    address_zip: document.getElementById('plz').value
}

  stripe.createToken(card, options).then(function(result) {
    if (result.error) {
      // Inform the user if there was an error.
      var errorElement = document.getElementById('card-errors');
      errorElement.textContent = result.error.message;
    } else {
      // Send the token to your server.
      stripeTokenHandler(result.token);
    }
  });
});

function stripeTokenHandler(token) {
  // Insert the token ID into the form so it gets submitted to the server
  var form = document.getElementById('payment-form');
  var hiddenInput = document.createElement('input');
  hiddenInput.setAttribute('type', 'hidden');
  hiddenInput.setAttribute('name', 'stripeToken');
  hiddenInput.setAttribute('value', token.id);
  form.appendChild(hiddenInput);

  // Submit the form
  form.submit();
}


})();
</script>
@endsection