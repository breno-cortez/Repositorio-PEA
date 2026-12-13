# Repositório PEA

Protótipo de um sistema web para consultar atividades em um calendário e discutir cada uma delas em tópicos com mensagens.

> **Status:** em desenvolvimento. Por enquanto existem as telas (HTML, CSS e JavaScript) e a modelagem do banco de dados. Ainda não há back-end nem conexão com banco.

## O que já existe

### Calendário interativo (`view/`)

- Visualização mensal, com navegação entre os meses
- Destaque do dia atual
- Painel com os eventos do dia selecionado
- Legenda de categorias por cor

Os eventos são dados de exemplo fixos em `script.js`, e suas datas são sorteadas a cada vez que o mês é desenhado.

### Página de tópico (`view/topicos/`)

Layout estático da lista de comentários de um tópico, com texto de exemplo. Ainda não está ligada ao calendário.

## Modelo de dados

![Modelo lógico](Diagramas%20Banco%20de%20Dados/L%C3%B3gico.png)

| Tabela | Campos | Relacionamento |
|---|---|---|
| `ATIVIDADES` | `ID_ATIVIDADE` (PK), `NOME`, `DATA`, `HORA`, `SALA` | Uma atividade tem vários tópicos |
| `TOPICOS` | `ID_TOPICO` (PK), `TOPICO`, chave estrangeira para a atividade | Um tópico tem várias mensagens |
| `MENSAGENS` | `ID_MENSAGEM` (PK), `MENSAGEM`, chaves estrangeiras para o tópico e o usuário | Cada mensagem pertence a um tópico e a um usuário |
| `USUARIOS` | `BV` (PK), `SENHA`, `NOME` | Um usuário envia várias mensagens |

Os arquivos `.brM3` (modelos conceitual e lógico) podem ser abertos no [brModelo](https://github.com/chcandido/brModelo).

## Tecnologias

- HTML, CSS e JavaScript
- [Moment.js](https://momentjs.com/) 2.29.4 (datas no calendário)
- [Bootstrap](https://getbootstrap.com/) 5.0.2 (página de tópico)

## Como executar

Não há instalação. É preciso estar conectado à internet, pois as bibliotecas são carregadas por CDN.

```bash
git clone https://github.com/breno-cortez/Repositorio-PEA.git
cd Repositorio-PEA
```

Depois, abra no navegador:

- `view/index.html` para o calendário
- `view/topicos/index.html` para a página de tópico

## Estrutura

```
.
├── Diagramas Banco de Dados/
│   ├── Conceitual.brM3
│   ├── Lógico.brM3
│   └── Lógico.png
└── view/
    ├── index.html
    ├── script.js
    ├── style.css
    └── topicos/
        ├── index.html
        └── style.css
```

## Próximos passos

- [ ] Criar o banco de dados a partir do modelo lógico
- [ ] Desenvolver o back-end
- [ ] Carregar no calendário as atividades reais, com data, hora e sala
- [ ] Ligar cada atividade aos seus tópicos
- [ ] Implementar login e envio de mensagens
- [ ] Armazenar as senhas com hash
