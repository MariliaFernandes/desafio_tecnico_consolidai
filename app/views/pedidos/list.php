<?php
ob_start();
?>
<div class="container py-4">
  <!-- Cabeçalho -->
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="text-primary">Pedidos</h3>
    <a class="btn btn-primary btn-lg" href="desafio_php/public/index.php?r=pedidos.form">
      <i class="bi bi-plus-lg"></i> Novo Pedido
    </a>
  </div>

  <!-- Filtros -->
  <div class="row mb-4">
    <div class="col-md-4">
      <select id="filterCliente" class="form-select form-select-lg">
        <option value="">Todos os clientes</option>
      </select>
    </div>
    <div class="col-md-4">
      <select id="filterStatus" class="form-select form-select-lg">
        <option value="">Todos status</option>
        <option value="ativo">Ativo</option>
        <option value="inativo">Inativo</option>
      </select>
    </div>
  </div>

  <!-- Tabela -->
  <div id="table-container" class="table-responsive shadow-sm rounded"></div>

  <!-- Paginação -->
  <nav>
    <ul id="pagination" class="pagination justify-content-center mt-3"></ul>
  </nav>
</div>

<script>
function loadClientesDropdown(){
  $.getJSON('desafio_tecnico_consolidai/public/index.php?r=ajax.clientes.all', function(res){
    let opt = '<option value="">Todos os clientes</option>';
    res.forEach(c=> opt += `<option value="${c.id}">${c.nome}</option>`);
    $('#filterCliente').html(opt);
  });
}

function loadPedidos(page=1){
  const cliente = $('#filterCliente').val();
  const status = $('#filterStatus').val();
  $.getJSON('desafio_tecnico_consolidai/public/index.php?r=ajax.pedidos.list',{page,cliente,status}, function(res){
    let html = `
      <table class="table table-hover align-middle">
        <thead class="table-primary">
          <tr>
            <th>ID</th><th>Cliente</th><th>Total</th><th>Data</th><th>Status</th><th>Ações</th>
          </tr>
        </thead>
        <tbody>
    `;
    res.data.forEach(p=>{
      html += `
        <tr>
          <td>${p.id}</td>
          <td>${p.cliente_nome}</td>
          <td>R$ ${parseFloat(p.total||0).toFixed(2)}</td>
          <td>${p.data_pedido}</td>
          <td><span class="badge ${p.status==='ativo'?'bg-success':'bg-secondary'}">${p.status}</span></td>
          <td>
            <a href="desafio_tecnico_consolidai/public/index.php?r=pedidos.form&id=${p.id}" class="btn btn-sm btn-outline-secondary me-1">
              <i class="bi bi-pencil"></i> Editar
            </a>
            <button onclick="deletePedido(${p.id})" class="btn btn-sm btn-outline-danger">
              <i class="bi bi-trash"></i> Excluir
            </button>
          </td>
        </tr>
      `;
    });
    html += '</tbody></table>';
    $('#table-container').html(html);

    // Paginação
    const total = res.total; const limit = res.limit; const pages = Math.ceil(total/limit);
    let pagHtml = '';
    for(let i=1;i<=pages;i++){
      pagHtml += `<li class="page-item ${i===res.page?'active':''}">
        <a class="page-link" href="#" onclick="loadPedidos(${i});return false;">${i}</a>
      </li>`;
    }
    $('#pagination').html(pagHtml);
  });
}

function deletePedido(id){
  if(!confirm('Confirma exclusão (soft delete)?')) return;
  $.post('desafio_tecnico_consolidai/public/index.php?r=ajax.pedidos.delete',{id}, function(){ loadPedidos(); }, 'json');
}

$(function(){ 
  loadClientesDropdown(); 
  loadPedidos(); 
  $('#filterCliente,#filterStatus').on('change', ()=> loadPedidos(1)); 
});
</script>

<style>
/* Fundo leve */
body {
  background: #f0f4ff;
}

/* Título */
h3 {
  font-weight: 600;
}

/* Tabela estilizada */
.table {
  border-radius: 10px;
  overflow: hidden;
  background-color: #fff;
}

.table thead th {
  font-weight: 600;
  color: #fff;
  background: linear-gradient(45deg, #1e90ff, #4da6ff);
}

.table tbody tr:hover {
  background-color: rgba(30, 144, 255, 0.1);
  transition: 0.3s;
}

/* Selects */
.form-select {
  border-radius: 10px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
  transition: all 0.3s;
}

.form-select:focus {
  border-color: #1e90ff;
  box-shadow: 0 0 5px rgba(30, 144, 255, 0.5);
}

/* Botões */
.btn-primary {
  background: linear-gradient(45deg, #1e90ff, #4da6ff);
  border: none;
  transition: all 0.3s;
}

.btn-primary:hover {
  background: linear-gradient(45deg, #4da6ff, #1e90ff);
}

.btn-outline-secondary, .btn-outline-danger {
  border-radius: 8px;
}

.btn-outline-secondary:hover, .btn-outline-danger:hover {
  color: #fff;
}

.badge {
  font-size: 0.9em;
  padding: 0.4em 0.7em;
}
</style>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
?>
