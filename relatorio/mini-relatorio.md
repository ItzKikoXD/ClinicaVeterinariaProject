# Escola Superior de Tecnologias e Gestão

## CTeSP em Tecnologias e Programação de Sistemas de Informação

### Aplicações Centradas em Redes · Projeto final

<br><br>

# VetCare
## Plataforma web de uma clínica veterinária

<br><br>

**Aluno:** (preencher nome completo)  
**Número:** (preencher número de aluno)  
**Docente:** (confirmar docente da turma: Hugo Perdigão ou Filipe Ornelas)  
**Ano letivo:** 2026/2027  
**Data de entrega:** 04/12/2026  
**Local e data:** Funchal, dezembro de 2026

<br><br>

**Projeto online:** [VetCare no Render](https://clinicaveterinariaproject.onrender.com/)  
**Repositório:** [ClinicaVeterinariaProject no GitHub](https://github.com/ItzKikoXD/ClinicaVeterinariaProject) (branch de deploy: `Teste`)

---

# 1. Identificação e objetivo

O projeto VetCare é uma aplicação web para apresentar uma clínica veterinária, a sua equipa e as respetivas especialidades, permitindo também gerir esses conteúdos e receber pedidos de consulta.

A aplicação foi desenvolvida no âmbito da unidade curricular **Aplicações Centradas em Redes**, do CTeSP em Tecnologias e Programação de Sistemas de Informação. O projeto é individual e utiliza o tema Clínica Veterinária.

# 2. Apresentação da aplicação

## 2.1 Modelos e relações

O modelo **Especialidade** guarda o nome e a descrição de cada área clínica. O modelo **Veterinário** guarda nome, biografia, email, telefone, fotografia e a especialidade a que pertence. A relação é de um-para-muitos: uma especialidade pode ter vários veterinários e cada veterinário pertence a uma especialidade.

O modelo **PedidoConsulta** regista os pedidos enviados por utilizadores autenticados. Cada pedido pertence à conta que o criou e a uma especialidade; pode indicar, opcionalmente, um veterinário dessa mesma especialidade. A escolha de veterinário é opcional para que a clínica possa encaminhar o pedido quando o tutor não tem preferência. Um utilizador pode consultar apenas os seus pedidos e cancelar os que ainda estejam pendentes.

As relações estão definidas nas migrations e nos modelos Eloquent. Uma conta pode ter vários pedidos; cada pedido pertence a um utilizador. As chaves estrangeiras impedem a eliminação de especialidades ainda referenciadas por veterinários ou pedidos; o veterinário de preferência de um pedido pode ser removido sem apagar o pedido. Os pedidos existentes antes da associação a contas mantêm `user_id` vazio e continuam disponíveis para o administrador.

## 2.2 Áreas e funcionalidades

### Área pública

- Página inicial com apresentação da clínica, especialidades, equipa e um veterinário aleatório em destaque.
- Listas e páginas de detalhe públicas para especialidades e veterinários.
- Pesquisa de veterinários por nome ou biografia, filtro por especialidade, ordenação ascendente/descendente e paginação.
- Formulário de contacto.
- Formulário autenticado de pedido de consulta com contacto do tutor, nome e tipo de animal, especialidade, veterinário opcional, data e hora pretendidas e mensagem adicional.
- Histórico privado dos pedidos do próprio utilizador, com possibilidade de cancelar pedidos ainda pendentes.
- Upload das fotografias dos veterinários para o Cloudinary.

### Área reservada e administração

O registo e o login seguem o scaffold Blade do Laravel Breeze, adaptado ao layout VetCare. O login valida credenciais e limita tentativas. Um registo público recebe sempre o papel `user`; não é possível escolher o papel de administrador no formulário.

Utilizadores autenticados acedem à sua área reservada, podem pedir consultas e consultar/cancelar apenas os pedidos associados à sua conta. Apenas utilizadores com o papel `admin` podem criar, editar e eliminar especialidades e veterinários, bem como consultar e gerir todos os pedidos de consulta.

Os pedidos começam no estado **pendente**. O administrador pode marcá-los como **confirmado** ou **cancelado**, ou eliminá-los. Enviar o formulário não confirma automaticamente uma consulta: a clínica deve contactar o tutor para confirmar a disponibilidade.

## 2.3 Regras de negócio

1. As páginas de especialidades, veterinários e contactos são públicas.
2. O formulário de pedido de consulta e o histórico pessoal exigem autenticação.
3. Um utilizador consulta e cancela apenas os pedidos associados à sua conta; só o administrador gere todos os pedidos.
4. Só um administrador gere especialidades e veterinários.
5. Cada veterinário pertence a uma especialidade.
6. Um pedido pode indicar um veterinário apenas se este pertencer à especialidade selecionada.
7. A data pretendida não pode ser anterior ao dia do pedido.
8. Uma especialidade com veterinários ou pedidos associados não pode ser eliminada.
9. Uma conta registada publicamente não recebe privilégios de administrador.
10. Um destaque aleatório é escolhido para as páginas públicas em cada pedido de página.

# 3. Tecnologias e opções tomadas

- **Laravel 13 e PHP 8.3:** framework MVC usado nas rotas, controllers, validação, autenticação e vistas Blade.
- **MySQL no Aiven:** guarda utilizadores, especialidades, veterinários e pedidos de consulta. As migrations criam as tabelas no arranque do contentor.
- **Cloudinary:** guarda fotografias como URLs, evitando guardar ficheiros binários na base de dados. O widget limita os uploads locais a JPG, JPEG, PNG e WebP, com máximo de 5 MB; o preset unsigned também restringe os formatos aceites.
- **Docker e Render:** empacotam e publicam a aplicação. As variáveis de configuração e credenciais são definidas no Render, não no repositório.
- **Layout Blade comum:** mantém cabeçalho, destaque, mensagens e rodapé consistentes nas páginas.
- **Interface responsiva:** adapta navegação, cartões, formulários e grelhas a ecrãs móveis.
- **Pedidos de consulta:** exigem uma conta para permitir histórico pessoal; são registados como pendentes para não sugerir que a disponibilidade está automaticamente confirmada. O utilizador acompanha apenas os seus próprios pedidos.
- **Contacto por email:** o formulário usa o mailer Laravel. Para envio efetivo, o ambiente de produção tem de estar configurado com credenciais SMTP; sem SMTP, o mailer de exemplo pode apenas escrever a mensagem no log.

# 4. Implementação e validação

As migrations e seeders foram executadas no deploy. A página pública foi aberta no Render, e o upload de uma imagem para o Cloudinary foi confirmado durante a configuração. A aplicação está publicada no endereço indicado na capa.

Antes da entrega, confirmar manualmente:

- registar um utilizador, pedir uma consulta e confirmar que o pedido aparece no histórico dessa conta e na administração como pendente;
- confirmar que um utilizador não consegue consultar pedidos pertencentes a outra conta;
- mudar o estado do pedido e verificar que o tutor e os dados escolhidos aparecem corretamente;
- criar, editar e eliminar uma especialidade sem registos associados;
- criar, editar e eliminar um veterinário e confirmar a especialidade no detalhe público;
- confirmar que a aplicação impede eliminar especialidades com referências;
- testar pesquisa, filtro, ordenação, paginação, destaque aleatório e upload de imagem;
- confirmar que um utilizador normal não vê nem acede às ações administrativas;
- verificar o envio real do formulário de contacto após configurar SMTP.

# 5. Log de atividade

| Data | Trabalho efetuado |
|---|---|
| 03/12/2026 | Análise do enunciado e definição do tema VetCare e dos modelos Especialidade e Veterinário. |
| 03/12/2026 | Implementação da aplicação Laravel: migrations, relações Eloquent, autenticação, permissões, CRUD, páginas públicas, pesquisa, ordenação, paginação, contacto e layout responsivo. |
| 03/12/2026 | Configuração do deploy Docker no Render, ligação MySQL ao Aiven, uploads de imagens ao Cloudinary e correção da ligação SSL e dos URLs HTTPS através do proxy do Render. |
| 03/12/2026 | Implementação de pedidos de consulta associados a utilizadores autenticados, histórico pessoal, cancelamento de pedidos pendentes e gestão administrativa; atualização deste relatório. Publicação desta última alteração no Render ainda por confirmar. |

# 6. Dados para a apresentação

- **URL do projeto:** https://clinicaveterinariaproject.onrender.com/
- **Repositório GitHub:** https://github.com/ItzKikoXD/ClinicaVeterinariaProject
- **Conta de administrador:** usar `ADMIN_EMAIL` e uma palavra-passe de demonstração forte configurada no Render.
- **Conta de utilizador:** registar uma conta de teste através da página pública de registo.

As credenciais devem ser de demonstração, não reutilizadas, e devem ser enviadas apenas no email de entrega solicitado pelo docente. Nunca incluir passwords, chaves API ou passwords do Aiven neste relatório nem no repositório.

---

## Elementos a completar pelo aluno antes de exportar para PDF

- Substituir os campos de nome e número de aluno na capa.
- Confirmar qual dos docentes corresponde à turma.
- Atualizar o log com a data em que o pedido de consulta for publicado e testado no Render.
- Confirmar os testes manuais acima e registar o resultado.
- Aplicar o modelo oficial de capa académica CTeSP fornecido pela escola e exportar o relatório final para PDF.
