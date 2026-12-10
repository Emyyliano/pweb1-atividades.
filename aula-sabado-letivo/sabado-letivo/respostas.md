# Respostas: sábado letivo (28/11/2026)

Nome: Emyliano Carvalho Costa
Tema: Transporte Escolar

## R02: Classes do domínio

### Saída do tinker
```
> (new \App\Domain\Transporte\Onibus('ABC-1234', 44))->calcularCusto(2);

= 11.0

> (new \App\Domain\Transporte\Van('DEF-5678', 15))->calcularCusto(2);

= 6.4

> new \App\Domain\Transporte\Van('DEF-5678', 21);

   InvalidArgumentException  A capacidade deve ficar entre 1 e 20 lugares.

```

a) Saída colada acima.

b) A tabela de classes está no `README.md`. Ela descreve `Veiculo`, `Onibus` e `Van`, incluindo o papel de cada classe no cálculo do custo da viagem.

c) O Composer usa o padrão PSR-4 para localizar as classes. Neste projeto, `App\` corresponde à pasta `app/`. Por isso, a classe `App\Domain\Transporte\Van` fica em `app/Domain/Transporte/Van.php`. O nome do arquivo e o caminho precisam corresponder ao nome da classe e ao namespace.

| Classe | Papel | Regra de custo |
| --- | --- | --- |
| `Veiculo` | Classe abstrata com os dados e as regras comuns | Define o método `calcularCusto()` |
| `Onibus` | Classe filha | Cobra R$ 5,50 por quilômetro |
| `Van` | Classe filha | Cobra R$ 3,20 por quilômetro |

## R03: Rotas rápidas

### Saídas
```
{"sistema":"Transporte Escolar","tema":14,"autor":"Emyliano Carvalho Costa","versao":"1.0"}
```
```
Sistema em manutenção
```
```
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
```
Custo de 2 km: R$ 11,00
```
```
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

a) Em `/status`, o `Content-Type` é `application/json`. Em `/inicio`, o cabeçalho `Location` indica `/`, a página inicial. A rota de manutenção responde com status `503` e a mensagem `Sistema em manutenção`.

b) `/simular/abc` retornou `404`. O `whereNumber('quantidade')` exige um parâmetro numérico. Como `abc` não passa nessa restrição, a função da rota de simulação nem chega a executar.

c) Em `/simular/2`, a rota chama uma closure que desempenha o papel do controller. Ela cria um objeto `Onibus` e usa `calcularCusto(2)` para obter `11.0`. A classe `Onibus` faz parte do modelo de domínio. A closure formata o valor e devolve `Custo de 2 km: R$ 11,00` diretamente, sem uma view Blade.

## R04: Layout, menu e página inicial

a) O Blade juntou três arquivos para montar a página inicial: `inicio.blade.php`, que define o conteúdo; `layouts/app.blade.php`, que fornece a estrutura da página; e `partials/menu.blade.php`, que fornece o menu.

b) O menu usa `route('inicio')` para gerar a URL pelo nome da rota. Se o endereço mudar e o nome `inicio` continuar igual, o link acompanha a mudança.

## R05: A lista pelo controller

a) Na lista, a mesma chamada a `calcularCusto(2)` funciona para ônibus e vans. Cada classe executa sua própria versão do método. Isso é polimorfismo. Para 2 km, o ônibus calcula R$ 11,00 e a van calcula R$ 6,40.

b) `GET /veiculos` passa por `routes/web.php` e chama `VeiculoController@index`. O controller obtém a frota com `itens()` e envia os objetos para `veiculos.index`. A view usa os métodos dos objetos para apresentar a placa, o tipo e o custo.
## R06: Detalhe, abort(404) e fallback

### Saídas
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

<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Página não encontrada · Transporte Escolar</title>
    <link rel="stylesheet" href="http://127.0.0.1:8000/css/estilo.css">
</head>
<body>
    <header>
        <nav aria-label="Menu principal">
    <a href="http://127.0.0.1:8000">Início</a>
    <a href="http://127.0.0.1:8000/veiculos">Veículos</a>
    <a href="http://127.0.0.1:8000/veiculos/novo">Cadastrar</a>
</nav>        
    </header>

    <main>
                    <h1>Página não encontrada</h1>
    <p>Verifique o endereço ou <a href="http://127.0.0.1:8000">volte ao início</a>.</p>
    </main>

    <footer>Emyliano Carvalho Costa · Programação Web I</footer>
</body>
</html>
```

a) Em `/veiculos/99`, a rota de detalhe existe e chama `VeiculoController@show`. Como o índice `99` não existe na frota, o método executa `abort(404)` e o Laravel mostra a página de erro padrão. Em `/qualquer-coisa`, nenhuma rota comum corresponde ao endereço, então o fallback mostra a página personalizada `nao-encontrada` com status `404`.

b) As duas respostas retornam `404` com conteúdo HTML. As linhas HTTP e `Content-Type` de cada requisição estão nas saídas acima.

## R07: JSON pelo controller

### Saídas
```
[{"placa":"ABC-1234","tipo":"\u00d4nibus","capacidade":44},{"placa":"DEF-5678","tipo":"Van","capacidade":15},{"placa":"GHI-9012","tipo":"\u00d4nibus","capacidade":48}]
```

a) A saída de `GET /veiculos/json` está acima. Ela mostra a placa, o tipo e a capacidade de cada veículo.

b) Ao devolver diretamente os três objetos da frota, o resultado foi `[{},{},{}]`. Os atributos dos veículos são privados e, por isso, ficaram fora da serialização direta. Com `paraArray()`, cada objeto fornece explicitamente os campos `placa`, `tipo` e `capacidade`. Depois do teste, restaurei a versão que usa `paraArray()`.

## R08: Formulário de cadastro

a) Testes do formulário:

1. Envio vazio: The tipo field is required. | The placa field is required. | The capacidade field is required.
2. Capacidade `abc`: The capacidade field must be an integer.
3. Van com capacidade `0`: A capacidade deve ficar entre 1 e 20 lugares.
4. Van `JKL-1234` com capacidade `15`: Veículo JKL-1234 cadastrado! [JKL-1234 · Van · 2 km custam R$ 6,40]

b) A regra `integer` verifica se o valor é inteiro. Como `0` é inteiro, essa validação passa. A classe de domínio recusa a capacidade zero e lança `InvalidArgumentException`. O controller captura a exceção, retorna ao formulário com `withErrors()` e `withInput()`, e o Blade exibe a mensagem no campo de capacidade.

c) O POST direto para `/veiculos` retornou `419` porque a requisição não enviou um token CSRF válido para a sessão. O formulário Blade inclui esse token com `@csrf`.

d) O projeto guarda na sessão um array com `tipo`, `placa` e `capacidade`. Esses campos podem ser serializados em JSON. Na próxima requisição, o controller usa `criar()` para reconstruir os objetos `Onibus` e `Van` a partir dos dados salvos.

e) São duas requisições. O `POST /veiculos` passa pelo middleware, valida os campos, cria o veículo e guarda os dados na sessão. A resposta `302` redireciona para a lista. Em seguida, o navegador faz `GET /veiculos`, e a página mostra o novo veículo e a mensagem de sucesso.

## R10: Testes finais e explicações

### route:list
```
  GET|HEAD   / ........................................................................... inicio › routes/web.php:7
  ANY        inicio ........................................................ Illuminate\Routing › RedirectController
  GET|HEAD   manutencao .......................................................................... routes/web.php:28
  GET|HEAD   simular/{quantidade} ................................................................ routes/web.php:21
  GET|HEAD   sobre ............................................................................... routes/web.php:12
  GET|HEAD   status .............................................................................. routes/web.php:14
  GET|HEAD   veiculos ..................................................... veiculos.index › VeiculoController@index
  POST       veiculos ..................................................... veiculos.store › VeiculoController@store
  GET|HEAD   veiculos/json .................................................. veiculos.json › VeiculoController@json
  GET|HEAD   veiculos/novo .............................................. veiculos.create › VeiculoController@create
  GET|HEAD   veiculos/{indice} .............................................. veiculos.show › VeiculoController@show
  GET|HEAD   {fallbackPlaceholder} ............................................................... routes/web.php:42
```

### Caminho de três requisições
1. GET /simular/2 → rota com closure → Onibus::calcularCusto(2) → texto.
2. GET /veiculos → VeiculoController@index → itens() → view veiculos.index.
3. GET /veiculos/json → VeiculoController@json → paraArray() → JSON.

### Perguntas de revisão
1. **GET e POST.** `GET /veiculos` consulta a lista da frota. `POST /veiculos` envia os dados do formulário para cadastrar um veículo na sessão.

2. **Tipos estritos.** `declare(strict_types=1);` ativa a verificação estrita dos argumentos escalares nas chamadas feitas daquele arquivo. Passar a string `'12'` para um parâmetro `float` provoca `TypeError`. Enviar `12.0` como número é aceito.

3. **Atributos privados.** `private` impede que código externo acesse ou altere diretamente os atributos. Neste tema, a view mostra a placa por meio do método público `$veiculo->getPlaca()` e o tipo por meio de `$veiculo->tipo()`.

4. **Escape no Blade.** `{{ $x }}` escapa caracteres especiais do HTML. `{!! $x !!}` insere o conteúdo diretamente no HTML. `{{ $x }}` é a opção mais segura para dados vindos do usuário, pois impede que sejam interpretados como código HTML da página.

5. **MVC.** O modelo de domínio está em `app/Domain/Transporte`, nas classes `Veiculo`, `Onibus` e `Van`. As views estão em `resources/views`. O controller está em `app/Http/Controllers/VeiculoController.php`. A frota parte de três exemplos fixos e os novos cadastros ficam na sessão.

6. **Fallback.** No Laravel 13, uma rota normal compatível tem prioridade sobre o fallback, mesmo quando foi escrita depois. O fallback atende os endereços sem correspondência. No projeto, mantenho `Route::fallback` no fim de `routes/web.php`, conforme o enunciado.

7. **Códigos HTTP.**
   - `200 OK` — a requisição funcionou, como `GET /veiculos`.
   - `302 Found` — redirecionamento temporário, como `/inicio` para `/` ou o retorno do cadastro para a lista.
   - `404 Not Found` — o endereço ou o recurso não foi encontrado, como `/qualquer-coisa` ou `/veiculos/99`.
   - `419` — no teste do projeto, o POST direto foi recusado por falta de um token CSRF válido.
   - `503 Service Unavailable` — sinaliza indisponibilidade temporária, simulada na rota `/manutencao`.