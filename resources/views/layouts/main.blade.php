<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'PC build planner') | BuildForge</title>

    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
  </head>
  <body>
    <!-- navbar -->
    <nav class="navbar navbar-expand-md navbar-dark">
      <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
          <span class="brand-mark" aria-hidden="true"></span>BuildForge
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#main-nav" aria-controls="main-nav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="main-nav">
          <ul class="navbar-nav ml-auto">
            <li class="nav-item {{ request()->routeIs('components.*') ? 'active' : '' }}"><a href="{{ route('components.index') }}" class="nav-link">Catalogue</a></li>
            <li class="nav-item"><a href="#" class="nav-link">New build</a></li>
            <li class="nav-item"><a href="#" class="nav-link">Saved builds</a></li>
          </ul>
        </div>
      </div>
    </nav>

    <main class="container py-5">
      {{-- feedback after a form is submitted --}}
      @if (session('message'))
        <div class="alert alert-success" role="alert">{{ session('message') }}</div>
      @endif

      @if (session('error'))
        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
      @endif

      {{-- content --}}
      @yield('content')
    </main>

    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/popper.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
  </body>
</html>
