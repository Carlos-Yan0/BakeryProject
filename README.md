<a name="readme-languages"></a>

<h1 align="center">BakeryProject</h1>

<p align="center">A bakery point of sale, product catalog, and staff management app.</p>

<p align="center">
  <strong><a href="#readme-en">English</a></strong> &nbsp;·&nbsp;
  <strong><a href="#readme-pt-br">Português</a></strong> &nbsp;·&nbsp;
  <strong><a href="#readme-es">Español</a></strong>
</p>

<p align="center">
  <img src="./docs/images/bakery-cover.jpg" alt="Bakery counter with artisan bread, pastries, and a checkout terminal" width="900">
</p>

<a name="readme-en"></a>

## English

I built BakeryProject to learn Laravel by implementing the day-to-day workflows of a bakery, from stocking products to recording sales at the checkout.

### What I learned

- **Laravel.** I used routes, controllers, and Blade views to connect the point-of-sale interface to order validation and storage.
- **Eloquent.** I modeled a category with many products and an order with many items. Each order item references a product and records its unit price at the time of sale.
- **Authentication.** I built sign-in and sign-out with Laravel sessions and restricted sign-in to active accounts.
- **Role-based permissions.** I used Laravel Gates to control access to the checkout, inventory, and account management by staff role.

### Features

- **Point of sale.** Build a cart, check stock, record a sale, and see past orders.
- **Product catalog.** Create, edit, or remove products and categories. Track prices, stock, and active status.
- **Staff accounts.** Managers can create and edit accounts, assign roles, and activate or deactivate users.

| Role | Access |
| --- | --- |
| Manager | Checkout, orders, catalog, and staff accounts |
| Cashier | Checkout and orders |
| Stock clerk | Products and categories |

### Tech stack

`Laravel 13` · `PHP 8.3+` · `Eloquent` · `Blade` · `JavaScript` · `Tailwind CSS 4` · `Vite 8` · `SQLite`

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

[↑ Choose a language](#readme-languages)

---

<a name="readme-pt-br"></a>

## Português

Criei o BakeryProject para aprender Laravel na prática, implementando rotinas de uma padaria, do cadastro de produtos ao registro de vendas no caixa.

### O que aprendi

- **Laravel.** Usei rotas, controladores e views Blade para ligar a tela do ponto de venda à validação e ao registro dos pedidos.
- **Eloquent.** Modelei categorias com vários produtos e pedidos com vários itens. Cada item de pedido referencia um produto e guarda o preço unitário praticado na venda.
- **Autenticação.** Implementei login e logout com as sessões do Laravel e restringi o login a contas ativas.
- **Permissões por perfil.** Usei os Gates do Laravel para controlar o acesso ao caixa, ao catálogo e à gestão de contas conforme o perfil de cada usuário.

### Funcionalidades

- **Ponto de venda.** Monte um carrinho, consulte o estoque disponível, registre a venda e veja o histórico de pedidos.
- **Catálogo de produtos.** Cadastre, edite e exclua produtos e categorias. Cada produto tem preço, estoque e status de ativação.
- **Gestão de usuários.** Gerentes podem criar e editar contas, atribuir perfis e ativar ou inativar usuários.

| Perfil | Acesso |
| --- | --- |
| Gerente | Caixa, pedidos, catálogo e gestão de usuários |
| Operador de caixa | Caixa e pedidos |
| Estoquista | Produtos e categorias |

### Tecnologias

`Laravel 13` · `PHP 8.3+` · `Eloquent` · `Blade` · `JavaScript` · `Tailwind CSS 4` · `Vite 8` · `SQLite`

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

[↑ Escolher idioma](#readme-languages)

---

<a name="readme-es"></a>

## Español

Creé BakeryProject para aprender Laravel en la práctica, implementando tareas diarias de una panadería, desde el alta de productos hasta el registro de ventas en caja.

### Lo que aprendí

- **Laravel.** Usé rutas, controladores y vistas Blade para conectar la pantalla del punto de venta con la validación y el registro de pedidos.
- **Eloquent.** Modelé categorías con varios productos y pedidos con varios artículos. Cada artículo de un pedido referencia un producto y guarda el precio unitario en el momento de la venta.
- **Autenticación.** Usé las sesiones de Laravel para implementar el inicio y el cierre de sesión. Solo las cuentas activas pueden iniciar sesión.
- **Permisos por rol.** Usé los Gates de Laravel para controlar el acceso a la caja, al catálogo y a la gestión de cuentas según el rol del usuario.

### Funcionalidades

- **Punto de venta.** Añade artículos al carrito, consulta las existencias, registra la venta y revisa el historial de pedidos.
- **Catálogo de productos.** Crea, edita y elimina productos y categorías. Cada producto tiene un precio, un nivel de existencias y un estado de activación.
- **Gestión de usuarios.** Los gerentes pueden crear y editar cuentas, asignar roles y activar o desactivar usuarios.

| Rol | Acceso |
| --- | --- |
| Gerente | Caja, pedidos, catálogo y gestión de usuarios |
| Cajero | Caja y pedidos |
| Personal de almacén | Productos y categorías |

### Tecnologías

`Laravel 13` · `PHP 8.3+` · `Eloquent` · `Blade` · `JavaScript` · `Tailwind CSS 4` · `Vite 8` · `SQLite`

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

[↑ Elegir idioma](#readme-languages)
