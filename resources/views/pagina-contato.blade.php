<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Contato</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">Instituto Técnico</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="{{ route('principal') }}">Início</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('cursos') }}">Cursos</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('sobre') }}">Sobre</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="#">Contato</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Conteúdo -->
<div class="container mt-5">

  <div class="text-center mb-5">
    <h1>Entre em Contato</h1>
    <p class="text-muted">
      Caso tenha dúvidas sobre nossos cursos ou a instituição, entre em contato conosco.
    </p>
  </div>

  <div class="row">

    <!-- Informações de contato -->
    <div class="col-md-5 mb-4">
      <h4>Informações</h4>
      <p><strong>Endereço:</strong> Rua da Educação, 123 - Centro</p>
      <p><strong>Cidade:</strong> Tatuí - SP</p>
      <p><strong>Telefone:</strong> (15) 1234-5678</p>
      <p><strong>Email:</strong> contato@institutotecnico.com</p>

      <p>
        Nosso horário de atendimento é de segunda a sexta,
        das 8h às 18h. Estamos prontos para ajudar você
        com informações sobre cursos, matrículas e atividades.
      </p>
    </div>

    <!-- Formulário -->
    <div class="col-md-7">
      <h4>Envie uma mensagem</h4>

      <form>
        <div class="mb-3">
          <label class="form-label">Nome</label>
          <input type="text" class="form-control" placeholder="Digite seu nome">
        </div>

        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" placeholder="Digite seu email">
        </div>

        <div class="mb-3">
          <label class="form-label">Assunto</label>
          <input type="text" class="form-control" placeholder="Assunto da mensagem">
        </div>

        <div class="mb-3">
          <label class="form-label">Mensagem</label>
          <textarea class="form-control" rows="4" placeholder="Digite sua mensagem"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">
          Enviar Mensagem
        </button>
      </form>
    </div>

  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>