<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title ?? 'KEPL UTS' }}</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>.pointer{cursor:pointer}.hidden{display:none}</style>

  {{-- GUARD: kalau belum punya token dan bukan di /login, redirect ke /login --}}
  <script>
    (function guard(){
      try{
        var path = location.pathname.replace(/\/+$/,'');
        if (path !== '/login' && !localStorage.getItem('token')) {
          location.replace('/login');
        }
      }catch(e){}
    })();
  </script>
</head>
<body class="bg-light">
  <nav class="navbar navbar-expand-lg bg-white border-bottom">
    <div class="container">
      <a class="navbar-brand fw-bold" href="/">Manajamen Toko</a>
      <div class="ms-auto">
        <span id="userEmail" class="me-3 text-muted"></span>
        <button id="btnLogout" class="btn btn-outline-danger btn-sm">Logout</button>
      </div>
    </div>
  </nav>

  <div class="container py-4">
    @yield('content')
  </div>

  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
  <script>
    // ==== AXIOS + TOKEN HANDLING ====
    const API = axios.create({ baseURL: '/api' });

    function applyTokenFromStorage(){
      const t = localStorage.getItem('token');
      if (t) API.defaults.headers.common['Authorization'] = 'Bearer ' + t;
    }
    applyTokenFromStorage();

    function setToken(t){
      localStorage.setItem('token', t);
      API.defaults.headers.common['Authorization'] = 'Bearer ' + t;
    }

    function ensureAuth(){
      const t = localStorage.getItem('token');
      if(!t){ location.replace('/login'); return; }
      applyTokenFromStorage();
      const em = localStorage.getItem('email') || '';
      const el = document.getElementById('userEmail');
      if (el) el.textContent = em;
    }

    // attach token on every request + handle 401
    API.interceptors.request.use(cfg => {
      const t = localStorage.getItem('token');
      if (t) cfg.headers['Authorization'] = 'Bearer ' + t;
      return cfg;
    });
    API.interceptors.response.use(
      res => res,
      err => {
        if (err.response && err.response.status === 401) {
          localStorage.removeItem('token'); localStorage.removeItem('email');
          location.replace('/login');
        }
        return Promise.reject(err);
      }
    );

    async function logout(){
      try { await API.post('/auth/logout'); } catch(e) {}
      localStorage.clear();
      location.replace('/login');
    }
    document.getElementById('btnLogout')?.addEventListener('click', logout);
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>
</html>
