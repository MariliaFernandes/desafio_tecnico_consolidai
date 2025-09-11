<?php 
$id = $_GET['id'] ?? null;
ob_start();
?>
<div class="container py-4">
  <h3 class="text-primary mb-4"><?= $id ? 'Editar Pedido' : 'Novo Pedido' ?></h3>

  <form id="pedidoForm" class="card p-4 shadow-sm rounded">
    <input type="hidden" id="id" value="<?= htmlspecialchars($id) ?>">

    <div class="mb-3">
      <label class="form-label">Cliente</label>
      <select id="cliente_id" class="form-select"></select>
    </div>

    <div class="mb-3">
      <label class="form-label">Produtos</label>
      <div id="produtosList" class="mb-2"></div>
      <button id="addProdutoBtn" class="btn btn-sm btn-outline-primary" type="button">
        <i class="bi bi-plus-circle"></i> Adicionar Produto
      </button>
    </div>

    <div class="mb-3">
      <label class="form-label">Status</label>
      <select id="status" class="form-select">
        <option value="ativo">Ativo</option>
        <option value="inativo">Inativo</option>
      </select>
    </div>

    <div class="mb-4">
      <strong>Total: R$ <span id="totalVal">0.00</span></strong>
    </div>

    <div class="d-flex gap-2">
      <button class="btn btn-primary" type="submit"><i class="bi bi-save"></i> Salvar Pedido</button>
      <a href="desafio_php/public/index.php?r=pedidos.list" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Voltar</a>
    </div>
  </form>
</div>

<!-- Modal de seleção de produto -->
<div class="modal fade" id="produtosModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Selecionar Produto</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">
        <input type="text" id="filtroProduto" class="form-control mb-3" placeholder="Buscar produto...">
        <div class="table-responsive">
          <table class="table table-hover align-middle" id="tabelaProdutos">
            <thead class="table-primary">
              <tr>
                <th>Nome</th>
                <th>Preço (R$)</th>
                <th>Estoque</th>
                <th>Ação</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
// Mesma lógica que você já tinha
let produtosCatalogo = [];
let itens = [];

function refreshProdutosList(){
  let html = '';
  itens.forEach((it, idx) => {
    html += `
      <div class="row mb-2 align-items-center">
        <div class="col-md-6">${it.nome}</div>
        <div class="col-md-2">
          <input type="number" min="1" value="${it.quantidade}" data-idx="${idx}" class="form-control qtdInput">
        </div>
        <div class="col-md-2">R$ ${parseFloat(it.preco_unitario).toFixed(2)}</div>
        <div class="col-md-2 text-end">
          <button class="btn btn-danger btn-sm removeItem" data-idx="${idx}"><i class="bi bi-x-circle"></i> Remover</button>
        </div>
      </div>`;
  });
  $('#produtosList').html(html);
  calcTotal();
}

function calcTotal(){
  const total = itens.reduce((s,i)=> s + (i.quantidade * parseFloat(i.preco_unitario)), 0);
  $('#totalVal').text(total.toFixed(2));
}

function renderModalProdutos(filtro = ''){
  let html = '';
  produtosCatalogo
    .filter(p => p.nome.toLowerCase().includes(filtro.toLowerCase()))
    .forEach(p => {
      html += `
        <tr>
          <td>${p.nome}</td>
          <td>${parseFloat(p.preco).toFixed(2)}</td>
          <td>${p.estoque}</td>
          <td>
            <button class="btn btn-sm btn-primary addProduto" data-id="${p.id}"><i class="bi bi-plus-circle"></i> Selecionar</button>
          </td>
        </tr>`;
    });
  $('#tabelaProdutos tbody').html(html);
}

$(function(){
  $.getJSON('desafio_tecnico_consolidai/public/index.php?r=ajax.produtos.all', function(res){
    produtosCatalogo = res;
    renderModalProdutos();
  });

  $.getJSON('desafio_tecnico_consolidai/public/index.php?r=ajax.clientes.all', function(res){
    let opt = '<option value="">-- selecione --</option>';
    res.forEach(c => opt += `<option value="${c.id}">${c.nome}</option>`);
    $('#cliente_id').html(opt);
  });

  $('#filtroProduto').on('input', function(){
    renderModalProdutos($(this).val());
  });

  $('#addProdutoBtn').on('click', function(){
    const modal = new bootstrap.Modal(document.getElementById('produtosModal'));
    modal.show();
  });

  $(document).on('click', '.addProduto', function(){
    const id = $(this).data('id');
    const p = produtosCatalogo.find(x => x.id == id);
    if(!p) return;
    itens.push({ produto_id: p.id, nome: p.nome, quantidade: 1, preco_unitario: p.preco });
    refreshProdutosList();
    bootstrap.Modal.getInstance(document.getElementById('produtosModal')).hide();
  });

  $(document).on('change', '.qtdInput', function(){
    const idx = $(this).data('idx');
    itens[idx].quantidade = parseInt($(this).val());
    calcTotal();
  });

  $(document).on('click', '.removeItem', function(){
    itens.splice($(this).data('idx'), 1);
    refreshProdutosList();
  });

  const id = $('#id').val();
  if(id){
    $.getJSON('desafio_tecnico_consolidai/public/index.php?r=ajax.pedidos.get',{id}, function(res){
      $('#cliente_id').val(res.cliente_id);
      $('#status').val(res.status);
      itens = (res.produtos||[]).map(p => ({
        produto_id: p.produto_id,
        nome: p.nome,
        quantidade: p.quantidade,
        preco_unitario: p.preco_unitario
      }));
      refreshProdutosList();
    });
  }

  $('#pedidoForm').on('submit', function(e){
    e.preventDefault();
    if(!$('#cliente_id').val()){ alert('Selecione um cliente'); return; }
    if(itens.length === 0){ alert('Adicione ao menos um produto'); return; }

    const produtos = itens.map(it => ({
      produto_id: it.produto_id,
      quantidade: it.quantidade,
      preco_unitario: it.preco_unitario
    }));

    $.ajax({
      url: 'desafio_tecnico_consolidai/public/index.php?r=ajax.pedidos.save',
      type: 'POST',
      data: JSON.stringify({
        id: $('#id').val(),
        cliente_id: $('#cliente_id').val(),
        status: $('#status').val(),
        produtos
      }),
      contentType: 'application/json',
      success: function(){
        alert('Pedido salvo com sucesso!');
        window.location='desafio_tecnico_consolidai/public/index.php?r=pedidos.list';
      }
    });
  });
});
</script>

<style>
body {
  background:#f0f4ff;
;
}

h3 {
  font-weight: 600;
}

.card {
  background-color: #ffffffff;
  border-radius: 15px;
}

.form-control, .form-select {
  border-radius: 10px;
  transition: all 0.3s;
}

.form-control:focus, .form-select:focus {
  border-color: #1e90ff;
  box-shadow: 0 0 5px rgba(30,144,255,0.5);
}

.btn-primary {
  background: linear-gradient(45deg, #1e90ff, #4da6ff);
  border: none;
  transition: all 0.3s;
}

.btn-primary:hover {
  background: linear-gradient(45deg, #246ab1ff, #1e90ff);
}

.btn-outline-primary, .btn-secondary, .btn-danger {
  border-radius: 8px;
}

.btn-outline-primary:hover, .btn-secondary:hover, .btn-danger:hover {
  color: #fff;
}

.badge {
  font-size: 0.9em;
  padding: 0.4em 0.7em;
}

.table thead {
  background: linear-gradient(45deg, #1e90ff, #4da6ff);
  color: #fff;
}

.table tbody tr:hover {
  background-color: rgba(30,144,255,0.1);
}
</style>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
?>
