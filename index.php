<!DOCTYPE html>
<html lang="pt-br">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>EasySoft - Empresa de Software</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">

    <!-- Bootstrap icons (opcional) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Fonte (opcional) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
      :root{
        --brand-bg: #053833;
        --brand-accent: #00b894; /* verde/acento */
        --card-bg: rgba(255,255,255,0.04);
        --muted: #bfcfc8;
      }

      html, body {
        height: 100%;
        font-family: 'Inter', system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
        background: var(--brand-bg);
        color: #f4f7f6;
        scroll-behavior: smooth;
      }

      /* Navbar */
      .navbar{
        background-color: var(--brand-bg) !important;
        border-bottom: 1px solid rgba(255,255,255,0.06);
      }
      .navbar .nav-link { color: #e6f0ee !important; }
      .navbar .nav-link.active { color: #ffffff !important; font-weight:600; }

      /* Hero */
      .hero {
        padding: 5.5rem 1rem;
      }
      .hero-card {
        background: linear-gradient(180deg, rgba(255,255,255,0.03), rgba(255,255,255,0.02));
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 8px 30px rgba(0,0,0,0.45);
      }
      .hero h1 {
        font-size: clamp(1.8rem, 3.4vw, 2.6rem);
        margin-bottom: 0.5rem;
      }
      .hero p.lead { color: var(--muted); font-size: 1.05rem; }

      /* Services */
      .service-card {
        background: var(--card-bg);
        border: 1px solid rgba(255,255,255,0.03);
        padding: 1.5rem;
        border-radius: 12px;
        transition: transform .18s ease, box-shadow .18s ease;
      }
      .service-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.6);
      }
      .service-icon {
        width: 56px;
        height: 56px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        margin-bottom: 0.75rem;
        background: linear-gradient(135deg,#05a099,#00b894);
        color: white;
      }

      /* Contact */
      .contact-card {
        background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
        padding: 1.5rem;
        border-radius: 12px;
        border: 1px solid rgba(255,255,255,0.03);
      }
      .form-control, .form-select {
        background: rgba(255,255,255,0.02);
        border: 1px solid rgba(255,255,255,0.04);
        color: #ecf6f3;
      }
      .form-control::placeholder { color: rgba(255,255,255,0.45); }

      /* Footer */
      footer {
        border-top: 1px solid rgba(255,255,255,0.04);
        padding: 2rem 0;
        color: var(--muted);
      }
      .social a { color: var(--muted); margin-right: 0.75rem; font-size:1.2rem; }

      /* Utility */
      .accent-btn {
        background: linear-gradient(90deg,#07a79a,#00b894);
        border: none;
      }

      @media (max-width: 575px){
        .hero { padding-top: 3.5rem; padding-bottom: 3.5rem; }
      }

      .text-muted{
        color: #bbbbbb !important;
      }

      .modal .nav-tabs .nav-link{
        color:white;
        border:none;
      }

      .modal .nav-tabs .nav-link.active{
        background-color:#00b894;
        color:white;
      }
    </style>
  </head>

  <body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="#home">
          <img src="img/logo.png" alt="Logo EasySoft" width="34" height="28" class="d-inline-block align-text-top">
          <span class="fw-semibold">EasySoft</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Alternar navegação">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
            <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#servicos">Serviços</a></li>
            <li class="nav-item"><a class="nav-link" href="#contatos">Contatos</a></li>
            <li class="nav-item ms-2">
              <a class="btn btn-outline-light btn-sm" href="#contatos"><i class="bi bi-envelope-fill me-1"></i> Fale conosco</a>
            </li>
            <li class="nav-item ms-2">
              <button id="login" type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#loginModal">
                <i class="bi bi-person-fill me-2"></i>Entrar
              </button>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- HERO / HOME -->
    <header id="home" class="hero">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-7 mb-4">
            <div class="hero-card">
              <h1 class="fw-bold">Soluções de software fáceis de usar para sua empresa</h1>
              <p class="lead">Na EasySoft construímos aplicações web e mobile modernas, seguras e com foco em produtividade. Entregas rápidas, suporte contínuo e integração com suas ferramentas.</p>

              <div class="d-flex gap-2 flex-wrap mt-3">
                <a href="#servicos" class="btn accent-btn btn-lg text-white">Nossos serviços</a>
                <a href="#contatos" class="btn btn-outline-light btn-lg">Peça um orçamento</a>
              </div>

              <ul class="list-unstyled d-flex gap-3 mt-4 mb-0 text-muted small">
                <li><i class="bi bi-check2-circle me-1 text-success"></i> MVPs rápidos</li>
                <li><i class="bi bi-check2-circle me-1 text-success"></i> Integrações API</li>
                <li><i class="bi bi-check2-circle me-1 text-success"></i> Suporte & manutenção</li>
              </ul>
            </div>
          </div>

          <div class="col-lg-5 align-items-center">
            <!-- Ilustração ou mockup -->
            <div class="text-center">
              <img src="img/logo-grande.png" alt="Mockup" class="img-fluid rounded-3 shadow-sm" style="max-width:460px;">
            </div>
          </div>
        </div>
      </div>
    </header>

    <!-- SERVICES -->
    <section id="servicos" class="py-5">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="fw-bold">Serviços</h2>
          <p class="text-muted mb-0">Do protótipo ao produto final — oferecemos um conjunto completo de serviços de desenvolvimento de software.</p>
        </div>

        <div class="row g-4">
          <div class="col-sm-6 col-lg-4">
            <div class="service-card h-100">
              <div class="service-icon"><i class="bi bi-phone-fill"></i></div>
              <h5 class="mt-2">Desenvolvimento Mobile</h5>
              <p class="text-muted small mb-0">Aplicativos nativos e cross-platform com foco em performance e experiência do usuário.</p>
            </div>
          </div>

          <div class="col-sm-6 col-lg-4">
            <div class="service-card h-100">
              <div class="service-icon"><i class="bi bi-window-stack"></i></div>
              <h5 class="mt-2">Sistemas Web</h5>
              <p class="text-muted small mb-0">Sistemas web escaláveis usando as melhores práticas, APIs e microservices.</p>
            </div>
          </div>

          <div class="col-sm-6 col-lg-4">
            <div class="service-card h-100">
              <div class="service-icon"><i class="bi bi-cloud-arrow-up-fill"></i></div>
              <h5 class="mt-2">Cloud & DevOps</h5>
              <p class="text-muted small mb-0">Deploy, automação e monitoramento em nuvem (CI/CD, infra como código).</p>
            </div>
          </div>

          <div class="col-sm-6 col-lg-4">
            <div class="service-card h-100">
              <div class="service-icon"><i class="bi bi-shield-lock-fill"></i></div>
              <h5 class="mt-2">Segurança e Compliance</h5>
              <p class="text-muted small mb-0">Auditorias, hardening e recomendações para proteção de dados.</p>
            </div>
          </div>

          <div class="col-sm-6 col-lg-4">
            <div class="service-card h-100">
              <div class="service-icon"><i class="bi bi-gear-fill"></i></div>
              <h5 class="mt-2">Integrações & APIs</h5>
              <p class="text-muted small mb-0">Integração com ERPs, gateways de pagamento, e automações via APIs.</p>
            </div>
          </div>

          <div class="col-sm-6 col-lg-4">
            <div class="service-card h-100">
              <div class="service-icon"><i class="bi bi-life-preserver"></i></div>
              <h5 class="mt-2">Suporte & SLA</h5>
              <p class="text-muted small mb-0">Planos de suporte, monitoramento e atualizações contínuas.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- CONTACT -->
    <section id="contatos" class="py-5 bg-transparent">
      <div class="container">
        <div class="row g-4 align-items-center">
          <div class="col-lg-6">
            <div class="contact-card">
              <h3 class="fw-bold mb-3">Fale com a EasySoft</h3>
              <p class="text-muted">Envie sua dúvida, solicite orçamento ou marque uma demonstração — responderemos em até 1 dia útil.</p>

              <form id="contactForm" novalidate>
                <div class="row g-2">
                  <div class="col-md-6">
                    <label class="form-label small text-muted">Nome</label>
                    <input type="text" class="form-control" id="nome" placeholder="Seu nome" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small text-muted">Empresa (opcional)</label>
                    <input type="text" class="form-control" id="empresa" placeholder="Nome da empresa">
                  </div>
                </div>

                <div class="row g-2 mt-3">
                  <div class="col-md-6">
                    <label class="form-label small text-muted">E-mail</label>
                    <input type="email" class="form-control" id="email" placeholder="seu@exemplo.com" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small text-muted">Telefone</label>
                    <input type="tel" class="form-control" id="telefone" placeholder="(XX) XXXXX-XXXX">
                  </div>
                </div>

                <div class="mt-3">
                  <label class="form-label small text-muted">Mensagem</label>
                  <textarea class="form-control" id="mensagem" rows="4" placeholder="Conte-nos sobre seu projeto..." required></textarea>
                </div>

                <div class="mt-3 d-flex gap-2">
                  <button type="submit" class="btn accent-btn">Enviar mensagem</button>
                  <button type="reset" class="btn btn-outline-light">Limpar</button>
                </div>
              </form>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="h-100 p-3 rounded-3" style="border:1px solid rgba(255,255,255,0.03);">
              <h5 class="fw-semibold">Informações de contato</h5>
              <p class="text-muted mb-1">Av. Brasil, 123 • Cascavel • PR</p>
              <p class="text-muted mb-1"><i class="bi bi-telephone-fill me-2"></i> (45) 9 9876-5432</p>
              <p class="text-muted mb-3"><i class="bi bi-envelope-fill me-2"></i> contato@easysoft.com.br</p>

              <h6 class="mt-3">Horário de atendimento</h6>
              <p class="text-muted mb-0 small">Seg — Sex: 9:00 — 18:00 • Sáb (agendamento)</p>

              <hr class="border-light my-3" />
              <h6 class="mb-2">Localização</h6>
              <!-- Pode substituir por iframe do Google Maps -->
              <div class="ratio ratio-16x9 rounded">
                <iframe src="https://www.google.com/maps?q=Cascavel&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA -->
    <section class="py-4">
      <div class="container">
        <div class="text-center p-4 rounded-3" style="border:1px solid rgba(255,255,255,0.03);">
          <h5 class="mb-2">Pronto para conversar?</h5>
          <p class="text-muted mb-3">Solicite uma demo ou orçamento sem compromisso.</p>
          <a href="#contatos" class="btn accent-btn btn-lg">Solicitar orçamento</a>
        </div>
      </div>
    </section>

    <!-- FOOTER -->
    <footer>
      <div class="container">
        <div class="row align-items-center">
          <div class="col-md-6">
            <div class="d-flex align-items-center gap-3">
              <img src="img/logo.png" alt="EasySoft" width="36" height="30">
              <div>
                <div class="fw-semibold">EasySoft</div>
                <small class="text-muted">Soluções de software que simplificam o seu trabalho</small>
              </div>
            </div>
          </div>

          <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <div class="social">
              <a href="#" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
              <a href="#" aria-label="GitHub"><i class="bi bi-github"></i></a>
              <a href="#" aria-label="Twitter"><i class="bi bi-twitter"></i></a>
            </div>
            <div class="small text-muted mt-2">© <span id="currentYear"></span> EasySoft. Todos os direitos reservados.</div>
          </div>
        </div>
      </div>
    </footer>

    <!-- MODAL LOGIN / CADASTRO -->
    <div class="modal fade" id="loginModal" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background-color:#053833; color:white; border:1px solid rgba(255,255,255,0.1);">

          <div class="modal-header border-0">
            <h5 class="modal-title">Acessar conta</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>

          <div class="modal-body">

            <!-- Abas -->
            <ul class="nav nav-tabs mb-3" id="authTabs">
              <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#loginTab">
                  Login
                </button>
              </li>

              <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#registerTab">
                  Cadastro
                </button>
              </li>
            </ul>

            <div class="tab-content">

              <!-- LOGIN -->
              <div class="tab-pane fade show active" id="loginTab">
                <form>

                  <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" placeholder="Digite seu email">
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Senha</label>
                    <input type="password" class="form-control" placeholder="Digite sua senha">
                  </div>

                  <button class="btn btn-primary w-100">
                    Entrar
                  </button>

                </form>
              </div>

              <!-- CADASTRO -->
              <div class="tab-pane fade" id="registerTab">

                <form>

                  <div class="mb-3">
                    <label class="form-label">Nome</label>
                    <input type="text" class="form-control" placeholder="Seu nome">
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" placeholder="Seu email">
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Senha</label>
                    <input type="password" class="form-control" placeholder="Crie uma senha">
                  </div>

                  <button class="btn btn-success w-100">
                    Criar conta
                  </button>

                </form>

              </div>

            </div>

          </div>

        </div>
      </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

    <script>
      // Atualiza ano no rodapé
      document.getElementById('currentYear').textContent = new Date().getFullYear();

      // Simples handler do form (substituir por envio real via AJAX/Backend)
      document.getElementById('contactForm').addEventListener('submit', function(e){
        e.preventDefault();
        // Validação básica
        const nome = document.getElementById('nome').value.trim();
        const email = document.getElementById('email').value.trim();
        const mensagem = document.getElementById('mensagem').value.trim();

        if(!nome || !email || !mensagem){
          alert('Por favor, preencha nome, e-mail e mensagem.');
          return;
        }

        // Aqui você pode enviar via fetch() para sua API/backend.
        // Por enquanto, demonstração:
        alert('Mensagem enviada! Entraremos em contato em breve.');
        this.reset();
      });

      // Ativar link ativo conforme scroll (opcional simples)
      const sections = document.querySelectorAll('section, header');
      const navLinks = document.querySelectorAll('.navbar .nav-link');

      function onScroll() {
        const scrollPos = window.scrollY + 100;
        sections.forEach(sec => {
          if(!sec.id) return;
          if(scrollPos >= sec.offsetTop && scrollPos < sec.offsetTop + sec.offsetHeight){
            navLinks.forEach(a => a.classList.toggle('active', a.getAttribute('href') === '#' + sec.id));
          }
        });
      }
      window.addEventListener('scroll', onScroll, { passive: true });
      onScroll();
    </script>
  </body>
</html>