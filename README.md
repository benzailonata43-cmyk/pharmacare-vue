# 💚 PharmaCare — інтернет-каталог аптеки

**Автор:** Бенза Ілона Анатоліївна  
**Група:** ТА-43  
**Навчальний заклад:** КПІ ім. Ігоря Сікорського  
**Дисципліна:** Вебтехнології

## Опис проєкту

PharmaCare — комплексний навчальний вебзастосунок інтернет-каталогу аптечних товарів. Клієнтська частина реалізована на Vue.js 3, серверна — на PHP, база даних — SQLite.

## Функціональні можливості

- Каталог із 12 товарами, які завантажуються через PHP API.
- Пошук за назвою, фільтрація за категоріями та сортування за ціною.
- Додавання, видалення та зміна кількості товарів у кошику.
- Автоматичний розрахунок вартості та збереження кошика в localStorage.
- Оформлення демонстраційного замовлення, валідація контактних даних та вибір доставки.
- Збереження замовлень у SQLite та генерація номера замовлення.
- Обробка помилок API й адаптивний дизайн.

## Використані технології

| Технологія | Призначення |
| --- | --- |
| HTML5, CSS3 | Структура, оформлення та адаптивність |
| JavaScript, Vue.js 3 | Реактивний інтерфейс і компоненти |
| Vite | Запуск та збірка Frontend |
| PHP | Серверне API |
| SQLite | Зберігання товарів і замовлень |
| PDO | Взаємодія PHP з базою даних |
| JSON, Fetch API | Обмін даними між клієнтом і сервером |
| Git, GitHub | Контроль версій і зберігання коду |

## Архітектура

```mermaid
flowchart LR
    A[Vue.js Frontend] <-->|HTTP / JSON| B[PHP API]
    B <-->|PDO / SQL| C[(SQLite)]
```

Frontend надсилає HTTP-запити до API. Backend виконує SQL-запити та повертає результати у форматі JSON.

## Структура проєкту

```text
pharmacare/
├── src/
│   ├── App.vue
│   └── components/
│       ├── ProductCard.vue
│       ├── CartItem.vue
│       └── CheckoutForm.vue
├── backend/
│   ├── api/
│   │   ├── products.php
│   │   └── orders.php
│   └── database/
│       ├── connection.php
│       ├── init.php
│       ├── seed.php
│       └── migrate.php
├── package.json
└── README.md
```

## Структура бази даних

| Таблиця | Поля |
| --- | --- |
| `products` | id, name, category, price, image, description |
| `orders` | id, customer_name, phone, delivery, address, comment, total, created_at |
| `order_items` | id, order_id, product_id, quantity, price |

```mermaid
erDiagram
    ORDERS ||--o{ ORDER_ITEMS : contains
    PRODUCTS ||--o{ ORDER_ITEMS : references
```

Зв'язки реалізовано за допомогою зовнішніх ключів. Для збереження замовлень використовуються підготовлені SQL-запити та транзакції. Вартість замовлення розраховується на сервері за актуальними цінами.

## API

Базова адреса: `http://localhost:8000`.

| Метод | Endpoint | Призначення |
| --- | --- | --- |
| GET | `/products.php` | Отримання каталогу товарів |
| POST | `/orders.php` | Створення замовлення |
| OPTIONS | `/orders.php` | Попередній CORS-запит |

## Можливості Vue.js

- `ref()` — реактивні змінні.
- `computed()` — пошук, фільтрація, сортування та розрахунки.
- `watch()` — автоматичне збереження кошика.
- `onMounted()` — завантаження каталогу.
- `defineProps()` та `defineEmits()` — взаємодія компонентів.
- `v-model` — двостороннє зв'язування даних.
- `v-for`, `v-if`, `v-on`, `v-bind` — директиви Vue.

## Інструкція запуску

### 1. Вимоги

- Node.js та npm, сумісні з версією Vite у проєкті.
- PHP із розширенням PDO SQLite (наприклад, із XAMPP).
- Git.

### 2. Клонування репозиторію

```bash
git clone https://github.com/benzailonata43-cmyk/pharmacare-vue.git
cd pharmacare-vue
npm install
```

### 3. Ініціалізація нової локальної бази даних

```bash
php backend/database/init.php
php backend/database/migrate.php
php backend/database/seed.php
```

Початкові дані каталогу підготовлено за допомогою ШІ-асистента.

### 4. Запуск Backend

У першому терміналі, з кореня проєкту:

```bash
php -S localhost:8000 -t backend/api
```

Перевірка API: [http://localhost:8000/products.php](http://localhost:8000/products.php).

### 5. Запуск Frontend

У другому терміналі, з кореня проєкту:

```bash
npm run dev
```

Відкрити адресу, яку Vite виведе в терміналі. Обидва сервери мають залишатися запущеними.

### Особливості Windows та XAMPP

Якщо PHP не додано до PATH, використовуйте повний шлях (за стандартного розташування XAMPP):

```powershell
C:\xampp\php\php.exe backend/database/init.php
C:\xampp\php\php.exe backend/database/migrate.php
C:\xampp\php\php.exe backend/database/seed.php
C:\xampp\php\php.exe -S localhost:8000 -t backend/api
```

Якщо PowerShell блокує npm-скрипти:

```powershell
npm.cmd install
npm.cmd run dev
```

### Збірка Frontend

```bash
npm run build
```

Результат збірки зберігається в папці `dist`.

## Особливості розгортання

GitHub Pages підтримує статичний Frontend, але не виконує PHP. Для повноцінної роботи застосунку необхідно запустити локальний PHP API. Для публічного розгортання потрібен окремий доступний PHP-сервер та відповідне налаштування адреси API.

## Висновок

Розроблено комплексний вебзастосунок на Vue.js, PHP та SQLite. Реалізовано отримання каталогу з бази даних через API, реактивний інтерфейс, кошик та збереження демонстраційних замовлень.

---

**Бенза Ілона Анатоліївна · ТА-43 · 2026**

Навчальний проєкт. Реальний продаж, оплата та доставка не здійснюються. Для тестування використовуйте вигадані контактні дані.
