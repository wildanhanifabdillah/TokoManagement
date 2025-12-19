<template>
  <nav class="navbar navbar-expand-lg bg-white border-bottom shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold" href="/">Manajemen Toko</a>
      <div class="ms-auto d-flex align-items-center gap-2" v-if="isAuthed">
        <span class="badge bg-secondary-subtle text-secondary border">{{ email }}</span>
        <button class="btn btn-outline-danger btn-sm" @click="logout">Logout</button>
      </div>
    </div>
  </nav>
  <div class="container py-4">
    <router-view />
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { API } from './http';

const isAuthed = computed(() => !!localStorage.getItem('token'));
const email = computed(() => localStorage.getItem('email') || '');

async function logout(){
  try { await API.post('/auth/logout'); } catch(e) {}
  localStorage.clear();
  window.location.replace('/login');
}
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');
:global(body){
  font-family: 'Inter', system-ui, -apple-system, sans-serif;
  background-color: #f7f8fa;
}
.badge.bg-secondary-subtle {
  background: #eef1f4;
}
</style>
