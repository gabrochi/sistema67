# Corporativo 67 — Sistema Corporativo de Gestão

Sistema web PHP/MySQL para gestão corporativa de usuários com controle de acesso por níveis, dashboard interativo e CRUD completo.

---

## Estrutura de Pastas

```
sistema/
├── index.php                    ← Front Controller
├── .htaccess                    ← Rewrite para nginx/Apache
├── config/
│   ├── app.php                  ← Constantes globais
│   ├── database.php             ← Conexão PDO
│   └── database.sql             ← Script de criação do banco
├── routes/
│   └── web.php                  ← Roteador central
├── controllers/
│   ├── AuthController.php       ← Login / Logout
│   ├── DashboardController.php  ← Dashboard + gráficos
│   ├── UsuarioController.php    ← CRUD de usuários + upload
│   └── DepartamentoController.php ← CRUD de departamentos
├── models/
│   ├── UsuarioModel.php         ← Queries de usuários
│   ├── DepartamentoModel.php    ← Queries de departamentos
│   └── LogModel.php             ← Logs de auditoria
├── views/
│   ├── partials/
│   │   ├── header.php           ← Layout: sidebar + topbar
│   │   └── footer.php           ← Fechamento HTML + JS
│   ├── auth/login.php           ← Tela de login
│   ├── dashboard/index.php      ← Dashboard com gráficos
│   ├── usuarios/
│   │   ├── index.php            ← Listagem + filtros
│   │   └── form.php             ← Criação / edição
│   └── admin/
│       └── departamentos.php    ← CRUD de departamentos
├── middleware/
│   └── Auth.php                 ← Proteção de rotas por nível
├── helpers/
│   └── Session.php              ← Wrapper de sessão PHP
└── public/
    └── uploads/                 ← Fotos de perfil
```

---

## Requisitos Atendidos

| Requisito              | Implementação |
|------------------------|---------------|
| PHP                    | PHP 8.2+ puro, sem frameworks |
| MySQL                  | PDO com prepared statements |
| Sessão                 | `Session` helper com flash messages |
| Login / Logout         | `AuthController` + `password_verify` |
| Área administrativa    | Rotas protegidas por nível |
| CRUD                   | Usuários e Departamentos |
| Relacionamento tabelas | `usuarios.departamento_id` → `departamentos.id` |
| Interface responsiva   | CSS Grid + Flexbox, breakpoints mobile |
| Tema corporativo       | Paleta azul escuro profissional |
| README                 | Este arquivo |
| Dashboard              | Charts.js (doughnut, bar, line) |
| Gráficos               | 3 gráficos no dashboard |
| Upload                 | Foto de perfil (JPG/PNG/GIF/WEBP, 2MB) |
| Níveis de usuário      | `admin`, `gerente`, `operador` |
| Filtros                | Por nome, e-mail, nível, departamento, status |
| MVC                    | Controllers / Models / Views separados |

---

## Níveis de Acesso

| Nível     | Permissões |
|-----------|-----------|
| admin     | Tudo: criar, editar, deletar usuários e departamentos |
| gerente   | Ver e editar usuários, gerenciar departamentos |
| operador  | Apenas visualizar usuários |

---

## Setup (Docker / nginx)

1. Copie a pasta `sistema/` para `www/`
2. Execute o SQL no MySQL:
   ```bash
   mysql -h HOST -u root -p < sistema/config/database.sql
   ```
3. Ajuste `config/database.php` com suas credenciais
4. Adicione ao `nginx/default.conf`:
   ```nginx
   location /sistema/ {
       try_files $uri $uri/ /sistema/index.php?$query_string;
   }
   ```
5. `docker compose restart`
6. Acesse: `http://localhost:8000/sistema/login`

---

## Credenciais Demo

| Usuário       | E-mail               | Senha    | Nível   |
|---------------|----------------------|----------|---------|
| Administrador | admin@sistema.com    | password | admin   |
| João Gerente  | joao@sistema.com     | password | gerente |
| Maria Operadora | maria@sistema.com  | password | operador|

---

## Tecnologias

- **Backend:** PHP 8.2 (puro, padrão MVC)
- **Banco:** MySQL 8.0 via PDO
- **Frontend:** HTML5, CSS3 (variáveis, Grid, Flexbox)
- **Gráficos:** Chart.js 4
- **Ícones:** Font Awesome 6
- **Fonte:** Inter (Google Fonts)
- **Servidor:** nginx + PHP-FPM (Docker)
