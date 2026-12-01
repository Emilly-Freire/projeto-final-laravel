<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <title>{{ $titulo }}</title>

    <style>
            :root {
                --app-primary: #1f4f46;
                --app-primary-dark: #153832;
                --app-accent: #d99b2b;
                --app-bg: #f4f7f5;
                --app-text: #24312d;
            }
            body {
                background: var(--app-bg);
                color: var(--app-text);
                padding-bottom: 72px;
            }
            button {
                border: none;
                outline: none;
                background: none;
                cursor: pointer;
            }
            form {
                display: inline;
            }
            .page-form {
                display: block;
                max-width: 760px;
                background: #fff;
                border: 1px solid #dfe7e2;
                border-radius: 8px;
                padding: 24px;
                box-shadow: 0 8px 24px rgba(31, 79, 70, .08);
            }
            .app-navbar {
                background: var(--app-primary);
            }
            .app-footer {
                background: var(--app-primary-dark);
            }
            .navbar-brand svg,
            .nav-link svg {
                color: #fff;
            }
            .btn-primary,
            .btn-success {
                background-color: var(--app-primary);
                border-color: var(--app-primary);
            }
            .btn-primary:hover,
            .btn-success:hover {
                background-color: var(--app-primary-dark);
                border-color: var(--app-primary-dark);
            }
            .btn-secondary {
                background-color: var(--app-accent);
                border-color: var(--app-accent);
                color: #1d1d1d;
            }
            .form-control:focus,
            .form-select:focus {
                border-color: var(--app-accent);
                box-shadow: 0 0 0 .25rem rgba(217, 155, 43, .2);
            }
    </style>
</head>
<body>
    <nav class="navbar sticky-top navbar-expand-md navbar-dark app-navbar">
        <div class="container-fluid">
            <a href="{{ route('home') }}" class="navbar-brand">
                <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" fill="currentColor" class="bi bi-archive-fill" viewBox="0 0 16 16">
                    <path d="M12.643 15C13.979 15 15 13.845 15 12.5V5H1v7.5C1 13.845 2.021 15 3.357 15zM5.5 7h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1 0-1M.8 1a.8.8 0 0 0-.8.8V3a.8.8 0 0 0 .8.8h14.4A.8.8 0 0 0 16 3V1.8a.8.8 0 0 0-.8-.8z"/>
                </svg>
                <span class="ms-2 fs-4 fw-bold">Sistema de Achados e Perdidos</span>
            </a>
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#itens">
            </button>
            <div class="collapse navbar-collapse" id="itens">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item me-2">
                        <a href="{{ route('home') }}" class="nav-link">
                            <span class="ps-1 text-white">Início</span>
                        </a>
                    </li>

                    <li class="nav-item me-2">
                        <a href="{{ route('item.index') }}" class="nav-link">
                            <span class="ps-1 text-white">Itens Perdidos</span>
                        </a>
                    </li>

                    <li class="nav-item me-2">
                        <a href="{{ route('itemAchado.index') }}" class="nav-link">
                            <span class="ps-1 text-white">Itens encontrados</span>
                        </a>
                    </li>

                    <li class="nav-item me-2">
                        <a href="{{ route('entrega.index') }}" class="nav-link">
                            <span class="ps-1 text-white">Entregas</span>
                        </a>
                    </li>
                        
                    <li class="nav-item dropdown pe-3">
                        <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#">
                            <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#FFF" class="bi bi-person-circle" viewBox="0 0 16 16">
                                <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                                <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"/>
                            </svg>
                            @auth
                                <span class="ps-1 text-white">
                                {{
                                    Auth::user()
                                    ?
                                        explode(" ", Auth::user()->name)[0]
                                    :
                                        'Anônimo'
                                    }}
                                </span>
                            @endauth
                        </a>
                        <ul class="dropdown-menu">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <li>
                                    <a
                                        href=""
                                        onclick="event.preventDefault(); this.closest('form').submit();"
                                        class="dropdown-item"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#777" class="bi bi-door-open" viewBox="0 0 16 16">
                                            <path d="M8.5 10c-.276 0-.5-.448-.5-1s.224-1 .5-1 .5.448.5 1-.224 1-.5 1"/>
                                            <path d="M10.828.122A.5.5 0 0 1 11 .5V1h.5A1.5 1.5 0 0 1 13 2.5V15h1.5a.5.5 0 0 1 0 1h-13a.5.5 0 0 1 0-1H3V1.5a.5.5 0 0 1 .43-.495l7-1a.5.5 0 0 1 .398.117M11.5 2H11v13h1V2.5a.5.5 0 0 0-.5-.5M4 1.934V15h6V1.077z"/>
                                        </svg>
                                        <span class="ps-1 text-secondary ">Sair</span>
                                    </a>
                                </li>
                            </form>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container py-4">
        <div class="row">
            <div class="col">
                @if($cabecalho != '')
                    <h3 class="text-secondary"><b>{{ $cabecalho }}</b></h3>
                @endif
            </div>
            <div class="col d-flex justify-content-end">
                @if($rota != '' && App\Http\Controllers\PermissionController::isAuthorized($rota))
                    <a href="{{ route($rota) }}" class="btn btn-secondary ms-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#FFF" class="bi bi-plus-circle-fill" viewBox="0 0 16 16">
                            <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM8.5 4.5a.5.5 0 0 0-1 0v3h-3a.5.5 0 0 0 0 1h3v3a.5.5 0 0 0 1 0v-3h3a.5.5 0 0 0 0-1h-3v-3z"/>
                        </svg>
                    </a>
                @endif
            </div>
        </div>
        <hr>
        @yield('conteudo')
    </div>
    <nav class="navbar fixed-bottom navbar-dark app-footer">
        <div class="container-fluid">
            <span class="text-white">&copy; Todos os direitos reservados.</span>
        </div>
    </nav>
</body>

<div class="modal fade" tabindex="-1" id="removeModal">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title text-danger">Operação de Remoção</h5>
            <button type="button" class="btn-close" data-bs-dismiss="removeModal" onclick="closeRemoveModal()" aria-label="Close"></button>
            </div>
            <input type="hidden" id="id_remove">
            <div class="modal-body text-secondary">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-block align-content-center" onclick="closeRemoveModal()">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-arrow-left-square-fill" viewBox="0 0 16 16">
                        <path d="M16 14a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12zm-4.5-6.5H5.707l2.147-2.146a.5.5 0 1 0-.708-.708l-3 3a.5.5 0 0 0 0 .708l3 3a.5.5 0 0 0 .708-.708L5.707 8.5H11.5a.5.5 0 0 0 0-1z"/>
                    </svg>
                    &nbsp; Não
                </button>
                <button type="button" class="btn btn-danger" onclick="remove()">
                        Sim &nbsp;
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                            <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                        </svg>
                </button>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
@yield('script')
</html>
