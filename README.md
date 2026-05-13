# Finance Chat Monorepo

Um monorepo profissional contendo um sistema de chatbot financeiro com backend Laravel 11 e frontend Vue 3.

## 📋 Descrição

Sistema de atendimento financeiro automatizado onde clientes podem consultar informações sobre suas faturas através de um chatbot inteligente. O cliente se identifica pelo CPF e tem acesso a informações detalhadas de suas faturas.

## 🚀 Tecnologias Utilizadas

### Backend (API)
- **Laravel 11** - Framework PHP moderno
- **PHP 8.3+** - Versão mais recente do PHP
- **Laravel Sanctum** - Autenticação via tokens API
- **Laravel Pint** - Code style fixer
- **MySQL 8** - Banco de dados relacional
- **Redis** - Cache e sessões (opcional)

### Frontend (Chat)
- **Vue 3** - Framework progressivo
- **Vite** - Build tool ultra-rápida
- **TypeScript** - Tipagem estática
- **Pinia** - Gerenciamento de estado
- **Vue Router** - Roteamento
- **Axios** - Cliente HTTP
- **Tailwind CSS** - Framework CSS utilitário

### DevOps
- **Docker & Docker Compose** - Containerização
- **Turborepo** - Build system para monorepos

## 🏗️ Estrutura do Projeto

```
finance-chat-monorepo/
├── api/                  # Backend Laravel 11
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   ├── Requests/
│   │   │   └── Resources/
│   │   ├── Models/
│   │   ├── Services/
│   │   └── Actions/
│   ├── database/
│   │   ├── migrations/
│   │   └── seeders/
│   ├── routes/
│   └── tests/
├── chat/                 # Frontend Vue 3
│   ├── src/
│   │   ├── components/
│   │   ├── views/
│   │   ├── stores/
│   │   ├── router/
│   │   └── services/
│   └── public/
├── docker/               # Configurações Docker
├── packages/             # Pacotes compartilhados (opcional)
├── docker-compose.yml
├── turbo.json
├── package.json
└── README.md
```

## 🐳 Como Rodar com Docker (Recomendado)

### Pré-requisitos
- Docker instalado
- Docker Compose instalado
- Node.js 18+ (apenas para rodar comandos Turborepo)

### Passos

1. **Clone o repositório**
```bash
git clone <url-do-repositorio>
cd finance-chat-monorepo
```

2. **Copie os arquivos de ambiente**
```bash
cp .env.example .env
cp api/.env.example api/.env
cp chat/.env.example chat/.env
```

3. **Suba os containers**
```bash
docker-compose up -d
```

4. **Instale as dependências da API**
```bash
docker-compose exec api composer install
```

5. **Gere a chave da aplicação Laravel**
```bash
docker-compose exec api php artisan key:generate
```

6. **Rode as migrações e seeders**
```bash
docker-compose exec api php artisan migrate --seed
```

7. **Acesse a aplicação**
- Frontend: http://localhost:5173
- Backend API: http://localhost:8000
- MySQL: localhost:3306
- Redis: localhost:6379

### Comandos Docker Úteis

```bash
# Ver logs em tempo real
docker-compose logs -f

# Parar todos os containers
docker-compose down

# Reconstruir containers
docker-compose build

# Acessar container da API
docker-compose exec api bash

# Acessar container do banco
docker-compose exec mysql mysql -u finance_user -p finance_db
```

## 💻 Como Rodar Localmente (Sem Docker)

### Pré-requisitos
- PHP 8.3+
- Composer
- Node.js 18+
- MySQL 8 ou MariaDB
- Redis (opcional)

### Backend (API)

1. **Navegue até a pasta da API**
```bash
cd api
```

2. **Instale as dependências**
```bash
composer install
```

3. **Configure o ambiente**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configure o banco de dados no `.env`**
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=finance_db
DB_USERNAME=root
DB_PASSWORD=sua_senha
```

5. **Rode as migrações e seeders**
```bash
php artisan migrate --seed
```

6. **Inicie o servidor**
```bash
php artisan serve
```

### Frontend (Chat)

1. **Navegue até a pasta do chat**
```bash
cd chat
```

2. **Instale as dependências**
```bash
npm install
```

3. **Configure o ambiente**
```bash
cp .env.example .env
```

4. **Inicie o servidor de desenvolvimento**
```bash
npm run dev
```

## 🔧 Comandos Úteis (Turborepo)

```bash
# Rodar todas as aplicações em desenvolvimento
npm run dev

# Rodar apenas a API
npm run dev:api

# Rodar apenas o frontend
npm run dev:chat

# Build de produção
npm run build

# Rodar linter
npm run lint

# Formatar código
npm run format
```

## 🔐 Autenticação e CPF de Teste

### CPF de Teste
Utilize o CPF **`12345678900`** para testar a aplicação.

**Cliente:** João da Silva  
**Email:** joao.silva@email.com

### Como Gerar Novo Token Sanctum

1. **Via endpoint de identificação:**
```bash
curl -X POST http://localhost:8000/api/auth/identify \
  -H "Content-Type: application/json" \
  -d '{"cpf": "12345678900"}'
```

2. **Resposta:**
```json
{
  "success": true,
  "data": {
    "token": "1|abc123...",
    "customer": {
      "id": 1,
      "name": "João da Silva",
      "cpf": "12345678900",
      "email": "joao.silva@email.com"
    }
  },
  "message": "Identificação realizada com sucesso"
}
```

3. **Use o token nas requisições protegidas:**
```bash
curl -X GET http://localhost:8000/api/customer/invoices \
  -H "Authorization: Bearer 1|abc123..."
```

## 📡 Endpoints da API

### Autenticação

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| POST | `/api/auth/identify` | Identificar cliente por CPF |

### Chat

| Método | Endpoint | Descrição | Auth |
|--------|----------|-----------|------|
| POST | `/api/chat/message` | Enviar mensagem | Sim |

### Faturas

| Método | Endpoint | Descrição | Auth |
|--------|----------|-----------|------|
| GET | `/api/customer/invoices` | Listar faturas do cliente | Sim |
| GET | `/api/customer/invoices/{id}` | Detalhes da fatura | Sim |

## 🤖 Funcionalidades do Chatbot

O chatbot opera com base em regras e intenções:

1. **Identificação** - Solicita CPF para autenticar o usuário
2. **Consulta de Faturas** - Lista faturas disponíveis
3. **Detalhes da Fatura** - Mostra detalhes de uma fatura específica
4. **Ajuda** - Exibe opções disponíveis

### Intenções Suportadas

- `saudacao` - Olá, bom dia, boa tarde, etc.
- `consultar_faturas` - Quero ver minhas faturas, faturas, etc.
- `detalhes_fatura` - Detalhes da fatura X
- `ajuda` - Ajuda, opções, menu
- `despedida` - Tchau, até logo, etc.

## 🧪 Testes

### Backend

```bash
cd api
vendor/bin/phpunit
```

### Frontend

```bash
cd chat
npm run test
```

## 🎨 Design System

O frontend utiliza Tailwind CSS com componentes customizados inspirados no shadcn-vue.

### Cores
- Primary: Azul (#3B82F6)
- Success: Verde (#10B981)
- Warning: Amarelo (#F59E0B)
- Danger: Vermelho (#EF4444)

### Dark Mode
Suporte completo a dark mode através das classes `dark:` do Tailwind.

## 🔄 Próximos Passos (Evolução)

1. **Integração com LLM**
   - Adicionar suporte a OpenAI GPT-4 ou similar
   - Implementar processamento de linguagem natural
   - Melhorar entendimento de contexto

2. **Novas Funcionalidades**
   - Pagamento de faturas via PIX
   - Negociação de dívidas
   - Histórico de pagamentos
   - Notificações push

3. **Melhorias Técnicas**
   - WebSockets para chat em tempo real
   - Rate limiting avançado
   - Monitoramento com Sentry
   - CI/CD pipeline

## 📄 Licença

Este projeto é open-source e está disponível sob a licença MIT.

## 👥 Contribuição

1. Fork o projeto
2. Crie uma branch para sua feature (`git checkout -b feature/AmazingFeature`)
3. Commit suas mudanças (`git commit -m 'Add some AmazingFeature'`)
4. Push para a branch (`git push origin feature/AmazingFeature`)
5. Abra um Pull Request

---

**Desenvolvido com ❤️ usando Laravel + Vue 3**
