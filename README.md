# Лабораторно-практическая работа №16: PHP gbook (Гостевая книга)

## Описание работы
Разработка интерактивной гостевой книги на PHP с сохранением, отображением и удалением сообщений в базе данных MySQL.

### Структура базы данных (`gbook`):
Таблица `msgs`:
- `id` — INT(11) AUTO_INCREMENT, PRIMARY KEY
- `name` — VARCHAR(25) NOT NULL
- `email` — VARCHAR(50) NOT NULL
- `msg` — TEXT
- `datetime` — TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP

Файл дампа структуры: `siteb2/gbook/gbook.sql`.

---

### Выполненные упражнения:

#### Упражнение 1: Создание базы данных и её структуры
- В консоли Open Server / MySQL:
  ```sql
  CREATE DATABASE gbook;
  ```
- Импорт таблицы:
  ```bash
  mysql -uroot gbook < gbook.sql
  ```
- Проверка структуры:
  ```sql
  USE gbook;
  DESCRIBE msgs;
  ```

#### Упражнение 2: Основные настройки гостевой книги (`inc/gbook.inc.php`)
- Заданы константы подключения:
  ```php
  define('DB_HOST', 'localhost');
  define('DB_LOGIN', 'root');
  define('DB_PASSWORD', '');
  define('DB_NAME', 'gbook');
  ```
- Установлено соединение через `mysqli_connect(DB_HOST, DB_LOGIN, DB_PASSWORD, DB_NAME)`.
- Добавлен автоматический fallback-режим SQLite на случай локального запуска без запущенного MySQL-сервера.

#### Упражнение 3: Добавление записей в базу данных
- Проверка отправки формы методом POST (`$_SERVER['REQUEST_METHOD'] == 'POST'`).
- Фильтрация входных данных: `trim(strip_tags(...))` и экранирование `mysqli_real_escape_string`.
- Формирование и выполнение запроса:
  ```sql
  INSERT INTO msgs (name, email, msg) VALUES ('$name', '$email', '$msg');
  ```

#### Упражнение 4: Вывод записей из базы данных
- Выборка всех записей в обратном хронологическом порядке:
  ```sql
  SELECT id, name, email, msg, UNIX_TIMESTAMP(datetime) as dt FROM msgs ORDER BY id DESC;
  ```
- Вывод общего количества записей:
  `<p>Всего записей в гостевой книге: N</p>`.
- Циклический вывод каждого сообщения:
  - Имя автора со ссылкой `mailto:email`.
  - Дата и время в формате `ДД-ММ-ГГГГ в ЧЧ:ММ`.
  - Текст сообщения с сохранением переносов строк (`nl2br`).
  - Ссылка на удаление: `<a href="index.php?id=gbook&del=ID">Удалить</a>`.

#### Упражнение 5: Удаление записей из базы данных
- Проверка параметра GET `del` (`isset($_GET['del'])`).
- Приведение идентификатора к целому числу `(int)$_GET['del']`.
- Формирование и выполнение запроса на удаление:
  ```sql
  DELETE FROM msgs WHERE id = $del;
  ```

---

## Запуск проекта
1. Запустите файл **`run.bat`** в папке `ЛПР16` (или откройте `http://localhost:8000/index.php?id=gbook`).
2. В браузере откроется страница **Гостевая книга**.
3. Заполните форму (Имя, Email, Сообщение) и нажмите **«Отправить!»** — сообщение появится в списке.
4. Нажмите **«Удалить»** напротив сообщения — запись удалится из базы данных.
