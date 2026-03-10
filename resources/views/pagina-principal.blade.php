<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Página Principal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>

  <body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container">
        <a class="navbar-brand" href="#">Portal de Cursos</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link active" href="#">Início</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('cursos') }}">Cursos</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('sobre') }}">Sobre</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('contato') }}">Contato</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- Título da página -->
    <div class="container mt-5">
      <div class="text-center mb-5">
        <h1>Nossos Cursos</h1>
        <p class="text-muted">Conheça os cursos técnicos oferecidos pela instituição.</p>
      </div>

      <!-- Cards de cursos -->
      <div class="row g-4">

        <!-- Desenvolvimento de Sistemas -->
        <div class="col-md-6 col-lg-3">
          <div class="card h-100">
            <div class="card-body">
              <h5 class="card-title">Desenvolvimento de Sistemas</h5>
              <p class="card-text">
                Curso voltado para programação, criação de sites, aplicativos e sistemas.
                Os alunos aprendem lógica de programação, banco de dados e desenvolvimento web.
              </p>
              <a href="#" class="btn btn-primary">Saiba mais</a>
            </div>
          </div>
        </div>

        <!-- Administração -->
        <div class="col-md-6 col-lg-3">
          <div class="card h-100">
            <div class="card-body">
              <h5 class="card-title">Administração</h5>
              <p class="card-text">
                Desenvolve conhecimentos em gestão empresarial, organização de empresas,
                finanças, marketing e planejamento estratégico.
              </p>
              <a href="#" class="btn btn-primary">Saiba mais</a>
            </div>
          </div>
        </div>

        <!-- Meio Ambiente -->
        <div class="col-md-6 col-lg-3">
          <div class="card h-100">
            <div class="card-body">
              <h5 class="card-title">Meio Ambiente</h5>
              <p class="card-text">
                Focado na preservação ambiental, sustentabilidade e gestão de recursos naturais.
                Os alunos estudam impactos ambientais e soluções ecológicas.
              </p>
              <a href="#" class="btn btn-primary">Saiba mais</a>
            </div>
          </div>
        </div>

        <!-- Mecatrônica -->
        <div class="col-md-6 col-lg-3">
          <div class="card h-100">
            <div class="card-body">
              <h5 class="card-title">Mecatrônica</h5>
              <p class="card-text">
                Integra mecânica, eletrônica e programação para desenvolvimento
                de sistemas automatizados, robótica e controle industrial.
              </p>
              <a href="#" class="btn btn-primary">Saiba mais</a>
            </div>
          </div>
        </div>

      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>