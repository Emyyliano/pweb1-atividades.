# Aula 06: Laravel na prática

Nome: Emyliano Carvalho Costa

Projeto: `aula06-pratica` (Feira Digital)

## A01: Meu cartão de visita

### Saídas
<!-- curl.exe -i de /meu-nome e de /cartao -->
```
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.0
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 15:17:34 GMT
Set-Cookie: XSRF-TOKEN=eyJpdiI6IjdsMkF0Skp3djdmRENhclN0cldZWVE9PSIsInZhbHVlIjoiNXJtTDlsTi9kQnl5c05kN3h3WDFydVhycitWb0xkbXJoUGZWYWJDTFovNkpPOFAxb1NKV2IvaWM4dVZCeUZtWDYyclQzTE0wQmlUMU5QM0lKTlBsMS96NVFqWWVZU0xCRlBxODRYOFhOckhJL2JKTmZUZ1lpMUtnVEpOUHo5VXkiLCJtYWMiOiI5OGY1Zjc3NDA4ZTQxYWZjODcwMTQxOTRhMDc3NmVlZmUxMjAwNzJiN2E2OTFkOWJjZGNiNDkwODVmMWEyNzMyIiwidGFnIjoiIn0%3D; expires=Wed, 02 Dec 2026 17:17:34 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6IkV4NysvT25vMVJZQldDbDlaY2R1V0E9PSIsInZhbHVlIjoiY0tKbWd5aDdUWUU0SlN6bUNnWXJFTVMzUkd0RURoaVo2Rm51TklOWEFXVDA3blRaU0JZWHFQY2loVUFUQUdWWUkwdkUxLzMrb3c4amU2dzNZbFJYcm01ZVJYWC9yT2xVY3NDelpwdEF1S0VBcDJmWVMwYzU4LzRBdTlHV0c1clYiLCJtYWMiOiJkYTI2NjliMTM3YWRjMWMxNDhmYTVjYWE2N2I5OTg5MmU1ODg2Y2JiYzNmMjI2ZGQzMWY1YjRkMWU4NWMyNmU2IiwidGFnIjoiIn0%3D; expires=Wed, 02 Dec 2026 17:17:34 GMT; Max-Age=7200; path=/; httponly; samesite=lax

Meu nome é Emyliano Carvalho Costa e estudo ADS no IFCE.
```

```
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.0
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 15:17:58 GMT
Set-Cookie: XSRF-TOKEN=eyJpdiI6IityYUkySGJVWlNpV3VxMUFuNnZmU1E9PSIsInZhbHVlIjoib3RMUE5XMEs5dHZHSWQ1ZTNXVzMyWHZvcmpKbEdaR1hJRytXajRrRkxkVDBQazJQNkZ4M1FKTElXdC9vT2JSUTgvWVdrSUdVRitOOWxST0h4MlBDR1hVYm9aK3pWaURMUUVLM3BzV1VJcHBhTWcyK3RGaG5yZDFEM2F6czBTQW0iLCJtYWMiOiJhZDNmMzk2YjJhMmNkODQ1Y2U4MDJkOWVlMzNjZGZjMGExZTNiMmFlMzQ3YTkzMjJkMWIxNDY2NWM3Zjk4MjdlIiwidGFnIjoiIn0%3D; expires=Wed, 02 Dec 2026 17:17:58 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6IjJuVG1UK3QvT05HekQ4N2FRRmtScGc9PSIsInZhbHVlIjoiWFVsSU9wR0QwS2dzVVRMWjB3OEpIMFNkdUlldnRIM0taOXREZFdnTTdWZlZCL20vY3U3UjFta3h4MjY3U3lFM1FxVUhIczVZZEhxOFVVTFlpZTl6dmhvalVLQi9mcWg5dmhmbFdqT2tzM1RCTnlBSUZncVpIeTZFMzFXZ3lEQloiLCJtYWMiOiJhMDZiOGVjMDQyNjJlYTdkMjMxOWQ5OGRhZDc3OGIzY2Q3NTM2MGUwMzBhYTYwZTFlNmM2Y2I3NGU3MGU1YWIwIiwidGFnIjoiIn0%3D; expires=Wed, 02 Dec 2026 17:17:58 GMT; Max-Age=7200; path=/; httponly; samesite=lax


        <h2>Emyliano Carvalho Costa</h2>
        <p>Semestre: 3º semestre de ADS</p>
        <ul>
            <li>Programação Web</li>
            <li>Música</li>
            <li>Tecnologia</li>
        </ul>
```
### Caminho da requisição
`GET /cartao -> rota (web.php) -> closure -> HTML 200`

### Respostas
a) O `Content-Type` das duas rotas é `text/html; charset=UTF-8`. Ele é o mesmo porque, por padrão, sempre que uma rota do Laravel retorna uma `string`, o framework monta uma resposta HTTP com `Content-Type: text/html`, independentemente de o texto conter tags HTML ou não.

b) O endereço `/meu-nome/` funcionou normalmente (o roteador normaliza a barra final). Já `/Meu-Nome` retornou erro `404 Not Found`, pois as rotas no Laravel diferenciam letras maiúsculas de minúsculas (*case-sensitive*).

c) O caminho é `GET /cartao -> rota (web.php) -> closure -> HTML 200`. Ficaram de fora todas as três camadas do MVC (**Model**, **View** e **Controller**), já que a própria closure definida na rota devolveu o HTML diretamente.

## A02: Meu perfil em JSON

### Saídas
<!-- curl.exe -i de /perfil-json e de /perfil-criado -->
```
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.0
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 15:20:53 GMT
Content-Type: application/json
Set-Cookie: XSRF-TOKEN=eyJpdiI6InhnMjVHUit4ZmFVd2RrbkRqSG5MNVE9PSIsInZhbHVlIjoiWG15TEFCSzA4VC9DUmdzNnNzRkxTTVA3MUxralVFZU9oc3ExMGsrWUhQczFoakJQTU5TSkRlUGtFR0k0YXdNWjdobmEzWWZZM2txRW1nVjZhQy9nbHlDc0tDZmN1TFE2dDJKUGNYVUhqV1FWWUFUek10ZW5DaXlpWDFzYWVQSkMiLCJtYWMiOiIyNjllNTI4Nzc1MjQ0ODZmODM4ZjFkZTZlOWIyNWU4OGM1YzY0YmJjZjUxNjQ2MGFkNzZjYTc5ZGNlOGIwYmE3IiwidGFnIjoiIn0%3D; expires=Wed, 02 Dec 2026 17:20:53 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6ImY0dE5uM21pQWlCVDhuY0dGTStSaUE9PSIsInZhbHVlIjoiV1BXS05VK3d1UmxIVTFPMFBjamRmVTVMd1gzdUhiVTh6UFlkZlJ6Wk9VQXE1dkY4Y0M1K1JTRkI0QXhZdnFqTUxJdkt3d2N0ZEFNbkRldW5mMHFXWHg1ald5T091MFRwU0RBNkQ1UW1iSlNhc3cxeTdOcDZtcmJINlBNMnhUWEUiLCJtYWMiOiI4NWE5NTMyMjdkMDQ2YjMwNGU4MjY5NzcyMDllOTJjYjg0ZTQ1OWNlZWM3YzIxOWIxMzg0ZTBjYjhhZWRiY2RhIiwidGFnIjoiIn0%3D; expires=Wed, 02 Dec 2026 17:20:53 GMT; Max-Age=7200; path=/; httponly; samesite=lax

{"nome":"Emyliano Carvalho Costa","semestre":3,"media":8.5,"bolsista":false,"disciplinas":["Programa\u00e7\u00e3o Web I","Banco de Dados","Engenharia de Software"],"endereco":{"cidade":"Boa Viagem","uf":"CE"}}
```

```
HTTP/1.1 201 Created
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.0
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 15:22:03 GMT
Content-Type: application/json
Set-Cookie: XSRF-TOKEN=eyJpdiI6InRValFvQmZxQzZKT1NKWVlSNkJHWXc9PSIsInZhbHVlIjoieDZ3UWNOdWJqdU96ai9qS0tvdG5LZi9hVGJ2WmFxWjQzTVdTNFE0bFErdlhTMWVIQVdUM3lPckt1eVdPVStmRWR1c2svTWxzek9SdGFib0lYTzhkckpIZXlaKzh6eG10M2NINlNoK2R4TkpqYk9udUpaZ0d4bVVEWWk5ci9jdisiLCJtYWMiOiJmNmYzMDdlZWJlZTYzOWMzOTYzNjYyMzc2NmIzNDViZmQzMGQxODkzN2IxNmFkMWZiZThlYzUwODVlYzQ1YWFjIiwidGFnIjoiIn0%3D; expires=Wed, 02 Dec 2026 17:22:03 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6InRCVk1halk3VFJ6MVUwRXV2UjZOV1E9PSIsInZhbHVlIjoiL1Q1NEQ4aFVSWWQ1RFJQOTVkUlpZMnNoc1RVeksvQmpZbjUwSUZrU3lmc1IxOUxLWEgyUGRZV1hHdEF5UkEyRlV1TC9KQjZSb00zbkpVR1ZHZlpIaFNrdklOc1NzSFFlRmk0aGl1RmJtbFQwQVo0bUN5OEt4ZlNuSHliTkcyc2giLCJtYWMiOiIyYTc2ZDg0MGE4NjA4NDFlYjc3MTVhZWQ5YzNkOWQ1NWI0ZjVlNTNhZmYzMDRjZTdiMDlmODM1ZDQ2NjY3YTgwIiwidGFnIjoiIn0%3D; expires=Wed, 02 Dec 2026 17:22:03 GMT; Max-Age=7200; path=/; httponly; samesite=lax

{"nome":"Emyliano Carvalho Costa","semestre":3,"media":8.5,"bolsista":false,"disciplinas":["Programa\u00e7\u00e3o Web I","Banco de Dados","Engenharia de Software"],"endereco":{"cidade":"Boa Viagem","uf":"CE"}}
```

### Caminho da requisição
`GET /perfil-json -> rota (web.php) -> closure -> JSON 200`
`GET /perfil-criado -> rota (web.php) -> closure -> JSON 201`

### Respostas
a) Na primeira linha de status HTTP, `/perfil-json` devolve `HTTP/1.1 200 OK`, enquanto `/perfil-criado` devolve `HTTP/1.1 201 Created`, porque passamos explicitamente o código `201` como segundo argumento em `response()->json([...], 201)`.

b) O booleano (`false`) apareceu no JSON como `false` sem aspas. O array `disciplinas` virou `[ ]` (lista JSON) porque é um array indexado sequencialmente (`0, 1, 2`), enquanto `endereco` virou `{ }` (objeto JSON) porque é um array associativo com chaves nomeadas (`cidade` e `uf`).

c) Quando um número `float` tem parte decimal zero (ex.: `8.0`), ele aparece no JSON apenas como `8` (sem o `.0`), porque o `json_encode` do PHP omite zeros decimais desnecessários por padrão (já valores como `8.5` mantêm a casa decimal).

## A03: Tabuada e idade

### Saídas
<!-- curl.exe -i de /tabuada/7, /tabuada/sete, /idade/2005 e /boas-vindas-turma -->
```
7 x 1 = 7<br>7 x 2 = 14<br>7 x 3 = 21<br>7 x 4 = 28<br>7 x 5 = 35<br>7 x 6 = 42<br>7 x 7 = 49<br>7 x 8 = 56<br>7 x 9 = 63<br>7 x 10 = 70<br>
```

```
<h1>404 - Página não encontrada na Feira Digital</h1>
```

```
Quem nasceu em 2005 tem ou vai fazer 21 anos em 2026.
```

```
Bem-vinda, turma de ADS!
```

### Caminho da requisição
`GET /tabuada/7 -> rota (web.php) -> closure -> HTML 200`

### Respostas
a) Em `/tabuada/sete` apareceu o erro `404 Not Found` (atendido pelo `Route::fallback`). Quem respondeu não foi a rota da tabuada, porque a restrição `whereNumber('numero')` impediu que o texto `sete` casasse com a rota `/tabuada/{numero}`.

b) Ao retirar o `whereNumber` e acessar `/tabuada/sete`, a rota aceita a string e o PHP gera um erro interno (`500 Internal Server Error` / `TypeError` ao tentar multiplicar texto por inteiro). Manter a restrição é melhor porque bloqueia entradas inválidas já no roteamento com um `404` limpo, evitando que a aplicação quebre com erro `500`.

c) O `?` em `{turma?}` torna o parâmetro opcional na URL, permitindo acessar `/boas-vindas-turma` sem valor. Se removermos o valor padrão (`= 'ADS'`) do parâmetro na closure e acessarmos sem informar a turma, o PHP dispara um `ArgumentCountError` (`500`) por falta de argumento.

## A04: Status e redirecionamentos

### Saídas
<!-- curl.exe -i de /admin, /em-breve, /loja e /produtos-antigos -->
```
Área restrita
```

```
Página em construção
```

```
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="refresh" content="0;url='/feira'" />

        <title>Redirecting to /feira</title>
    </head>
    <body>
        Redirecting to <a href="/feira">/feira</a>.
    </body>
</html>
```

```
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="refresh" content="0;url='/produtos'" />

        <title>Redirecting to /produtos</title>
    </head>
    <body>
        Redirecting to <a href="/produtos">/produtos</a>.
    </body>
</html>
```
### Caminho da requisição
`GET /admin -> rota (web.php) -> closure -> HTTP 403`
`GET /loja -> rota (web.php) -> redirect -> HTTP 302 (Location: /feira)`

### Respostas
a) As quatro saídas estão registradas acima, destacando o cabeçalho `Location: http://127.0.0.1:8000/feira` no redirecionamento `302` de `/loja` e `Location: http://127.0.0.1:8000/produtos` no redirecionamento `301` de `/produtos-antigos`.

b) Prova-se pelo cabeçalho HTTP da resposta: rodando `curl.exe -i http://127.0.0.1:8000/admin` (que mostra `HTTP/1.1 403 Forbidden`) ou abrindo o DevTools do navegador (`F12`) na aba **Network/Rede**, onde a requisição aparece com status `403`.

c) O navegador fez **2 requisições**: primeiro pediu `/loja` (recebeu `302` com `Location: /feira`) e seguiu automaticamente o redirecionamento pedindo `/feira` (recebendo `200`). O `curl.exe -i` mostrou apenas uma porque, por padrão, não segue redirecionamentos automaticamente (só seguiria com a flag `-L`).

d) Usa-se **301 (Permanente)** quando a URL antiga foi substituída definitivamente e navegadores/buscadores devem atualizar seus caches e links (ex.: `/produtos-antigos` para `/produtos`). Usa-se **302 (Temporário)** quando o desvio é provisório e a URL original ainda pode voltar a responder (ex.: `/loja` redirecionando para `/feira` durante um evento sazonal).

## A05: O cardápio da feira

### Saídas
<!-- curl.exe -i de /cardapio e a linha do Ctrl+U com a Panelada -->
```
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cardápio da Feira</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
            background: #f8fafc;
            color: #1e293b;
        }
        nav {
            background: #1e3a8a;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }
        nav a {
            color: #fff;
            text-decoration: none;
            font-weight: bold;
        }
        nav a:hover {
            text-decoration: underline;
        }
        main {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }
    </style>
</head>
<body>
    <nav>
    <a href="http://127.0.0.1:8000/feira">Início</a>
    <a href="http://127.0.0.1:8000/produtos">Produtos</a>
    <a href="http://127.0.0.1:8000/cardapio-do-dia">Cardápio</a>
    <a href="http://127.0.0.1:8000/quem-somos">Sobre</a>
    <a href="http://127.0.0.1:8000/contato">Contato</a>
    <a href="http://127.0.0.1:8000/inscricao">Inscrição</a>
</nav>
    <main>
            <h1>Cardápio da Feira Digital</h1>
    <p>Total de pratos disponíveis: <strong>4</strong></p>

    <ul>
                    <li>
                Baião de dois — R$ 18,00
            </li>
                    <li>
                Tapioca de queijo — R$ 8,50
            </li>
                    <li>
                Cuscuz com ovo — R$ 7,00
            </li>
                    <li>
                &lt;b&gt;Panelada&lt;/b&gt; — R$ 22,00
            </li>
            </ul>
    </main>
</body>
</html>
```

### Caminho da requisição
`GET /cardapio -> rota (web.php) -> closure -> view cardapio (layouts.app) -> HTML 200`

### Respostas
a) `GET /cardapio -> rota (web.php) -> closure -> view cardapio (estendendo layouts.app) -> HTML 200`.

b) Na página apareceu literalmente o texto `<b>Panelada</b>` (sem negrito), e no código-fonte (`Ctrl+U`) o trecho aparece escapado como `&lt;b&gt;Panelada&lt;/b&gt;`. Não ficou em negrito porque a sintaxe `{{ }}` do Blade aplica `htmlspecialchars()` automaticamente, transformando tags em texto comum para proteger o site contra ataques **XSS (Cross-Site Scripting)**.

c) O Blade juntou os arquivos `resources/views/cardapio.blade.php`, `resources/views/layouts/app.blade.php` (via `@extends`) e `resources/views/partials/menu.blade.php` (incluído no layout via `@include`).

## A06: Menu completo e rotas com nome

### Saídas
<!-- php artisan route:list --except-vendor e a mensagem de erro do item 4 -->
```
  GET|HEAD   / ......................................................................... routes/web.php:9
  GET|HEAD   admin .................................................................... routes/web.php:69
  GET|HEAD   boas-vindas-turma/{turma?} ............................................... routes/web.php:66
  GET|HEAD   cardapio-do-dia ........................................ cardapio › CardapioController@index
  GET|HEAD   cartao ................................................................... routes/web.php:16
  GET|HEAD   contato ........................................................ contato › routes/web.php:12
  GET|HEAD   em-breve ................................................................. routes/web.php:70
  GET|HEAD   feira ........................................................... inicio › routes/web.php:10
  GET|HEAD   idade/{ano} .............................................................. routes/web.php:60
  GET|HEAD   inscricao .................................... inscricao.create › InscricaoController@create
  POST       inscricao ...................................... inscricao.store › InscricaoController@store
  ANY        loja ............................................... Illuminate\Routing › RedirectController
  GET|HEAD   meu-nome ................................................................. routes/web.php:15
  GET|HEAD   perfil-criado ............................................................ routes/web.php:40
  GET|HEAD   perfil-json .............................................................. routes/web.php:29
  GET|HEAD   produtos .......................................... produtos.index › ProdutoController@index
  ANY        produtos-antigos ................................... Illuminate\Routing › RedirectController
  GET|HEAD   produtos/categoria/{categoria} ............ produtos.categoria › ProdutoController@categoria
  GET|HEAD   produtos/{id} ....................................... produtos.show › ProdutoController@show
  GET|HEAD   produtos/{id}/json ......................... produtos.show-json › ProdutoController@showJson
  GET|HEAD   quem-somos ....................................................... sobre › routes/web.php:11
  GET|HEAD   tabuada/{numero} ......................................................... routes/web.php:52
  GET|HEAD   {fallbackPlaceholder} .................................................... routes/web.php:94

```

### Caminho da requisição
`GET /cardapio-do-dia -> rota nomeada 'cardapio' (web.php) -> closure -> view cardapio -> HTML 200`

### Respostas
a) Na coluna de ação do `route:list`, as rotas atendidas por closure aparecem identificadas como `Closure` (sem classe), enquanto as rotas atendidas por controller mostram o namespace completo da classe e o método (ex.: `App\Http\Controllers\ProdutoController@index`).

b) Porque todos os links do menu usam o helper `route('nome-da-rota')` em vez da URL fixa. Ao alterar o endereço no `web.php` mantendo o mesmo `->name(...)`, o Laravel gera automaticamente os novos links em todas as views.

c) A mensagem exibida é `Route [sobree] not defined.`. O erro aparece em todas as páginas porque o `partials/menu.blade.php` faz parte do layout base (`layouts/app.blade.php`); logo, qualquer página que estende esse layout tenta montar o menu e falha ao procurar a rota inexistente.

## A07: Do closure ao controller

### Saídas
<!-- trecho da rota antes e depois, curl.exe -i de antes e de depois, mensagem de erro sem o use -->
```
<body>
    <nav>
    <a href="http://127.0.0.1:8000/feira">Início</a>
    <a href="http://127.0.0.1:8000/produtos">Produtos</a>
    <a href="http://127.0.0.1:8000/cardapio-do-dia">Cardápio</a>
    <a href="http://127.0.0.1:8000/quem-somos">Sobre</a>
    <a href="http://127.0.0.1:8000/contato">Contato</a>
    <a href="http://127.0.0.1:8000/inscricao">Inscrição</a>
</nav>
    <main>
            <h1>Cardápio da Feira Digital</h1>
    <p>Total de pratos disponíveis: <strong>4</strong></p>

    <ul>
                    <li>
                Baião de dois — R$ 18,00
            </li>
                    <li>
                Tapioca de queijo — R$ 8,50
            </li>
                    <li>
                Cuscuz com ovo — R$ 7,00
            </li>
                    <li>
                &lt;b&gt;Panelada&lt;/b&gt; — R$ 22,00
            </li>
            </ul>
    </main>
</body>
</html>
```

```
</style>
</head>
<body>
    <nav>
    <a href="http://127.0.0.1:8000/feira">Início</a>
    <a href="http://127.0.0.1:8000/produtos">Produtos</a>
    <a href="http://127.0.0.1:8000/cardapio-do-dia">Cardápio</a>
    <a href="http://127.0.0.1:8000/quem-somos">Sobre</a>
    <a href="http://127.0.0.1:8000/contato">Contato</a>
    <a href="http://127.0.0.1:8000/inscricao">Inscrição</a>
</nav>
    <main>
            <h1>Cardápio da Feira Digital</h1>
    <p>Total de pratos disponíveis: <strong>4</strong></p>

    <ul>
                    <li>
                Baião de dois — R$ 18,00
            </li>
                    <li>
                Tapioca de queijo — R$ 8,50
            </li>
                    <li>
                Cuscuz com ovo — R$ 7,00
            </li>
                    <li>
                &lt;b&gt;Panelada&lt;/b&gt; — R$ 22,00
            </li>
            </ul>
    </main>
</body>
</html>
```
### Caminho da requisição
`GET /cardapio-do-dia -> rota (web.php) -> CardapioController@index -> view cardapio -> HTML 200`

### Respostas
a) Saiu do `web.php` a closure contendo o array `$pratos` e o `return view('cardapio', ...)`. O array foi movido para o método `private function pratos(): array` e o retorno da view foi para o método `public function index()`, ambos em `app/Http/Controllers/CardapioController.php`.

b) O caminho agora é `GET /cardapio-do-dia -> rota (web.php) -> CardapioController@index -> view cardapio -> HTML 200`. A parte do MVC que passou a fazer parte do fluxo foi o **Controller**.

c) Ao apagar a linha `use App\Http\Controllers\CardapioController;`, ocorre o erro `Target class [CardapioController] does not exist.`, porque o PHP passa a procurar a classe no namespace raiz em vez de `App\Http\Controllers`.

d) A vantagem é a organização e separação de responsabilidades: o `web.php` fica enxuto apenas mapeando URLs, a lógica fica agrupada e reutilizável no controller, o código fica mais fácil de manter e testar, e permite usar `php artisan route:cache` (que não suporta closures).


## A08: Estoque e categorias

### Saídas
<!-- curl.exe -i de /produtos/categoria/doces, /produtos/categoria/frutas e /produtos/categoria/123 -->
```
    <main>
            <h1>Produtos da Feira Digital  — Categoria: doces </h1>

    <ul>
                    <li>
                <a href="http://127.0.0.1:8000/produtos/2">
                    Doce de Leite Caseiro
                </a>
                — R$ 15,50
                —
                                    Estoque: 8
                            </li>
                    <li>
                <a href="http://127.0.0.1:8000/produtos/4">
                    Rapadura Preta
                </a>
                — R$ 6,00
                —
                                    Estoque: 20
                            </li>
            </ul>
    </main>
</body>
</html>
```

```
</head>
    <body class="antialiased bg-white text-black">
        <div class="relative flex items-top justify-center min-h-screen bg-white text-black sm:items-center sm:pt-0" role="main">
            <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
                <div class="flex items-center pt-8 sm:justify-start sm:pt-0">
                    <h1 class="px-4 text-lg text-black border-r border-gray-400">
                        404                    </h1>

                    <div class="ml-4 text-lg text-black">
                        Not Found                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
```

```
<h1>404 - Página não encontrada na Feira Digital</h1>
```

### Caminho da requisição
`GET /produtos/categoria/doces -> rota (web.php) -> ProdutoController@categoria -> view produtos.index -> HTML 200`

### Respostas
a) Em `/produtos/categoria/frutas`, o parâmetro é alfabético, então passou pelo `whereAlpha` e chegou ao `ProdutoController@categoria`; como o filtro resultou vazio, o próprio controller chamou `abort(404)` (página 404 padrão do Laravel). Já em `/produtos/categoria/123`, o `whereAlpha` barrou os números na camada de rotas e a requisição caiu no `Route::fallback` (404 personalizado da aplicação).

b) Porque o `$id` usado nos links `route('produtos.show', $id)` é a chave do produto no array original. Se o `array_filter` reindexasse as chaves para `0, 1, 2...`, os links dos produtos filtrados apontariam para os IDs errados.

c) Porque a view `produtos.index` é independente da origem dos dados: ela apenas percorre a variável `$produtos` recebida. Como tanto `index()` quanto `categoria()` enviam um array com a mesma estrutura, a mesma view consegue exibir todos os produtos ou apenas os filtrados.

## A09: Um produto em JSON

### Saídas
<!-- curl.exe -i de um produto que existe, de um que não existe e de /produtos/abc/json -->
```
{"id":1,"nome":"Queijo Coalho","preco":28,"categoria":"laticinios","estoque":12}
```

```
{"erro":"Produto 99 n\u00e3o encontrado"}
```

```
<h1>404 - Página não encontrada na Feira Digital</h1>
```
### Caminho da requisição
`GET /produtos/1/json -> rota (web.php) -> ProdutoController@showJson -> JSON 200`

### Respostas
a) No 404 de `/produtos/99/json`, o `Content-Type` é `application/json` e o corpo é o JSON `{"erro":"Produto 99 não encontrado"}`. No 404 de `/produtos/abc/json`, o `whereNumber` bloqueia antes do controller e cai no fallback web, devolvendo `Content-Type: text/html; charset=UTF-8` com uma página HTML no corpo.

b) Porque endpoints JSON são consumidos por outros sistemas (aplicativos, front-end com `fetch` ou outras APIs) que esperam fazer o *parse* de JSON. Se o servidor devolvesse HTML via `abort(404)`, o cliente quebraria ao tentar ler HTML como se fosse JSON.

c) `GET /produtos/1/json -> rota (web.php) -> ProdutoController@showJson -> JSON 200`. A **View** ficou de fora porque não há página HTML para renderizar; o controller devolve os dados diretamente serializados em JSON.


## A10: Inscrição de produtores

### Saídas
<!-- mensagens de erro dos testes (a) e (b), mensagem de sucesso do teste (c), curl.exe -i do teste (d) -->
```
  % Total    % Received % Xferd  Average Speed  Time    Time    Time   Current
                                 Dload  Upload  Total   Spent   Left   Speed
  0      0   0      0   0      0      0      0                              0HTTP/1.1 419 unknown status
1Host: 127.0.0.1:8000
00  Connection: close 6
5X-Powered-By: PHP/8.4.09
2 Cache-Control: no-cache, private 
 0date: Fri, 04 Dec 2026 18:56:41 GMT 
  Content-Type: text/html; charset=utf-8
```
```

The nome field is required.
The email field is required.
The produto field is required.
The quantidade field is required.
```

```
Inscrição recebida: Emyliano vai trazer 2 de abc.
```
### Caminho da requisição
`POST /inscricao -> rota (web.php) -> InscricaoController@store -> HTTP 302 (Location: /inscricao) -> GET /inscricao -> InscricaoController@create -> view inscricao -> HTML 200`

### Respostas
a) As mensagens de erro estão registradas acima. Sim, o que o usuário já havia digitado permaneceu preenchido nos campos graças ao helper `old('nome_do_campo')` usado no atributo `value` dos inputs.

b) O `curl.exe` recebe `419 Page Expired` mesmo com `@csrf` na view porque ele envia um `POST` direto pelo terminal sem ter a sessão do navegador nem o token CSRF correspondente. No código-fonte (`Ctrl+U`), o `@csrf` gera um campo oculto `<input type="hidden" name="_token" value="...">` dentro do `<form>`.

c) Aconteceram **2 requisições**:
   1. `POST /inscricao -> rota (web.php) -> InscricaoController@store (valida dados e grava mensagem flash na sessão) -> HTTP 302 (Location: /inscricao)`
   2. `GET /inscricao -> rota (web.php) -> InscricaoController@create -> view inscricao (exibe a mensagem de sucesso) -> HTML 200`

d) O `store()` redireciona para aplicar o padrão **Post/Redirect/Get (PRG)**. Se devolvesse a view diretamente na resposta do `POST`, apertar `F5` faria o navegador reenviar o formulário `POST` novamente, duplicando o envio da inscrição. Com o redirecionamento, o `F5` apenas recarrega o `GET`.
