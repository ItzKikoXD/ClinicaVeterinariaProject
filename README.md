# VetCare — Clínica Veterinária

A VetCare é uma aplicação web para apresentar os serviços de uma clínica veterinária e gerir veterinários, especialidades e pedidos de consulta. Foi desenvolvida em Laravel com o tema de uma clínica veterinária.

## Funcionalidades

### Área pública

- Página inicial com destaques aleatórios de veterinários e especialidades.
- Listagem e páginas de detalhe de veterinários e especialidades.
- Pesquisa, filtros, ordenação e paginação das listagens.
- Informação e formulário de contacto.
- Registo e início de sessão de utilizadores.

### Área reservada

- Os utilizadores autenticados podem pedir consultas e consultar ou cancelar os seus próprios pedidos pendentes.
- Os pedidos ficam associados à conta que os criou.
- A área de administração é exclusiva a utilizadores com o papel de administrador.
- O administrador pode criar, consultar, editar e eliminar veterinários e especialidades, bem como consultar pedidos de consulta e atualizar o seu estado.

## Modelos e relação

- **Especialidade**: contém a informação de uma área de atendimento da clínica.
- **Veterinário**: contém os dados profissionais e de contacto de um membro da equipa e pertence a uma especialidade.
- **Relação**: uma especialidade pode ter vários veterinários; cada veterinário pertence a uma especialidade.
- **Pedido de consulta**: guarda os dados do pedido, o estado e a relação com o utilizador que o submeteu.

As páginas públicas apresentam listas e detalhes de especialidades e veterinários. Os formulários de administração permitem gerir ambos os modelos.

## Tecnologias e serviços

- Laravel, PHP e Blade.
- MySQL alojado no Aiven.
- Render para alojamento da aplicação.
- Cloudinary para alojar fotografias dos veterinários.
- Autenticação com permissões distintas para utilizadores e administradores.

## Publicação

A aplicação é publicada no Render e utiliza a base de dados MySQL do Aiven. Durante a criação do contentor, o Dockerfile instala as dependências da aplicação. No arranque, executa automaticamente as migrações e os seeders antes de iniciar o servidor web. As fotografias dos veterinários são carregadas para o Cloudinary. As credenciais e chaves são configuradas como variáveis de ambiente no serviço Render e não devem ser guardadas no repositório.

## Relatório

O relatório do projeto encontra-se em [relatorio/mini-relatorio.md](relatorio/mini-relatorio.md).
