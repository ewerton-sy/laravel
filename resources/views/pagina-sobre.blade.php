<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sobre</title>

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
              <a class="nav-link active" href="#">Sobre</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('contato') }}">Contato</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- Conteúdo -->
    <div class="container mt-5">

      <!-- Sobre a instituição -->
      <div class="row mb-5">
        <div class="col-md-12">
          <h1 class="mb-3">Sobre a Instituição</h1>
          <p>
            O Instituto Técnico é uma instituição dedicada à formação de profissionais
            qualificados para o mercado de trabalho. Com uma estrutura moderna e
            professores experientes, oferecemos cursos técnicos voltados para inovação,
            tecnologia e desenvolvimento sustentável.
          </p>

          <p>
            Nosso objetivo é preparar os alunos para os desafios do mundo profissional,
            incentivando o pensamento crítico, a criatividade e o desenvolvimento de
            habilidades práticas através de projetos e atividades laboratoriais.
          </p>
        </div>
      </div>

      <!-- Cursos oferecidos -->
      <div class="row">
        <div class="col-md-12 mb-4">
          <h2>Nossos Cursos</h2>
          <p class="text-muted">
            A instituição oferece cursos técnicos em diferentes áreas do conhecimento.
          </p>
        </div>

        <div class="col-md-6 col-lg-3">
          <div class="card h-100">
            <div class="card-body">
              <h5 class="card-title">Desenvolvimento de Sistemas</h5>
              <p class="card-text">
                Curso voltado para programação, criação de aplicativos,
                sistemas web e banco de dados.
              </p>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-3">
          <div class="card h-100">
            <div class="card-body">
              <h5 class="card-title">Administração</h5>
              <p class="card-text">
                Formação em gestão empresarial, organização administrativa,
                marketing e planejamento financeiro.
              </p>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-3">
          <div class="card h-100">
            <div class="card-body">
              <h5 class="card-title">Meio Ambiente</h5>
              <p class="card-text">
                Curso voltado à sustentabilidade, preservação ambiental
                e gestão de recursos naturais.
              </p>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-3">
          <div class="card h-100">
            <div class="card-body">
              <h5 class="card-title">Mecatrônica</h5>
              <p class="card-text">
                Integra conhecimentos de mecânica, eletrônica e programação
                para automação industrial e robótica.
              </p>
            </div>
          </div>
        </div>

      </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>