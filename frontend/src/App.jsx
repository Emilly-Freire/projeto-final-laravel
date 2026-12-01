import { useEffect, useState } from 'react';
import { BrowserRouter, Link, NavLink, Navigate, Route, Routes } from 'react-router-dom';
import { ApiError, apiRequest, apiUrl, csrfCookie } from './api.js';
import ItemsPage from './ItemsPage.jsx';

function App() {
    return (
        <BrowserRouter>
            <AppContent />
        </BrowserRouter>
    );
}

function AppContent() {
    const [user, setUser] = useState(null);
    const [items, setItems] = useState([]);
    const [types, setTypes] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState('');
    const authErrorMessage = new URLSearchParams(window.location.search).get('auth_error');

    async function refreshItems() {
        const result = await apiRequest('/api/v1/items');
        setItems(result.data);
    }

    async function handleAuthenticated(authenticatedUser) {
        setUser(authenticatedUser);
        setError('');

        try {
            const requests = [apiRequest('/api/v1/items')];
            if (authenticatedUser.role === 'ADMIN') {
                requests.push(apiRequest('/api/v1/types'));
            }
            const [itemResult, typeResult] = await Promise.all(requests);
            setItems(itemResult.data);
            setTypes(typeResult?.data ?? []);
        } catch (requestError) {
            setError(requestError.message);
        }
    }

    useEffect(() => {
        async function loadSession() {
            setLoading(true);
            setError('');

            try {
                const result = await apiRequest('/api/v1/user');
                setUser(result.data);
                const requests = [apiRequest('/api/v1/items')];
                if (result.data.role === 'ADMIN') {
                    requests.push(apiRequest('/api/v1/types'));
                }
                const [itemResult, typeResult] = await Promise.all(requests);
                setItems(itemResult.data);
                setTypes(typeResult?.data ?? []);
            } catch (requestError) {
                if (requestError instanceof ApiError && requestError.status === 401) {
                    setUser(null);
                } else {
                    setError(requestError.message);
                }
            } finally {
                setLoading(false);
            }
        }

        loadSession();
    }, []);

    async function logout() {
        setError('');

        try {
            await csrfCookie();
            await apiRequest('/api/v1/logout', { method: 'POST' });
            setUser(null);
            setItems([]);
            setTypes([]);
        } catch (requestError) {
            setError(requestError.message);
        }
    }

    return (
        <main className="page-shell">
            <header className="topbar">
                <Link className="brand" to="/">Achados<span>&</span>Perdidos</Link>
                <nav className="main-nav" aria-label="Navegação principal">
                    {user && (
                        <>
                            <NavLink className={({ isActive }) => `docs-link ${isActive ? 'active' : ''}`} end to="/">
                                Início
                            </NavLink>
                            {user.role === 'ADMIN' && (
                                <NavLink className={({ isActive }) => `docs-link ${isActive ? 'active' : ''}`} to="/items">
                                    Gerenciar itens
                                </NavLink>
                            )}
                        </>
                    )}
                    <a className="docs-link" href={`${apiUrl}/api/documentation`} target="_blank" rel="noreferrer">
                        Documentação da API
                    </a>
                </nav>
            </header>

            {loading ? (
                <section className="panel status-panel" aria-live="polite">
                    Carregando...
                </section>
            ) : !user ? (
                <AuthPanel onAuthenticated={handleAuthenticated} authErrorMessage={authErrorMessage} />
            ) : (
                <>
                    {error && <p className="error page-error" role="alert">{error}</p>}
                    <Routes>
                        <Route path="/" element={<DashboardPage user={user} items={items} onLogout={logout} />} />
                        <Route
                            path="/items"
                            element={user.role === 'ADMIN'
                                ? <ItemsPage items={items} types={types} onItemsChanged={refreshItems} />
                                : <Navigate to="/" replace />}
                        />
                        <Route path="*" element={<Navigate to="/" replace />} />
                    </Routes>
                </>
            )}
        </main>
    );
}

function AuthPanel({ onAuthenticated, authErrorMessage }) {
    const [mode, setMode] = useState('login');
    const [name, setName] = useState('');
    const [email, setEmail] = useState('');
    const [password, setPassword] = useState('');
    const [passwordConfirmation, setPasswordConfirmation] = useState('');
    const [error, setError] = useState('');
    const [submitting, setSubmitting] = useState(false);

    async function submit(event) {
        event.preventDefault();
        setError('');
        setSubmitting(true);

        const isRegistering = mode === 'register';
        const payload = {
            email,
            password,
            ...(isRegistering ? {
                name,
                password_confirmation: passwordConfirmation,
            } : {}),
        };

        try {
            await csrfCookie();
            const result = await apiRequest(`/api/v1/${isRegistering ? 'register' : 'login'}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload),
            });
            await onAuthenticated(result.data);
        } catch (requestError) {
            setError(requestError.message);
        } finally {
            setSubmitting(false);
        }
    }

    function changeMode(nextMode) {
        setMode(nextMode);
        setError('');
    }

    return (
        <section className="login-layout">
            <div className="intro">
                <p className="eyebrow">Sistema institucional</p>
                <h1>Encontrou ou perdeu algo?</h1>
                <p>Consulte os itens cadastrados e ajude um objeto perdido a voltar para casa.</p>
            </div>
            <div className="panel login-panel">
                <h2>{mode === 'login' ? 'Acesse sua conta' : 'Crie sua conta'}</h2>
                <p>
                    {mode === 'login'
                        ? 'Entre com e-mail e senha ou continue com sua conta Google.'
                        : 'Preencha seus dados ou crie sua conta usando o Google.'}
                </p>

                <form className="auth-form" onSubmit={submit}>
                    {mode === 'register' && (
                        <label>
                            Nome
                            <input
                                autoComplete="name"
                                value={name}
                                onChange={(event) => setName(event.target.value)}
                                maxLength="255"
                                required
                            />
                        </label>
                    )}
                    <label>
                        E-mail
                        <input
                            type="email"
                            autoComplete="email"
                            value={email}
                            onChange={(event) => setEmail(event.target.value)}
                            required
                        />
                    </label>
                    <label>
                        Senha
                        <input
                            type="password"
                            autoComplete={mode === 'login' ? 'current-password' : 'new-password'}
                            value={password}
                            onChange={(event) => setPassword(event.target.value)}
                            minLength={mode === 'register' ? 8 : undefined}
                            required
                        />
                    </label>
                    {mode === 'register' && (
                        <label>
                            Confirme a senha
                            <input
                                type="password"
                                autoComplete="new-password"
                                value={passwordConfirmation}
                                onChange={(event) => setPasswordConfirmation(event.target.value)}
                                minLength="8"
                                required
                            />
                        </label>
                    )}
                    <button className="primary-button auth-submit" type="submit" disabled={submitting}>
                        {submitting
                            ? 'Aguarde...'
                            : mode === 'login' ? 'Entrar com e-mail' : 'Criar conta'}
                    </button>
                </form>

                <div className="auth-divider"><span>ou</span></div>
                <a className="google-button" href={`${apiUrl}/auth/google`}>Continuar com Google</a>

                {error && <p className="error" role="alert">{error}</p>}
                {authErrorMessage && (
                    <p className="error" role="alert">
                        Não foi possível concluir o acesso com Google. Verifique a conta e tente novamente.
                    </p>
                )}

                <p className="auth-switch">
                    {mode === 'login' ? 'Ainda não tem uma conta?' : 'Já tem uma conta?'}
                    {' '}
                    <button
                        className="link-button"
                        type="button"
                        onClick={() => changeMode(mode === 'login' ? 'register' : 'login')}
                    >
                        {mode === 'login' ? 'Cadastre-se' : 'Entrar'}
                    </button>
                </p>
            </div>
        </section>
    );
}

function DashboardPage({ user, items, onLogout }) {
    const [cep, setCep] = useState('');
    const [address, setAddress] = useState(null);
    const [cepError, setCepError] = useState('');

    const visibleItems = items;

    async function lookupCep(event) {
        event.preventDefault();
        setAddress(null);
        setCepError('');

        try {
            const result = await apiRequest(`/api/v1/cep/${encodeURIComponent(cep)}`);
            setAddress(result.data);
        } catch (requestError) {
            setCepError(requestError.message);
        }
    }

    return (
        <>
            <section className="welcome-row">
                <div>
                    <p className="eyebrow">Painel</p>
                    <h1>Olá, {user.name}</h1>
                </div>
                <button className="text-button" type="button" onClick={onLogout}>Sair</button>
            </section>

            <section className="panel lookup-panel">
                <div>
                    <p className="eyebrow">Consulta externa</p>
                    <h2>Encontre um endereço pelo CEP</h2>
                    <p>Os dados são consultados no serviço ViaCEP pelo backend.</p>
                </div>
                <form className="cep-form" onSubmit={lookupCep}>
                    <label htmlFor="cep">CEP</label>
                    <div className="input-row">
                        <input
                            id="cep"
                            value={cep}
                            onChange={(event) => setCep(event.target.value)}
                            inputMode="numeric"
                            maxLength="9"
                            placeholder="00000-000"
                            required
                        />
                        <button className="primary-button" type="submit">Consultar</button>
                    </div>
                    {cepError && <p className="error" role="alert">{cepError}</p>}
                    {address && (
                        <p className="address-result" aria-live="polite">
                            {address.logradouro}, {address.bairro} — {address.localidade}/{address.uf}
                        </p>
                    )}
                </form>
            </section>

            <section className="items-section">
                <div className="section-heading">
                    <div>
                        <p className="eyebrow">Registros do sistema</p>
                        <h2>Itens cadastrados</h2>
                    </div>
                    {user.role === 'ADMIN' && (
                        <Link className="primary-button" to="/items">Gerenciar itens</Link>
                    )}
                </div>

                {visibleItems.length ? (
                    <div className="item-grid">
                        {visibleItems.slice(0, 6).map((item) => (
                            <article key={item.id} className="panel item-card">
                                <div className="item-card-heading">
                                    <span className="item-type">{item.tipo}</span>
                                    <span className={`badge ${item.status ? 'badge-lost' : 'badge-found'}`}>
                                        {item.status ? 'Perdido' : 'Achado'}
                                    </span>
                                </div>
                                <h3>{item.nome || item.descricao || 'Item sem nome'}</h3>
                                <p>{item.descricao || 'Sem descrição.'}</p>
                                <dl>
                                    <div><dt>Local</dt><dd>{item.local_achado}</dd></div>
                                    <div><dt>Data</dt><dd>{item.data_cadastro}</dd></div>
                                </dl>
                            </article>
                        ))}
                    </div>
                ) : (
                    <p className="panel empty-state">Nenhum item cadastrado.</p>
                )}
            </section>
        </>
    );
}

export default App;
