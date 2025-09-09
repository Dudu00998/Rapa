# Rapa

RAPA - Sistema de Resgate de Animais Perdidos e Abandonados

Descrição do Projeto
O RAPA é uma plataforma web desenvolvida em PHP para facilitar o resgate, adoção e localização de animais abandonados ou desaparecidos. O sistema permite que usuários cadastrem animais para adoção, reportem pets desaparecidos e demonstrem interesse em adotar animais disponíveis.

Funcionalidades Principais
Cadastro e autenticação de usuários

Gerenciamento de perfis de animais (cadastro, edição, exclusão)

Sistema de busca avançada com filtros por espécie, status, sexo e fase de vida

Demonstração de interesse em animais para adoção

Gestão de localização para animais desaparecidos

Painel administrativo para gerenciar interesses e animais cadastrados

Tecnologias Utilizadas
Backend: PHP 7.4+

Banco de Dados: MySQL

Frontend: HTML5, CSS3, JavaScript, Bootstrap

Sessões: PHP Sessions para autenticação

Upload de arquivos: Sistema de upload de imagens

Estrutura de Arquivos
text
rapa/ \
├── animal_detalhes.php      # Detalhes completos do animal \
├── animal_mudanca.php       # Edição de dados do animal \
├── buscar_interesses.php    # Consulta de interesses em animais \
├── cadastrar_animal.php     # Cadastro de novos animais \
├── cadastro.php             # Cadastro de usuários \
├── conexao.php              # Configuração de conexão com BD \
├── consulta.php             # Sistema de busca de animais \
├── editar_usuario.php       # Edição de perfil de usuário \
├── excluir_animal.php       # Exclusão de animais \
├── excluir_interesse.php    # Remoção de interesses \
├── funcao.php               # Funções auxiliares \
├── login.php                # Sistema de autenticação \
├── meus_dados.php           # Perfil do usuário \
├── usu_interesse.php        # Registro de interesse em animais \
├── usu_sair.php             # Logout do sistema \
├── verificar_login.php      # Verificação de sessão \
└── animal_fotos/            # Diretório de upload de imagens \

Configuração do Ambiente
Pré-requisitos
Servidor web (Apache/Nginx)

PHP 7.4 ou superior

MySQL 5.7 ou superior

Extensão PHP MySQLi habilitada

Instalação
Clone o repositório:

bash
git clone [url-do-repositorio]
cd rapa
Configure o banco de dados:

Importe o arquivo SQL (será fornecido posteriormente)

Atualize as credenciais no arquivo conexao.php

Configure permissões:

bash
chmod 755 animal_fotos/
chmod 644 *.php
Acesse a aplicação:

Abra o navegador e acesse http://localhost/rapa

Configuração do Banco de Dados
O arquivo conexao.php contém as configurações de conexão com o banco de dados:

php
<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "rapa";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>

Sistema de Autenticação
O sistema utiliza sessões PHP para gerenciar a autenticação dos usuários:

Login: login.php - Valida credenciais e inicia sessão

Verificação: verificar_login.php - Checa se usuário está logado

Logout: usu_sair.php - Encerra a sessão do usuário

Funcionalidades Detalhadas
Cadastro de Animais (cadastrar_animal.php)
Upload de fotos com validação

Campos obrigatórios para animais desaparecidos

Transações para garantir consistência dos dados

Sistema de Busca (consulta.php, funcao.php)
Filtros por: nome, espécie, status, sexo, fase

Exibição em cards responsivos

Interface amigável para usuários

Gestão de Interesses (usu_interesse.php, buscar_interesses.php)
Usuários podem demonstrar interesse em animais

Donos visualizam interessados

Prevenção de auto-interesse

Tratamento de Erros
O sistema inclui tratamento robusto de erros:

Validação de formulários

Verificação de permissões

Mensagens de erro amigáveis

Rollback de transações em operações críticas

Segurança
Prevenção contra SQL Injection usando prepared statements

Validação de tipos de arquivo no upload de imagens

Verificação de sessões e permissões

Sanitização de dados de entrada

Contato
Este README será atualizado com mais informações assim que os demais arquivos (páginas frontend e estrutura do banco de dados) forem disponibilizados.

Documentação em desenvolvimento. Aguardando complemento dos arquivos restantes para finalizar a documentação completa.
