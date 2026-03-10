<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cursos</title>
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
            <li class="nav-item"><a class="nav-link" href="{{ route('principal') }}">Início</a></li>
            <li class="nav-item"><a class="nav-link active" href="#">Cursos</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('sobre') }}">Sobre</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('contato') }}">Contato</a></li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- Conteúdo da página -->
    <div class="container mt-5">

      <div class="text-center mb-5">
        <h1>Nossos Cursos</h1>
        <p class="text-muted">Conheça em detalhes cada curso oferecido pela nossa instituição.</p>
      </div>

      <!-- Desenvolvimento de Sistemas -->
      <section class="mb-5">
        <h2>Desenvolvimento de Sistemas</h2>
        <p>
          O curso de Desenvolvimento de Sistemas é voltado para a formação de profissionais capazes de planejar, desenvolver e manter softwares,
          aplicativos e sistemas web. Os alunos aprendem lógica de programação, banco de dados, linguagens de programação modernas e boas práticas de desenvolvimento.
        </p>
        <ul>
          <li>Duração: 2 anos</li>
          <li>Conteúdo: Lógica de programação, HTML, CSS, JavaScript, Banco de dados, Desenvolvimento Web, Programação Orientada a Objetos</li>
          <li>Perfil do aluno: Pessoas interessadas em tecnologia, programação e soluções digitais</li>
        </ul>
      </section>

      <!-- Administração -->
      <section class="mb-5">
        <h2>Administração</h2>
        <p>
          O curso de Administração prepara profissionais para atuar na gestão de empresas e organizações, desenvolvendo habilidades em planejamento,
          organização, liderança e controle de processos empresariais.
        </p>
        <ul>
          <li>Duração: 2 anos</li>
          <li>Conteúdo: Gestão de pessoas, finanças, marketing, logística, planejamento estratégico</li>
          <li>Perfil do aluno: Pessoas interessadas em gestão, negócios e empreendedorismo</li>
        </ul>
      </section>

      <!-- Meio Ambiente -->
      <section class="mb-5">
        <h2>Meio Ambiente</h2>
        <p>
          O curso de Meio Ambiente é voltado à preservação ambiental, sustentabilidade e uso consciente dos recursos naturais.
          Os alunos aprendem a planejar e implementar soluções que reduzam impactos ambientais e promovam práticas ecológicas.
        </p>
        <ul>
          <li>Duração: 2 anos</li>
          <li>Conteúdo: Sustentabilidade, gestão ambiental, legislação ambiental, educação ambiental, projetos de conservação</li>
          <li>Perfil do aluno: Pessoas interessadas em ecologia, sustentabilidade e conservação do meio ambiente</li>
        </ul>
      </section>

      <!-- Mecatrônica -->
      <section class="mb-5">
        <h2>Mecatrônica</h2>
        <p>
          O curso de Mecatrônica integra conhecimentos de mecânica, eletrônica e programação, preparando profissionais para atuar em automação
          industrial, robótica e sistemas inteligentes. O aluno aprende a projetar e manter sistemas automatizados.
        </p>
        <ul>
          <li>Duração: 2 anos</li>
          <li>Conteúdo: Eletrônica, mecânica, automação, robótica, programação de controladores</li>
          <li>Perfil do aluno: Pessoas interessadas em tecnologia, robótica e inovação industrial</li>
        </ul>
      </section>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>