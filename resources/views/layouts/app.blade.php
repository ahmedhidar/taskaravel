<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Taskaravel') }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/css/intlTelInput.css" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
  <div class="container">
    <a class="navbar-brand" href="#">Taskaravel</a>
    @auth
      <form method="POST" action="{{ route('logout') }}" id="logoutForm">
        @csrf
        <button type="submit" class="btn btn-outline-danger">Logout</button>
      </form>
    @endauth
  </div>
</nav>

<div class="container">
    @yield('content')
</div>

<script>
  // For CSRF protection in Fetch requests
  const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
</script>

@yield('scripts')

</body>
</html>
