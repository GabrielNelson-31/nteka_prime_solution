# N'teka Prime V2 — Integração administrativa

## Entregue nesta versão

- CRUD de utilizadores: listagem com pesquisa/estado, criação, detalhe, edição e mudança de estado.
- Atribuição de um perfil activo ao criar/editar utilizador, dentro de transacção SQL.
- Protecção da conta de administrador principal e bloqueio de auto-desactivação.
- CRUD básico de perfis, alteração de estado e sincronização de permissões.
- Consulta do catálogo de permissões.
- Consulta do histórico de actividades com pesquisa.
- Registo de auditoria nas operações administrativas implementadas.
- Dashboard ligado às contagens reais de utilizadores e perfis.
- Formulários POST protegidos pelo mecanismo CSRF existente e rotas protegidas pelas permissões do Router.

## Verificações realizadas

- `php -l` executado em todos os ficheiros PHP da aplicação (sem erros de sintaxe).
- Rotas existentes em `routes/admin.php` mantidas e associadas aos controllers agora implementados.

## Antes de colocar em produção

1. Fazer backup dos ficheiros e da base de dados.
2. Rever `config/database.php` e `config/app.php` para o ambiente de instalação.
3. Importar `database/nteka_prime.sql` apenas numa base nova; numa instalação existente, confirmar que as seis tabelas e respectivos índices/relacionamentos já existem.
4. Executar o projecto num ambiente PHP compatível com PHP 8.1+ e MySQL 8/MariaDB compatível.
5. Testar login, permissões por perfil, criação/edição de contas, activação/desactivação e auditoria com contas de teste.
6. Desactivar `app.debug` em produção e proteger `config/`, `database/` e `storage/` contra acesso HTTP directo.

## Limitações conhecidas desta entrega

- A listagem de utilizadores e auditoria ainda não têm paginação; a pesquisa é feita no servidor.
- O módulo de permissões é um catálogo de consulta; a atribuição é feita no formulário de edição de perfil.
- Não foi possível executar testes de integração contra MySQL sem credenciais/servidor de base de dados fornecidos.
- Não foram alteradas nem duplicadas as tabelas existentes do esquema N'teka Prime.
