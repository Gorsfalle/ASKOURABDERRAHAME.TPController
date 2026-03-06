<!DOCTYPE html>
<html>

<head>

<title>Catalogue PC</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-dark bg-dark">
<div class="container-fluid">
<a class="navbar-brand">TP Laravel</a>
</div>
</nav>


<div class="container-fluid">

<div class="row">

<div class="col-2 bg-light vh-100 p-3">

<h4>Menu</h4>

<ul class="nav flex-column">

<li class="nav-item">
<a class="nav-link" href="{{route('home')}}">Accueil</a>
</li>

<li class="nav-item">
<a class="nav-link" href="{{route('products.index')}}">Products</a>
</li>

<li class="nav-item">
<a class="nav-link" href="{{route('about')}}">A propos</a>
</li>

<li class="nav-item">
<a class="nav-link" href="{{route('contact')}}">Contact</a>
</li>

</ul>

</div>


<div class="col-10 p-4">

@yield('content')

</div>

</div>

</div>

</body>
</html>