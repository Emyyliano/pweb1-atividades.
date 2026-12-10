# Sábado letivo (28/11/2026): do PHP ao Laravel com apoio de LLM

**Aluno(a):** Emyliano Carvalho Costa  
**Tema:** 14 — Transporte Escolar  
**Problema que o sistema resolve:** O sistema permite consultar a frota escolar, cadastrar ônibus e vans durante a sessão e estimar o custo das viagens pela distância percorrida.  
**Versão do Laravel:** [cole aqui a saída de `php artisan --version`]

## Como rodar

Na pasta do projeto Laravel, execute no PowerShell:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Se `.env` e a chave da aplicação já estiverem configurados, pule `Copy-Item` e `php artisan key:generate`. Se a migração perguntar se deve criar o banco SQLite, confirme. Abra o endereço que o servidor mostrar no terminal.

## Classes do domínio (R02)

Pasta: `app/Domain/Transporte`

| Classe | Mãe ou filha | O que o método polimórfico faz nela |
| --- | --- | --- |
| `Veiculo` | Mãe (abstrata) | Declara `calcularCusto(int $quilometros): float`, que as classes filhas implementam. |
| `Onibus` | Filha | Multiplica a distância por R$ 5,50 por quilômetro. |
| `Van` | Filha | Multiplica a distância por R$ 3,20 por quilômetro. |

## Rotas (R10)

| Verbo | Endereço | Nome | Quem atende |
| --- | --- | --- | --- |
| `GET`, `HEAD` | `/` | `inicio` | Closure que renderiza a view `inicio`. |
| `ANY` | `/inicio` | — | `RedirectController`, que redireciona para `/` com status `302`. |
| `GET`, `HEAD` | `/manutencao` | — | Closure que devolve a mensagem de manutenção com status `503`. |
| `GET`, `HEAD` | `/simular/{quantidade}` | — | Closure que chama `Onibus::calcularCusto()` para a distância informada. |
| `GET`, `HEAD` | `/sobre` | — | Closure que devolve uma descrição do sistema. |
| `GET`, `HEAD` | `/status` | — | Closure que devolve os dados do sistema em JSON. |
| `GET`, `HEAD` | `/veiculos` | `veiculos.index` | `VeiculoController@index`, que mostra a lista da frota. |
| `POST` | `/veiculos` | `veiculos.store` | `VeiculoController@store`, que valida e salva o cadastro na sessão. |
| `GET`, `HEAD` | `/veiculos/json` | `veiculos.json` | `VeiculoController@json`, que exporta a frota em JSON. |
| `GET`, `HEAD` | `/veiculos/novo` | `veiculos.create` | `VeiculoController@create`, que abre o formulário. |
| `GET`, `HEAD` | `/veiculos/{indice}` | `veiculos.show` | `VeiculoController@show`, que mostra o detalhe do veículo ou retorna `404` se o índice não existe. |
| `GET`, `HEAD` | Endereço sem rota correspondente | — | `Route::fallback`, que renderiza `nao-encontrada` com status `404`. |