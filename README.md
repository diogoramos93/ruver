# Ruver — Plataforma de Inscrições Esportivas e Eventos (White-Label)

Plataforma web desenvolvida em **Laravel 13**, **Tailwind CSS** e **Alpine.js** para gestão de eventos esportivos, venda de ingressos com split de pagamentos, formulários dinâmicos, check-in por QR Code, resultados de provas e operação white-label por domínio personalizado.

---

## Principais Funcionalidades

### 1. Portal Público e White-Label (`IdentifyTenant`)
- Listagem de eventos ativos com busca, paginação/scroll infinito e favoritos.
- Suporte a **domínio personalizado por organizador** via middleware [IdentifyTenant](app/Http/Middleware/IdentifyTenant.php) (logo, ícone/favicon, cor da marca e filtragem exclusiva de eventos do organizador).
- Páginas de evento com tags Open Graph, cronômetro de encerramento, lotes/categorias, regulamento e divulgação de resultados.

### 2. Autenticação por Perfil
- **Atleta (`cliente`):** Login rápido por **CPF + WhatsApp/Telefone** (`POST /login-atleta`) com normalização automática de dígitos/DDI e proteção contra força bruta (`RateLimiter`), além da aba tradicional de **E-mail e Senha** (para estrangeiros com passaporte, organizadores e administradores).
- **Cadastro (`/register`):** Validação de unicidade de CPF (ignorando máscara) ou Passaporte, WhatsApp/Telefone obrigatório e aceite dos Termos de Uso (`/p/termos-de-uso`).
- **Organizador (`organizador`):** Acesso ao painel `/painel`.
- **Super Admin (`admin`):** Acesso ao painel `/admin` (usuário inicial definido em `database/seeders/DatabaseSeeder.php`).

### 3. Checkout, Regras de Inscrição e Pagamentos (Asaas)
- Seleção de múltiplos ingressos e produtos/kits adicionais por participante.
- Formulários dinâmicos customizáveis por evento e lote.
- Regra de idade mínima e desconto de 50% para idosos (60+ anos) quando habilitado no lote.
- Cupons de desconto com validação de vigência, limite de usos e aplicação no backend.
- Aceite obrigatório de regulamento do evento e **Termos de Uso** (carregados dinamicamente da página pública `termos-de-uso` quando publicada).
- Integração com **Asaas** (`AsaasPaymentService`):
  - **PIX** (QR Code dinâmico + Copia e Cola com expiração de **15 minutos**).
  - **Cartão de Crédito** e **Boleto Bancário** (vencimento de 1 dia no gateway e liberação de estoque após 3 dias se pendente).
  - **Split de pagamento** configurável por organizador (absorver ou repassar taxa da plataforma).
  - **Webhook Asaas** (`POST /webhook/asaas`) validado por `asaas-access-token` do organizador para confirmação automática ou cancelamento/devolução de estoque.
- Rotina agendada (`tickets:release-expired`) rodando a cada minuto para cancelar pedidos expirados e devolver ingressos ao estoque.

### 4. Ingressos, Portaria (Check-in) e Resultados
- **Meus Ingressos (`/meus-ingressos`):** Acesso aos pedidos, status de pagamento e ingresso compartilhável com URL assinada (`/ingresso/{participant}`).
- **Portaria / Check-in (`/validar/{id}/{documento}`):** Validação exclusiva para `organizador` (dono do evento) e `admin`, conferindo CPF/Passaporte normalizado, pagamento confirmado e evitando dupla entrada.
- **Resultados (`/resultados` e `/evento/{slug}/resultados`):** Leitura automática de arquivos Weclex (`.clac` / `.clax`) e RaceTag (`results.json`).

### 5. Painel Super Admin (`/admin`) e Páginas Públicas (`/p/{slug}`)
- Dashboard financeiro consolidado (faturamento bruto e receita de taxas), gestão de organizadores e moderação de eventos.
- **Páginas Públicas (`/admin/paginas`):** CRUD completo para criar páginas institucionais (como *Termos de Uso* e *Política de Privacidade*) com editor Markdown seguro contra XSS (`Str::markdown`), slug editável, status `Publicada` / `Rascunho` (rascunhos retornam `404`), botão de copiar link direto (`/p/{slug}`) e flag opcional `exibir_no_rodape` com exibição automática no rodapé das views públicas via `AppServiceProvider`.

---

## Requisitos e Instalação Local

- PHP `>= 8.3`
- Composer
- Node.js & NPM
- SQLite ou MySQL/MariaDB

```bash
# 1. Instalar dependências PHP e JS
composer install
npm install

# 2. Configurar ambiente
cp .env.example .env
php artisan key:generate

# 3. Criar tabelas e usuário Super Admin
php artisan migrate --seed

# 4. Criar link simbólico do storage e compilar assets
php artisan storage:link
npm run build
```

Para rodar localmente com agendador de tarefas (expiração de PIX/pedidos):
```bash
php artisan serve
php artisan schedule:work
```

---

## Variáveis de Ambiente Principais (`.env`)

Além das configurações padrão do Laravel (`APP_URL`, `DB_*`, `SESSION_DRIVER`, `CACHE_STORE`), o projeto utiliza em `config/services.php`:

```env
ASAAS_ENV=sandbox            # sandbox ou production
ASAAS_MASTER_API_KEY=        # Chave master da plataforma (opcional se usar apenas chaves por organizador)
ASAAS_MASTER_WALLET_ID=      # Wallet ID master para receber o split da taxa da plataforma
```

---

## Deploy e Atualização em Produção

1. **Puxar código e atualizar dependências/assets:**
   ```bash
   git pull origin main
   composer install --no-dev --optimize-autoloader
   npm install && npm run build
   ```
2. **Aplicar migrations pendentes e caches:**
   ```bash
   php artisan migrate --force
   php artisan storage:link
   php artisan optimize:clear && php artisan config:cache && php artisan route:cache && php artisan view:cache
   ```
3. **Cron Job no servidor (obrigatório para liberar ingressos expirados a cada minuto):**
   ```cron
   * * * * * cd /caminho/para/seu/projeto && php artisan schedule:run >> /dev/null 2>&1
   ```
4. **Páginas institucionais iniciais:**
   No painel `/admin/paginas`, crie a página com slug **`termos-de-uso`** (status *Publicada*) para abastecer automaticamente o link do cadastro (`/register`), o modal de termos no `/checkout` e o rodapé (se marcado *Marcar para rodapé*).

*(Consulte também o guia operacional rápido em [LER.txt](LER.txt)).*
