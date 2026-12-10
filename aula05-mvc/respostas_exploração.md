# Atividade Avaliativa Laravel

Nome: Emyliano Carvalho Costa  
Turma: S4 ADS  
Projeto analisado: SUTE, na pasta `aula05-mvc`.

O enunciado usa a Feira como exemplo. Usei a frota do SUTE para mostrar o mesmo fluxo. Nos testes, o servidor local usou a porta 3005. Fiz as alterações pedidas para diagnóstico em uma cópia temporária e restaurei os arquivos após cada teste.

## Bloco A — O caminho de toda requisição

### A1 — Da URL ao HTML

No SUTE, a lista fica em `GET /veiculos`. A requisição entra por `public/index.php`, que carrega o Laravel e entrega a requisição à aplicação. O roteador encontra `/veiculos` em `routes/web.php:11` e chama `VeiculoController::index()` em `app/Http/Controllers/VeiculoController.php:41`. O método lê a frota da sessão, inicializa a frota padrão quando necessário e envia `$veiculos` para `resources/views/veiculos/index.blade.php`. O Blade monta a lista dentro de `resources/views/layouts/app.blade.php` e inclui `resources/views/partials/menu.blade.php`. O Laravel envia o HTML ao navegador, que faz outra requisição para carregar `public/css/estilo.css`.

### A2 — A porta de entrada

Em `public/index.php`, `require __DIR__.'/../vendor/autoload.php'` registra o carregamento automático das classes. `$app = require_once __DIR__.'/../bootstrap/app.php'` carrega a configuração e cria a aplicação. O arquivo também carrega `storage/framework/maintenance.php` quando ele existe. Depois, chama `handleRequest(Request::capture())`. A URL é uma entrada no mapa de rotas, então `/produtos` só existiria se fosse registrada. O equivalente registrado neste projeto é `/veiculos`.

### A3 — A página da barraca

**a)** `GET /barraca/2` entra por `public/index.php`. O roteador extrai `2` e chama a função anônima de `routes/web.php`. Ela pega “Doces da Dona Maria” do array e retorna o HTML. Controller e view ficam fora desse fluxo.

**b)** A função anônima é válida no Laravel. Nesse exemplo, ela mistura regras, dados e HTML, aceita IDs não numéricos, acessa chaves sem testar se existem e fixa o endereço do link no HTML. A concatenação também ficaria sujeita a injeção de HTML se a origem dos nomes passasse a aceitar dados do usuário. Com os nomes fixos do exemplo, o valor da URL apenas escolhe uma chave.

**c)** Tanto `/barraca/9` quanto `/barraca/abc` combinam com a rota. O acesso a cada chave ausente gera `Undefined array key` para `9` ou `"abc"`, normalmente convertido em exceção e resposta 500 pelo Laravel.

**d)** No SUTE, `routes/web.php:14–16` encaminha `/veiculos/{id}` para `VeiculoController::show()`. O método procura o objeto na frota e chama `abort(404)` se ele não existir. `app/Domain/Veiculo.php`, `Onibus.php` e `Van.php` representam os veículos, e `resources/views/veiculos/show.blade.php` exibe o detalhe com saída escapada e um link gerado por `route('veiculos.index')`. O layout e o menu são compartilhados.

### A4 — HTML de /sobre

Primeiras dez linhas da resposta de `curl -fsS http://127.0.0.1:3005/sobre`:

```html
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Sobre — SUTE</title>
    <link rel="stylesheet" href="http://127.0.0.1:3005/css/estilo.css">
</head>
<body>
    <header>
        <h1>SUTE — Sistema Único de Transportes Escolares</h1>
```

O Blade compila as diretivas em PHP no servidor. Na renderização, `@extends` usa o layout, `@section` fornece conteúdo aos pontos `@yield` e `@include` insere o menu. O navegador recebe o HTML resultante.

## Bloco B — Criar e rodar um projeto Laravel

### B1 — Ferramentas

O PHP executa o Laravel e o Artisan. O Composer instala as dependências e gera o autoload. A extensão PDO SQLite permite usar o banco local configurado pelo SUTE. O Git serve para clonar e versionar o projeto. Node.js e npm são necessários quando se quer compilar os arquivos do frontend com Vite. As páginas atuais do SUTE carregam CSS direto de `public/css`.

```text
$ php -v
PHP 8.4.28 (cli) (built: Nov 18 2026 10:55:31) (NTS)
$ composer --version
Composer version 2.11.4 2026-12-09 16:36:26
$ php -r 'echo "PDO: ", implode(", ", PDO::getAvailableDrivers()), PHP_EOL;'
PDO: sqlite
$ git --version
git version 2.56.1
$ node --version
v24.22.3
$ npm --version
11.19.1
```

### B2 — Versões

Em `composer.json:9`, o projeto declara PHP `^8.3`. Na linha 10, declara `laravel/framework: ^13.17`. O Composer precisa satisfazer tanto a faixa declarada pelo projeto quanto os requisitos do Laravel e dos demais pacotes. O Laravel 13 instalado exige PHP 8.3 ou superior, dentro da faixa compatível. A versão instalada do framework veio do `composer.lock`.

```text
$ php artisan --version
Laravel Framework 13.45.0
```

### B3 — Criação e servidor

```bash
composer create-project laravel/laravel feira
cd feira
php artisan serve
```

O primeiro comando cria a pasta e baixa o esqueleto do Laravel, instala dependências em `vendor/`, cria o `.env` a partir do exemplo e gera a `APP_KEY` pelos scripts do projeto. O servidor fica em primeiro plano no primeiro terminal. O segundo fica disponível para `curl`, Git e outros comandos Artisan.

### B4 — .env

O `.env` guarda a configuração de cada instalação. `APP_NAME` identifica a aplicação, `APP_DEBUG` controla os detalhes mostrados nos erros e `APP_URL` fornece a URL-base para a geração de links sem uma requisição HTTP, como no Tinker. O `.gitignore` ignora `.env`, que pode conter chaves e credenciais. Depois de `composer install`, um colega pode rodar `cp .env.example .env` (ou `copy .env.example .env` no Windows CMD), `php artisan key:generate` e, com SQLite local, criar `database/database.sqlite` e rodar `php artisan migrate`.

### B5 — Comandos do roteiro e de verificação

| Comando | Para que serve |
| --- | --- |
| `php -v` | Mostra a versão do PHP. |
| `composer --version` | Confere o Composer. |
| `composer create-project laravel/laravel feira` | Cria o projeto Feira. |
| `composer install` | Instala as versões do arquivo de lock. |
| `php artisan key:generate` | Gera a chave local da aplicação. |
| `php artisan migrate` | Aplica as migrações pendentes. |
| `php artisan serve` | Inicia o servidor local. |
| `php artisan --version` | Mostra a versão do framework. |
| `php artisan route:list --except-vendor` | Lista rotas sem as de pacotes. |
| `php artisan tinker` | Abre um console PHP com o Laravel carregado. |
| `php artisan make:controller PaginaController` | Gera o arquivo de um controller. |
| `php artisan make:view barracas.show` | Gera a view Blade de detalhe. |
| `php artisan route:cache` | Gera o cache de rotas. |
| `php artisan route:clear` | Limpa o cache de rotas. |
| `php artisan optimize:clear` | Limpa os caches de otimização. |
| `curl -I http://127.0.0.1:3005/inicio` | Faz HEAD e mostra os cabeçalhos. |
| `git pull` | Busca e integra as alterações remotas. |
| `git status --short` | Mostra arquivos alterados ou novos. |
| `git log --oneline` | Mostra o histórico resumido. |

## Bloco C — As pastas do Laravel

### C1 — Mapa do projeto

| Item | Função | Uso no SUTE |
| --- | --- | --- |
| `app/Http/Controllers` | Recebe as ações das rotas. | Criei `PaginaController` e `VeiculoController`. |
| `app/Models` | Guarda os modelos Eloquent. | Mantive o `User` do projeto inicial. |
| `routes` | Registra rotas web e comandos. | Alterei `web.php` para páginas e veículos. |
| `resources/views` | Guarda os templates Blade. | Criei páginas, lista, formulário, detalhe, layout e menu. |
| `public` | Raiz pública do servidor. | Usei para o CSS e mantive o `index.php` de entrada. |
| `public/css` | Guarda CSS servido diretamente. | Criei `estilo.css`. |
| `vendor` | Dependências do Composer. | Foi preenchida pelo Composer. |
| `config` | Configuração do framework e dos serviços. | Mantive os arquivos do esqueleto. |
| `database` | Migrações, factories, seeders e SQLite local. | Usei o banco local para sessões. A frota fica na sessão. |
| `storage/logs` | Logs da aplicação. | Consultei durante o diagnóstico. |
| `bootstrap` | Inicialização, roteamento e cache. | O projeto configura as rotas e o tratamento de exceções em `app.php`. |
| `tests` | Testes de unidade e de aplicação. | Usei os testes de exemplo. |
| `.env` | Configuração da instalação local. | Foi criado do exemplo e recebeu uma chave local. |
| `.env.example` | Modelo versionado para configurar o ambiente. | Usei como ponto de partida. |
| `artisan` | Executável dos comandos do Laravel. | Usei para iniciar o servidor e inspecionar as rotas. |
| `composer.json` | Requisitos, autoload e scripts. | Consultei as versões do PHP e do Laravel. |

### C2 — Log

Com a configuração local, o Laravel registra erros em `storage/logs/laravel.log`. Este é o começo da entrada mais recente após o teste E4. O contexto da exceção e o prefixo temporário do caminho foram abreviados.

```text
[2026-12-09 21:27:22] local.ERROR: Undefined variable $veiculos (View: …/resources/views/veiculos/index.blade.php)
```

### C3 — Modelos

`app/Models/User.php` representa o usuário autenticável. Ele permite atribuição de `name`, `email` e `password`, oculta senha e token de lembrança na serialização e aplica hash à senha. Em `aula05-mvc`, os itens da frota vêm de `VeiculoController::frotaPadrao()` e da sessão `sute_veiculos`. São objetos `Onibus` ou `Van` em `app/Domain`. Produtos e barracas são os exemplos da Feira. O SUTE usa a frota e dispensa um modelo Eloquent de veículo nesta etapa.

### C4 — CSS

O navegador pode solicitar `/css/estilo.css` porque o arquivo está abaixo de `public`. `resources/views` é lida pelo servidor para renderizar templates. `asset('css/estilo.css')`, na linha 6 de `resources/views/layouts/app.blade.php`, gera a URL pública usada no atributo `href`.

### C5 — Página 404

O arquivo padrão é `vendor/laravel/framework/src/Illuminate/Foundation/Exceptions/views/404.blade.php`. Uma atualização ou reinstalação do Composer pode sobrescrever alterações em `vendor`. Para personalizar o erro gerado por `abort(404)`, posso criar `resources/views/errors/404.blade.php`. O fallback do SUTE é uma rota que já devolve uma mensagem própria.

### C6 — Inicialização

Em `bootstrap/app.php:10`, `web: __DIR__.'/../routes/web.php'` aponta para as rotas do site. A linha 12, `health: '/up'`, registra o endereço de verificação de saúde.

## Bloco D — Rotas

### D1 — Arquivos de rotas

`routes/web.php` registra as páginas e formulários com middleware web, incluindo sessão e proteção CSRF. `routes/console.php` registra comandos de terminal. O esqueleto atual permite acrescentar a configuração de API quando ela é necessária. Neste SUTE, `bootstrap/app.php` registra somente o arquivo web e o de comandos, além da rota de saúde.

### D2 — Verbo, endereço, ação e nome

```php
Route::get('/sobre', [PaginaController::class, 'sobre'])->name('sobre');
```

O verbo é GET, o endereço é `/sobre`, a ação é `PaginaController::sobre()` e o nome é `sobre`. GET consulta uma página ou recurso. POST envia dados para processamento, como `POST /veiculos`, que cadastra um veículo em `VeiculoController::store()`.

### D3 — Parâmetro obrigatório

Em `/veiculos/{id}`, `{id}` captura um segmento e o entrega a `show(int $id)`. `whereNumber('id')` exige dígitos para casar com a rota. O controller ainda verifica se o ID existe na frota.

```text
GET /veiculos/7   → 404 (rota encontrada, ID fora da frota padrão)
GET /veiculos/abc → 404 (restrição numérica, resposta do fallback)
GET /veiculos     → 200 (rota de listagem)
GET /veiculos/2   → 200 (detalhe de um ID da frota padrão)
```

### D4 — Parâmetro opcional

Em `routes/web.php:20`, o `?` permite omitir o segmento e `string $nome = 'visitante'` permite chamar a função com zero argumentos. Com o código normal, `/saudacao` responde para “visitante” e `/saudacao/Ana` para “Ana”. Ao retirar o valor padrão na cópia, `/saudacao` retornou 500. Trecho da mensagem:

```text
ArgumentCountError: Too few arguments to function …, 0 passed … and exactly 1 expected
```

Restaurei o valor padrão após o teste.

### D5 — View, controller e redirecionamento

`Route::view` serve uma página que só precisa renderizar uma view. Um controller é adequado quando há consulta, validação ou preparação de dados. `Route::redirect` responde com um endereço em `Location`. O 302 indica redirecionamento temporário. O 301 indica redirecionamento permanente e pode ser guardado por clientes. No SUTE há um 302 em `/inicio`. O teste com `curl -I` mostrou:

```http
HEAD /loja
HTTP/1.1 404 Not Found

HEAD /mercado
HTTP/1.1 404 Not Found

HEAD /inicio
HTTP/1.1 302 Found
Location: /
```

### D6 — Métodos e CSRF

```text
GET    /contato  → 200
POST   /contato  → 405
DELETE /contato  → 405
POST   /mensagem → 419 (sem token de sessão válido)
```

`/contato` usa `Route::get` no SUTE. Com `Route::match(['get', 'post'], ...)`, o POST seria aceito pelo roteador, mas ainda passaria pelo middleware CSRF. DELETE continuaria fora da lista. `Route::any` aceitaria todos os verbos na definição da rota, mantendo as verificações de middleware.

### D7 — Nomear rotas

`->name('sobre')` define um nome que o menu usa em `route('sobre')`. Na cópia de teste, mudei o caminho para `/quem-somos` e mantive o nome. O HTML de `/` passou a apontar para a nova URL, e a requisição ao destino carregou a página Sobre. Depois voltei o caminho para `/sobre`.

```html
<a href="http://127.0.0.1:3005/quem-somos">Sobre</a>
<title>Sobre — SUTE</title>
```

### D8 — URLs geradas no Tinker

```text
route('saudacao', 'Ana')              → Route [saudacao] not defined.
route('saudacao')                     → Route [saudacao] not defined.
route('soma', ['a' => 2, 'b' => 3])  → Route [soma] not defined.
route('barracas.show', 2)             → Route [barracas.show] not defined.
route('veiculos.show', 2)             → http://localhost:8000/veiculos/2
route('sobre')                        → http://localhost:8000/sobre
```

O primeiro argumento é o nome registrado da rota. O segundo fornece os valores para preencher os parâmetros. No SUTE, a rota de saudação existe mas não recebeu um nome. No terminal, a base da URL vem do `APP_URL`, configurado como `http://localhost:8000`. Durante uma requisição web, o gerador pode usar o host da requisição, por exemplo `127.0.0.1:3005`.

### D9 — Lista e filtros

```text
$ php artisan route:list --except-vendor --no-ansi
 GET|HEAD / .. home › PaginaController@home
 GET|HEAD contato .. contato › PaginaController@contato
 ANY inicio .. Illuminate\Routing › RedirectController
 POST mensagem .. routes/web.php:24
 GET|HEAD saudacao/{nome?} .. routes/web.php:20
 GET|HEAD sobre .. sobre › PaginaController@sobre
 GET|HEAD veiculos .. veiculos.index › VeiculoController@index
 POST veiculos .. veiculos.store › VeiculoController@store
 GET|HEAD veiculos/novo .. veiculos.create › VeiculoController@create
 GET|HEAD veiculos/{id} .. veiculos.show › VeiculoController@show
 GET|HEAD {fallbackPlaceholder} .. routes/web.php:30

 Showing [11] routes
```

A saída mostra método HTTP, URI, nome e ação. Para funções anônimas, a ação aparece como arquivo e linha. `--name=produtos` ajuda a procurar um nome usado em um `route()` que falhou. No SUTE deu zero, e `--name=veiculos` encontrou quatro rotas. `--path=admin` ajuda a conferir o prefixo quando uma URL administrativa dá 404 e deu zero neste projeto. `--method=POST` ajuda com erro 405 em formulários e mostrou `inicio` (ANY), `mensagem` e `veiculos`.

### D10 — Grupos

As rotas de `routes/web.php` estão declaradas uma a uma. Se eu agrupasse a frota, `Route::controller(VeiculoController::class)` permitiria indicar só o método em cada ação, `prefix('veiculos')` acrescentaria o segmento de URL e `name('veiculos.')` acrescentaria o prefixo ao nome. O ponto em `admin.` separa o prefixo do restante do nome, produzindo, por exemplo, `admin.index`. Se os mesmos verbos, caminhos, nomes, ações e middleware forem mantidos, desfazer o grupo não muda as rotas registradas.

### D11 — Cache

`route:cache` gera uma versão pré-compilada das rotas para acelerar o carregamento. `route:clear` apaga esse cache. `optimize:clear` limpa também caches de outras partes do Laravel, como configuração e views. Em desenvolvimento, o cache pode esconder uma alteração recente em `web.php`. Na cópia temporária, conferi o caminho e limpei o cache depois.

```text
$ php artisan route:cache
INFO Routes cached successfully.
$ find bootstrap/cache -name 'routes-*.php'
bootstrap/cache/routes-v7.php
$ php artisan route:clear
INFO Route cache cleared successfully.
```

## Bloco E — Controllers

### E1 — Criação e convenção

`php artisan make:controller PaginaController` cria `app/Http/Controllers/PaginaController.php`. No arquivo existente, a linha 3 declara `namespace App\Http\Controllers;`. A linha 5 declara `class PaginaController extends Controller`, herdando a classe base em `app/Http/Controllers/Controller.php`. A convenção é nome de classe em PascalCase, com sufixo `Controller` e arquivo de mesmo nome.

### E2 — Ação da rota e importação

`[PaginaController::class, 'sobre']` indica qual classe o Laravel deve resolver e qual método deve chamar. `use App\Http\Controllers\PaginaController;` permite usar o nome curto em `routes/web.php`. Removi o `use` na cópia, acessei `/sobre` e recebi:

```text
Illuminate\Contracts\Container\BindingResolutionException: Target class [PaginaController] does not exist.
```

Recoloquei a importação e a rota voltou a funcionar.

### E3 — Da URL para o método

Se a Feira registrar `/soma/{a}/{b}` para `soma(int $a, int $b)`, `/soma/2/3` captura os dois segmentos em ordem. Eles chegam da URL como texto, e os valores numéricos podem ser convertidos para os parâmetros tipados como `int` na chamada. `whereNumber(['a', 'b'])` impede que a rota aceite texto não numérico. O SUTE usa o mesmo mecanismo com `/veiculos/{id}` e `show(int $id)` em `app/Http/Controllers/VeiculoController.php:47`.

### E4 — Dados enviados à view

Cada chave do segundo argumento de `view()` vira uma variável Blade. Por exemplo, `['subtitulo' => 'Feira de sábado']` fica disponível como `$subtitulo`. No SUTE, `VeiculoController::index()` usa `compact('veiculos')`, equivalente a `['veiculos' => $veiculos]`. Na cópia, retirei esse argumento, acessei `/veiculos` e recebi 500. Trecho da mensagem:

```text
Illuminate\View\ViewException: Undefined variable $veiculos (View: …/resources/views/veiculos/index.blade.php)
```

Restaurei o `compact('veiculos')`.

### E5 — O caminho de “Ana”

| Etapa | Arquivo e linha | O que acontece |
| --- | --- | --- |
| Rota | `routes/web.php:20` | `{nome?}` captura `Ana` e entrega o valor à função anônima como `$nome`. |
| Controller | A ação está na própria função em `routes/web.php:21`. | `$nome` é interpolado no texto retornado. |
| View | A rota retorna diretamente o texto. | Nenhuma variável é enviada ao Blade. |

Uma view pode consultar a requisição explicitamente com um helper, mas `{nome}` da rota não vira uma variável Blade por conta própria. Se a saudação usasse uma view, a ação poderia fazer `return view('saudacao', ['nome' => $nome]);`.

### E6 — Resource controller

`php artisan make:controller BarracaController --resource` gera os sete métodos. Para `Route::resource('barracas', BarracaController::class)`, o mapa completo é:

| Verbo | Endereço | Método | Nome |
| --- | --- | --- | --- |
| GET | `/barracas` | `index` | `barracas.index` |
| GET | `/barracas/create` | `create` | `barracas.create` |
| POST | `/barracas` | `store` | `barracas.store` |
| GET | `/barracas/{barraca}` | `show` | `barracas.show` |
| GET | `/barracas/{barraca}/edit` | `edit` | `barracas.edit` |
| PUT ou PATCH | `/barracas/{barraca}` | `update` | `barracas.update` |
| DELETE | `/barracas/{barraca}` | `destroy` | `barracas.destroy` |

`only(['index', 'show'])` restringe a Feira à consulta de barracas. Assim, `/barracas/create` não abre um formulário. Sem restrição no parâmetro, pode casar com `show` passando `create` de ID e terminar em 404 se a busca falhar. Com restrição numérica, nem casa com `show`. No SUTE, as rotas são explícitas e o formulário fica em `/veiculos/novo`.

### E7 — Métodos internos e item inexistente

Um método privado como `barracas()` organiza a busca usada por outros métodos do controller. No SUTE, `frotaPadrao()` e `obterFrota()` são privados em `app/Http/Controllers/VeiculoController.php:11` e `:20`; as rotas chamam as ações públicas. Em `show()`, `abort(404)` interrompe a requisição quando o ID não existe e devolve o status correto.

### E8 — Cadastro e redirecionamento

`VeiculoController::store()`, a partir da linha 64 de `app/Http/Controllers/VeiculoController.php`, recebe `Request $request` com os dados submetidos. `validate()` exige tipo permitido, placa e capacidade dentro dos limites, e valida o campo de operação. No exemplo da Feira, `session()->push()` acrescenta um item à lista da sessão. No SUTE, o controller monta um objeto, coloca-o no array sob o ID e grava o array em `session(['sute_veiculos' => $veiculos])`. `redirect()->route('veiculos.index')->with('sucesso', ...)` redireciona para a lista e deixa a mensagem disponível na próxima requisição. Esse é o padrão Post/Redirect/Get. Ao atualizar a lista depois do POST, o navegador repete o GET.

## Bloco F — Views e Blade

### F1 — Local e criação

As views ficam em `resources/views` e usam a extensão `.blade.php`. `php artisan make:view barracas.show` cria `resources/views/barracas/show.blade.php`. O ponto separa os segmentos do caminho relativo. Assim, `view('produtos.index')` procura `resources/views/produtos/index.blade.php` e `view('veiculos.index')` procura a lista do SUTE.

### F2 — Layout e seções

`resources/views/sobre.blade.php` usa `@extends('layouts.app')` e define `@section('titulo', ...)` e `@section('conteudo')`. `resources/views/layouts/app.blade.php` coloca essas partes em `@yield('titulo', ...)` e `@yield('conteudo')`, e insere o menu com `@include('partials.menu')`. Troquei `conteudo` por `conteudoo` na view Sobre da cópia. O título, o cabeçalho e o rodapé continuaram, mas a seção principal ficou vazia. Restaurei o nome correto.

```html
    <main>
            </main>
```

### F3 — Rodapé e menu

Para mudar todos os rodapés das páginas que estendem o layout, altero o `<footer>` em `resources/views/layouts/app.blade.php:18`. Para incluir um item no menu, altero `resources/views/partials/menu.blade.php`. O link de Contato já está na linha 5 e usa `route('contato')`. Como o layout inclui o mesmo menu nas páginas, a mudança aparece em todas elas.

### F4 — Novo campo e dados antigos

Para incluir `origem` na Feira, acrescentaria um campo `name="origem"` na view do formulário, com `old('origem')` e mensagem de validação. Em `ProdutoController::store()`, incluiria `origem` nas regras, por exemplo `['required', 'string', 'max:100']`, e gravaria o valor validado junto do novo produto. Na lista, usaria `{{ $produto['origem'] ?? 'Origem não informada' }}`, pois acessar diretamente o índice em um item antigo gera `Undefined array key "origem"`. No SUTE, o equivalente exige mexer em `resources/views/veiculos/create.blade.php`, em `VeiculoController::store()`, no objeto do domínio para guardar o campo e em `resources/views/veiculos/index.blade.php` para exibi-lo. Para objetos antigos da sessão, também usaria um valor padrão, por exemplo `$veiculo->origem ?? 'Origem não informada'`.

### F5 — Escape de HTML

`{{ $nome }}` escapa os caracteres que têm significado em HTML. `{!! $nome !!}` envia o valor sem escape. Testei com o segmento codificado `/saudacao/%3Ci%3EAna` e comparei com uma expressão Blade renderizada no Tinker.

```text
Resposta HTTP do SUTE: Olá, <i>Ana! Bem-vindo ao SUTE.
Blade com {{ $nome }}: &lt;i&gt;Ana
```

Na saudação atual do SUTE, a função devolve uma string HTML. O navegador interpreta `<i>` como marcação e pode exibir o resto da saudação em itálico. Com Blade escapado, o navegador mostra `<i>Ana` como texto. O escape é uma proteção contra injeção de HTML e XSS.

### F6 — Lista vazia e indicador

Em `resources/views/veiculos/index.blade.php:15`, `@forelse` percorre a frota. Se ela estiver vazia, `@empty` exibe “Nenhum veículo cadastrado na frota.” Um `@foreach` exigiria uma condição adicional para esse aviso. Na Feira, um `@if` pode mostrar “Esgotado” quando o estoque é zero. No SUTE, o equivalente é a escolha entre “Em operação” e “Em manutenção” com base em `$veiculo->ativo`, no detalhe `resources/views/veiculos/show.blade.php:15`. O `@if` da lista do SUTE mostra a mensagem flash de sucesso.

### F7 — Formulário

Em `resources/views/veiculos/create.blade.php:16`, o `action="{{ route('veiculos.store') }}"` gera a URL cadastrada para o POST. `@csrf` gera o campo oculto. `old('placa')` repõe a entrada após erro de validação, como faria `old('nome')` na Feira. `@error('nome')` mostra o erro daquele campo via `$message`. No SUTE, a view percorre `$errors->all()` para mostrar os erros juntos. Enviei `POST /veiculos` sem token pelo curl e recebi `419`. O middleware rejeitou a requisição antes de executar o cadastro.

Campo obtido do HTML do formulário, com o valor omitido:

```html
<input type="hidden" name="_token" value="[omitido]" autocomplete="off">
```

## Bloco G — Convenções

### G1 — Tabela

| Item | Convenção | Exemplo |
| --- | --- | --- |
| Controller | PascalCase e sufixo `Controller` | `VeiculoController` |
| View e pasta | Pasta do recurso e nome da ação | `resources/views/veiculos/show.blade.php` |
| Nome da rota | Recurso e ação separados por ponto | `veiculos.show` |
| Endereço | Substantivo plural para a coleção | `/veiculos` |
| Métodos de resource | `index`, `create`, `store`, `show`, `edit`, `update` e `destroy` | O SUTE usa os quatro primeiros explicitamente. |
| Parâmetro do recurso | Singular, ajustável na configuração | `{id}` na rota manual do SUTE. `{barraca}` num resource de barracas. |

O Laravel tenta singularizar `animais` com as regras padrão e o resultado retornado no Tinker foi `animai`. Posso definir o nome explicitamente com `Route::resource('animais', AnimalController::class)->parameters(['animais' => 'animal']);`.

### G2 — Vantagens

O nome `veiculos.show` deixa claro que a rota exibe um registro e permite gerar o link na lista sem duplicar a URL. A organização `veiculos/index.blade.php` permite prever o arquivo a partir de `view('veiculos.index')`. Em ambos os casos, o nome aponta para a responsabilidade de cada parte.

## Bloco H — Erros comuns

### H1 — Diagnóstico

| Mensagem | Causa | Camada | Como corrigir |
| --- | --- | --- | --- |
| `'php' não é reconhecido como um comando` | O executável está ausente ou fora do PATH. | Terminal | Instalar PHP ou ativar o PATH e conferir com `php -v`. |
| `Failed to listen on 127.0.0.1:8000` | A porta já está ocupada ou o processo não pode usá-la. | Terminal | Verificar quem escuta na porta ou escolher outra com `--port`. |
| `404 Not Found` | A URL não casou com uma rota ou o item não existe. | Rota ou controller | Conferir a URI, as restrições no `route:list` e o ID consultado. |
| `405 Method Not Allowed` | O caminho existe, mas o verbo não é aceito. | Rota | Conferir método do formulário e da rota. Em HTML, usar `@method` quando precisar simular PATCH ou DELETE. |
| `419 Page Expired` | Token ausente, expirado ou incompatível com a sessão. | Middleware web | Recarregar a página, manter a mesma sessão e incluir `@csrf` no formulário. |
| `Target class [PaginaController] does not exist` | A rota aponta para uma classe que o Laravel não consegue resolver. | Rota e controller | Conferir o `use`, o namespace e o nome do arquivo. |
| `Route [horario] not defined` | `route('horario')` procura um nome que não foi registrado. | Rota ou view que gera o link | Registrar o nome com `->name('horario')` ou usar o nome correto. |
| `Missing required parameter for [Route: soma]` | O link foi gerado sem todos os parâmetros obrigatórios. | Rota ou view que gera o link | Passar `['a' => 2, 'b' => 3]` no segundo argumento de `route()`. |
| `ArgumentCountError: Too few arguments` | A ação espera um argumento que não veio. | Ação da rota ou controller | Alinhar a assinatura com a rota e dar valor padrão ao parâmetro opcional. |
| `View [produtos.lista] not found` | O nome passado a `view()` não corresponde ao arquivo. | Controller e view | Corrigir o nome ou criar `resources/views/produtos/lista.blade.php`. |
| `Undefined variable $produtos` | O Blade usa uma variável que não foi enviada. | Controller e view | Enviar `['produtos' => $produtos]` e conferir o nome usado na view. |
| Página sem cor nem estilo | A URL do CSS está errada ou o arquivo não foi servido. | View e navegador | Conferir o `<link>`, usar `asset()` e verificar a resposta do CSS na aba Rede. |

### H2 — Três erros reproduzidos

1. Na cópia, tirei o padrão de `$nome` em `routes/web.php`, mantendo `{nome?}`. Acessei `/saudacao`. Mensagem abreviada: `ArgumentCountError: Too few arguments to function …, 0 passed … and exactly 1 expected`. Restaurei `= 'visitante'`.
2. Retirei a importação de `PaginaController` em `routes/web.php` e acessei `/sobre`. Mensagem: `Target class [PaginaController] does not exist.` Recoloquei a importação.
3. Removi o argumento de dados de `view('veiculos.index', compact('veiculos'))` em `app/Http/Controllers/VeiculoController.php` e acessei `/veiculos`. Mensagem abreviada: `Undefined variable $veiculos (View: …/resources/views/veiculos/index.blade.php)`. Restaurei o argumento.

## Bloco I — Síntese

### I1 — Página Contato da Feira

1. Abra o terminal na raiz do Laravel da Feira. Se `app/Http/Controllers/PaginaController.php` já existe, reutilize-o. Se estiver ausente, execute `php artisan make:controller PaginaController`. Execute `php artisan make:view contato-feira` para criar a view.
2. Dentro da classe `PaginaController`, acrescente o método abaixo. Troque o telefone de exemplo pelo número oficial da feira.

   ```php
   public function contatoFeira()
   {
       return view('contato-feira', [
           'texto' => 'Fale com a organização da Feira.',
           'telefone' => '(00) 0000-0000',
       ]);
   }
   ```

3. Em `routes/web.php`, confira se o topo já tem `use App\Http\Controllers\PaginaController;`. Inclua essa importação se faltar e acrescente a rota antes do fallback:

   ```php
   Route::get('/contato-feira', [PaginaController::class, 'contatoFeira'])
       ->name('feira.contato');
   ```

4. Em `resources/views/contato-feira.blade.php`, use o layout e os pontos de encaixe dele. No layout do SUTE os nomes são `titulo` e `conteudo`. Caso o layout da Feira use outros nomes, use os que estiverem em `@yield`.

   ```blade
   @extends('layouts.app')

   @section('titulo', 'Contato da Feira')

   @section('conteudo')
       <h1>Contato da Feira</h1>
       <p>{{ $texto }}</p>
       <p>Telefone: {{ $telefone }}</p>
   @endsection
   ```

5. No menu que o layout inclui, como `resources/views/partials/menu.blade.php`, acrescente `<a href="{{ route('feira.contato') }}">Contato da Feira</a>`.
6. Rode `php artisan route:list --name=feira.contato`. Confira se o GET aponta para `/contato-feira` e para `PaginaController@contatoFeira`. Inicie `php artisan serve` e use `curl -i http://127.0.0.1:8000/contato-feira`, ajustando a porta conforme a saída do Artisan. A resposta esperada é 200 com o título, o texto e o telefone. Abra outra página que use o mesmo layout e clique no novo link para testar o menu.

Validação na cópia temporária do SUTE: o filtro de rotas mostrou `GET|HEAD contato-feira … feira.contato › PaginaController@contatoFeira`. A página respondeu com o título e o telefone de exemplo, e o HTML de `/sobre` passou a incluir o link novo. Restaurei os arquivos depois da conferência.
