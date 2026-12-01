# Sistema de Achados e Perdidos

Monorepo com o backend Laravel em `backend/` e o frontend independente em React em `frontend/`.

## Requisitos

- PHP 8.3 ou superior e Composer
- Node.js e npm
- Banco de dados configurado para o Laravel
- Credenciais OAuth do Google para habilitar o login Google

## Desenvolvimento

1. Configure o backend:

   ```powershell
   cd backend
   composer install
   if (-not (Test-Path .env)) { Copy-Item .env.example .env }
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   ```

2. Configure as variáveis Google no `backend/.env`:

   ```dotenv
   GOOGLE_CLIENT_ID=
   GOOGLE_CLIENT_SECRET=
   GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
   FRONTEND_URL=http://localhost:5173
   ```

   Cadastre `http://localhost:8000/auth/google/callback` como URI de redirecionamento autorizado no Google Cloud Console.
   No primeiro login com Google, o sistema cria a conta automaticamente. Se alterar `.env`, execute `php artisan config:clear`.

3. Em um terminal, inicie o backend:

   ```powershell
   cd backend
   php artisan serve
   ```

4. Em outro terminal, inicie o frontend:

   ```powershell
   cd frontend
   npm install
   if (-not (Test-Path .env)) { Copy-Item .env.example .env }
   npm run dev
   ```

   O frontend usa `VITE_API_URL` para localizar o backend. O padrão é `http://localhost:8000`.

O Google exige configurar OAuth, e o banco precisa estar disponível antes de usar os endpoints autenticados. A API e sua documentação Swagger ficam no backend.

## Papéis e acesso administrativo

Novas contas recebem o papel `USER`. Usuários autenticados podem visualizar os itens; somente `ADMIN` pode cadastrar, editar ou excluir. Para tornar uma conta existente administradora:

1. Crie a conta normalmente no frontend.
2. No `backend/.env`, defina `ADMIN_EMAIL` com o e-mail exato dessa conta.
3. Execute no diretório `backend`:

   ```powershell
   php artisan db:seed --class=AdminUserSeeder
   ```

4. Remova ou deixe vazio `ADMIN_EMAIL` depois da promoção e limpe a configuração:

   ```powershell
   php artisan config:clear
   ```

<<<<<<< HEAD
O seeder não cria uma conta de demonstração por padrão. Se configurar `SEED_USER_EMAIL` e `SEED_USER_PASSWORD`, essa conta será criada como `USER`, nunca como administradora.

   ## Endpoints iniciais

   - `GET /api/v1/user` — usuário autenticado
   - `POST /api/v1/login` — login com e-mail e senha
   - `POST /api/v1/register` — cadastro com e-mail e senha
   - `POST /api/v1/logout` — encerra a sessão
   - `GET /api/v1/items` — lista itens; aceita `?status=lost` ou `?status=found`
   - `POST /api/v1/items` — cadastra item
   - `PUT /api/v1/items/{id}` — edita item
   - `DELETE /api/v1/items/{id}` — exclui item
   - `GET /api/v1/types` — tipos de item
   - `GET /api/v1/cep/{cep}` — consulta a ViaCEP

   Na tela inicial do frontend, escolha entrar com e-mail/senha, criar uma conta ou continuar com Google.

   Com o backend em execução, abra `http://localhost:8000/api/documentation` para explorar a API no Swagger UI.
=======
The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Login com Google

O login e o cadastro com Google usam Laravel Socialite. Para habilitá-los:

1. No Google Cloud Console, crie um cliente OAuth do tipo **Aplicativo da Web**.
2. Adicione `http://localhost:8000` como origem JavaScript autorizada e `http://localhost:8000/auth/google/callback` como URI de redirecionamento autorizada.
3. Copie o ID e o segredo do cliente para o `.env`:

   ```dotenv
   APP_URL=http://localhost:8000
   GOOGLE_CLIENT_ID=seu-client-id
   GOOGLE_CLIENT_SECRET=seu-client-secret
   GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
   ```

4. Execute as migrations e os seeders do projeto. Para bancos já inicializados, crie as permissões do novo papel:

   ```bash
   php artisan migrate
   php artisan db:seed --class=RoleSeeder
   php artisan db:seed --class=PermissionSeeder
   php artisan config:clear
   ```

Contas criadas pelo Google recebem o papel `USER`, que não tem permissões administrativas. Contas já existentes com o mesmo e-mail não são vinculadas automaticamente; entre usando o método de cadastro original.
>>>>>>> f3e50c06230944976804a9a5f501a905e1c4bd77
