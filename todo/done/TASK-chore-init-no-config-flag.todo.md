---
type: chore
created: 2026-11-30 04:51:39 (1796014299)
due: 
started: 
completed: 2026-11-30 11:21:43 (1796037703)
cancelled: 
value: V2
complexity: C1
priority: P2
cost_plan: 
cost_fact: 
depends_on: 
epic: 
author: Тимлид Алекс (pi)
assignee: Бэкендер Тони (pi)
consultants: []
reviewer: 
approver: 
informed: []
branch: feat/init-no-config
pr: https://github.com/prikotov/coding-standard/pull/146
status: done
---

# TASK-chore-init-no-config-flag: Флаг --no-config для coding-standard-init

## 0. Простое описание (Human Brief)

### Проблема простыми словами (Problem)
- `bin/coding-standard-init` перезаписывает трекаемый пользовательский `.coding-standard.php` при `--force` (документировано в README «Обновление» и подтверждено песочным тестом проекта-потребителя task-orchestrator, 2026-11-30: 68 строк диффа — теряются `max_ratio`, allowlist, excludes). У соседней команды `todo-md init` есть защитный флаг `--no-config` («документы обнови, конфиг не трогай») — у `coding-standard-init` аналога нет.
- Проект-потребитель (task-orchestrator, PR #538) при обновлении документации в CI/локально вынужден запускать команду **без** `--force`: защита конфига держится на неявной семантике «существующие файлы не трогаем». Явного способа «обновить документы принудительно, но конфиг сохранить» не существует.
- Решение владельца (2026-11-30, task-orchestrator): «если нет команды защиты конфигов — нужно сделать».

### Варианты или путь решения (Solution Sketch)
- Добавить флаг `--no-config` в `bin/coding-standard-init` по образцу `--no-deptrac`/`--no-exceptions` и `todo-md init --no-config`: с флагом блок записи `.coding-standard.php` пропускается целиком (и с `--force`, и без), документы копируются штатно.
- Обновить usage-заголовок скрипта, README (раздел инициализации и «Обновление»), добавить автотест в `tests/Init/`.

### Ожидаемый результат (Expected Result)
- `coding-standard-init --force --no-config` — документы обновлены принудительно, `.coding-standard.php` не создан/не изменён (сообщение «Skip ... (--no-config)»).
- `--no-config` без `--force` на пустом каталоге — документы скопированы, конфиг не создан.
- Без флага поведение не изменилось (обратная совместимость).
- `composer check` зелёный.

## 1. Концепция и Цель (Concept and Goal)

### История (User Story)
> Как сопровождающий проекта-потребителя, я хочу обновлять конвенции принудительно (`--force`) без риска потерять кастомизированный `.coding-standard.php`, чтобы документация всегда была свежей, а конфигурация проекта — защищённой явно, а не семантикой «существующие файлы не трогаем».

### Цель по SMART (Goal)
- **S:** флаг `--no-config` в `bin/coding-standard-init` + документация (usage, README) + автотест.
- **M:** тест-кейс — кастомный конфиг сохраняется байт-в-байт при `--force --no-config`, документы обновляются; контрольный кейс без флага — конфиг перезаписывается (прежнее поведение).
- **A:** паттерн уже есть в скрипте (`--no-deptrac`, `--no-exceptions`) и в `todo-md init` (`--no-config`).
- **R:** прямой запрос владельца в ходе приёмки PR #538 task-orchestrator (2026-11-30).
- **T:** одна итерация; выпуск — по релизному процессу пакета.

## 2. Контекст и Границы (Context and Scope)

*   **Где делаем:** `bin/coding-standard-init` (парсинг аргументов, usage, блок записи конфига ~строки 131–231), `tests/Init/` (новый тест по образцу `CodingStandardInitMakefileTest`), `README.md` (разделы про init и «Обновление»), `CHANGELOG.md`.
*   **Текущее поведение:** конфиг пишется всегда (без `--force` — только если отсутствует; с `--force` — перезапись).
*   **Прецеденты:** `todo-md init --no-config` (пакет `prikotov/todo-md`, v0.7.0) — та же семантика «документы да, конфиг нет»; в этом же скрипте — `--no-deptrac`, `--no-exceptions`.
*   **Критичные конвенции:** `AGENTS.md` пакета (корень репозитория) — перед пушем `composer check`; строгая типизация; читаемость.
*   **Границы (Out of Scope):** правки `--no-deptrac`/`--no-exceptions`-семантики; правки `todo-md`/`git-workflow` пакетов; изменение содержимого генерируемого конфига; релизный выпуск (отдельный шаг по релизному процессу).

## 3. Требования, MoSCoW (Requirements)
### 🔴 Обязательно (Must Have)
- [x] Флаг `--no-config`: блок записи `.coding-standard.php` пропускается (с `--force` и без); вывод — `Skip .coding-standard.php (--no-config)`. **Проверка:** автотест.
- [x] Документы при `--no-config` копируются штатно (в т.ч. `--force` перезаписывает существующие). **Проверка:** автотест.
- [x] Без флага поведение прежнее (конфиг создаётся/перезаписывается по `--force`). **Проверка:** автотест (контрольный кейс).
- [x] Usage-заголовок скрипта и README описывают флаг. **Проверка:** `--help`-текст, README.
- [x] `composer check` зелёный. **Проверка:** локальный прогон.
### ⚫ Won't Have (Не будем делать)
- Частичная защита конфига (слияние секций) — только полный пропуск записи.
- Правки других команд пакета и соседних пакетов.

## 4. План реализации (Implementation Plan)
1. [x] Парсинг `--no-config` + guard блока записи конфига + usage. **Проверка:** ручной прогон в песочнице.
2. [x] Тест `tests/Init/CodingStandardInitNoConfigTest.php`: (а) `--force --no-config` сохраняет кастомный конфиг и обновляет docs; (б) `--no-config` на пустом каталоге не создаёт конфиг; (в) контроль — без флага `--force` перезаписывает. **Проверка:** `vendor/bin/phpunit tests/Init/` — OK (3 tests, 16 assertions).
3. [x] README (раздел инициализации и «Обновление»). CHANGELOG не правится фиче-коммитами — секцию добавляет `chore(release): prepare vX.Y.Z` по релизному процессу пакета. **Проверка:** validate-docs.
4. [ ] `composer check`, PR, задача в `done`.

## 5. Критерии приёмки (Definition of Done)
- [x] Автотесты (3 кейса) зелёные; прежнее поведение не изменено.
- [x] `composer check` зелёный (345 tests, 1050 assertions; sniffs; validate-docs; phpcs; validate-todo; md-links).
- [x] README/usage описывают флаг; CHANGELOG — на шаге релизной подготовки.
- [ ] PR в `master`, задача в `done`.

## 6. Самопроверка (Verification)

```bash
vendor/bin/phpunit tests/Init/CodingStandardInitNoConfigTest.php   # ожидаемый вывод: OK (3 tests); фактический 2026-11-30: OK (3 tests, 16 assertions)
composer check                                                     # ожидаемый вывод: все проверки зелёные; фактический 2026-11-30: PHPUnit 345/1050 + sniffs + validate-docs + phpcs + validate-todo + md-links — зелёные
php bin/coding-standard-init --help                                # ожидаемый вывод: строка --no-config; фактический 2026-11-30: присутствует (usage + описание)
```

Инцидент тестирования (устранён): первая копия `runInit` без параметра `cwd` в `proc_open` — скрипт исполнялся в корне пакета и затёр локальные `.coding-standard.php`/`docs/.gitignore`, создал `phpcs.xml.dist`; восстановлено из git, тест дополнен передачей `$this->directory` (как в `CodingStandardInitMakefileTest`).

## 7. Риски и зависимости (Risks and Dependencies)
- Риск: потребители, полагавшиеся на «конфиг не трогается без --force», ничего не теряют — флаг опционален, дефолтное поведение прежнее.
- Зависимостей нет.

## 8. Источники (Sources)
- Запрос владельца 2026-11-30 (task-orchestrator, приёмка PR #538): «если нет команды защиты конфигов — нужно сделать».
- Прецедент: `todo-md init --no-config` (vendor/prikotov/todo-md, справка команды).
- Факт перезаписи: песочный тест Бэкендера Левши 2026-11-30 (68 строк диффа конфига task-orchestrator).

## 9. Комментарии (Comments)
- Задача создана Тимлидом по прямому распоряжению владельца; семантика флага — зеркало `todo-md init --no-config`.

- Примечание: `composer check` в этом пакете запускает `validate-todo` одиночным вызовом (`--exclude=cancelled,done`) — принцип «циклы не строятся в Makefile» здесь уже применён; задача-потребитель в task-orchestrator (`TASK-chore-validate-todo-single-call`) приводит Makefile к той же семантике.

## История изменений (Change History)
| Дата | Автор | Изменение |
| :--- | :--- | :--- |
| 2026-11-30 04:51:39 (1796014299) | Тимлид Алекс (pi) | Создание задачи |
| 2026-11-30 12:59:40 (1796018380) | Бэкендер Тони (pi) | Реализация: флаг --no-config, автотест (3 кейса), README; composer check зелёный |
