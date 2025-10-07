@extends('layouts.app', ['title' => 'Dashboard'])
@section('content')
<script>ensureAuth();</script>

<ul class="nav nav-tabs mb-3" id="tabs">
  <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#tab-products">Products</a></li>
  <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-customers">Customers</a></li>
  <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-orders">Orders</a></li>
</ul>

<div class="tab-content">
  {{-- PRODUCTS --}}
  <div class="tab-pane fade show active" id="tab-products">
    <div class="row">
      <div class="col-md-4">
        <div class="card mb-3">
          <div class="card-body">
            <h6 class="mb-3">Create / Update Product</h6>
            <input type="hidden" id="p_id">
            <div class="mb-2"><input id="p_name" class="form-control" placeholder="Name"></div>
            <div class="mb-2"><input id="p_price" class="form-control" placeholder="Price (int)"></div>
            <div class="mb-2"><input id="p_stock" class="form-control" placeholder="Stock (int)"></div>
            <div class="d-grid gap-2">
              <button class="btn btn-primary" onclick="saveProduct()">Save</button>
              <button class="btn btn-secondary" onclick="resetProductForm()">Reset</button>
            </div>
            <div id="p_msg" class="small text-danger mt-2"></div>
          </div>
        </div>
      </div>
      <div class="col-md-8">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <h6 class="mb-0">Products</h6>
              <button class="btn btn-sm btn-outline-primary" onclick="loadProducts()">Refresh</button>
            </div>
            <table class="table table-sm align-middle">
              <thead><tr><th>ID</th><th>Name</th><th>Price</th><th>Stock</th><th></th></tr></thead>
              <tbody id="p_tbody"></tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- CUSTOMERS --}}
  <div class="tab-pane fade" id="tab-customers">
    <div class="row">
      <div class="col-md-4">
        <div class="card mb-3">
          <div class="card-body">
            <h6 class="mb-3">Create / Update Customer</h6>
            <input type="hidden" id="c_id">
            <div class="mb-2"><input id="c_name" class="form-control" placeholder="Name"></div>
            <div class="mb-2"><input id="c_phone" class="form-control" placeholder="Phone"></div>
            <div class="d-grid gap-2">
              <button class="btn btn-primary" onclick="saveCustomer()">Save</button>
              <button class="btn btn-secondary" onclick="resetCustomerForm()">Reset</button>
            </div>
            <div id="c_msg" class="small text-danger mt-2"></div>
          </div>
        </div>
      </div>
      <div class="col-md-8">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <h6 class="mb-0">Customers</h6>
              <button class="btn btn-sm btn-outline-primary" onclick="loadCustomers()">Refresh</button>
            </div>
            <table class="table table-sm align-middle">
              <thead><tr><th>ID</th><th>Name</th><th>Phone</th><th></th></tr></thead>
              <tbody id="c_tbody"></tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- ORDERS --}}
  <div class="tab-pane fade" id="tab-orders">
    <div class="card">
      <div class="card-body">
        <h6 class="mb-3">Create Order</h6>
        <div class="row g-2 mb-2">
          <div class="col-md-3">
            <select id="o_customer" class="form-select">
              <option value="">-- No Customer --</option>
            </select>
          </div>
          <div class="col-md-3">
            <select id="o_product" class="form-select"></select>
          </div>
          <div class="col-md-2">
            <input id="o_qty" type="number" class="form-control" placeholder="Qty" value="1">
          </div>
          <div class="col-md-2">
            <button class="btn btn-primary w-100" onclick="addItem()">Add Item</button>
          </div>
          <div class="col-md-2">
            <button class="btn btn-success w-100" onclick="saveOrder()">Save Order</button>
          </div>
        </div>
        <table class="table table-sm">
          <thead><tr><th>Product</th><th>Qty</th><th></th></tr></thead>
          <tbody id="o_items"></tbody>
        </table>
        <div id="o_msg" class="small text-danger"></div>
        <hr>
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h6 class="mb-0">Orders</h6>
          <button class="btn btn-sm btn-outline-primary" onclick="loadOrders()">Refresh</button>
        </div>
        <table class="table table-sm align-middle">
          <thead><tr><th>ID</th><th>Customer</th><th>Total</th><th>Status</th><th></th></tr></thead>
          <tbody id="o_tbody"></tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // ===== PRODUCTS =====
  async function loadProducts(){
    const res = await API.get('/products');
    const tbody = document.getElementById('p_tbody');
    const sel = document.getElementById('o_product');
    tbody.innerHTML=''; sel.innerHTML='';
    res.data.forEach(p=>{
      tbody.insertAdjacentHTML('beforeend',
        `<tr>
          <td>${p.id}</td><td>${p.name}</td><td>${p.price}</td><td>${p.stock}</td>
          <td>
            <button class="btn btn-sm btn-outline-secondary" onclick='editProduct(${JSON.stringify(p)})'>Edit</button>
            <button class="btn btn-sm btn-outline-danger" onclick='delProduct(${p.id})'>Del</button>
          </td>
        </tr>`);
      sel.insertAdjacentHTML('beforeend', `<option value="${p.id}">${p.name}</option>`);
    });
  }
  function editProduct(p){
    p_id.value=p.id; p_name.value=p.name; p_price.value=p.price; p_stock.value=p.stock;
  }
  function resetProductForm(){ p_id.value=''; p_name.value=''; p_price.value=''; p_stock.value=''; p_msg.innerText=''; }
  async function saveProduct(){
    try{
      const data={name:p_name.value, price:+p_price.value, stock:+p_stock.value};
      if(p_id.value) await API.put('/products/'+p_id.value, data); else await API.post('/products', data);
      resetProductForm(); loadProducts();
    }catch(e){ p_msg.innerText = e.response?.data?.message || 'Error'; }
  }
  async function delProduct(id){ if(confirm('Delete?')){ await API.delete('/products/'+id); loadProducts(); } }

  // ===== CUSTOMERS =====
  async function loadCustomers(){
    const res = await API.get('/customers');
    const tbody = document.getElementById('c_tbody');
    const sel = document.getElementById('o_customer');
    tbody.innerHTML=''; sel.innerHTML='<option value="">-- No Customer --</option>';
    res.data.forEach(c=>{
      tbody.insertAdjacentHTML('beforeend',
        `<tr>
          <td>${c.id}</td><td>${c.name}</td><td>${c.phone??''}</td>
          <td>
            <button class="btn btn-sm btn-outline-secondary" onclick='editCustomer(${JSON.stringify(c)})'>Edit</button>
            <button class="btn btn-sm btn-outline-danger" onclick='delCustomer(${c.id})'>Del</button>
          </td>
        </tr>`);
      sel.insertAdjacentHTML('beforeend', `<option value="${c.id}">${c.name}</option>`);
    });
  }
  function editCustomer(c){ c_id.value=c.id; c_name.value=c.name; c_phone.value=c.phone||''; }
  function resetCustomerForm(){ c_id.value=''; c_name.value=''; c_phone.value=''; c_msg.innerText=''; }
  async function saveCustomer(){
    try{
      const data={name:c_name.value, phone:c_phone.value};
      if(c_id.value) await API.put('/customers/'+c_id.value, data); else await API.post('/customers', data);
      resetCustomerForm(); loadCustomers();
    }catch(e){ c_msg.innerText = e.response?.data?.message || 'Error'; }
  }
  async function delCustomer(id){ if(confirm('Delete?')){ await API.delete('/customers/'+id); loadCustomers(); } }

  // ===== ORDERS =====
  const basket=[];
  function addItem(){
    const pid = +o_product.value; const qty = +o_qty.value||1;
    const pname = o_product.options[o_product.selectedIndex]?.text || pid;
    if(!pid) return;
    basket.push({product_id:pid, qty});
    o_items.insertAdjacentHTML('beforeend',
      `<tr><td>${pname}</td><td>${qty}</td>
        <td><button class="btn btn-sm btn-outline-danger" onclick="removeItem(${basket.length-1}, this)">x</button></td></tr>`);
  }
  function removeItem(i, el){ basket.splice(i,1); el.closest('tr').remove(); }
  async function saveOrder(){
    try{
      const payload={ customer_id: o_customer.value || null, items: basket };
      const res = await API.post('/orders', payload);
      o_items.innerHTML=''; basket.length=0; o_msg.innerText='Saved: #'+res.data.id;
      loadOrders(); loadProducts(); // stok berkurang
    }catch(e){ o_msg.innerText = e.response?.data?.message || 'Error'; }
  }
  async function loadOrders(){
    const res = await API.get('/orders');
    const tbody = document.getElementById('o_tbody'); tbody.innerHTML='';
    res.data.forEach(o=>{
      tbody.insertAdjacentHTML('beforeend',
        `<tr>
          <td>${o.id}</td>
          <td>${o.customer?.name || '-'}</td>
          <td>${o.total}</td>
          <td>
            <select class="form-select form-select-sm" onchange="updStatus(${o.id}, this.value)">
              ${['new','paid','cancelled'].map(s=>`<option ${s===o.status?'selected':''}>${s}</option>`).join('')}
            </select>
          </td>
          <td><button class="btn btn-sm btn-outline-danger" onclick="delOrder(${o.id})">Del</button></td>
        </tr>`);
    });
  }
  async function updStatus(id, s){ await API.put('/orders/'+id, {status:s}); }
  async function delOrder(id){ if(confirm('Delete?')){ await API.delete('/orders/'+id); loadOrders(); } }

  // boot
  (async function init(){
    await loadProducts();
    await loadCustomers();
    await loadOrders();
  })();
</script>
@endpush
