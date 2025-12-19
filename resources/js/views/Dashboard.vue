
<template>
  <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
      <h4 class="fw-semibold mb-0">Manajemen Toko</h4>
      <div class="text-muted small">Products - Categories - Suppliers - Customers - Orders</div>
    </div>
  </div>

  <ul class="nav nav-pills nav-fill gap-2 mb-3">
    <li class="nav-item"><button class="nav-link" :class="{active: tab==='products'}" @click="tab='products'">Products</button></li>
    <li class="nav-item"><button class="nav-link" :class="{active: tab==='categories'}" @click="tab='categories'">Categories</button></li>
    <li class="nav-item"><button class="nav-link" :class="{active: tab==='suppliers'}" @click="tab='suppliers'">Suppliers</button></li>
    <li class="nav-item"><button class="nav-link" :class="{active: tab==='customers'}" @click="tab='customers'">Customers</button></li>
    <li class="nav-item"><button class="nav-link" :class="{active: tab==='orders'}" @click="tab='orders'">Orders</button></li>
  </ul>
  <!-- PRODUCTS -->
  <div v-show="tab==='products'">
    <div class="card shadow-sm mb-3">
      <div class="card-body">
        <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
          <h6 class="mb-0">Products</h6>
          <button class="btn btn-primary btn-sm" @click="openProductModal()">Add Product</button>
          <div class="badge text-bg-light border">Total: {{ pMeta?.total || products.length }}</div>
        </div>
        <div class="bg-light border rounded-3 p-2 mb-3 d-flex flex-wrap gap-2 align-items-center">
          <span class="fw-semibold small text-secondary">Filters</span>
          <input v-model="pQuery.search" @keyup.enter="loadProducts" class="form-control form-control-sm w-auto" placeholder="Search name">
          <select v-model="pQuery.category_id" class="form-select form-select-sm w-auto">
            <option value="">All Categories</option>
            <option v-for="c in categoryOptions" :key="c.id" :value="c.id">{{ c.name }}</option>
          </select>
          <select v-model="pQuery.supplier_id" class="form-select form-select-sm w-auto">
            <option value="">All Suppliers</option>
            <option v-for="s in supplierOptions" :key="s.id" :value="s.id">{{ s.name }}</option>
          </select>
          <select v-model.number="pQuery.perPage" class="form-select form-select-sm w-auto">
            <option :value="5">5</option>
            <option :value="10">10</option>
            <option :value="25">25</option>
          </select>
          <select v-model="pQuery.sortBy" class="form-select form-select-sm w-auto">
            <option value="created_at">Newest</option>
            <option value="name">Name</option>
            <option value="price">Price</option>
          </select>
          <select v-model="pQuery.sortDir" class="form-select form-select-sm w-auto">
            <option value="desc">Desc</option>
            <option value="asc">Asc</option>
          </select>
          <button class="btn btn-sm btn-primary" @click="applyProductFilters">Apply</button>
          <button class="btn btn-sm btn-outline-secondary" @click="resetProductFilters">Reset</button>
        </div>

        <div class="table-responsive">
          <table class="table table-hover align-middle table-sm">
            <thead class="table-light">
              <tr><th style="width:60px">ID</th><th>Name</th><th class="text-end">Price</th><th class="text-end">Stock</th><th>Category</th><th>Supplier</th><th class="text-end" style="width:120px"></th></tr>
            </thead>
            <tbody>
              <tr v-if="!products.length"><td colspan="7" class="text-center text-muted">No data</td></tr>
              <tr v-for="p in products" :key="p.id">
                <td>{{ p.id }}</td>
                <td class="fw-semibold">{{ p.name }}</td>
                <td class="text-end">{{ p.price }}</td>
                <td class="text-end">{{ p.stock }}</td>
                <td><span class="badge rounded-pill text-bg-light border">{{ p.category?.name || '-' }}</span></td>
                <td><span class="badge rounded-pill text-bg-light border">{{ p.supplier?.name || '-' }}</span></td>
                <td class="text-end">
                  <div class="btn-group btn-group-sm">
                    <button class="btn btn-outline-secondary" @click="openProductModal(p)">Edit</button>
                    <button class="btn btn-outline-danger" @click="delProduct(p.id)">Del</button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="d-flex justify-content-between align-items-center">
          <div class="small text-muted" v-if="pMeta">Page {{ pMeta.current_page }} / {{ pMeta.last_page }} · Total {{ pMeta.total }}</div>
          <ul class="pagination pagination-sm mb-0">
            <li class="page-item" :class="{disabled: !pMeta || pMeta.current_page<=1}"><button class="page-link" @click="changeProductPage(-1)">Prev</button></li>
            <li class="page-item" :class="{disabled: !pMeta || pMeta.current_page>=pMeta.last_page}"><button class="page-link" @click="changeProductPage(1)">Next</button></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
  <!-- CATEGORIES -->
  <div v-show="tab==='categories'">
    <div class="card shadow-sm mb-3">
      <div class="card-body">
        <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
          <h6 class="mb-0">Categories</h6>
          <button class="btn btn-primary btn-sm" @click="openCategoryModal()">Add Category</button>
          <div class="badge text-bg-light border">Total: {{ catMeta?.total || categories.length }}</div>
        </div>
        <div class="bg-light border rounded-3 p-2 mb-3 d-flex flex-wrap gap-2 align-items-center">
          <span class="fw-semibold small text-secondary">Filters</span>
          <input v-model="catQuery.search" @keyup.enter="loadCategories" class="form-control form-control-sm w-auto" placeholder="Search">
          <select v-model.number="catQuery.perPage" class="form-select form-select-sm w-auto">
            <option :value="5">5</option>
            <option :value="10">10</option>
            <option :value="25">25</option>
          </select>
          <select v-model="catQuery.sortBy" class="form-select form-select-sm w-auto">
            <option value="created_at">Newest</option>
            <option value="name">Name</option>
          </select>
          <select v-model="catQuery.sortDir" class="form-select form-select-sm w-auto">
            <option value="desc">Desc</option>
            <option value="asc">Asc</option>
          </select>
          <button class="btn btn-sm btn-primary" @click="applyCategoryFilters">Apply</button>
          <button class="btn btn-sm btn-outline-secondary" @click="resetCategoryFilters">Reset</button>
        </div>
        <div class="table-responsive">
          <table class="table table-hover align-middle table-sm">
            <thead class="table-light"><tr><th style="width:60px">ID</th><th>Name</th><th>Description</th><th class="text-end" style="width:120px"></th></tr></thead>
            <tbody>
              <tr v-if="!categories.length"><td colspan="4" class="text-center text-muted">No data</td></tr>
              <tr v-for="c in categories" :key="c.id">
                <td>{{ c.id }}</td>
                <td class="fw-semibold">{{ c.name }}</td>
                <td>{{ c.description || '' }}</td>
                <td class="text-end">
                  <div class="btn-group btn-group-sm">
                    <button class="btn btn-outline-secondary" @click="openCategoryModal(c)">Edit</button>
                    <button class="btn btn-outline-danger" @click="delCategory(c.id)">Del</button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="d-flex justify-content-between align-items-center">
          <div class="small text-muted" v-if="catMeta">Page {{ catMeta.current_page }} / {{ catMeta.last_page }} · Total {{ catMeta.total }}</div>
          <ul class="pagination pagination-sm mb-0">
            <li class="page-item" :class="{disabled: !catMeta || catMeta.current_page<=1}"><button class="page-link" @click="changeCategoryPage(-1)">Prev</button></li>
            <li class="page-item" :class="{disabled: !catMeta || catMeta.current_page>=catMeta.last_page}"><button class="page-link" @click="changeCategoryPage(1)">Next</button></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
  <!-- SUPPLIERS -->
  <div v-show="tab==='suppliers'">
    <div class="card shadow-sm mb-3">
      <div class="card-body">
        <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
          <h6 class="mb-0">Suppliers</h6>
          <button class="btn btn-primary btn-sm" @click="openSupplierModal()">Add Supplier</button>
          <div class="badge text-bg-light border">Total: {{ sMeta?.total || suppliers.length }}</div>
        </div>
        <div class="bg-light border rounded-3 p-2 mb-3 d-flex flex-wrap gap-2 align-items-center">
          <span class="fw-semibold small text-secondary">Filters</span>
          <input v-model="sQuery.search" @keyup.enter="loadSuppliers" class="form-control form-control-sm w-auto" placeholder="Search">
          <select v-model.number="sQuery.perPage" class="form-select form-select-sm w-auto">
            <option :value="5">5</option>
            <option :value="10">10</option>
            <option :value="25">25</option>
          </select>
          <select v-model="sQuery.sortBy" class="form-select form-select-sm w-auto">
            <option value="created_at">Newest</option>
            <option value="name">Name</option>
          </select>
          <select v-model="sQuery.sortDir" class="form-select form-select-sm w-auto">
            <option value="desc">Desc</option>
            <option value="asc">Asc</option>
          </select>
          <button class="btn btn-sm btn-primary" @click="applySupplierFilters">Apply</button>
          <button class="btn btn-sm btn-outline-secondary" @click="resetSupplierFilters">Reset</button>
        </div>
        <div class="table-responsive">
          <table class="table table-hover align-middle table-sm">
            <thead class="table-light"><tr><th style="width:60px">ID</th><th>Name</th><th>Email</th><th>Phone</th><th class="text-end" style="width:120px"></th></tr></thead>
            <tbody>
              <tr v-if="!suppliers.length"><td colspan="5" class="text-center text-muted">No data</td></tr>
              <tr v-for="s in suppliers" :key="s.id">
                <td>{{ s.id }}</td>
                <td class="fw-semibold">{{ s.name }}</td>
                <td>{{ s.email || '' }}</td>
                <td>{{ s.phone || '' }}</td>
                <td class="text-end">
                  <div class="btn-group btn-group-sm">
                    <button class="btn btn-outline-secondary" @click="openSupplierModal(s)">Edit</button>
                    <button class="btn btn-outline-danger" @click="delSupplier(s.id)">Del</button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="d-flex justify-content-between align-items-center">
          <div class="small text-muted" v-if="sMeta">Page {{ sMeta.current_page }} / {{ sMeta.last_page }} · Total {{ sMeta.total }}</div>
          <ul class="pagination pagination-sm mb-0">
            <li class="page-item" :class="{disabled: !sMeta || sMeta.current_page<=1}"><button class="page-link" @click="changeSupplierPage(-1)">Prev</button></li>
            <li class="page-item" :class="{disabled: !sMeta || sMeta.current_page>=sMeta.last_page}"><button class="page-link" @click="changeSupplierPage(1)">Next</button></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
  <!-- CUSTOMERS -->
  <div v-show="tab==='customers'">
    <div class="card shadow-sm mb-3">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
          <div class="d-flex gap-2 align-items-center">
            <h6 class="mb-0">Customers</h6>
            <div class="badge text-bg-light border">Total: {{ customers.length }}</div>
          </div>
          <div class="d-flex gap-2">
            <button class="btn btn-primary btn-sm" @click="openCustomerModal()">Add Customer</button>
            <button class="btn btn-sm btn-outline-primary" @click="loadCustomers">Refresh</button>
          </div>
        </div>
        <div class="table-responsive">
          <table class="table table-hover align-middle table-sm">
            <thead class="table-light"><tr><th style="width:60px">ID</th><th>Name</th><th>Phone</th><th class="text-end" style="width:120px"></th></tr></thead>
            <tbody>
              <tr v-if="!customers.length"><td colspan="4" class="text-center text-muted">No data</td></tr>
              <tr v-for="c in customers" :key="c.id">
                <td>{{ c.id }}</td>
                <td class="fw-semibold">{{ c.name }}</td>
                <td>{{ c.phone || '' }}</td>
                <td class="text-end">
                  <div class="btn-group btn-group-sm">
                    <button class="btn btn-outline-secondary" @click="openCustomerModal(c)">Edit</button>
                    <button class="btn btn-outline-danger" @click="delCustomer(c.id)">Del</button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <!-- ORDERS -->
  <div v-show="tab==='orders'">
    <div class="card shadow-sm mb-3">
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
              <option v-for="p in productOptions" :key="p.id" :value="p.id">{{ p.name }}</option>
            </select>
          </div>
          <div class="col-md-2">
            <input v-model.number="oQty" type="number" min="1" class="form-control" placeholder="Qty">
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
        <div class="table-responsive">
          <table class="table table-hover align-middle table-sm">
            <thead class="table-light"><tr><th style="width:60px">ID</th><th>Customer</th><th class="text-end">Total</th><th>Status</th><th class="text-end" style="width:80px"></th></tr></thead>
            <tbody>
              <tr v-if="!orders.length"><td colspan="5" class="text-center text-muted">No data</td></tr>
              <tr v-for="o in orders" :key="o.id">
                <td>{{ o.id }}</td>
                <td>{{ o.customer?.name || '-' }}</td>
                <td class="text-end">{{ o.total }}</td>
                <td>
                  <select class="form-select form-select-sm" v-model="o.status" @change="updStatus(o.id, o.status)">
                    <option v-for="s in ['new','paid','cancelled']" :key="s" :value="s">{{ s }}</option>
                  </select>
                </td>
                <td class="text-end"><button class="btn btn-sm btn-outline-danger" @click="delOrder(o.id)">Del</button></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <!-- Custom Modals -->
  <div v-if="showProductModal" class="overlay">
    <div class="overlay-card">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="mb-0">{{ pForm.id ? 'Edit Product' : 'Add Product' }}</h5>
        <button class="btn btn-sm btn-outline-secondary" @click="closeProductModal">X</button>
      </div>
      <div class="mb-2"><input v-model="pForm.name" class="form-control" placeholder="Name"></div>
      <div class="mb-2"><input v-model.number="pForm.price" class="form-control" placeholder="Price (int)"></div>
      <div class="mb-2"><input v-model.number="pForm.stock" class="form-control" placeholder="Stock (int)"></div>
      <div class="mb-2">
        <select v-model="pForm.category_id" class="form-select">
          <option value="">-- Category --</option>
          <option v-for="c in categoryOptions" :key="c.id" :value="c.id">{{ c.name }}</option>
        </select>
      </div>
      <div class="mb-2">
        <select v-model="pForm.supplier_id" class="form-select">
          <option value="">-- Supplier --</option>
          <option v-for="s in supplierOptions" :key="s.id" :value="s.id">{{ s.name }}</option>
        </select>
      </div>
      <div class="small text-danger mb-2">{{ pMsg }}</div>
      <div class="d-flex gap-2 justify-content-end">
        <button class="btn btn-secondary" @click="closeProductModal">Cancel</button>
        <button class="btn btn-primary" @click="saveProduct">Save</button>
      </div>
    </div>
  </div>

  <div v-if="showCategoryModal" class="overlay">
    <div class="overlay-card">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="mb-0">{{ catForm.id ? 'Edit Category' : 'Add Category' }}</h5>
        <button class="btn btn-sm btn-outline-secondary" @click="closeCategoryModal">X</button>
      </div>
      <div class="mb-2"><input v-model="catForm.name" class="form-control" placeholder="Name"></div>
      <div class="mb-2"><input v-model="catForm.description" class="form-control" placeholder="Description"></div>
      <div class="small text-danger mb-2">{{ catMsg }}</div>
      <div class="d-flex gap-2 justify-content-end">
        <button class="btn btn-secondary" @click="closeCategoryModal">Cancel</button>
        <button class="btn btn-primary" @click="saveCategory">Save</button>
      </div>
    </div>
  </div>

  <div v-if="showSupplierModal" class="overlay">
    <div class="overlay-card">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="mb-0">{{ sForm.id ? 'Edit Supplier' : 'Add Supplier' }}</h5>
        <button class="btn btn-sm btn-outline-secondary" @click="closeSupplierModal">X</button>
      </div>
      <div class="mb-2"><input v-model="sForm.name" class="form-control" placeholder="Name"></div>
      <div class="mb-2"><input v-model="sForm.email" class="form-control" placeholder="Email"></div>
      <div class="mb-2"><input v-model="sForm.phone" class="form-control" placeholder="Phone"></div>
      <div class="mb-2"><input v-model="sForm.address" class="form-control" placeholder="Address"></div>
      <div class="mb-2"><input v-model="sForm.notes" class="form-control" placeholder="Notes"></div>
      <div class="small text-danger mb-2">{{ sMsg }}</div>
      <div class="d-flex gap-2 justify-content-end">
        <button class="btn btn-secondary" @click="closeSupplierModal">Cancel</button>
        <button class="btn btn-primary" @click="saveSupplier">Save</button>
      </div>
    </div>
  </div>

  <div v-if="showCustomerModal" class="overlay">
    <div class="overlay-card">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="mb-0">{{ cForm.id ? 'Edit Customer' : 'Add Customer' }}</h5>
        <button class="btn btn-sm btn-outline-secondary" @click="closeCustomerModal">X</button>
      </div>
      <div class="mb-2"><input v-model="cForm.name" class="form-control" placeholder="Name"></div>
      <div class="mb-2"><input v-model="cForm.phone" class="form-control" placeholder="Phone"></div>
      <div class="small text-danger mb-2">{{ cMsg }}</div>
      <div class="d-flex gap-2 justify-content-end">
        <button class="btn btn-secondary" @click="closeCustomerModal">Cancel</button>
        <button class="btn btn-primary" @click="saveCustomer">Save</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { API } from '../http';

const tab = ref('products');

function applyPagination(targetList, targetMeta, payload) {
  targetList.value = payload?.data ?? payload ?? [];
  targetMeta.value = payload?.meta ?? null;
}

// Modal visibility flags
const showProductModal = ref(false);
const showCategoryModal = ref(false);
const showSupplierModal = ref(false);
const showCustomerModal = ref(false);

// Products
const products = ref([]);
const productOptions = ref([]);
const pMeta = ref(null);
const pForm = ref({ id: null, name: '', price: null, stock: null, category_id: '', supplier_id: '' });
const pMsg = ref('');
const pQuery = ref({ search: '', page: 1, perPage: 10, sortBy: 'created_at', sortDir: 'desc', category_id: '', supplier_id: '' });

async function loadProducts(forOptions = false){
  const params = {
    search: pQuery.value.search || undefined,
    page: pQuery.value.page,
    per_page: pQuery.value.perPage,
    sort_by: pQuery.value.sortBy,
    sort_dir: pQuery.value.sortDir,
    category_id: pQuery.value.category_id || undefined,
    supplier_id: pQuery.value.supplier_id || undefined,
  };
  if (forOptions) { params.per_page = 100; params.page = 1; params.search = undefined; params.category_id = undefined; params.supplier_id = undefined; }
  const res = await API.get('/products', { params });
  if (forOptions) {
    productOptions.value = res.data?.data ?? res.data ?? [];
  } else {
    applyPagination(products, pMeta, res.data);
  }
}
function openProductModal(p = null){
  if (p) pForm.value = { id: p.id, name: p.name, price: p.price, stock: p.stock, category_id: p.category_id || '', supplier_id: p.supplier_id || '' };
  else resetProductForm();
  pMsg.value = '';
  showProductModal.value = true;
}
function closeProductModal(){ showProductModal.value = false; }
function resetProductForm(){ pForm.value = { id: null, name: '', price: null, stock: null, category_id: '', supplier_id: '' }; pMsg.value=''; }
async function saveProduct(){
  try{
    const d = { name: pForm.value.name, price: +pForm.value.price, stock: +pForm.value.stock, category_id: pForm.value.category_id || null, supplier_id: pForm.value.supplier_id || null };
    if (pForm.value.id) await API.put('/products/'+pForm.value.id, d); else await API.post('/products', d);
    resetProductForm(); showProductModal.value = false; await loadProducts(); await loadProducts(true);
  }catch(e){ pMsg.value = e?.response?.data?.message || 'Error'; }
}
async function delProduct(id){ if (confirm('Delete?')){ await API.delete('/products/'+id); await loadProducts(); await loadProducts(true); } }
function changeProductPage(delta){ if (!pMeta.value) return; const next = pMeta.value.current_page + delta; if (next<1 || next>pMeta.value.last_page) return; pQuery.value.page = next; loadProducts(); }
function applyProductFilters(){ pQuery.value.page = 1; loadProducts(); }
function resetProductFilters(){ pQuery.value = { search:'', page:1, perPage:10, sortBy:'created_at', sortDir:'desc', category_id:'', supplier_id:'' }; loadProducts(); }

// Categories
const categories = ref([]);
const categoryOptions = ref([]);
const catMeta = ref(null);
const catForm = ref({ id: null, name: '', description: '' });
const catMsg = ref('');
const catQuery = ref({ search: '', page: 1, perPage: 10, sortBy: 'created_at', sortDir: 'desc' });

async function loadCategories(forOptions = false){
  const params = {
    search: catQuery.value.search || undefined,
    page: catQuery.value.page,
    per_page: catQuery.value.perPage,
    sort_by: catQuery.value.sortBy,
    sort_dir: catQuery.value.sortDir,
  };
  if (forOptions) { params.per_page = 100; params.page = 1; params.search = undefined; }
  const res = await API.get('/categories', { params });
  if (forOptions) {
    categoryOptions.value = res.data?.data ?? res.data ?? [];
  } else {
    applyPagination(categories, catMeta, res.data);
    categoryOptions.value = res.data?.data ?? res.data ?? categoryOptions.value;
  }
}
function openCategoryModal(c = null){
  if (c) { catForm.value = { id: c.id, name: c.name, description: c.description || '' }; }
  else { resetCategoryForm(); }
  catMsg.value = '';
  showCategoryModal.value = true;
}
function closeCategoryModal(){ showCategoryModal.value = false; }
function resetCategoryForm(){ catForm.value = { id: null, name: '', description: '' }; catMsg.value=''; }
async function saveCategory(){
  try{
    const d = { name: catForm.value.name, description: catForm.value.description || null };
    if (catForm.value.id) await API.put('/categories/'+catForm.value.id, d); else await API.post('/categories', d);
    resetCategoryForm(); showCategoryModal.value = false; await loadCategories(); await loadCategories(true); await loadProducts(true);
  }catch(e){ catMsg.value = e?.response?.data?.message || 'Error'; }
}
async function delCategory(id){ if (confirm('Delete?')){ await API.delete('/categories/'+id); await loadCategories(); await loadCategories(true); await loadProducts(true); } }
function changeCategoryPage(delta){ if (!catMeta.value) return; const next = catMeta.value.current_page + delta; if (next<1 || next>catMeta.value.last_page) return; catQuery.value.page = next; loadCategories(); }
function applyCategoryFilters(){ catQuery.value.page = 1; loadCategories(); }
function resetCategoryFilters(){ catQuery.value = { search:'', page:1, perPage:10, sortBy:'created_at', sortDir:'desc' }; loadCategories(); }

// Suppliers
const suppliers = ref([]);
const supplierOptions = ref([]);
const sMeta = ref(null);
const sForm = ref({ id: null, name: '', email: '', phone: '', address: '', notes: '' });
const sMsg = ref('');
const sQuery = ref({ search: '', page: 1, perPage: 10, sortBy: 'created_at', sortDir: 'desc' });

async function loadSuppliers(forOptions = false){
  const params = {
    search: sQuery.value.search || undefined,
    page: sQuery.value.page,
    per_page: sQuery.value.perPage,
    sort_by: sQuery.value.sortBy,
    sort_dir: sQuery.value.sortDir,
  };
  if (forOptions) { params.per_page = 100; params.page = 1; params.search = undefined; }
  const res = await API.get('/suppliers', { params });
  if (forOptions) {
    supplierOptions.value = res.data?.data ?? res.data ?? [];
  } else {
    applyPagination(suppliers, sMeta, res.data);
    supplierOptions.value = res.data?.data ?? res.data ?? supplierOptions.value;
  }
}
function openSupplierModal(s = null){
  if (s) { sForm.value = { id: s.id, name: s.name, email: s.email || '', phone: s.phone || '', address: s.address || '', notes: s.notes || '' }; }
  else { resetSupplierForm(); }
  sMsg.value = '';
  showSupplierModal.value = true;
}
function closeSupplierModal(){ showSupplierModal.value = false; }
function resetSupplierForm(){ sForm.value = { id: null, name: '', email: '', phone: '', address: '', notes: '' }; sMsg.value=''; }
async function saveSupplier(){
  try{
    const d = { name: sForm.value.name, email: sForm.value.email || null, phone: sForm.value.phone || null, address: sForm.value.address || null, notes: sForm.value.notes || null };
    if (sForm.value.id) await API.put('/suppliers/'+sForm.value.id, d); else await API.post('/suppliers', d);
    resetSupplierForm(); showSupplierModal.value = false; await loadSuppliers(); await loadSuppliers(true); await loadProducts(true);
  }catch(e){ sMsg.value = e?.response?.data?.message || 'Error'; }
}
async function delSupplier(id){ if (confirm('Delete?')){ await API.delete('/suppliers/'+id); await loadSuppliers(); await loadSuppliers(true); await loadProducts(true); } }
function changeSupplierPage(delta){ if (!sMeta.value) return; const next = sMeta.value.current_page + delta; if (next<1 || next>sMeta.value.last_page) return; sQuery.value.page = next; loadSuppliers(); }
function applySupplierFilters(){ sQuery.value.page = 1; loadSuppliers(); }
function resetSupplierFilters(){ sQuery.value = { search:'', page:1, perPage:10, sortBy:'created_at', sortDir:'desc' }; loadSuppliers(); }

// Customers
const customers = ref([]);
const cForm = ref({ id: null, name: '', phone: '' });
const cMsg = ref('');

async function loadCustomers(){ const res = await API.get('/customers'); customers.value = res.data; }
function openCustomerModal(c = null){
  if (c) { cForm.value = { id: c.id, name: c.name, phone: c.phone || '' }; }
  else { resetCustomerForm(); }
  cMsg.value = '';
  showCustomerModal.value = true;
}
function closeCustomerModal(){ showCustomerModal.value = false; }
function resetCustomerForm(){ cForm.value = { id: null, name: '', phone: '' }; cMsg.value=''; }
async function saveCustomer(){
  try{
    const d = { name: cForm.value.name, phone: cForm.value.phone };
    if (cForm.value.id) await API.put('/customers/'+cForm.value.id, d); else await API.post('/customers', d);
    resetCustomerForm(); showCustomerModal.value = false; await loadCustomers();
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

function productName(id){ return productOptions.value.find(p => p.id === id)?.name || products.value.find(p => p.id === id)?.name || id; }
function addItem(){ if (!oProduct.value) return; basket.value.push({ product_id: +oProduct.value, qty: +oQty.value || 1 }); }
function removeItem(i){ basket.value.splice(i,1); }
async function saveOrder(){
  try{
    const payload = { customer_id: oCustomer.value || null, items: basket.value };
    const res = await API.post('/orders', payload);
    basket.value = []; oMsg.value = 'Saved: #'+res.data.id;
    await loadOrders(); await loadProducts(true);
  }catch(e){ oMsg.value = e?.response?.data?.message || 'Error'; }
}
async function loadOrders(){ const res = await API.get('/orders'); orders.value = res.data; }
async function updStatus(id, s){ await API.put('/orders/'+id, { status: s }); }
async function delOrder(id){ if (confirm('Delete?')){ await API.delete('/orders/'+id); await loadOrders(); } }

onMounted(async () => {
  await loadCategories(true);
  await loadSuppliers(true);
  await loadProducts(true);
  await loadProducts();
  await loadCategories();
  await loadSuppliers();
  await loadCustomers();
  await loadOrders();
});
</script>

<style scoped>
.overlay {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.35);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1055;
  padding: 1rem;
}
.overlay-card {
  background: #fff;
  border-radius: 12px;
  padding: 1rem;
  width: min(480px, 100%);
  box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}
</style>
