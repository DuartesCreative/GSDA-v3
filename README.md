# 🚗 GSDA v3 — Sistema de Cadastro de Veículos

> Sistema web para cadastrar, consultar e gerenciar veículos, com histórico de multas, batidas e leilões.

## Funcionalidades

- 🔐 Login com senha em hash e proteção **CSRF**
- 📊 Dashboard com totais de veículos, multas e batidas
- 🚘 CRUD completo de veículos (modelo, ano, chassi, cor, aro, proprietário, modificações, fotos)
- 🔨 Registro de leilão (ano, valor, fotos)
- 🔎 Busca por modelo, chassi ou proprietário

## Tecnologias

- **PHP** (mysqli)
- **MySQL**
- **Tailwind CSS**

## Como rodar

1. Tenha PHP 8+ e MySQL instalados.
2. Configure o banco por variáveis de ambiente (opcional, os padrões estão em `config.php`):
   `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`
3. Suba o servidor:
   ```bash
   php -S localhost:8000
   ```
4. Acesse `http://localhost:8000/setup.php` para criar o banco, as tabelas e o usuário administrador.
5. **Apague o `setup.php`** depois e troque a senha padrão do admin.

---

Feito por [Arthur Duarte](https://github.com/DuartesCreative)
