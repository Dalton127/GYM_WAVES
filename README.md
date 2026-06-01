# GYM Waves

Projeto web em PHP com conexão MySQL para XAMPP.

## Descrição
- Página inicial com fotos de equipamentos de academia.
- Tela de cadastro para personal trainers e atletas.
- Registro de data e valor pago pelo atleta.
- Página de notificações para atletas que não pagaram.
- Funcionalidade de editar e excluir personals e atletas.
- Marcar atletas como pagos diretamente na tela de notificações.

## Instalação
1. Copie a pasta `GYM_Waves` para `C:\xampp\htdocs`.
2. Abra o painel do XAMPP e inicie Apache e MySQL.
3. Importe `init.sql` no phpMyAdmin ou execute-o pelo MySQL.
4. Acesse `http://localhost/GYM_Waves`.

## Banco de dados
- Nome: `gym_waves`
- Tabelas: `personals`, `athletes`

## Conexão
O arquivo `db.php` usa:
- Host: `localhost`
- Usuário: `root`
- Senha: `` (vazio)

Se o seu XAMPP usa senha, ajuste `db.php`.
