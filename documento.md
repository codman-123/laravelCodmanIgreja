# Documento do Sistema - Laravel Codman Igreja

## Visão geral
O sistema é uma plataforma web para gestão administrativa, académica e comunitária de uma igreja/escola, com áreas públicas e áreas internas para membros, alunos e equipa administrativa.

## O que o sistema faz

### 1) Área pública
- Exibe página inicial, perfil institucional, actividades, cursos e detalhes de conteúdos.
- Disponibiliza secção informativa “sobre/acerca”.

### 2) Autenticação e segurança de acesso
- Login/logout de utilizadores.
- Login social com Google.
- Recuperação de palavra-passe por e-mail.
- Recuperação de palavra-passe por telefone com código.
- Edição de perfil do utilizador autenticado.

### 3) Gestão de utilizadores e perfis
- Cadastro e gestão de utilizadores (incluindo professores, secretários e alunos).
- Gestão de níveis de acesso.
- Acompanhamento de alunos matriculados e não matriculados.

### 4) Gestão territorial e estrutural
- Gestão de províncias e municípios.
- Gestão de sedes.

### 5) Gestão académica
- Gestão de cursos, módulos e submódulos.
- Gestão de turmas.
- Matrículas individuais e em lote.
- Verificações de capacidade de turma e listagens de apoio para matrícula.
- Gestão de avaliações e notas.
- Registo de frequências/presenças por turma.

### 6) Gestão de actividades comunitárias
- Cadastro e gestão de actividades.
- Registo e controlo de frequência em actividades.
- Geração de relatórios de presença em actividades.

### 7) Grupos, departamentos e solicitações
- Gestão de grupos e departamentos.
- Adição/remoção de membros em grupos e departamentos.
- Fluxo de solicitações de membros para grupos/departamentos.

### 8) Área do aluno
- Painel do aluno com:
  - perfil,
  - disciplinas,
  - avaliações,
  - frequências,
  - actividades.

### 9) Notificações
- Listagem de notificações.
- Marcação de notificações como lidas (individual e em lote).
- Remoção de notificações.

### 10) Relatórios
- Relatórios administrativos para utilizadores, alunos, turmas, frequências, matrículas, avaliações, módulos, submódulos, cursos, sedes, actividades, municípios e províncias.
- Relatórios específicos para perfil de secretário.

## Perfis principais no sistema
- **Administrador**
- **Secretário**
- **Professor**
- **Membro/Utilizador autenticado**
- **Aluno**

## Tecnologias base
- **Backend:** Laravel (PHP 8.2+)
- **Frontend:** Blade + Vite + Bootstrap/Tailwind + bibliotecas JS (DataTables, Chart.js, Select2, SweetAlert2)
- **Integrações:** Google OAuth (Socialite), Twilio (recuperação por telefone)
- **Relatórios/Documentos:** geração com mPDF
