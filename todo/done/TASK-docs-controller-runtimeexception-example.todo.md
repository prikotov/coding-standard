---
type: docs
created: 2026-12-14 13:44:08 (1797230648)
due: 
started: 
completed: 2026-12-14 19:29:57 (1797251397)
cancelled: 
value: V1
complexity: C1
priority: P2
cost_plan: 
cost_fact: 
depends_on: 
epic: 
author: Тимлид Алекс (pi)
assignee: Архитектор Гэндальф (pi@qwen4-max)
consultants: []
reviewer: 
approver: 
informed: []
branch: task/docs-align-exception-examples
pr: https://github.com/prikotov/coding-standard/pull/151
status: done
---

# TASK-docs-controller-runtimeexception-example: Убрать голый RuntimeException из примера контроллера

## 0. Простое описание (Human Brief)

### Проблема простыми словами (Problem)
- В примере контроллера (`docs/conventions/layers/presentation/controller.md:168`) бросается голый `\RuntimeException` — стандартное PHP-исключение, которое конвенция исключений прямо запрещает: разрешение касается только `\InvalidArgumentException` и только в Presentation-слое; остальные базовые исключения — только через проектное исключение с интерфейсом.
- Найден второй случай того же нарушения (`controller.md:101`): голый `\LogicException` в ветке подстановки значения enum — тот же сценарий «case enum без маппинга», который правило разрешает только через `\InvalidArgumentException` (находка верификационного ревью, раздел 17 отчёта).
- Оба случая предсуществующие, не следствие свежих правок.

### Варианты или путь решения (Solution Sketch)
- Решение архитектора о категории для места в примере (например `InfrastructureException`/`ValidationException`/именованная категория — по семантике броска), затем механическая правка примера архитектором.

### Ожидаемый результат (Expected Result)
- Пример контроллера не противоречит конвенции исключений: голый `\RuntimeException` заменён на проектное исключение с интерфейсом (категория — по смыслу броска, решение архитектора при исполнении).

### Факт исполнения (2026-12-14, решение архитектора Гэндальфа)
- `:168` — `\RuntimeException` → `ConfigurationException` с интерфейсом `ConfigurationExceptionInterface`: `kernel.project_dir` — параметр конфигурации контейнера, ошибка выполнения → HTTP 500.
- `:101` — `\LogicException` → непосредственный `\InvalidArgumentException` (голый, без интерфейса): дефект кода — внутренний инвариант Presentation (имя `null` после `isValid()`), вина клиента не предполагается; разрешение для Presentation-слоя из `exception.md` (решение владельца 2026-12-14). Пример в `enum.md` (StatusBadge) использовал тот же подход.
- Обоснование и реконсиляция с буквальной формулировкой Must Have — отчёт исполнения, раздел 7; верификация ревью — разделы 24–26 отчёта ревью.

## 1. Концепция и Цель (Concept and Goal)

### Цель по SMART (Goal)
- В `docs/conventions/layers/presentation/controller.md` (строка 168 на момент заведения) заменить голый `throw new \RuntimeException(...)` на проектное исключение категории по семантике (выбор категории — решение архитектора в момент исполнения); обновить use-импорты примера.

## 2. Контекст и Границы (Context and Scope)
- **Где делаем:** `docs/conventions/layers/presentation/controller.md`, пример контроллера.
- **Текущее состояние:** голый `\RuntimeException` в примере; правило — раздел «Непосредственный `\InvalidArgumentException` в Presentation-слое» и общее правило «реализация + интерфейс» в `docs/conventions/core-patterns/exception.md`.
- **Границы (Out of Scope):** остальные примеры и тексты правил; выбор категории без архитектора — не исполнять.

## 3. Требования, MoSCoW (Requirements)
### 🔴 Обязательно (Must Have)
- [ ] Голый `\RuntimeException` (`controller.md:168`) и голый `\LogicException` (`controller.md:101`) заменены на проектные исключения с интерфейсами; категории утверждены архитектором.
- [ ] Зеркало конвенций в task-orchestrator синхронизировано побайтно.
### ⚫ Won't Have (Не будем делать)
- Не менять другие примеры и тексты правил.

## 4. План реализации (Implementation Plan)
1. [ ] Решение архитектора о категории исключения для места в примере.
2. [ ] Правка примера контроллера + импорты.
3. [ ] `composer check`, синхронизация зеркала.

## 5. Критерии приёмки (Definition of Done)
- [ ] `grep -nE "(RuntimeException|LogicException)" docs/conventions/layers/presentation/controller.md` — пусто.
- [ ] `composer check` зелёный; зеркала побайтно синхронны.

## 6. Самопроверка (Verification)
```bash
grep -n "RuntimeException" docs/conventions/layers/presentation/controller.md
composer check
diff -rq docs/conventions /home/dp/MyProjects/task-orchestrator/docs/conventions
```

## 7. Риски и зависимости (Risks and Dependencies)
- Выбор категории зависит от семантики броска — требуется решение архитектора (регламент: конвенции — зона архитекторов).
- Изменение затрагивает зеркальную копию конвенций в `prikotov/task-orchestrator`; требуется побайтная синхронизация.

## 8. Источники (Sources)
- Отчёт ревью `docs/agents/reports/code-reviewer-backend/2026-12-13_18-12_task-docs-align-exception-examples-review.md`, раздел 13 (репозиторий `prikotov/task-orchestrator`) — находка о `controller.md:168`.
- [Конвенция «Исключения»](../../docs/conventions/core-patterns/exception.md) — запрет базовых PHP-исключений вне `\InvalidArgumentException` в Presentation.

## 9. Комментарии (Comments)
- Задача зарегистрирована тимлидом по находке верификационного ревью; правка конвенции — после решения архитектора о категории (исполняет архитектор).
- Исходная задача согласования примеров — `TASK-docs-align-exception-examples` (репозиторий `prikotov/task-orchestrator`, каталог `todo/done/`).

## История изменений (Change History)
| Дата | Автор | Изменение |
| :--- | :--- | :--- |
| 2026-12-14 13:44:08 (1797230648) | Тимлид Алекс (pi) | Создание задачи по находке ревью |
| 2026-12-14 15:28:59 (1797236939) | Тимлид Алекс (pi) | Расширена по находке раздела 17 ревью: второй случай `controller.md:101` — голый `\LogicException` в ветке case enum без маппинга; критерий проверки охватывает оба класса |
