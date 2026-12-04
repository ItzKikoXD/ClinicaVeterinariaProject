# VetCare — Clínica Veterinária

Portal Laravel MVC para apresentar a equipa clínica e as especialidades da VetCare. A pasta `Exemplo/` contém apenas material de referência do enunciado; o projeto está na raiz.

## Funcionalidades previstas

- Área pública: início com destaque aleatório, pesquisa, filtro, ordenação e paginação de veterinários/especialidades, páginas de detalhe e contactos.
- Pedidos de consulta: utilizadores autenticados escolhem animal, especialidade e data/hora pretendidas e, opcionalmente, veterinário; cada pedido fica associado à conta e pendente até confirmação pela clínica. Cada utilizador consulta e cancela apenas os seus pedidos pendentes.
- Área autenticada: conta pessoal, histórico dos próprios pedidos e painel reservado.
- Administração: CRUD de especialidades e veterinários, lista de pedidos de consulta e atualização dos estados pendente/confirmado/cancelado; os visitantes e utilizadores autenticados sem papel `admin` não podem gerir dados.
- MySQL: `especialidades` (1) → (N) `veterinarios`; veterinários têm descrição, imagem URL, email e dados de contacto.
- Autenticação segue o scaffold Blade do Laravel Breeze, adaptado ao layout VetCare; o login usa `LoginRequest` com validação e limitação de tentativas. O papel `admin` é atribuído apenas pelo seeder, nunca pelo formulário público.
- Cloudinary Widget para alojar fotografias dos veterinários.

## Execução local

Requisitos: PHP 8.3+, Composer, extensões `pdo_mysql`, `mbstring`, `openssl` e MySQL. A folha de estilos está servida diretamente de `public/css`, por isso não é necessário um passo de compilação frontend.

```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Configurar no `.env` a ligação MySQL, `CLOUDINARY_CLOUD_NAME`, `CLOUDINARY_UPLOAD_PRESET` e `ADMIN_PASSWORD`. O seeder cria a conta administrativa com `ADMIN_EMAIL`/`ADMIN_PASSWORD` quando a palavra-passe está definida; definir uma palavra-passe forte antes de executar em produção. Registos públicos recebem sempre o papel `user`. O formulário de contacto envia para `MAIL_FROM_ADDRESS`; o mailer de exemplo usa `log`, portanto configurar SMTP (`MAIL_MAILER=smtp` e credenciais `MAIL_*`) para entrega real.

## Deploy

1. Criar uma base MySQL no Aiven e preencher as credenciais no serviço Render. Aiven pode exigir TLS; disponibilizar o certificado CA como secret file e definir `MYSQL_ATTR_SSL_CA` para o respetivo caminho.
2. Criar um upload preset unsigned no Cloudinary e definir as duas variáveis `CLOUDINARY_*`.
3. Enviar o repositório para GitHub, ligar o repositório ao Render e usar o `render.yaml`/Dockerfile.
4. No arranque, o contentor executa `migrate --seed` automaticamente contra Aiven. Confirmar `APP_URL` e registar a URL pública.
5. Criar credenciais de teste e incluí-las no email de entrega apenas depois de confirmar o funcionamento do serviço.

## Relatório

Consultar [relatorio/mini-relatorio.md](relatorio/mini-relatorio.md). Completar identificação do aluno, log diário, links de deploy/GitHub e anexar uma exportação PDF conforme o modelo de capa académico indicado no enunciado.
