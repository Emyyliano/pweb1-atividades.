# Respostas — Aula 07

**Aluno:** Emyliano Carvalho Costa  
**Tema:** 14 — Transporte Escolar

## T01 — Ponto de partida

A revisão começou a partir de uma cópia do projeto de Transporte Escolar do sábado letivo.

O mapa inicial está em [rotas-antes.txt](rotas-antes.txt) e contém 12 rotas.

### Testes da cópia

### Testes da cópia

- **Lista (`/veiculos`):** a página abriu e mostrou os três veículos iniciais da frota.
- **Detalhe (`/veiculos/0`):** a página mostrou o ônibus `ABC-1234`, sua capacidade de 44 lugares e os custos estimados da viagem.
- **Cadastro (`/veiculos/novo`):** cadastrei uma van com 15 lugares. O sistema voltou para a lista e mostrou o veículo cadastrado e a mensagem de sucesso.

## T02 — Filtros do mapa de rotas

### Filtro por método

```
POST       veiculos ..................................................... veiculos.store › VeiculoController@store
```

### Filtro por nome

```text
GET|HEAD   veiculos ..................................................... veiculos.index › VeiculoController@index
  POST       veiculos ..................................................... veiculos.store › VeiculoController@store
  GET|HEAD   veiculos/json .................................................. veiculos.json › VeiculoController@json
  GET|HEAD   veiculos/novo .............................................. veiculos.create › VeiculoController@create
  GET|HEAD   veiculos/{indice} .............................................. veiculos.show › VeiculoController@show
```

### Filtro por caminho

```text
  GET|HEAD   veiculos ..................................................... veiculos.index › VeiculoController@index
  POST       veiculos ..................................................... veiculos.store › VeiculoController@store
  GET|HEAD   veiculos/json .................................................. veiculos.json › VeiculoController@json
  GET|HEAD   veiculos/novo .............................................. veiculos.create › VeiculoController@create
  GET|HEAD   veiculos/{indice} .............................................. veiculos.show › VeiculoController@show
```

### Middleware

```text
  GET|HEAD   / ........................................................................... inicio › routes/web.php:7  
             ⇂ web
  ANY        inicio ........................................................ Illuminate\Routing › RedirectController  
             ⇂ web
  GET|HEAD   manutencao .......................................................................... routes/web.php:28  
             ⇂ web
  GET|HEAD   simular/{quantidade} ................................................................ routes/web.php:21  
             ⇂ web
  GET|HEAD   sobre ............................................................................... routes/web.php:12
             ⇂ web
  GET|HEAD   status .............................................................................. routes/web.php:14
             ⇂ web
  GET|HEAD   veiculos ..................................................... veiculos.index › VeiculoController@index
             ⇂ web
  POST       veiculos ..................................................... veiculos.store › VeiculoController@store
             ⇂ web
  GET|HEAD   veiculos/json .................................................. veiculos.json › VeiculoController@json
             ⇂ web
  GET|HEAD   veiculos/novo .............................................. veiculos.create › VeiculoController@create
             ⇂ web
  GET|HEAD   veiculos/{indice} .............................................. veiculos.show › VeiculoController@show
             ⇂ web
  GET|HEAD   {fallbackPlaceholder} ............................................................... routes/web.php:42
             ⇂ web
```

### O que os filtros mostraram

`--name` filtra pelo nome da rota, como `veiculos.index`. `--path` filtra pelo endereço, como `/veiculos/novo`. No mapa inicial, ambos mostraram as mesmas cinco rotas da frota. A opção `-v` mostrou o grupo `web`, que dá suporte à sessão, à proteção CSRF e às mensagens de validação no formulário.

## T03 — Views e redirecionamento permanente

### Resultados dos testes

- `/sobre`: mostrou Versão 2.0 · Cadastro de veículos e estimativa de custo por quilômetro.
- `/catalogo`: HTTP 301 e /veiculos
- `/inicio`: HTTP 302 e /
- `/manutencao`: 503 Service Unavailable, text/html; charset=utf-8 e Sistema em manutenção Tente novamente mais tarde.

### Explicação

O redirecionamento `301` de `/catalogo` indica que o endereço antigo mudou permanentemente para `/veiculos`. O `302` de `/inicio` indica um redirecionamento temporário para `/`.

Usei `Route::view` para renderizar páginas que recebem dados fixos. A página `/sobre` recebe a versão `2.0`. A página `/manutencao` exibe uma mensagem e devolve `503` de propósito. Um controller é útil quando a rota precisa consultar dados, validar entradas ou tomar decisões antes de responder.

## T04 — Contato e eco

- Formulário vazio: The mensagem field is required.
- Formulário com mensagem válida: Mensagem recebida!
- `DELETE /contato`: [HTTP 405]. A rota aceita apenas GET e POST, então espero `405`.
- `POST /contato` sem token: [HTTP 419]. O POST está cadastrado, mas precisa de um token CSRF válido. Espero `419`.
- `GET /eco?x=1`: {"verbo":"GET","dados":{"x":"1"}}. Espero que mostre o verbo `GET` e o parâmetro `x` com valor `"1"`.
- `PUT /eco` sem token: [HTTP 419]. A rota aceita PUT, mas o middleware pode barrar a requisição antes de executar a closure. Espero `419`.