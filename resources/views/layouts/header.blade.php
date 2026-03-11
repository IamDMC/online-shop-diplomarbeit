<div class="flex-center position-ref full-height background-header ">
    <!-- Dropdown Button top-left -->
    <div class="btn-group top-left-dropdown thick">
        <button type="button" class="btn  dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-user"></i>
            <b> Account</b></button>
        <div class="dropdown-menu">
            @if(Auth::check())
                 <a class="dropdown-item" href="{{route('user.myOrders')}}"><b>Meine Bestellungen</b></a>
                 <a class="dropdown-item" href="{{route('user.data')}}"><b>Meine Daten</b></a>
                 <a class="dropdown-item" href="{{route('user.sign_out')}}"><b>Abmelden</b></a>
            @else
                  <a class="dropdown-item" href="{{route('user.sign_in')}}"><b>Anmelden</b> </a>
                  <a class="dropdown-item" href="{{route('user.register')}}"><b>Registrieren</b></a>
                  <hr />               
                  <a class="dropdown-item" href="{{route('password.request')}}"><b>Passwort vergessen</b></a>
            @endif                                            
        </div>
    </div>
    <!-- Website name + link  -->
    <div class="content">
        <div class="header-logo">
            <a class="font"href="{{route('home')}}" >{{ config('app.name') }}</a>
        </div>
    </div>
</div>
<!-- horizontal menu list -->
<div class="header-links border-bottom">
    <div class="links">
        <a href="{{route('product.getcart')}}">            
            
                @if(Session::has('cart'))
                    <span class="badge badge-pill badge-success">
                    {{Session::get('cart')->total_quantity}}                
                    </span>
                    @endif
            <i class="fas fa-shopping-cart"></i> 
                Warenkorb
            </a>
        <a href="{{route('products.index')}}">Produkte</a>
        <a href="{{route('agb')}}">AGB</a>
        <a href="{{route('contact.index')}}">Kontakt</a>
        <a href="{{route('index.staff')}}">Lebenshilfe-Feldbach</a>
        <a href="{{route('index.shop')}}">Vorort erhältlich!</a>
    </div>
</div>
