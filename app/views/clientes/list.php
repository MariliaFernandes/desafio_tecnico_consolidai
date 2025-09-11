<?php
ob_start();
?>
<div class="container py-4">
  <!-- Cabeçalho -->
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="text-primary">Clientes</h3>
    <a class="btn btn-primary btn-lg" href="desafio_php/public/index.php?r=clientes.form">
      <i class="bi bi-plus-lg"></i> Novo Cliente
    </a>
  </div>

  <!-- Filtro -->
  <div class="row mb-4">
    <div class="col-md-6">
      <input id="filter" class="form-control form-control-lg" placeholder="Buscar por nome, email ou CPF">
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
function loadClientes(page=1){
  const filter = $('#filter').val();
  $.getJSON('desafio_tecnico_consolidai/public/index.php?r=ajax.clientes.list',{page,filter}, function(res){
    let html = `
      <table class="table table-striped table-hover align-middle">
        <thead class="table-primary">
          <tr>
            <th>ID</th><th>Nome</th><th>CPF</th><th>Email</th><th>Status</th><th>Ações</th>
          </tr>
        </thead>
        <tbody>
    `;
    res.data.forEach(c => {
      html += `
        <tr>
          <td>${c.id}</td>
          <td>${c.nome}</td>
          <td>${c.cpf}</td>
          <td>${c.email}</td>
          <td>
            <span class="badge ${c.status==='ativo'?'bg-success':'bg-secondary'}">${c.status}</span>
          </td>
          <td>
            <a href="desafio_tecnico_consolidai/public/index.php?r=clientes.form&id=${c.id}" class="btn btn-sm btn-outline-secondary me-1">
              <i class="bi bi-pencil"></i> Editar
            </a>
            <button onclick="deleteCliente(${c.id})" class="btn btn-sm btn-outline-danger">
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
        <a class="page-link" href="#" onclick="loadClientes(${i});return false;">${i}</a>
      </li>`;
    }
    $('#pagination').html(pagHtml);
  });
}

$('#filter').on('input', function(){ loadClientes(1); });

function deleteCliente(id){
  if(!confirm('Confirma exclusão (soft delete)?')) return;
  $.post('desafio_tecnico_consolidai/public/index.php?r=ajax.clientes.delete',{id}, function(){ loadClientes(); }, 'json');
}

$(function(){ loadClientes(); });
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

/* Inputs */
#filter {
  border-radius: 10px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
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
