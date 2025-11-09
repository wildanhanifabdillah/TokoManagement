<template>
  <div class="row justify-content-center">
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="mb-3">Login</h5>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input v-model.trim="email" type="email" class="form-control" placeholder="email"/>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input v-model.trim="password" type="password" class="form-control" placeholder="password"/>
          </div>
          <button class="btn btn-primary w-100" :disabled="loading" @click="login">
            <span v-if="loading" class="spinner-border spinner-border-sm me-2"></span>
            Login
          </button>
          <div v-if="msg" class="text-danger small mt-2">{{ msg }}</div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { API, setToken } from '../http';

const email = ref('admin@mail.com');
const password = ref('secret123');
const loading = ref(false);
const msg = ref('');

async function login(){
  msg.value=''; loading.value=true;
  try{
    const res = await API.post('/auth/login', { email: email.value, password: password.value });
    setToken(res.data.token);
    localStorage.setItem('email', email.value);
    window.location.replace('/');
  }catch(err){
    msg.value = err?.response?.data?.message || 'Login gagal';
  }finally{ loading.value=false; }
}
</script>

