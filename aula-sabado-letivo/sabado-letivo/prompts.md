# Diário do LLM (R09)

LLM(s) usado(s): ChatGPT

# Diário do LLM · Transporte Escolar

- Ferramenta: Codex.
- Pedido: “confira se está correto:”, seguido do conteúdo do VeiculoController.php.
- Resposta: o método index() estava correto. Faltavam criar(), show() e json().
- Verificação: acrescentei os métodos e confirmei que a lista abriu.
- Classificação e aprendizado: Bom usando o codex do chatgpt, fica mais fácil saber construir o código mas, mesmo assim ele ainda aprenseta alguns erros durante o processo então o ideial é sempre ficar de olho.

---

## Interação 1

- **Item:** R03 a R08
- **LLM:** Codex
- **Prompt:**
  > certo, pode continuar
- **Resumo da resposta:** O Codex mostrou como implementar as rotas, as telas Blade, a lista, o detalhe, a saída JSON e o cadastro em sessão.
- **Classificação:** B
- **O que aconteceu / o que corrigi:** Consegui seguir as etapas, mas precisei ajustar o nome de um arquivo e recuperar métodos que faltavam no controller.
- **O que aprendi:** Ao acrescentar uma funcionalidade, preciso manter os métodos que as rotas das etapas anteriores usam.

## Interação 2

- **Item:** R05
- **LLM:** Codex
- **Prompt:**
  > # Illuminate\Contracts\Container\BindingResolutionException
  >
  > vendor\laravel\framework\src\Illuminate\Container\Container.php:1147
  >
  > Target class [App\Http\Controllers\VeiculoController] does not exist.
- **Resumo da resposta:** O Codex sugeriu conferir o caminho, o nome do arquivo, o namespace e a importação do controller na rota.
- **Classificação:** A
- **O que aconteceu / o que corrigi:** Eu tinha escrito o nome do arquivo errado. Corrigi para `VeiculoController.php` e o Laravel passou a encontrar a classe.
- **O que aprendi:** O nome e a localização do arquivo precisam corresponder à classe que a rota importa.

## Interação 3

- **Item:** R08
- **LLM:** Codex
- **Prompt:**
  > # Error
  >
  > vendor\laravel\framework\src\Illuminate\Routing\ControllerDispatcher.php:43
  >
  > Call to undefined method App\Http\Controllers\VeiculoController::index()
- **Resumo da resposta:** O Codex apontou que a classe existia, mas faltava o método `index()`. Ele levantou a hipótese de que o erro ocorria depois de cadastrar um veículo.
- **Classificação:** B
- **O que aconteceu / o que corrigi:** Esclareci que eu via o erro ao clicar em **Veículos** no menu. O método ausente era o mesmo.
- **O que aprendi:** A mensagem indica qual método falhou. Informar qual ação eu fiz ajuda a localizar o fluxo que chamou aquele método.

## Interação 4

- **Item:** R05
- **LLM:** Codex
- **Prompt:**
  > o erro acontece quando clica em Veiculos
- **Resumo da resposta:** O Codex explicou que o menu abre `/veiculos`, que chama `VeiculoController@index`. Ele mostrou como implementar o método para devolver a view da lista.
- **Classificação:** B
- **O que aconteceu / o que corrigi:** Coloquei `index()` no controller. Na revisão seguinte, descobri que ainda faltavam outros métodos.
- **O que aprendi:** O link aponta para uma URL, a rota escolhe o método do controller e esse método envia os dados à view.

## Interação 5

- **Item:** R05 a R08
- **LLM:** Codex
- **Prompt:**
  > confira se está correto:
  >
  ```
  <?php

  namespace App\Http\Controllers;

  use App\Domain\Transporte\Onibus;
  use App\Domain\Transporte\Van;
  use App\Domain\Transporte\Veiculo;
  use Illuminate\Http\Request;
  use InvalidArgumentException;

  class VeiculoController extends Controller
  {
      private function itens(): array
      {
          $fixos = [
              new Onibus('ABC-1234', 44),
              new Van('DEF-5678', 15),
              new Onibus('GHI-9012', 48),
          ];

          $cadastrados = array_map($this->criar(...), session('veiculos', []));

          return array_merge($fixos, $cadastrados);
      }

      public function create()
      {
          return view('veiculos.create');
      }
      public function index()
      {
          return view('veiculos.index', ['veiculos' => $this->itens()]);
      }
      public function store(Request $request)
      {
          $dados = $request->validate([
              'tipo' => ['required', 'in:onibus,van'],
              'placa' => ['required', 'string', 'min:7', 'max:8', 'regex:/^[A-Za-z]{3}-?[0-9][A-Za-z0-9][0-9]{2}$/'],
              'capacidade' => ['required', 'integer'],
          ]);

          try {
              $veiculo = $this->criar($dados);
          } catch (InvalidArgumentException $erro) {
              return back()
                  ->withErrors(['capacidade' => $erro->getMessage()])
                  ->withInput();
          }

          session()->push('veiculos', $dados);

          return redirect()->route('veiculos.index')
              ->with('sucesso', "Veículo {$veiculo->getPlaca()} cadastrado!");
      }
  } 
  ```
- **Resumo da resposta:** O Codex confirmou que `index()` estava correto e identificou três métodos ausentes: `criar()`, `show()` e `json()`.
- **Classificação:** A
- **O que aconteceu / o que corrigi:** Acrescentei os três métodos sugeridos e confirmei que funcionou.
- **O que aprendi:** `criar()` reconstrói um veículo a partir dos dados da sessão, `show()` busca um veículo pelo índice e `json()` usa `paraArray()` para exportar a frota.

---

## Tarefa obrigatória 1 — Casos de teste da minha regra

**Regra testada:** uma van aceita de 1 a 20 lugares. O custo de uma viagem de van é de R$ 3,20 por quilômetro.

**Prompt usado:**
> Sugira 5 casos de teste para esta classe PHP, com entrada e resultado esperado. Vou executar os casos no Tinker. Seguem os arquivos Veiculo.php e Van.php.

| Nº | Entrada no Tinker | Resultado esperado | Resultado real | Acertou? |
|---|---|---|---|---|
| 1 | `new Van('DEF-5678', 0)` | `InvalidArgumentException` | InvalidArgumentException | Sim |
| 2 | `(new Van('DEF-5678', 1))->calcularCusto(5)` | `16.0` | 16.0 | Sim |
| 3 | `(new Van('DEF-5678', 20))->calcularCusto(5)` | `16.0` | 16.0 | Sim |
| 4 | `new Van('DEF-5678', 21)` | `InvalidArgumentException` | InvalidArgumentException | Sim |
| 5 | `(new Van('DEF-5678', 15))->calcularCusto(5)` | `16.0` | 16.0 | Sim |
| 6 | (meu) `(new Van('DEF-5678', 15))->calcularCusto(2)` | `6.4` | 6.4 | Sim
**Saída do Tinker:**

```text
 InvalidArgumentException  A capacidade deve ficar entre 1 e 20 lugares.

 = 16.0

 = 16.0

  InvalidArgumentException  A capacidade deve ficar entre 1 e 20 lugares.

   16.0
```

## Tarefa obrigatória 2 — Verificação de uma explicação

- **Mensagem enviada ao LLM:** “o erro acontece quando clica em Veiculos”
- **Resumo da explicação do LLM:** Ao clicar em **Veículos**, o navegador abre `/veiculos`. A rota aponta para `VeiculoController@index`. Se a classe não tem esse método, o Laravel não consegue executar a ação.
- **Trecho da documentação oficial:** Na seção *Basic Controllers*, a documentação liga `GET /user/{id}` ao método `show` de um controller no exemplo `Route::get('/user/{id}', [UserController::class, 'show']);`. [Documentação do Laravel 13 — Controllers](https://laravel.com/docs/13.x/controllers#basic-controllers)
- **Veredito:** Correta. No meu projeto, a associação segue a mesma estrutura: `Route::get('/veiculos', [VeiculoController::class, 'index'])`. A rota depende de um método público `index()` no controller.

---

## Resumo

| Classificação | Quantidade |
|---|---:|
| A. Funcionou de primeira | 2 |
| B. Funcionou com ajuste | 3 |
| C. Não funcionou | 0 |
| D. Inventou algo | 0 |
| **Total** | **5** |

**Conclusão**

O LLM me ajudou a interpretar as mensagens de erro e a localizar os métodos que faltavam.  
Precisei esclarecer em qual tela o erro acontecia para direcionar o teste.  
Ao conferir o controller completo, descobri que acrescentar só `index()` deixava outros métodos faltando.