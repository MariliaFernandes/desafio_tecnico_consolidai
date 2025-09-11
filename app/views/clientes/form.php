<?php
$id = $_GET['id'] ?? null;
ob_start();
?>
<!-- Container centralizado -->
<div class="container py-5" style="max-width: 700px;">
  <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
    <div class="row g-0">
      <!-- Lado esquerdo: imagem -->
      <div class="col-md-5 d-none d-md-block">
        <img src="https://img.freepik.com/vetores-premium/ilustracao-em-vetor-conceito-abstrato-de-cliente_107173-25810.jpg?semt=ais_hybrid&w=740&q=80" 
             class="img-fluid h-100" style="object-fit: cover;" alt="Clientes">
      </div>
      <!-- Lado direito: formulário -->
      <div class="col-md-7 p-4 bg-light">
        <h3 class="mb-4 text-primary"><?= $id ? 'Editar Cliente' : 'Novo Cliente' ?></h3>
        <form id="clienteForm">
          <input type="hidden" id="id" value="<?= htmlspecialchars($id) ?>">

          <div class="mb-3">
            <label class="form-label">Nome</label>
            <input class="form-control form-control-lg" id="nome" placeholder="Digite o nome do cliente">
          </div>

          <div class="mb-3">
            <label class="form-label">CPF</label>
            <input class="form-control form-control-lg" id="cpf" placeholder="000.000.000-00">
          </div>

          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control form-control-lg" id="email" placeholder="exemplo@dominio.com">
          </div>

          <div class="mb-4">
            <label class="form-label">Status</label>
            <select id="status" class="form-select form-select-lg">
              <option value="ativo">Ativo</option>
              <option value="inativo">Inativo</option>
            </select>
          </div>

          <div class="d-flex justify-content-between">
            <button class="btn btn-primary btn-lg" type="submit">
              <i class="bi bi-save"></i> Salvar
            </button>
            <a href="desafio_tecnico_consolidai/public/index.php?r=clientes.list" class="btn btn-outline-secondary btn-lg">
              <i class="bi bi-arrow-left"></i> Voltar
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Script -->
<script>
$(function(){
  const id = $('#id').val();
  if(id){
    $.getJSON('desafio_tecnico_consolidai/public/index.php?r=ajax.clientes.get',{id}, function(res){
      $('#nome').val(res.nome); 
      $('#cpf').val(res.cpf); 
      $('#email').val(res.email); 
      $('#status').val(res.status);
    });
  }
  $('#clienteForm').on('submit', function(e){
    e.preventDefault();
    const payload = { 
      id: id, 
      nome: $('#nome').val(), 
      cpf: $('#cpf').val(), 
      email: $('#email').val(), 
      status: $('#status').val() 
    };
    $.ajax({ 
      url: 'desafio_tecnico_consolidai/public/index.php?r=ajax.clientes.save', 
      method: 'POST', 
      data: JSON.stringify(payload), 
      contentType: 'application/json',
      success: function(){ 
        alert('Salvo'); 
        window.location='desafio_tecnico_consolidai/public/index.php?r=clientes.list'; 
      },
      error: function(xhr){ 
        alert('Erro: ' + xhr.responseText); 
      }
    });
  });
});
</script>

<style>
/* Fundo azul moderno */
body {
  background: linear-gradient(to right, #4da6ff, #678ac5ff);
  min-height: 100vh;
  font-family: 'Segoe UI', sans-serif;
}

/* Card com borda arredondada e sombra */
.card {
  border-radius: 15px;
  background-color: #e6f0ff; /* azul clarinho */
}

/* Inputs e selects */
.form-control, .form-select {
  border-radius: 10px;
  transition: all 0.3s;
}

.form-control:focus, .form-select:focus {
  border-color: #1e90ff;
  box-shadow: 0 0 5px rgba(30, 144, 255, 0.5);
}

/* Botão principal azul */
.btn-primary {
  background: linear-gradient(45deg, #1e90ff, #4da6ff);
  border: none;
  transition: all 0.3s;
}

.btn-primary:hover {
  background: linear-gradient(45deg, #4da6ff, #1e90ff);
}

/* Botão secundário */
.btn-outline-secondary {
  border-radius: 10px;
  border-color: #1e90ff;
  color: #1e90ff;
}

.btn-outline-secondary:hover {
  background-color: #1e90ff;
  color: #fff;
  border-color: #1e90ff;
}

/* Títulos */
h3 {
  font-weight: 600;
}
</style>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
?>
