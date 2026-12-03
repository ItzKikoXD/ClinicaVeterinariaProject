# Mini-relatório — VetCare Clínica Veterinária

> Completar os campos entre parênteses antes da entrega e aplicar o modelo de capa CTeSP pedido pelo docente.

## Identificação

- **Aluno:** (nome e número)
- **Curso/unidade curricular:** CTeSP Tecnologias e Programação de Sistemas de Informação — Aplicações Centradas em Redes
- **Tema:** Gestão e divulgação de uma clínica veterinária
- **Links:** GitHub (preencher) · Render (preencher)

## Apresentação do projeto

A VetCare é uma aplicação web para divulgar a equipa e os serviços de uma clínica veterinária e gerir os respetivos registos. Os modelos principais são **Especialidade** e **Veterinário**: uma especialidade pode ter vários veterinários e cada veterinário pertence a uma especialidade. O perfil do veterinário inclui nome, biografia, email, telefone e URL da fotografia.

Visitantes podem consultar listas, filtrar e ordenar resultados, ver detalhes públicos e contactar a clínica. Utilizadores autenticados têm acesso à área reservada. Apenas administradores podem criar, editar ou eliminar especialidades e veterinários. Contas registadas publicamente recebem o papel de utilizador, nunca o de administrador.

## Decisões de implementação

- Laravel segue MVC; migrations e relações Eloquent mantêm integridade entre especialidades e veterinários.
- O fluxo de autenticação Blade segue o scaffold do Laravel Breeze. O middleware de papel limita a gestão ao administrador.
- A apresentação pública tem um layout comum e mostra um veterinário aleatório como destaque em cada pedido de página.
- Pesquisa por nome/biografia e filtro por especialidade, ordenação ascendente/descendente e paginação facilitam a consulta em dispositivos diferentes.
- A imagem é armazenada como URL do Cloudinary para não guardar ficheiros binários na base de dados.
- MySQL no Aiven e aplicação Docker no Render permitem disponibilizar a aplicação; configuração sensível fica em variáveis de ambiente.

## Log de atividade

| Data | Trabalho efetuado |
|---|---|
| (dd/mm/aaaa) | (descrever implementação, decisões, validação e deploy realizados nesse dia) |

## Acesso de demonstração

- **Administrador:** (email e palavra-passe de demonstração; preencher após configurar)
- **Utilizador:** (email e palavra-passe de demonstração; preencher após registo)

Não publicar palavras-passe pessoais ou reutilizadas. Criar contas específicas para a apresentação e removê-las/rodar as credenciais depois da avaliação.
