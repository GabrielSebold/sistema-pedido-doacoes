# Solidariza

Sistema web em Laravel para conectar ONGs, doadores e voluntarios por meio de demandas de doacao.

## Funcionalidades

- Cadastro e login de ONG e doador.
- CPF obrigatorio para doadores e CNPJ obrigatorio para ONGs.
- Perfil do usuario com documento e situacao de bloqueio.
- Cadastro, edicao e remocao de necessidades pela ONG.
- Categorias de doacoes: alimentos, roupas, higiene e voluntariado.
- Controle de quantidade necessaria, recebida e restante.
- Registro de ajuda pelo doador.
- Confirmacao de recebimento pela ONG.
- Anexo de foto para comprovar doacao recebida.
- Cancelamento/exclusao de doacoes pendentes.
- Bloqueio de doador quando a ONG registra nao comparecimento.
- Historico de doacoes para ONG e doador.
- Painel com demandas atendidas e pendentes.

## Como rodar

```bash
composer install
php artisan migrate:fresh --seed
php artisan serve
```

Acesse `http://127.0.0.1:8000`.

## Contas de teste

- ONG: `ong@solidariza.test`
- Segunda ONG: `maosunidas@solidariza.test`
- Doador: `doador@solidariza.test`
- Voluntario com doacao pendente: `voluntario@solidariza.test`
- Marina: `marina@solidariza.test`
- Joao: `joao@solidariza.test`
- Beatriz: `beatriz@solidariza.test`
- Rafael: `rafael@solidariza.test`
- Patricia: `patricia@solidariza.test`
- Senha das contas de teste: `123456`

## Banco de dados

O projeto esta configurado com SQLite para facilitar a execucao local. Para usar MySQL, altere o `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=solidariza
DB_USERNAME=root
DB_PASSWORD=
```

Depois, crie o banco `solidariza` no MySQL e rode:

```bash
php artisan migrate:fresh --seed
```
