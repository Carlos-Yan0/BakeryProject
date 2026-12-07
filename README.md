# BakeryProject

[English](#english) · [Português](#português) · [Español](#español)

## English

BakeryProject is a Laravel web application for managing a bakery's product catalog, recording sales at the point of sale, and managing staff accounts. I built it as a learning project.

### Features

- **Point of sale.** Build a cart, check available stock, record a sale, and review past orders.
- **Product catalog.** Create, edit, and remove products and categories. Products have a price, stock level, and active status.
- **User management.** Managers can create and edit accounts, assign roles, and activate or deactivate users.
- **Role-based access.** Managers can access all areas. Cashiers can use the point of sale and view orders. Stock clerks can manage products and categories.

### What I learned

I built this project to practice organizing a Laravel application with routes, controllers, and Blade views. I used Eloquent to model relationships between products, categories, orders, and order items. I also implemented session-based authentication and used Laravel Gates to control access by role.

### Tech stack

Laravel 13, PHP 8.3+, Eloquent, Blade, JavaScript, Tailwind CSS 4, Vite 8, and SQLite for local development.

### Run locally

Install PHP 8.3 or later with the BCMath and PDO SQLite extensions. You'll also need Composer, Node.js 22.12 or later, and npm.

For a fresh installation, run the commands below.

```bash
git clone https://github.com/Carlos-Yan0/BakeryProject.git
cd BakeryProject
composer install
php -r "file_exists('.env') || copy('.env.example', '.env');"
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan key:generate
php artisan migrate
php artisan db:seed --class=ManagerSeeder
php artisan db:seed --class=CatalogSeeder
npm ci
npm run build
php artisan serve
```

Open [http://127.0.0.1:8000](http://127.0.0.1:8000). Sign in with the local demo manager account using email `admin@test.com` and password `123456`. The catalog seeder adds 500 sample products across five categories.

SQLite works for exploring the app locally. To test concurrent sales with row-level stock locks, use a database that supports `SELECT ... FOR UPDATE`, such as MySQL or PostgreSQL.

## Português

O BakeryProject é uma aplicação web em Laravel para gerenciar o catálogo de uma padaria, registrar vendas no ponto de venda (PDV) e administrar contas da equipe. Desenvolvi o projeto para aprender na prática.

### Funcionalidades

- **Ponto de venda.** Monte um carrinho, consulte o estoque disponível, registre a venda e veja o histórico de pedidos.
- **Catálogo de produtos.** Cadastre, edite e exclua produtos e categorias. Cada produto tem preço, estoque e status de ativação.
- **Gestão de usuários.** Gerentes podem criar e editar contas, atribuir perfis e ativar ou inativar usuários.
- **Permissões por perfil.** Gerentes têm acesso a todas as áreas. Operadores de caixa acessam o PDV e os pedidos. Estoquistas gerenciam produtos e categorias.

### O que aprendi

Desenvolvi este projeto para praticar a organização de uma aplicação Laravel com rotas, controladores e views Blade. Usei o Eloquent para modelar as relações entre produtos, categorias, pedidos e itens de pedido. Também implementei autenticação por sessão e usei os Gates do Laravel para controlar o acesso por perfil.

### Tecnologias

Laravel 13, PHP 8.3+, Eloquent, Blade, JavaScript, Tailwind CSS 4, Vite 8 e SQLite para desenvolvimento local.

### Como rodar localmente

Instale o PHP 8.3 ou superior com as extensões BCMath e PDO SQLite. Você também vai precisar do Composer, do Node.js 22.12 ou superior e do npm.

Para uma instalação nova, execute os comandos abaixo.

```bash
git clone https://github.com/Carlos-Yan0/BakeryProject.git
cd BakeryProject
composer install
php -r "file_exists('.env') || copy('.env.example', '.env');"
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan key:generate
php artisan migrate
php artisan db:seed --class=ManagerSeeder
php artisan db:seed --class=CatalogSeeder
npm ci
npm run build
php artisan serve
```

Acesse [http://127.0.0.1:8000](http://127.0.0.1:8000). Entre com a conta local de gerente criada para demonstração, usando o e-mail `admin@test.com` e a senha `123456`. O seeder do catálogo adiciona 500 produtos fictícios distribuídos em cinco categorias.

O SQLite serve para explorar a aplicação localmente. Para testar vendas simultâneas com bloqueio das linhas de estoque, use um banco compatível com `SELECT ... FOR UPDATE`, como MySQL ou PostgreSQL.

## Español

BakeryProject es una aplicación web en Laravel para gestionar el catálogo de una panadería, registrar ventas en el punto de venta (TPV) y administrar las cuentas del personal. Desarrollé el proyecto para aprender con la práctica.

### Funcionalidades

- **Punto de venta.** Añade artículos al carrito, consulta las existencias, registra la venta y revisa el historial de pedidos.
- **Catálogo de productos.** Crea, edita y elimina productos y categorías. Cada producto tiene un precio, un nivel de existencias y un estado de activación.
- **Gestión de usuarios.** Los gerentes pueden crear y editar cuentas, asignar roles y activar o desactivar usuarios.
- **Permisos por rol.** Los gerentes tienen acceso a todas las áreas. Los cajeros pueden usar el punto de venta y consultar los pedidos. El personal de almacén puede gestionar productos y categorías.

### Lo que aprendí

Desarrollé este proyecto para practicar cómo organizar una aplicación Laravel con rutas, controladores y vistas Blade. Usé Eloquent para modelar las relaciones entre productos, categorías, pedidos y artículos de cada pedido. También implementé la autenticación mediante sesiones y usé los Gates de Laravel para controlar el acceso por rol.

### Tecnologías

Laravel 13, PHP 8.3+, Eloquent, Blade, JavaScript, Tailwind CSS 4, Vite 8 y SQLite para el desarrollo local.

### Cómo ejecutar el proyecto en local

Instala PHP 8.3 o una versión posterior con las extensiones BCMath y PDO SQLite. También necesitarás Composer, Node.js 22.12 o una versión posterior y npm.

Para una instalación nueva, ejecuta los siguientes comandos.

```bash
git clone https://github.com/Carlos-Yan0/BakeryProject.git
cd BakeryProject
composer install
php -r "file_exists('.env') || copy('.env.example', '.env');"
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan key:generate
php artisan migrate
php artisan db:seed --class=ManagerSeeder
php artisan db:seed --class=CatalogSeeder
npm ci
npm run build
php artisan serve
```

Abre [http://127.0.0.1:8000](http://127.0.0.1:8000). Inicia sesión en la cuenta local de gerente de demostración con el correo `admin@test.com` y la contraseña `123456`. El seeder del catálogo añade 500 productos ficticios repartidos en cinco categorías.

SQLite permite explorar la aplicación en local. Para probar ventas simultáneas con bloqueo de filas de inventario, usa una base de datos compatible con `SELECT ... FOR UPDATE`, como MySQL o PostgreSQL.
