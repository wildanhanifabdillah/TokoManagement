<template>
  <ul class="nav nav-tabs mb-3">
    <li class="nav-item"><a class="nav-link" :class="{active: tab==='products'}" @click="tab='products'">Products</a></li>
    <li class="nav-item"><a class="nav-link" :class="{active: tab==='customers'}" @click="tab='customers'">Customers</a></li>
    <li class="nav-item"><a class="nav-link" :class="{active: tab==='orders'}" @click="tab='orders'">Orders</a></li>
  </ul>

  <!-- PRODUCTS -->
  <div v-show="tab==='products'">
    <div class="row">
      <div class="col-md-4">
        <div class="card mb-3">
          <div class="card-body">
            <h6 class="mb-3">Create / Update Product</h6>
            <div class="mb-2"><input v-model="pForm.name" class="form-control" placeholder="Name"></div>
            <div class="mb-2"><input v-model.number="pForm.price" class="form-control" placeholder="Price (int)"></div>
            <div class="mb-2"><input v-model.number="pForm.stock" class="form-control" placeholder="Stock (int)"></div>
            <div class="d-grid gap-2">
              <button class="btn btn-primary" @click="saveProduct">Save</button>
              <button class="btn btn-secondary" @click="resetProductForm">Reset</button>
            </div>
            <div class="small text-danger mt-2">{{ pMsg }}</div>
          </div>
        </div>
      </div>
      <div class="col-md-8">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <h6 class="mb-0">Products</h6>
              <button class="btn btn-sm btn-outline-primary" @click="loadProducts">Refresh</button>
            </div>
            <table class="table table-sm align-middle">
              <thead><tr><th>ID</th><th>Name</th><th>Price</th><th>Stock</th><th></th></tr></thead>
              <tbody>
                <tr v-for="p in products" :key="p.id">
                  <td>{{ p.id }}</td>
                  <td>{{ p.name }}</td>
                  <td>{{ p.price }}</td>
                  <td>{{ p.stock }}</td>
                  <td>
                    <button class="btn btn-sm btn-outline-secondary" @click="editProduct(p)">Edit</button>
                    <button class="btn btn-sm btn-outline-danger" @click="delProduct(p.id)">Del</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- CUSTOMERS -->
  <div v-show="tab==='customers'">
    <div class="row">
      <div class="col-md-4">
        <div class="card mb-3">
          <div class="card-body">
            <h6 class="mb-3">Create / Update Customer</h6>
            <div class="mb-2"><input v-model="cForm.name" class="form-control" placeholder="Name"></div>
            <div class="mb-2"><input v-model="cForm.phone" class="form-control" placeholder="Phone"></div>
            <div class="d-grid gap-2">
              <button class="btn btn-primary" @click="saveCustomer">Save</button>
              <button class="btn btn-secondary" @click="resetCustomerForm">Reset</button>
            </div>
            <div class="small text-danger mt-2">{{ cMsg }}</div>
          </div>
        </div>
      </div>
      <div class="col-md-8">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <h6 class="mb-0">Customers</h6>
              <button class="btn btn-sm btn-outline-primary" @click="loadCustomers">Refresh</button>
            </div>
            <table class="table table-sm align-middle">
              <thead><tr><th>ID</th><th>Name</th><th>Phone</th><th></th></tr></thead>
              <tbody>
                <tr v-for="c in customers" :key="c.id">
                  <td>{{ c.id }}</td>
                  <td>{{ c.name }}</td>
                  <td>{{ c.phone || '' }}</td>
                  <td>
                    <button class="btn btn-sm btn-outline-secondary" @click="editCustomer(c)">Edit</button>
                    <button class="btn btn-sm btn-outline-danger" @click="delCustomer(c.id)">Del</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ORDERS -->
  <div v-show="tab==='orders'">
    <div class="card">
      <div class="card-body">
        <h6 class="mb-3">Create Order</h6>
        <div class="row g-2 mb-2">
          <div class="col-md-3">
            <select v-model="oCustomer" class="form-select">
              <option :value="''">-- No Customer --</option>
              <option v-for="c in customers" :key="c.id" :value="c.id">{{ c.name }}</option>
            </select>
          </div>
          <div class="col-md-3">
            <select v-model.number="oProduct" class="form-select">
              <option v-for="p in products" :key="p.id" :value="p.id">{{ p.name }}</option>
            </select>
          </div>
          <div class="col-md-2">
            <input v-model.number="oQty" type="number" class="form-control" placeholder="Qty">
          </div>
          <div class="col-md-2">
            <button class="btn btn-primary w-100" @click="addItem">Add Item</button>
          </div>
          <div class="col-md-2">
            <button class="btn btn-success w-100" @click="saveOrder">Save Order</button>
          </div>
        </div>
        <table class="table table-sm">
          <thead><tr><th>Product</th><th>Qty</th><th></th></tr></thead>
          <tbody>
            <tr v-for="(it, idx) in basket" :key="idx">
              <td>{{ productName(it.product_id) }}</td>
              <td>{{ it.qty }}</td>
              <td><button class="btn btn-sm btn-outline-danger" @click="removeItem(idx)">x</button></td>
            </tr>
          </tbody>
        </table>
        <div class="small text-danger">{{ oMsg }}</div>
        <hr>
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h6 class="mb-0">Orders</h6>
          <button class="btn btn-sm btn-outline-primary" @click="loadOrders">Refresh</button>
        </div>
        <table class="table table-sm align-middle">
          <thead><tr><th>ID</th><th>Customer</th><th>Total</th><th>Status</th><th></th></tr></thead>
          <tbody>
            <tr v-for="o in orders" :key="o.id">
              <td>{{ o.id }}</td>
              <td>{{ o.customer?.name || '-' }}</td>
              <td>{{ o.total }}</td>
              <td>
                <select class="form-select form-select-sm" v-model="o.status" @change="updStatus(o.id, o.status)">
                  <option v-for="s in ['new','paid','cancelled']" :key="s" :value="s">{{ s }}</option>
                </select>
              </td>
              <td><button class="btn btn-sm btn-outline-danger" @click="delOrder(o.id)">Del</button></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { API } from '../http';

// Tabs
const tab = ref('products');

// Products
const products = ref([]);
const pForm = ref({ id: null, name: '', price: null, stock: null });
const pMsg = ref('');

async function loadProducts(){
  const res = await API.get('/products');
  products.value = res.data;
}
function editProduct(p){ pForm.value = { id: p.id, name: p.name, price: p.price, stock: p.stock }; }
function resetProductForm(){ pForm.value = { id: null, name: '', price: null, stock: null }; pMsg.value=''; }
async function saveProduct(){
  try{
    const d = { name: pForm.value.name, price: +pForm.value.price, stock: +pForm.value.stock };
    if (pForm.value.id) await API.put('/products/'+pForm.value.id, d); else await API.post('/products', d);
    resetProductForm(); await loadProducts();
  }catch(e){ pMsg.value = e?.response?.data?.message || 'Error'; }
}
async function delProduct(id){ if (confirm('Delete?')){ await API.delete('/products/'+id); await loadProducts(); } }

// Customers
const customers = ref([]);
const cForm = ref({ id: null, name: '', phone: '' });
const cMsg = ref('');
async function loadCustomers(){ const res = await API.get('/customers'); customers.value = res.data; }
function editCustomer(c){ cForm.value = { id: c.id, name: c.name, phone: c.phone || '' }; }
function resetCustomerForm(){ cForm.value = { id: null, name: '', phone: '' }; cMsg.value=''; }
async function saveCustomer(){
  try{
    const d = { name: cForm.value.name, phone: cForm.value.phone };
    if (cForm.value.id) await API.put('/customers/'+cForm.value.id, d); else await API.post('/customers', d);
    resetCustomerForm(); await loadCustomers();
  }catch(e){ cMsg.value = e?.response?.data?.message || 'Error'; }
}
async function delCustomer(id){ if (confirm('Delete?')){ await API.delete('/customers/'+id); await loadCustomers(); } }

// Orders
const orders = ref([]);
const basket = ref([]);
const oCustomer = ref('');
const oProduct = ref(null);
const oQty = ref(1);
const oMsg = ref('');

function productName(id){ return products.value.find(p => p.id === id)?.name || id; }
function addItem(){ if (!oProduct.value) return; basket.value.push({ product_id: +oProduct.value, qty: +oQty.value || 1 }); }
function removeItem(i){ basket.value.splice(i,1); }
async function saveOrder(){
  try{
    const payload = { customer_id: oCustomer.value || null, items: basket.value };
    const res = await API.post('/orders', payload);
    basket.value = []; oMsg.value = 'Saved: #'+res.data.id;
    await loadOrders(); await loadProducts();
  }catch(e){ oMsg.value = e?.response?.data?.message || 'Error'; }
}
async function loadOrders(){ const res = await API.get('/orders'); orders.value = res.data; }
async function updStatus(id, s){ await API.put('/orders/'+id, { status: s }); }
async function delOrder(id){ if (confirm('Delete?')){ await API.delete('/orders/'+id); await loadOrders(); } }

onMounted(async () => { await loadProducts(); await loadCustomers(); await loadOrders(); });
</script>

