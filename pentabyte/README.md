# 🛍️ Mini Loja - Projeto de Treino (HTML, CSS, JavaScript e PHP)

Este é um projeto simples de **loja virtual** desenvolvido com o objetivo de treinar **boas práticas de front-end (HTML, CSS e JavaScript)** e introduzir conceitos básicos de **back-end com PHP**.  

O foco é aprender de forma prática, construindo uma aplicação completa que simula a experiência de um e-commerce, desde a listagem de produtos até o envio do pedido.

---

## 🚀 Tecnologias utilizadas

- **HTML5** → Estrutura das páginas  
- **CSS3** → Estilização e responsividade  
- **JavaScript (ES6)** → Interatividade e manipulação do carrinho  
- **PHP** → Processamento do pedido no servidor (checkout)  

---

## 🧩 Funcionalidades principais

### 🏠 Página Inicial (`index.html`)
- Exibe uma **lista de produtos** com imagem, nome, preço e botão "Adicionar ao carrinho".  
- Layout responsivo usando **Flexbox ou CSS Grid**.  
- Cabeçalho fixo com:
  - Logo da loja  
  - Ícone do carrinho mostrando a **quantidade de itens adicionados**  

---

### 🛒 Carrinho de Compras (`cart.html`)
- Lista os produtos adicionados ao carrinho com:
  - Nome, preço, quantidade e subtotal  
  - Opção de **remover itens individualmente**  
- Exibe o **valor total da compra** atualizado em tempo real.  
- Armazena o carrinho no **localStorage** para não perder os dados ao atualizar a página.  
- Botão **“Finalizar Compra”** que envia o pedido ao servidor via formulário ou `Fetch API`.

---

### 📦 Finalização de Pedido (`checkout.php`)
- Recebe os dados do carrinho enviados via `POST`.  
- Valida as informações recebidas.  
- Gera um **resumo do pedido** (itens, quantidades, total).  
- Exibe uma mensagem de confirmação para o usuário.  
- (Opcional) Salva os dados do pedido em um arquivo `.txt` ou `.json` no servidor.

---

### 👤 (Opcional) Página de Cadastro/Login
- Formulário simples em PHP para cadastrar nome, e-mail e senha.  
- Simulação de login básico para treinar manipulação de dados no back-end.  

---

### 🌙 Extras e melhorias sugeridas
- Modo **escuro/claro** com JavaScript.  
- Filtro de produtos por categoria ou preço.  
- Barra de pesquisa.  
- Animações sutis com CSS.  
- Integração com um banco de dados (futuro passo com MySQL).  

---

## 📁 Estrutura de pastas sugerida

mini-loja/
│
├── index.html
├── cart.html
├── checkout.php
│
├── /css
│ └── style.css
│
├── /js
│ ├── app.js
│ └── cart.js
│
└── /img
└── produtos/

yaml
Copiar código

---

## 💡 Objetivo educacional
Este projeto é voltado para **estudantes de front-end** que desejam:
- Praticar organização e boas práticas de código  
- Entender como o front-end se comunica com o back-end  
- Dar os primeiros passos em **PHP** com um exemplo prático  

---

## 🧠 Aprendizados principais
- Manipulação de DOM e eventos em JavaScript  
- Uso de `localStorage` para persistência de dados  
- Envio de informações via `POST` para scripts PHP  
- Separação de responsabilidades entre front e back-end  

---

## 🧑‍💻 Autor
Projeto criado por *[Seu Nome Aqui]* como exercício de aprendizado e portfólio.  
Sinta-se à vontade para clonar, estudar e modificar o código!  

---


Senha da conta do Infinity Free: xJ2M3DMnlVvuSm