<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="navbar-brand" href="{{ URL::route('start') }}">Lebenshilfe Feldbach - Webshop</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-lable="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mr-auto">

            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="{{ URL::route('articlesPage') }}" id="articlesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Artikel
                </a>
                <div class="dropdown-menu" aria-labelledby="articlesDropdown">
                    <a class="dropdown-item" href="{{ URL::route('articles.create') }}">Artikel neu anlegen</a>
                    <a class="dropdown-item" href="{{ URL::route('articlessearch') }}">Artikel suchen/bearbeiten</a>
                    <a class="dropdown-item" href="{{ URL::route('articles.index') }}">Artikelliste</a>                
                    <a class="dropdown-item" href="{{ URL::route('articlescategories') }}">Kategorien bearbeiten</a>
                </div>
            </li>
           
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="{{ URL::route('customersPage') }}" id="customersDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Kunden
                </a>
                <div class="dropdown-menu" aria-labelledby="customersDropdown">
                    <a class="dropdown-item" href="{{ URL::route('customers.create') }}">Kunden neu anlegen</a>
                    <a class="dropdown-item" href="{{ URL::route('customerssearch') }}">Kunden suchen/bearbeiten</a>
                    <a class="dropdown-item" href="{{ URL::route('customers.index') }}">Kundenliste</a>
                </div>
            </li>
            
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="{{ URL::route('ordersPage') }}" id="ordersDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Bestellungen
                </a>
                <div class="dropdown-menu" aria-labelledby="ordersDropdown">
                    <a class="dropdown-item" href="{{ URL::route('orderssearch') }}">Bestellung suchen/bearbeiten</a>
                    <a class="dropdown-item" href="{{ URL::route('orders.index') }}">Bestellungsliste</a>
                </div>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="{{ URL::route('contactsPage') }}" id="contactsDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Kontaktanfragen
                </a>
                <div class="dropdown-menu" aria-labelledby="contactsDropdown">
                    <a class="dropdown-item" href="{{ URL::route('contacts.index') }}">Liste</a>
                </div>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="{{ URL::route('myContentPage') }}" id="myContentDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Homepage-Inhalte
                </a>
                <div class="dropdown-menu" aria-labelledby="myContentDropdown">
                    <a class="dropdown-item" href="{{ URL::route('myContent.create') }}">Neuen Inhalt einfügen</a>
                    <a class="dropdown-item" href="{{ URL::route('myContent.index') }}">Inhalte administrieren</a>
                </div>
            </li>
            <div class="btn-group top-right-dropdown thick">
                <button type="button" class="btn  dropdown-toggle" data-toggle="dropdown" aria-haspopup="true"
                        aria-expanded="false"><i class="fas fa-user"></i><b>Konto</b></button>
                <div class="dropdown-menu">
                    @if(Auth::check())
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
        </ul>
    </div>
</nav>







