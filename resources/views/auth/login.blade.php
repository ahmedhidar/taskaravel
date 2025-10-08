@extends('layouts.app')

@section('content')
<div class="card mx-auto" style="max-width: 500px;">
  <div class="card-body">
    <h3 class="text-center mb-3">Login</h3>
    <div id="login-alert" class="alert d-none"></div>

    <form id="loginForm">
      @csrf
      <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-success w-100">Login</button>
    </form>
  </div>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('loginForm').addEventListener('submit', async function(e) {
  e.preventDefault();

  const form = e.target;
  const formData = new FormData(form);

  const response = await fetch("{{ route('login') }}", {
    method: "POST",
    headers: { 'X-CSRF-TOKEN': csrfToken },
    body: formData
  });

  if (response.ok) {
    window.location.href = "{{ route('application.create') }}";
  } else {
    const alert = document.getElementById('login-alert');
    alert.className = 'alert alert-danger';
    alert.textContent = 'Invalid credentials.';
  }
});
</script>
@endsection
