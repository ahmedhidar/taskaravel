@extends('layouts.app')

@section('content')
<div class="card mx-auto" style="max-width: 500px;">
  <div class="card-body">
    <h3 class="text-center mb-3">Register</h3>
    <div id="register-alert" class="alert d-none"></div>

    <form id="registerForm">
      @csrf
      <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary w-100">Register</button>
    </form>
  </div>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('registerForm').addEventListener('submit', async function(e) {
  e.preventDefault();

  const form = e.target;
  const formData = new FormData(form);

  const response = await fetch("{{ route('register') }}", {
    method: "POST",
    headers: { 'X-CSRF-TOKEN': csrfToken },
    body: formData
  });

  if (response.ok) {
    window.location.href = "{{ route('application.create') }}";
  } else {
    const data = await response.json();
    const errors = data.errors || {};
    let message = Object.values(errors).map(e => e[0]).join('<br>');
    const alert = document.getElementById('register-alert');
    alert.className = 'alert alert-danger';
    alert.innerHTML = message;
  }
});
</script>
@endsection
