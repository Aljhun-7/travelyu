<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>TravElyu</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('js/script.js') }}">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

</head>
<body class="bg-custom">
<!--Navigation Bar-->
<nav class="navbar navbar-expand-lg bg-custom-red">
  <div class="container-fluid">
    <button class="navbar-toggler bg-custom-light custom-text" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo01" aria-controls="navbarTogglerDemo01" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarTogglerDemo01">
      <a class="navbar-brand p-md-3 mx-md-5" href="#"><img src="media/logo.png" class="logo" alt=""></a>
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        @auth
        <li class="nav-item">
          <a class="nav-link custom-text styled-button px-md-3 ms-md-3" aria-current="page" href="{{ url('index') }}">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link custom-text styled-button px-md-3 ms-md-3" href="/catalog">Catalog</a>
        </li>
        <li class="nav-item">
          <a class="nav-link custom-text styled-button px-md-3 ms-md-3" href="/booking">Book Now</a>
        </li>
        <li class="nav-item">
          <a class="nav-link custom-text styled-button px-md-3 ms-md-3" href="{{ route('profile.show') }}">Profile</a>

        @endauth

        @guest
            <li class="nav-item ms-lg-auto d-flex align-items-center">
                <a href="{{ route('show.login') }}" class="btn btn-outline-light px-3 ms-md-3">Login</a>
            </li>

            <li class="nav-item d-flex align-items-center">
                <a href="{{ route('show.register') }}" class="btn btn-warning px-3 ms-md-3 text-dark fw-semibold">Register</a>
            </li>
        @endguest

        @auth
        <li class="nav-item">
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn custom-text px-md-3 ms-md-3 nav-link styled-button">Logout</button>
            </form>
        </li>
        @endauth

      </ul>
    </div>
  </div>
</nav>

    {{ $slot }}

<div class="container mb-5">
    @yield('content')
</div>


<!--Footer-->
<div class="bg-custom-red">
  <footer class="py-2 ">
    <p class="text-center custom-text">&copy; 2024 Company, Inc</p>
  </footer>
</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function(){if(!window.chatbase||window.chatbase("getState")!=="initialized"){window.chatbase=(...arguments)=>{if(!window.chatbase.q){window.chatbase.q=[]}window.chatbase.q.push(arguments)};window.chatbase=new Proxy(window.chatbase,{get(target,prop){if(prop==="q"){return target.q}return(...args)=>target(prop,...args)}})}const onLoad=function(){const script=document.createElement("script");script.src="https://www.chatbase.co/embed.min.js";script.id="xWZtim3wpO9LSG2jgp33d";script.domain="www.chatbase.co";document.body.appendChild(script)};if(document.readyState==="complete"){onLoad()}else{window.addEventListener("load",onLoad)}})();
    </script>
</body>
</html>
