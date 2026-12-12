---
type: docs
created: 2026-12-11 03:37:26 (1796960246)
due: 
started: 2026-12-11 03:38:23 (1796960303)
completed: 2026-12-11 03:48:49 (1796960929)
cancelled: 
value: V2
complexity: C2
priority: P2
cost_plan: 
cost_fact: 
depends_on: 
epic: 
author: Архитектор Гэндальф (pi@k3.1-pro~high)
assignee: Архитектор Гэндальф (pi@k3.1-pro~high)
consultants: []
reviewer: 
approver: 
informed: []
branch: task/publish-exception-cli-conventions
pr: https://github.com/prikotov/coding-standard/pull/148
status: done
---

# TASK-docs-publish-exception-cli-conventions: Перенести правила исключений границы CLI из task-orchestrator

## 0. Простое описание (Human Brief)

### Проблема простыми словами (Problem)
- Согласованные правила исключений границы CLI подготовлены в `TASK-docs-exception-conventions-cli-boundary` репозитория `task-orchestrator` и должны быть опубликованы в исходном пакете конвенций.

### Варианты или путь решения (Solution Sketch)
- Без смысловых изменений перенести утверждённые версии `exception.md` и `console-command.md` из рабочего дерева `task-orchestrator`; исходное согласование — [PR task-orchestrator #566](https://github.com/prikotov/task-orchestrator/pull/566).

### Ожидаемый результат (Expected Result)
- Две конвенции пакета побайтово совпадают с утверждёнными источниками, а обязательные проверки пакета проходят успешно.

## 1. Концепция и Цель (Concept and Goal)

### История (User Story)
> Как сопровождающий конвенций, я хочу опубликовать согласованные правила в исходном пакете, чтобы проекты-потребители получали единую версию документации.

### Цель по SMART (Goal)
- Перенести две утверждённые конвенции в рабочую ветку пакета, подтвердить побайтовое совпадение с источниками и успешно выполнить проверки документации и пакета.

## 2. Контекст и Границы (Context and Scope)
- Изменяются только `docs/conventions/core-patterns/exception.md`, `docs/conventions/layers/presentation/console-command.md` и этот трекер.
- Источник — локальное рабочее дерево `/home/dp/MyProjects/task-orchestrator`, согласованное в PR #566.
- **Out of scope:** новые архитектурные решения, смысловая редактура, изменения PHP-кода и синхронизация зависимости в `task-orchestrator`.

## 3. Требования, MoSCoW (Requirements)
### 🔴 Обязательно (Must Have)
- [x] Перенесены именно утверждённые версии двух конвенций без смысловых изменений.
- [x] Проверки `composer check`, `composer validate-language`, `composer validate-md-links` и строгая валидация задачи успешны.
### ⚫ Won't Have (Не будем делать)
- Не менять содержание конвенций при механическом переносе.
- Не выполнять коммит, отправку ветки и создание PR в рамках подготовки рабочего дерева владельцем.

## 4. План реализации (Implementation Plan)
1. [x] Создать ветку от `master`, скопировать файлы и сверить дельту с утверждённым отчётом.
2. [x] Выполнить обязательные проверки пакета и строгую валидацию трекера.
3. [ ] После коммита и создания PR владельцем заполнить `pr` и перевести задачу в `review` по регламенту.

## 5. Критерии приёмки (Definition of Done)
- [x] Обе конвенции побайтово совпадают с утверждёнными источниками.
- [x] Все обязательные проверки пакета завершены успешно.
- [ ] Изменения опубликованы через PR, задача переведена в `review`.

## 6. Самопроверка (Verification)
```bash
cmp /home/dp/MyProjects/task-orchestrator/docs/conventions/core-patterns/exception.md docs/conventions/core-patterns/exception.md
cmp /home/dp/MyProjects/task-orchestrator/docs/conventions/layers/presentation/console-command.md docs/conventions/layers/presentation/console-command.md
composer check
composer validate-language
composer validate-md-links
php vendor/bin/todo-md validate todo/TASK-docs-publish-exception-cli-conventions.todo.md --strict
```

## 7. Риски и зависимости (Risks and Dependencies)
- Публикация и последующая синхронизация `task-orchestrator` зависят от коммита, PR и релиза пакета; в этой задаче агент не выполняет коммит и отправку ветки.

## 8. Источники (Sources)
- `TASK-docs-exception-conventions-cli-boundary` в `task-orchestrator` — утверждённые правила и итоговые тексты.
- [PR task-orchestrator #566](https://github.com/prikotov/task-orchestrator/pull/566) — согласование исходных изменений.
- `TASK-docs-publish-exception-cli-conventions` в `task-orchestrator` — внешний трекер публикации.

## 9. Комментарии (Comments)
- План подтверждён исполнителем: перенос строго механический, дополнительная редактура запрещена.
- `composer check`: 345 тестов, 1050 утверждений; sniff-тесты, документация, ссылки, язык, задачи, PHPStan и PHPCS — успешно.
- Отдельные `composer validate-language` и `composer validate-md-links` — успешно.

## История изменений (Change History)
| Дата | Автор | Изменение |
| :--- | :--- | :--- |
| 2026-12-11 03:37:26 (1796960246) | Архитектор Гэндальф (pi@k3.1-pro~high) | Создание задачи |
| 2026-12-11 03:38:23 (1796960303) | Архитектор Гэндальф (pi@k3.1-pro~high) | Заполнена постановка, подтверждён план, задача переведена в `in_progress`, записана ветка |
| 2026-12-11 03:40:48 (1796960448) | Архитектор Гэндальф (pi@k3.1-pro~high) | Перенесены конвенции, успешно выполнены проверки пакета; рабочее дерево подготовлено к коммиту владельцем |
| 2026-12-12 05:03:41 (1797051821) | Технический писатель Остап (pi@glm-5.3-flash~high) | Формулировки сжаты по запросу владельца в ревью PR #148: раздел exception.md 23→12 строк, пункт console-command.md 11→7; несжимаемые условия сохранены, верификация Гэндальфа — без замечаний |
