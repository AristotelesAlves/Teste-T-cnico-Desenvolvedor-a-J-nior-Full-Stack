# 📘 Documentação da API

> Base URL: `http://localhost:{your_port}/api`

---

## 🔹 Departamentos

### ➕ Criar Departamento

**POST** `/departments`

**Corpo da Requisição:**
```json
{
  "name": "Recursos Humanos"
}
```

### 📥 Listar Departamentos

**GET** `/departments`

**Parâmetros (query):**
- `limit`: número de registros por página
- `page`: número da página (padrão: 1)
- `name`: filtro por nome

**Exemplo de Resposta:**
```json
{
  "current_page": 1,
  "data": [
    {
      "id": 1,
      "name": "TI",
      "status": "active",
      "created_at": "2025-08-05T10:50:00.000000Z",
      "updated_at": "2025-08-05T10:50:00.000000Z"
    }
  ],
  "total": 1
}
```

### 🔍 Buscar Departamento por ID

**GET** `/departments/{id}`

**Parâmetro da URL:**
- `id`: ID do departamento

### 📝 Atualizar Departamento

**PUT** `/departments/{id}`

**Parâmetro da URL:**
- `id`: ID do departamento

**Corpo da Requisição:**
```json
{
  "name": "Tecnologia da Informação",
  "status": "active"
}
```

### 🔄 Atualizar Status

**PATCH** `/departments/{id}/status`

**Parâmetro da URL:**
- `id`: ID do departamento

**Corpo da Requisição:**
```json
{
  "status": "inactive"
}
```

### ❌ Deletar Departamento

**DELETE** `/departments/{id}`

**Parâmetro da URL:**
- `id`: ID do departamento

---

## 🔸 Itens

### ➕ Criar Item

**POST** `/items`

**Corpo da Requisição:**
```json
{
  "name": "Notebook Lenovo - DHCgr4332",
  "description": "Processador i7, 16GB RAM, 512GB SSD",
  "quantity": 2,
  "department_id": 2
}
```

### 📥 Listar Itens

**GET** `/items`

**Parâmetros (query):**
- `limit`, `page`
- `name`, `description`
- `status`: `active` ou `inactive`
- `department_id`, `orderBy`

**Exemplo de Resposta:**
```json
{
  "current_page": 1,
  "data": [
    {
      "id": 1,
      "name": "Notebook Lenovo - DHCgr4332",
      "description": "Notebook para desenvolvimento",
      "quantity": 2,
      "status": "active",
      "department_id": 2,
      "created_at": "2025-08-05T10:55:00.000000Z",
      "updated_at": "2025-08-05T10:55:00.000000Z"
    }
  ]
}
```

### 🔍 Buscar Item por ID

**GET** `/items/{id}`

**Parâmetro da URL:**
- `id`: ID do item

### 📝 Atualizar Item

**PUT** `/items/{id}`

**Parâmetro da URL:**
- `id`: ID do item

**Corpo da Requisição (remover do estoque):**
```json
{
  "quantity": -2
}
```

**Corpo da Requisição (alterar dados):**
```json
{
  "name": "Mouse sem fio Logitech",
  "department_id": 1
}
```

### ❌ Deletar Item

**DELETE** `/items/{id}`

**Parâmetro da URL:**
- `id`: ID do item
