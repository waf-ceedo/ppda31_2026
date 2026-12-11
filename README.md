# Sistema de Login – Avaliação de Recuperação (3º Trimestre)

Sistema simples de login em PHP + MySQL. O código está pronto, mas **sem as credenciais do banco de dados**. Sua missão é fazê-lo funcionar no seu computador e depois publicá-lo na internet.

## Arquivos

| Arquivo | Função |
|---|---|
| `index.php` | Tela de login |
| `login.php` | Valida usuário e senha |
| `painel.php` | Área restrita (só acessa logado) |
| `logout.php` | Encerra a sessão |
| `conexao.php` | Conexão com o banco **(preencher credenciais)** |
| `banco.sql` | Cria a tabela e o usuário de teste |
| `style.css` | Estilo das páginas |

## Etapa 1 – Ambiente local

1. Faça o **clone** deste repositório para dentro da pasta `htdocs` do XAMPP.
2. Inicie o Apache e o MySQL no XAMPP.
3. No phpMyAdmin local, crie o banco `sistema_login`.
4. Edite o `banco.sql` colocando **o seu nome completo** no lugar indicado e importe o arquivo.
5. Preencha o bloco **AMBIENTE LOCAL** do `conexao.php`.
6. Acesse `http://localhost/<pasta-do-projeto>` e faça login com:
   - Usuário: `aluno`
   - Senha: `Recupera@2026`

O painel deve mostrar o seu nome. Faça **commit** e **push** das alterações.

## Etapa 2 – Publicação

1. **Subdomínio:** no registro.br, crie na zona DNS do domínio indicado pelo professor o subdomínio `seunome.dominio.com.br`, apontando para a Hostinger.
2. **Hospedagem:** no hPanel da Hostinger, adicione o subdomínio.
3. **Banco de dados:** crie um banco MySQL e um usuário na Hostinger. Importe o `banco.sql` (com o seu nome) pelo phpMyAdmin de lá.
4. **Credenciais:** preencha o bloco **AMBIENTE DE PRODUÇÃO** do `conexao.php`, faça commit e push.
5. **Deploy via Git:** na Hostinger, conecte o repositório do GitHub à pasta pública do subdomínio e faça o deploy.
6. **Teste:** acesse o subdomínio e faça login. O painel deve mostrar o seu nome e o endereço do subdomínio.

## Entrega

- Link do repositório no GitHub: ______________________________
- Endereço do subdomínio funcionando: ______________________________

## Critérios de avaliação

| Critério | Pontos |
|---|---|
| Clone, ambiente local funcionando, commit e push | 2,5 |
| Subdomínio criado e apontando para a Hostinger | 2,0 |
| Banco de produção criado e tabela importada (com seu nome) | 2,0 |
| Deploy via Git na Hostinger e login funcionando no subdomínio | 3,5 |
| **Total** | **10,0** |

> Dica: se aparecer "Falha na conexão", leia o detalhe da mensagem. Ele diz o que está errado.
