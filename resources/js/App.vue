<template>
  <nav class="navbar navbar-expand-lg bg-white border-bottom">
    <div class="container">
      <a class="navbar-brand fw-bold" href="/">Manajamen Toko</a>
      <div class="ms-auto" v-if="isAuthed">
        <span class="me-3 text-muted">{{ email }}</span>
        <button class="btn btn-outline-danger btn-sm" @click="logout">Logout</button>
      </div>
    </div>
  </nav>
  <div class="container py-4">
    <router-view />
  </div>
  <div class="text-center text-muted small mb-3">&nbsp;</div>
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
.pointer{cursor:pointer}
.hidden{display:none}
</style>

