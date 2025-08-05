# 🧪 Teste Técnico – Desenvolvedor(a) Júnior Full Stack

Sistema full stack com Laravel 11 (PHP 8.3) no back-end e Vue 3 + TailwindCSS no front-end. O projeto roda **em um único container Docker**, utilizando um Dockerfile monolítico. A API segue padrão RESTful.

---

## 🚀 Tecnologias Utilizadas

- **PHP 8.3 + Laravel 11**
- **MySQL 8** (via Docker)
- **Vue 3 + Vite**
- **TailwindCSS**
- **Pinia + Axios**
- **PHPUnit (testes)**
- - **Xdebug (cobertura de código com PHPUnit)**
- **PHPStan (nível 7)**
- **NGINX**
- **Docker**

---

## ⚙️ Configuração do Projeto

### 1️⃣ Clonar o repositório
```bash
git clone git@github.com:seu-usuario/seu-repositorio.git
cd seu-repositorio
```

### 2️⃣ Copiar arquivos de ambiente
```bash
cp service/.env.example service/.env
cp .env.example .env
```
## 🔐 Variáveis de Ambiente (.env)
### 3️⃣ .env da raiz
```bash
APP_PORT=8080
DB_PORT=3306
NGINX_PORT=8080
MYSQL_ROOT_PASSWORD=root
MYSQL_DATABASE=app_db
MYSQL_USER=app
MYSQL_PASSWORD=secret
```
### 3️⃣ .env do Service
```bash
APP_NAME=Laravel
APP_ENV=local
APP_KEY=base64:...
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=app_db
DB_USERNAME=app
DB_PASSWORD=secret
```
### 3️⃣ Inícia o projeto
```bash
sudo make init
```
---
## ✅ Testes e Qualidade de Código
### 📦 Execução dos Testes
Para rodar os testes automatizados da API (PHPUnit), use:
```bash
make test
```
Ou diretamente via Docker:
```bash
docker exec -it nome-do-container-php php artisan test
```
### 🧪 Exemplo de Saída dos Testes
<img width="540" height="971" alt="image" src="https://github.com/user-attachments/assets/a19c890b-0d9e-4346-b8f9-337fdba51910" />
---

### ✅ Cobertura de Testes
Para visualizar a cobertura de testes, você pode gerar um relatório com o seguinte comando:
```bash
make xbug
```
### 🧪 Exemplo de Saída
<img width="442" height="557" alt="image" src="https://github.com/user-attachments/assets/006c75ef-fb81-469c-867f-fc1ca5c8450b" />

### ✅ Análise Estática com PHPStan
O projeto utiliza o PHPStan (nível 7) para análise estática do código:
```bash
make phpstan
```
### 🧪 Exemplo de Saída
<img width="970" height="147" alt="image" src="https://github.com/user-attachments/assets/d7a53e63-fea0-40ae-b73a-ce6d78666555" />

## 📖 Documentação da API
Na raiz do projeto se encontra a documentação em HTML e Markdown.
```bash
api-docs.html
api-doc.md
```

