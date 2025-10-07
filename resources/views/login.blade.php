@extends('layouts.app', ['title' => 'Login'])
@section('content')
<div class="row justify-content-center">
  <div class="col-md-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="mb-3">Login</h5>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input id="email" type="email" class="form-control" value="admin@mail.com">
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input id="password" type="password" class="form-control" value="secret123">
        </div>
        <button id="btnLogin" class="btn btn-primary w-100">Login</button>
        <div id="msg" class="text-danger small mt-2"></div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  document.getElementById('btnLogin').addEventListener('click', async () => {
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value.trim();
    document.getElementById('msg').innerText = '';
    try{
      const res = await axios.post('/api/auth/login', { email, password });
      setToken(res.data.token); localStorage.setItem('email', email);
      window.location = '/';
    }catch(err){
      document.getElementById('msg').innerText = err.response?.data?.message || 'Login gagal';
    }
  });
</script>
@endpush
