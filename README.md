<div align="center">

  <h1>🎬 CineManager</h1>

  <p>
    Um sistema web de catálogo pessoal de filmes, desenvolvido para gerenciar diretores, títulos e avaliações.
  </p>

  <p>
    <a href="https://cinemanager.page.gd/">
      <img src="https://img.shields.io/badge/DEMO-Ver%20Online-2ecc71?style=for-the-badge&logo=google-chrome&logoColor=white" alt="Ver Online">
    </a>
  </p>

  <p>
    <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP" />
    <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL" />
    <img src="https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white" alt="HTML5" />
    <img src="https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white" alt="CSS3" />
    <img src="https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black" alt="JavaScript" />
  </p>

</div>

<br />

## 📋 Sobre o Projeto

O **CineManager** é um projeto acadêmico desenvolvido por **Pedro Henrique Santos**. O objetivo foi criar uma aplicação **Vanilla** (sem frameworks) para praticar os conhecimentos em PHP puro e manipulação de banco de dados relacional.

O sistema permite criar um acervo digital onde a nota dos diretores é calculada com base na média das notas de seus filmes cadastrados.

###  Funcionalidades

-  Gestão de Filmes: CRUD completo (Criar, Ler, Editar, Excluir) com atribuição de notas (estrelas).
-  Gestão de Diretores: CRUD completo com cálculo automático de média baseado na filmografia.
-  Ranking Inteligente: Exibição dos filmes favoritos e diretores mais bem avaliados (Média Aritmética).

---

## 🚀 Como Rodar Localmente

Para rodar este projeto na sua máquina, você precisará de um servidor local como **XAMPP**, **WAMP** ou **Laragon**.

### 1. Clone o repositório
```bash
git clone [https://github.com/ph-santos0/cinemanager.git](https://github.com/ph-santos0/cinemanager.git)

```

### 2. Configure o Banco de Dados

1. Abra o **phpMyAdmin** (geralmente em `http://localhost/phpmyadmin`).
2. Crie um banco de dados chamado `cinema_db`.
3. Importe o script SQL abaixo na aba **SQL**:


```sql
CREATE DATABASE IF NOT EXISTS cinema_db;
USE cinema_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Senha padrão: 1234
INSERT INTO users (username, password) VALUES ('admin', '1234');

CREATE TABLE diretores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    nacionalidade VARCHAR(50),
    nota INT DEFAULT 5
);

CREATE TABLE filmes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    ano INT NOT NULL,
    diretor_id INT,
    nota INT DEFAULT 5,
    FOREIGN KEY (diretor_id) REFERENCES diretores(id) ON DELETE SET NULL
);

```

</details>

### 3. Execução

1. Mova a pasta do projeto para dentro do diretório do servidor (ex: `htdocs` no XAMPP).
2. Verifique se o arquivo `db.php` está com as credenciais corretas (`root` e senha vazia padrão).
3. Acesse no navegador: `http://localhost/cinemanager`

> **Login Padrão:**
> * **Usuário:** admin
> * **Senha:** 1234
> 
> 

---
