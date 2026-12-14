---
type: docs
created: 2026-12-13 12:15:47 (1797164147)
due: 
started: 
completed: 2026-12-14 19:29:57 (1797251397)
cancelled: 
value: V2
complexity: C1
priority: P2
cost_plan: 
cost_fact: 
depends_on: 
epic: 
author: Архитектор Гэндальф (pi@qwen4-max)
assignee: Архитектор Гэндальф (pi@qwen4-max)
consultants: []
reviewer: 
approver: 
informed: []
branch: task/docs-align-exception-examples
pr: https://github.com/prikotov/coding-standard/pull/151
status: done
---

# TASK-docs-calculator-example-fix: Исправить пример калькулятора: пустые векторы и readonly

## 0. Простое описание (Human Brief)

### Проблема простыми словами (Problem)
- В примере калькулятора косинусного сходства (`docs/conventions/layers/domain/calculator.md:87`) проверка `if ($n === 0)` обращается к переменной `$n`, которой не существует: сниппет не компилируется, и разработчик, копируя образец, сразу получает ошибку.
- Класс в этом же примере объявлен как `final class`, хотя чек-лист того же файла (`calculator.md:161` «Класс является `readonly`») требует `readonly`: пример противоречит правилу, которое иллюстрирует.

### Варианты или путь решения (Solution Sketch)
- Заменить `if ($n === 0)` на `if ($vectorA === [])`. Пустота = строгое сравнение первого вектора с пустым массивом: после проверки равенства размерностей пустота второго следует автоматически. Вариант `count($vectorA) === 0` эквивалентен, но отвергнут как более шумный.
- Объявить класс `final readonly class CosineSimilarityCalculator`, чтобы пример соответствовал собственному чек-листу файла.

### Ожидаемый результат (Expected Result)
- Пример калькулятора компилируется, соответствует чек-листу файла и его можно копировать без правок.

## 1. Концепция и Цель (Concept and Goal)

### История (User Story)
> Как разработчик, я хочу видеть в конвенции компилируемый пример калькулятора, чтобы копировать рабочий образец, а не чинить его по ходу дела.

### Цель по SMART (Goal)
- В первом PHP-примере `docs/conventions/layers/domain/calculator.md` заменить `if ($n === 0)` на `if ($vectorA === [])` (пустота = строгое сравнение первого вектора с пустым массивом; `=== []` — O(1), без вызова `count()`, однозначно для `list<float>`) и объявить класс `final readonly class CosineSimilarityCalculator`. Сообщение `'Vectors must not be empty.'` и тип `DomainException` сохранить.

## 2. Контекст и Границы (Context and Scope)
- **Где делаем:** `docs/conventions/layers/domain/calculator.md`, первый PHP-пример (строки 73 и 87 на момент заведения задачи).
- **Текущее поведение:** проверка `if ($n === 0)` использует не определённую переменную `$n`; класс объявлен без `readonly` при требовании чек-листа файла.
- **Границы (Out of Scope):** текст правил, остальные примеры и чек-лист файла; тип исключения `DomainException` и текст сообщения (утверждены решением архитектора); любые другие файлы конвенций.

## 3. Требования, MoSCoW (Requirements)
### 🔴 Обязательно (Must Have)
- [ ] `if ($n === 0)` заменён на `if ($vectorA === [])`.
- [ ] Класс объявлен `final readonly class CosineSimilarityCalculator`.
- [ ] Сообщение `'Vectors must not be empty.'` и тип `DomainException` сохранены без изменений.
### ⚫ Won't Have (Не будем делать)
- Не использовать вариант `count($vectorA) === 0` — он отвергнут как более шумный.
- Не менять текст правил, остальные примеры и чек-лист файла.

## 4. План реализации (Implementation Plan)
1. [ ] `calculator.md:87` — заменить `if ($n === 0)` на `if ($vectorA === [])`.
2. [ ] `calculator.md:73` — `final class CosineSimilarityCalculator` → `final readonly class CosineSimilarityCalculator` (тот же файл, одна атомарная правка примера).
3. [ ] Скопировать изменённый файл в зеркало `/home/dp/MyProjects/task-orchestrator/docs/conventions/` и проверить побайтную идентичность.

## 5. Критерии приёмки (Definition of Done)
- [ ] Извлечённый сниппет проходит `php -l`.
- [ ] `grep '$n ==='` по файлу пуст.
- [ ] `composer check` зелёный.
- [ ] Зеркала синхронизированы побайтно (`diff -rq` по `docs/conventions/`).

## 6. Самопроверка (Verification)
```bash
grep -n '\$n ===' docs/conventions/layers/domain/calculator.md   # пусто
composer check
diff -rq docs/conventions /home/dp/MyProjects/task-orchestrator/docs/conventions
# извлечь первый PHP-пример файла и выполнить php -l — без ошибок
```

## 7. Риски и зависимости (Risks and Dependencies)
- Пустота второго вектора не проверяется явно — после проверки равенства размерностей она следует автоматически (решение архитектора).
- Изменение затрагивает зеркальную копию конвенций в `prikotov/task-orchestrator` (`docs/conventions/`); требуется побайтная синхронизация.

## 8. Источники (Sources)
- Отчёт архитектора `docs/agents/reports/system-architect/2026-12-13_18-38_task-docs-align-exception-examples-decisions.md` (репозиторий `prikotov/task-orchestrator`), раздел Q4 (F3) и находка Q8b.
- [Конвенция «Калькулятор»](../../docs/conventions/layers/domain/calculator.md)

## 9. Комментарии (Comments)
- Задача техдолга по решению архитектора: содержательное решение (семантика проверки пустоты, `readonly`) принято в отчёте архитектора, исполнение — механическое, без новых смысловых решений.
- Исходная задача согласования примеров — `TASK-docs-align-exception-examples` (репозиторий `prikotov/task-orchestrator`, каталог `todo/`). Отнесение к техдолгу: правка меняет смысл примера и не входит в утверждённый объём ветки «только примеры согласования исключений».

## История изменений (Change History)
| Дата | Автор | Изменение |
| :--- | :--- | :--- |
| 2026-12-13 12:15:47 (1797164147) | Архитектор Гэндальф (pi@qwen4-max) | Создание задачи |
