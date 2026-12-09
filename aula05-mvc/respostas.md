# Aula 05: MVC e Orientação a Objetos na prática

Nome: Emyliano Carvalho Costa

Turma: S4 ADS

Projeto: `aula05-mvc` (SUTE)

## Atividade 01: Primeiras rotas do SUTE (`/`, `/sobre`, `/contato`)

### Saídas
<!-- Teste realizado: curl.exe -i http://127.0.0.1:8000/ -->
```http
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.0
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 01:07:04 GMT
Set-Cookie: XSRF-TOKEN=eyJpdiI6InBid3cwSStzcGxVWHIzcUJOR2dmQ0E9PSIsInZhbHVlIjoiS3c0RjA3UHFvbS95V3dRRThEOG41U1RvWC9UNFNwSU5taDl6eUR5TThlVTgxaW9mUloxYjk0UWxpRlRQdW43VnMzQ0tjZnBycjNmOUduUkYrNms0R0hwNGduNHdpOEJMZ1ptVWVkNHhxdXZ5Y2o4ZlI0UnFtUkkyR0VvbTVyN1UiLCJtYWMiOiI2NjhiMWY0MTkyYWU3ZGVjODIwN2MyY2RkY2ZhYjE0ZDFjYTkxNmFlNDJlM2ViYTQ1Y2EwNDYwNzk5ZGFjZmEyIiwidGFnIjoiIn0%3D; expires=Wed, 02 Dec 2026 03:07:04 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6IlpSaWF3MmZ6L3JVd08vS3c3b3lSUmc9PSIsInZhbHVlIjoiVlh1cDFsaHVYTFVZeE1UbDFNMDVWcGFDZHNXVG8yZlh5UXdqeW80TUZ4YmJ4S3FvVVluTFF2anYvRk9nQTQwTTQrRHgrTWdIR05SWVdDMzlxSm5NWEI0S29Jd1h4MFBKVnJkWktwa2UvMUNjV2Z3RXJkdnNMOUZmeEQ0S2ZMUzYiLCJtYWMiOiI0ZDVmNDM1M2NmOTE0MjQyNTc4NTg5MWQwZDBiNzY2YjMzMzhlYzI4YzIzZjhjZTMwMzZhMzhmZjI3MDI2ZTVmIiwidGFnIjoiIn0%3D; expires=Wed, 02 Dec 2026 03:07:04 GMT; Max-Age=7200; path=/; httponly; samesite=lax

Sistema Único de Transportes Escolares (SUTE)
```

<!-- Teste realizado: curl.exe -i http://127.0.0.1:8000/contato -->
```http
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.0
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 01:38:58 GMT
Set-Cookie: XSRF-TOKEN=eyJpdiI6IkRJb2IyTnB1TDQvajBJWWdjWWQ1OHc9PSIsInZhbHVlIjoiZ2Q1Uy9NRlMramdkUzVjMnNIS2JIOTljTlNjMEJTUWtlNlFPYUU1ZG5DYnlYYXpBeGZpbWNNbFFQQXNyUmZjSi9sVnBndjlXK3R4aFNCWG5KSy96NVVZWnhUa2xUM3NiVzZ4UXZNMkRady9YWHNtR2FIcXMwd0gxRTd6R05GakYiLCJtYWMiOiI3MGM1ZGQ3MzAzMWRiMGZhNjgzMzg5NWEwYTBhMmFiYzYxZjcyN2NkNmUwYTQ3NzI4NjEwOGYyYzQ5NzUzYWY2IiwidGFnIjoiIn0%3D; expires=Wed, 02 Dec 2026 03:38:58 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6Imt6UTBYOUlUV3VWMWp1U0x5ZGlnU3c9PSIsInZhbHVlIjoiVHNheGNScFR0MmZDWjV4VzdyOXR4cFhQajlFaE5OcVJVZlZ5R091YnNRQUtsMnZNYXVNc0xaV094bk9lQVZxZWVTRmltT2JLRlBLaXZEdGMzcmlGR0pzUGJlejhxNW40emI5NnZrTDlhV2ZZL3BNeUtVMisrdUt2ZlF3ZHNGUi8iLCJtYWMiOiI2YzIyMmM2NGYzMzYwZjIwMzkwODYyZjljZTkxYzA3NWEzZGE4ZTQwYTA1MmZiYjc4NTU2YjNiZDZlMzJiZjQ4IiwidGFnIjoiIn0%3D; expires=Wed, 02 Dec 2026 03:38:58 GMT; Max-Age=7200; path=/; httponly; samesite=lax

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Contato — SUTE</title>
</head>
<body>
    <h1>Contato — SUTE (Transporte Escolar)</h1>
    <p>Secretaria Municipal de Educação — Boa Viagem/CE | E-mail: transporte@prefeitura.ce.gov.br</p>
</body>
</html>
```

### Caminho da requisição
`GET / -> rota (web.php) -> closure -> HTML 200`
`GET /contato -> rota (web.php) -> closure -> HTML 200`

### Respostas
- **Cabeçalho `Content-Type`:** Tanto ao retornar texto puro (`/`) quanto ao retornar marcação HTML em string (`/contato`), o Laravel envia `Content-Type: text/html; charset=utf-8` por padrão.
- **Execução inicial sem camadas MVC:** Nesta primeira etapa, as rotas respondem diretamente via *closures* definidas em `routes/web.php`, antes da introdução de Controllers, Views Blade e modelos de domínio.


## Atividade 02: Parâmetros de rota obrigatórios e opcionais

### Saídas
<!-- Teste realizado: curl.exe -i http://127.0.0.1:8000/veiculos/7 -->
```http
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.0
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 01:57:11 GMT
Set-Cookie: XSRF-TOKEN=eyJpdiI6ImI2TUZZWVBNblNKVDQ2M2daUDRGTUE9PSIsInZhbHVlIjoiN2cxbU5EM201NmZTdjlVWTFNYjlCbkV4ejYxbXg2T0VPTXFsWGNQRkdOZE9TN0g1T0c5dkxFNE9kVjZUVXdUQVpLdG9TdTVZUGRUcXlpU3lhRlI0QzlaaVJPZ2ROeDJFQklTLzZsS2haSFVnMVpxTkY0VzRPaXhvak1xQjFaVDQiLCJtYWMiOiI4NDEyOTY1NjdmZmM3MGViZDdlZGVhYmI2Nzg4ODkzYjA2ZTc0YjlmNWRmMzYwYjhhYThmNTMwYTljZWQxOGQ5IiwidGFnIjoiIn0%3D; expires=Wed, 02 Dec 2026 03:57:11 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6IkREL2tCT2dRZ1ZNRnhMaFJWYTZTRUE9PSIsInZhbHVlIjoiSUZNWHpVNVQ1YVl1MFBBeVZNZGVBb1dhbFhkWi9QMGsxd0lSWWZVR1lKT1RVQnN1dmlLR242SkdlV3JXY0pzQUQ4aVRhS2lpTnlHbXRUZUV5Q1RUMmpRdjNZdEFaVUdLMHpMMHB1VndNQXoxVjVEMjZjTWZTQytiUE90NGQySC8iLCJtYWMiOiI2Njc1OWRmYTU5NjcwZWFhZDU0NWIyODg4NzU1OTM5ZDVkMWIwYjE1ZjgwYmE0YzI5MmZjOGU5NTU1ZGFjNjRlIiwidGFnIjoiIn0%3D; expires=Wed, 02 Dec 2026 03:57:11 GMT; Max-Age=7200; path=/; httponly; samesite=lax

Detalhes do veículo número 7
```

<!-- Teste realizado: curl.exe -i http://127.0.0.1:8000/veiculos/abc -->
```http
HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.0
Cache-Control: no-cache, private
date: Wed, 02 Dec 2026 02:23:06 GMT
Content-Type: text/html; charset=utf-8

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Not Found</title>
```

<!-- Teste realizado: curl.exe -i http://127.0.0.1:8000/saudacao -->
```http
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.0
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 02:24:29 GMT
Set-Cookie: XSRF-TOKEN=eyJpdiI6IkRZVlFhNEphMHRwOHltY0FKb3pzMmc9PSIsInZhbHVlIjoiMnRqMEtNcDE0V0VlZTEzdUxJaS9wNmpmZENYREk4YXdqc3ZzOFR1ZUZsMEFhUzJBTTF3UnNhU1Y5ZzNUTjdUZHBMZDNYOHNZTXNaTEtKM3dtM0o1MmxhcUFpRXBPTTl1aEpGekVHcW9XZi9VRzRzTEZQeUxpV3pZc2ZaMVgzQWsiLCJtYWMiOiIzNjMzODVlY2EyZTNlNzQ0MjkyYjJkZDE0YTY4MTY3N2JiYTkzMGUyYmNiMzNiNzI0YWQ5YjdmMzgwM2JiOTRhIiwidGFnIjoiIn0%3D; expires=Wed, 02 Dec 2026 04:24:29 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6IkxNdHNFSm9HOGcrcWI0ZVRZaVlNNXc9PSIsInZhbHVlIjoiWThKNjBuQ3NhQ0hQemRaNU9GOFFkcGJTa0Zxbmw2TUlEb3FBVFZ5M3EyejlTUlVjSDJLSmdIWVZlWkJZdDNPcHRrLytHeDlQL1FrVUJzV2dSVWdhTmdJRXNHUnJjL0JCTG1iQm5ROG1PWkxOcjBJU0VFdTEzWllrb1BxMW42WEoiLCJtYWMiOiI1NTZkMWE5M2YzNDY0N2JmNDE1YzNiOGQ2MjdkNmQzNzYyN2Q0MTY0OGRlNzA5ZGZlNzU3MjIyYjUzZjY1NjlkIiwidGFnIjoiIn0%3D; expires=Wed, 02 Dec 2026 04:24:29 GMT; Max-Age=7200; path=/; httponly; samesite=lax

Olá, visitante! Bem-vindo ao SUTE.
```

<!-- Teste realizado: curl.exe -i http://127.0.0.1:8000/saudacao/Ana -->
```http
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.0
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 02:24:59 GMT
Set-Cookie: XSRF-TOKEN=eyJpdiI6IkptK2U4WDk4Rlp2K0xPNFRObEhSRVE9PSIsInZhbHVlIjoiZW50SEJlaDhZQjAySTJ0SnFIR05KcStwbGZrQ1BNODlYdlFQVm10NHEyWWQ5UHdRSFZldTY0V0hTOGR4UTVkQjRDekc5akNSSmRYUnZlamtPOTdsYXV5eHZaRkVOdFdKd2lhZDIvKzAyZi9YNExkelVnb0VxVHg4cWVuaGp3SFoiLCJtYWMiOiJhNDI2MWI4ZWQ1ZTg1NjYxN2I2YThmZTM0ZDdkYTRjODQ3NTU1YTBmMzdiMGExYjRmZjU5ZTdiZWY3NTc5N2FmIiwidGFnIjoiIn0%3D; expires=Wed, 02 Dec 2026 04:24:59 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6IkkyUnRZVS9XSTlORzNrVkhjbDJvR3c9PSIsInZhbHVlIjoiaGVWVDE5eVFoUWdHU2dFRXg1emduMUhzVUM0RHpFSm9BcEw1R0gxTjhUbDg1WHpZdDJSYUpQV0FlZlVPb1VyTTZ0Q1dzdzJtbHBpTEh3akRPcll5aHdKYVZtVVB2THV6YnlBTGFsZ2RjaEJCV04yUkVIbmhuZGtxRWVqejVSNkoiLCJtYWMiOiIxZDQzZDZmMDk1YTU3NWYxODU5MzE4MGNhMzc5Yjk4NGViMjQwOTY2MTczMGUyNTIzNTIwYTdmZjliNDJhYjViIiwidGFnIjoiIn0%3D; expires=Wed, 02 Dec 2026 04:24:59 GMT; Max-Age=7200; path=/; httponly; samesite=lax

Olá, Ana! Bem-vindo ao SUTE.
```

### Caminho da requisição
`GET /veiculos/7 -> rota (web.php) -> closure -> HTML 200`
`GET /veiculos/abc -> roteador (whereNumber) -> HTTP 404`
`GET /saudacao -> rota (web.php) -> closure -> HTML 200`
`GET /saudacao/Ana -> rota (web.php) -> closure -> HTML 200`

### Respostas
- **Restrição numérica (`whereNumber`):** Ao acessar `/veiculos/7`, a rota casa e exibe o detalhe; ao acessar `/veiculos/abc`, o `whereNumber('id')` bloqueia o valor não numérico na camada de roteamento, devolvendo `404 Not Found` antes de acionar a aplicação.
- **Parâmetro opcional (`{nome?}`):** O modificador `?` permite chamar `/saudacao` sem argumento (assumindo o valor padrão `'visitante'`) ou `/saudacao/Ana` (recebendo `'Ana'`).


## Atividade 03: Redirecionamentos e rota de fallback (`404`)

### Saídas
<!-- Teste realizado: curl.exe -i http://127.0.0.1:8000/inicio -->
```http
HTTP/1.1 302 Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.0
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 02:35:41 GMT
Location: /
Content-Type: text/html; charset=utf-8
Set-Cookie: XSRF-TOKEN=eyJpdiI6Ilo2UU9aZ2drd0RacUxmWVV5b3Z5MFE9PSIsInZhbHVlIjoiaUhzclFRdEhVRmNGc0ZHVzZUbkJZRk4xTEg2c09uQVRPa3hPTkl3SVpySGhJNWhhUW1jK0pTejAyQ3hJVWRzTDlVN0ZucW5ZQ2hQb0ZOUHZCZTNEUnlqa1lmNUFoUGRLUjJ0cjRES2p2TUoxTlVLS1RkS2RyRXhZSFpRbDZ3ckMiLCJtYWMiOiI2NzM2MGNhMTE1NGViYjUwZmJlNDI1ZDgwOTE2ZGU1ZTFlZTA1NTUxNTQxYzA2OWJlMTAwNTIxN2RhNmY4NmJjIiwidGFnIjoiIn0%3D; expires=Wed, 02 Dec 2026 04:35:41 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6ImJUTktyY2UxTDNYelBvcDVYN20rS2c9PSIsInZhbHVlIjoiaTh2TjEzQng4czRhSnIvWHFrZXMwU29LeG4wQWkvRldWOEVqdGNPUzlkczJoakVWL1g2MGM5MTA4TnYzbjZWUWxla3Uvd3VmSzVBNzVBcVRZVUVOQTgzMzlTVGJ6UFlaWDR2TUF3QVl0Qi9Zb3lNRThpMG0yaW9MTDhYaWx6c0wiLCJtYWMiOiJkYmZiZGRiMjA5NTA5NWQ1YjU1ZDhjMDEzODM5YTc2NWQ3YzU2ZDFlN2U2ZjJjNzIyZjFmMDA4OWI2N2E1YWNhIiwidGFnIjoiIn0%3D; expires=Wed, 02 Dec 2026 04:35:41 GMT; Max-Age=7200; path=/; httponly; samesite=lax

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="refresh" content="0;url='/'" />

        <title>Redirecting to /</title>
    </head>
    <body>
        Redirecting to <a href="/">/</a>.
    </body>
</html>
```

<!-- Teste realizado: curl.exe -i http://127.0.0.1:8000/rota-inexistente -->
```http
HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.0
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 02:36:48 GMT
Content-Type: text/html; charset=utf-8
Set-Cookie: XSRF-TOKEN=eyJpdiI6IkR4TDFBamd6RmxzWmJvT25BRE1ZeWc9PSIsInZhbHVlIjoibW1TSnlUK0NMRDB0aDlyeHMrQmpQdXI1SFBBeFRMV3BMRytuR1M3SVh3UUNKWHJSV1JTQVhZMnE3TU1SWVBtdFJpUHNvL241am5CZmh3SHdnVXhtRXFCc2FhQWVoQzBDRllHcTU3ZHFMWEFRYjVZb2lSbHJtMlJ5SE9ENVlRZW4iLCJtYWMiOiJmOGM5NGJiZjJmNWMwYWRjNDcwMjViMmI0ZTQyMjhkY2VjOWVkMDQ5NGQ1MmE4YWE4MjM2OTk0YmU3ZjVkYmExIiwidGFnIjoiIn0%3D; expires=Wed, 02 Dec 2026 04:36:48 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6ImdFd0NvTTBzNTNuNkxDNzJIUzNLNEE9PSIsInZhbHVlIjoicFpkZWJROXhyUnJnM29BVkZ4TDhzRHcvMzVEMEJXQzZ2b2NKUzUwUFNOY3dUSDR6d016N0NJeHlacnFWeTE5VXphUHczTG5RRVlSc2pxOTltSE1XN3FVNXQ0WjFDN3RnM2FLaTd1Nk94cUozbXpxSWtKOUd5WWZyZU42eWoyajciLCJtYWMiOiIyMWQ3NjEyOTBkZjFiNjBiNjYzNTVlYzUzOTRiZmMxZDZlNTdiNWJmYTEyOTQzZTY2MzA1ZTM2YmQ2ZTJkZjUwIiwidGFnIjoiIn0%3D; expires=Wed, 02 Dec 2026 04:36:48 GMT; Max-Age=7200; path=/; httponly; samesite=lax

Essa página não existe no sistema SUTE.
```

### Caminho da requisição
`GET /inicio -> rota (web.php) -> redirect -> HTTP 302 (Location: /)`
`GET /rota-inexistente -> Route::fallback (web.php) -> HTTP 404`

### Respostas
- **Redirecionamento `302 Found`:** `Route::redirect('/inicio', '/')` devolve status `302` com o cabeçalho `Location: /`, instruindo o cliente a fazer uma nova requisição `GET` para `/`.
- **Fallback personalizado:** `Route::fallback(...)` captura qualquer URL que não casou com nenhuma rota definida e devolve a mensagem personalizada `"Essa página não existe no sistema SUTE."` com código HTTP `404`.


## Atividade 04: Requisições `POST` e proteção CSRF (`419`)

### Saídas
<!-- Teste realizado: curl.exe -i -X POST http://127.0.0.1:8000/mensagem -->
```http
HTTP/1.1 419 unknown status
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.0
Cache-Control: no-cache, private
date: Wed, 02 Dec 2026 02:47:31 GMT
Content-Type: text/html; charset=utf-8
Set-Cookie: laravel-session=eyJpdiI6ImpDR25EakRucGV0Q1Jyd0E0SjhuUEE9PSIsInZhbHVlIjoiQUNLbllwYkFiMlpDaDVHSDAranhvNUN5RGNpMHFJMlM5VmhWc0tjcGM1Vm03QkJxVngxekhRVTlTaHVnU2dIWHdwWTNZbGMvMjJ3SHhoNHJ2STlSekZvREFOeHJ4aUhTVEpadmlQSjU2QzBodjZOK0pXRVZyVjkwR3BFRURMMmUiLCJtYWMiOiJkMGQ3NWU3YTVjMTViNWJlODIzMjRlOGQzMjg2NGI1ZDI2NTJlYTdmMTYzNmY0N2U2MTkzYTBlNTI1OWRhODBhIiwidGFnIjoiIn0%3D; expires=Wed, 02 Dec 2026 04:47:31 GMT; Max-Age=7200; path=/; httponly; samesite=lax

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
```

### Caminho da requisição
`POST /mensagem (sem token CSRF) -> middleware VerifyCsrfToken -> HTTP 419`

### Respostas
- **Erro `419 Page Expired`:** Toda requisição `POST` no grupo `web` exige um token CSRF válido vinculado à sessão do usuário. Ao enviar um `POST` direto pelo terminal (`curl.exe -i -X POST`) sem o `_token` gerado por `@csrf`, o Laravel bloqueia a requisição com status `419`.


## Atividade 05: Views Blade e layout base (`layouts/app.blade.php`)

### Saídas 
<!-- Teste realizado: -i http://127.0.0.1:8000/sobre --> 

```text
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Sobre — SUTE</title>
    <link rel="stylesheet" href="http://127.0.0.1:8000/css/estilo.css">
</head>
<body>
    <header>
        <h1>SUTE — Sistema Único de Transportes Escolares</h1>
        <nav>
    <a href="http://127.0.0.1:8000">Início</a>
    <a href="http://127.0.0.1:8000/veiculos">Veículos</a>
    <a href="http://127.0.0.1:8000/sobre">Sobre</a>
    <a href="http://127.0.0.1:8000/contato">Contato</a>
</nav>    </header>

    <main>
            <h2>Sobre o sistema</h2>
    <p>O SUTE organiza a frota escolar (ônibus e vans) e o atendimento aos alunos da rede pública.</p>
    </main>

    <footer>
        <p>SUTE — Prefeitura Municipal de Boa Viagem/CE</p>
    </footer>
</body>
</html>
```

### Caminho da requisição
`GET /sobre -> rota (web.php) -> PaginaController@sobre -> view sobre (layouts.app) -> HTML 200`

### Respostas
- **Herança de layout com Blade:** O arquivo `resources/views/layouts/app.blade.php` centraliza a estrutura HTML, o cabeçalho azul do SUTE, o menu e o rodapé, expondo áreas dinâmicas com `@yield('titulo')` e `@yield('conteudo')`.
- **Alinhamento das `@section`:** As views filhas usam `@extends('layouts.app')` e envolvem todo o conteúdo dentro de `@section('conteudo') ... @endsection`; se o nome da `@section` não coincidir com o `@yield` do layout, o Blade renderiza o conteúdo solto acima do cabeçalho.


## Atividade 06: Rotas nomeadas e menu de navegação

### Saídas
<!-- Teste realizado: php artisan route:list --except-vendor -->

```text
GET|HEAD   / ................................................................................................................. home › PaginaController@home
  GET|HEAD   contato ..................................................................................................... contato › PaginaController@contato
  ANY        inicio ................................................................................................. Illuminate\Routing › RedirectController
  POST       mensagem ..................................................................................................................... routes/web.php:24
  GET|HEAD   saudacao/{nome?} ............................................................................................................. routes/web.php:20
  GET|HEAD   sobre ........................................................................................................... sobre › PaginaController@sobre
  GET|HEAD   veiculos .............................................................................................. veiculos.index › VeiculoController@index
  POST       veiculos .............................................................................................. veiculos.store › VeiculoController@store
  GET|HEAD   veiculos/novo ....................................................................................... veiculos.create › VeiculoController@create
  GET|HEAD   veiculos/{id} ........................................................................................... veiculos.show › VeiculoController@show
  GET|HEAD   {fallbackPlaceholder} ........................................................................................................ routes/web.php:30
```

### Caminho da requisição
`GET / -> rota nomeada 'home' (web.php) -> PaginaController@home -> view home (layouts.app) -> HTML 200`

### Respostas
- **Vantagem do helper `route()`:** Ao referenciar links no menu por nomes (`route('home')`, `route('veiculos.index')`, `route('sobre')`, `route('contato')`), qualquer alteração no caminho da URL em `routes/web.php` é refletida automaticamente em todas as views sem quebrar a navegação.


## Atividade 07: Refatorando rotas para Controllers (`PaginaController` e `VeiculoController`)

### Saídas
<!-- Teste realizado: curl.exe -i http://127.0.0.1:8000/contato -->
```text
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Contato — SUTE</title>
    <link rel="stylesheet" href="http://127.0.0.1:8000/css/estilo.css">
</head>
<body>
    <header>
        <h1>SUTE — Sistema Único de Transportes Escolares</h1>
        <nav>
    <a href="http://127.0.0.1:8000">Início</a>
    <a href="http://127.0.0.1:8000/veiculos">Veículos</a>
    <a href="http://127.0.0.1:8000/sobre">Sobre</a>
    <a href="http://127.0.0.1:8000/contato">Contato</a>
</nav>    </header>

    <main>
            <h2>Contato</h2>
    <p>Secretaria Municipal de Educação — Boa Viagem/CE</p>
    <p>E-mail: transporte@prefeitura.ce.gov.br</p>
    </main>

    <footer>
        <p>SUTE — Prefeitura Municipal de Boa Viagem/CE</p>
    </footer>
</body>
</html>
```

### Caminho da requisição
`GET /contato -> rota (web.php) -> PaginaController@contato -> view contato (layouts.app) -> HTML 200`

### Respostas
- **Separação de responsabilidades (MVC):** `PaginaController` concentra as páginas institucionais (`home`, `sobre`, `contato`), enquanto `VeiculoController` concentra as operações da frota (`index`, `create`, `store`, `show`), deixando `routes/web.php` enxuto apenas com o mapeamento das rotas.


## Atividade 08: Domínio Orientado a Objetos (`Veiculo`, `Onibus` e `Van`)

### Saídas
<!-- Teste realizado:
curl.exe -i http://127.0.0.1:8000/veiculos
curl.exe -i http://127.0.0.1:8000/veiculos/1 -->

```text
</nav>    </header>

    <main>
            <h1>Frota de Veículos</h1>

    <p><a href="http://127.0.0.1:8000/veiculos/novo">+ Novo veículo</a></p>

    
    <ul>
                    <li>
                Ônibus Escolar — Placa ABC-1234 (44 lugares) — Em operação
                — <a href="http://127.0.0.1:8000/veiculos/1">Ver detalhes</a>
            </li>
                    <li>
                Van Escolar — Placa DEF-5678 (15 lugares) — Em operação
                — <a href="http://127.0.0.1:8000/veiculos/2">Ver detalhes</a>
            </li>
                    <li>
                Ônibus Escolar — Placa GHI-9012 (48 lugares) — Em manutenção
                — <a href="http://127.0.0.1:8000/veiculos/3">Ver detalhes</a>
            </li>
            </ul>
    </main>

    <footer>
        <p>SUTE — Prefeitura Municipal de Boa Viagem/CE</p>
    </footer>
</body>
</html>
```

```
</nav>    </header>

    <main>
            <h1>Detalhes do Veículo</h1>

    <p>Ônibus Escolar — Placa ABC-1234 (44 lugares) — Em operação</p>

    <ul>
        <li><strong>ID:</strong> 1</li>
        <li><strong>Tipo:</strong> Ônibus Escolar</li>
        <li><strong>Placa:</strong> ABC-1234</li>
        <li><strong>Capacidade:</strong> 44 lugares</li>
        <li><strong>Status:</strong> Em operação</li>
    </ul>

    <p><a href="http://127.0.0.1:8000/veiculos">← Voltar para a frota</a></p>
    </main>

    <footer>
        <p>SUTE — Prefeitura Municipal de Boa Viagem/CE</p>
    </footer>
</body>
</html>
```
### Caminho da requisição
`GET /veiculos -> rota (web.php) -> VeiculoController@index -> view veiculos.index (layouts.app) -> HTML 200`
`GET /veiculos/1 -> rota (web.php) -> VeiculoController@show -> view veiculos.show (layouts.app) -> HTML 200`

### Respostas
- **Herança e classe abstrata:** A classe abstrata `App\Domain\Veiculo` define os atributos comuns (`id`, `placa`, `capacidade`, `ativo`) e a assinatura base dos métodos, enquanto `Onibus` e `Van` especializam os tipos concretos da frota do SUTE.
- **Polimorfismo na camada de apresentação:** Tanto `index.blade.php` quanto `show.blade.php` chamam `$veiculo->getResumo()` diretamente nos objetos da frota, permitindo que cada subclasse formate sua descrição sem condicionais espalhadas na view.


## Atividade 09: Cadastro de veículos (`create`/`store`) e persistência na sessão

### Saídas
<!-- Teste realizado: curl.exe -i http://127.0.0.1:8000/veiculos/novo -->
```text
    <main>
            <h1>Cadastrar Novo Veículo</h1>

    
    <form action="http://127.0.0.1:8000/veiculos" method="POST">
        <input type="hidden" name="_token" value="I4beWApJjPYs2WNiq0fGzmDEyE0Qg2zMTQsOrBdH" autocomplete="off">
        <div>
            <label for="tipo">Tipo:</label>
            <select name="tipo" id="tipo" required>
                <option value="onibus" >Ônibus</option>
                <option value="van" >Van</option>
            </select>
        </div>

        <div>
            <label for="placa">Placa:</label>
            <input type="text" name="placa" id="placa" value="" required>
        </div>

        <div>
            <label for="capacidade">Capacidade (lugares):</label>
            <input type="number" name="capacidade" id="capacidade" value="" min="1" max="80" required>
        </div>

        <div>
            <label>
                <input type="checkbox" name="ativo" value="1" checked>
                Em operação
            </label>
        </div>

        <button type="submit">Salvar veículo</button>
    </form>

    <p><a href="http://127.0.0.1:8000/veiculos">← Voltar para a frota</a></p>
    </main>

    <footer>
        <p>SUTE — Prefeitura Municipal de Boa Viagem/CE</p>
    </footer>
</body>
```

### Caminho da requisição
`GET /veiculos/novo -> rota (web.php) -> VeiculoController@create -> view veiculos.create (layouts.app) -> HTML 200`
`POST /veiculos -> rota (web.php) -> VeiculoController@store -> HTTP 302 (Location: /veiculos) -> GET /veiculos -> VeiculoController@index -> view veiculos.index -> HTML 200`

### Respostas
- **Ordem das rotas:** `GET /veiculos/novo` deve ser declarada antes de `GET /veiculos/{id}` para que `"novo"` não seja confundido com um ID numérico de veículo.
- **Validação, sessão OO e padrão PRG:** O `store()` valida os dados (`tipo`, `placa`, `capacidade`, `ativo`), instancia `new Onibus(...)` ou `new Van(...)`, salva na chave `sute_veiculos` da sessão e redireciona (`302`) para `veiculos.index` com mensagem flash (`with('sucesso', ...)`), aplicando o padrão **Post/Redirect/Get** para evitar reenvio duplicado ao atualizar a página.


## Atividade 10: Validação do fluxo completo e conferência final do projeto

### Saídas
<!-- Teste realizado: curl.exe -i http://127.0.0.1:8000/veiculos/999 -->
```text
HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.0
Cache-Control: no-cache, private
date: Wed, 09 Dec 2026 01:37:34 GMT
Content-Type: text/html; charset=utf-8
```

### Caminho da requisição
`GET /veiculos/999 -> rota (web.php) -> VeiculoController@show -> abort(404) -> HTTP 404`

### Respostas
- **Tratamento de ID inexistente:** Quando um ID numérico válido no formato (ex.: `999`) não existe na frota armazenada em `session('sute_veiculos')`, o `VeiculoController@show` executa `abort(404)`, impedindo acesso a índice indefinido e retornando `404 Not Found`.
- **Integridade da sessão:** O método `obterFrota()` verifica se todos os itens armazenados em `sute_veiculos` são objetos válidos com o método `getResumo()`, reinicializando a frota padrão com instâncias de `Onibus` e `Van` caso existam arrays antigos na sessão.