---
type: docs
created: 2026-12-13 12:15:47 (1797164147)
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

# TASK-docs-enum-valueerror-example: Привести пример обработки ValueError в enum.md к правилам исключений

## 0. Простое описание (Human Brief)

### Проблема простыми словами (Problem)
- Пример обработки ошибки `\ValueError` в `docs/conventions/core-patterns/enum.md` (строки 109–117) оборачивает её без передачи исходной ошибки в поле `previous` — это нарушает общее правило `exception.md` «всегда передавать previous» и теряет причину сбоя при отладке.
- Сообщение `'Unknown value.'` не называет невалидное значение: пользователь и разработчик не понимают, что именно было передано.
- Блок оформлен без `<?php` и `declare(strict_types=1);` — нарушает формат примеров из AGENTS.md пакета.

### Варианты или путь решения (Solution Sketch)
- Решение принято архитектором: `catch (\ValueError $e)`; бросок `ValidationException` с информативным сообщением, включающим невалидное значение (`sprintf('Unknown project status value: %s.', $input)`), и `previous: $e`.
- Блок оформить с `<?php`, `declare(strict_types=1);` и use-импортами — по формату примеров пакета.

### Ожидаемый результат (Expected Result)
- Пример обработки `\ValueError` оформлен по правилам пакета: исходная ошибка сохраняется в `previous`, сообщение называет невалидное значение, блок — полноценный PHP-фрагмент, который можно копировать.

## 1. Концепция и Цель (Concept and Goal)

### История (User Story)
> Как разработчик, я хочу видеть в конвенции корректный образец оборачивания `\ValueError`, чтобы копируемый код не терял причину ошибки и соблюдал общее правило про `previous`.

### Цель по SMART (Goal)
- В `docs/conventions/core-patterns/enum.md` (пример обработки `\ValueError`, строки 109–117) заменить `catch (\ValueError)` на `catch (\ValueError $e)`, бросать `ValidationException` с сообщением `sprintf('Unknown project status value: %s.', $input)` и `previous: $e`, оформить блок с `<?php`, `declare(strict_types=1);` и use-импортами.

## 2. Контекст и Границы (Context and Scope)
- **Где делаем:** `docs/conventions/core-patterns/enum.md`, пример обработки `\ValueError` (строки 109–117 на момент заведения задачи).
- **Текущее поведение:** оборачивание без `previous`, сообщение `'Unknown value.'`, блок без `<?php`/`declare(strict_types=1);`.
- **Границы (Out of Scope):** сам перехват `\ValueError` — он законен: `enum.md` прямо предписывает оборачивать его, в запретном списке `exception.md` его нет; остальные примеры файла и текст правил.

## 3. Требования, MoSCoW (Requirements)
### 🔴 Обязательно (Must Have)
- [ ] Перехват вида `catch (\ValueError $e)`.
- [ ] Бросок `ValidationException` с информативным сообщением, включающим невалидное значение: `sprintf('Unknown project status value: %s.', $input)`.
- [ ] Исходная ошибка передаётся в `previous: $e`.
- [ ] Блок оформлен с `<?php`, `declare(strict_types=1);` и use-импортами.
### ⚫ Won't Have (Не будем делать)
- Не убирать перехват `\ValueError` — его прямо предписывает `enum.md`.
- Не добавлять именованные исключения — остаются общие классы категорий (решение архитектора).

## 4. План реализации (Implementation Plan)
1. [ ] В примере `enum.md:109-117` заменить `catch (\ValueError)` на `catch (\ValueError $e)`.
2. [ ] Заменить бросок на `ValidationException` с сообщением `sprintf('Unknown project status value: %s.', $input)` и `previous: $e`.
3. [ ] Оформить блок: `<?php`, пустая строка, `declare(strict_types=1);`, пустая строка, use-импорты (`ValidationException`), затем `try`/`catch`.
4. [ ] Скопировать изменённый файл в зеркало `/home/dp/MyProjects/task-orchestrator/docs/conventions/` и проверить побайтную идентичность.

## 5. Критерии приёмки (Definition of Done)
- [ ] Сниппет оформлен по формату AGENTS.md пакета: `<?php`, `declare(strict_types=1);`, use-импорты.
- [ ] `previous` передаётся, сообщение включает невалидное значение.
- [ ] `composer check` зелёный.
- [ ] Зеркала синхронизированы побайтно (`diff -rq` по `docs/conventions/`).

## 6. Самопроверка (Verification)
```bash
grep -n "previous" docs/conventions/core-patterns/enum.md
grep -n "Unknown project status value" docs/conventions/core-patterns/enum.md
composer check
diff -rq docs/conventions /home/dp/MyProjects/task-orchestrator/docs/conventions
```

## 7. Риски и зависимости (Risks and Dependencies)
- Перехват `\ValueError` не является нарушением: `enum.md` прямо предписывает оборачивать его, в запретном списке `exception.md` его нет. Не путать с запретом бросков базовых исключений.
- Изменение затрагивает зеркальную копию конвенций в `prikotov/task-orchestrator` (`docs/conventions/`); требуется побайтная синхронизация.

## 8. Источники (Sources)
- Отчёт архитектора `docs/agents/reports/system-architect/2026-12-13_18-38_task-docs-align-exception-examples-decisions.md` (репозиторий `prikotov/task-orchestrator`), находка Q8a.
- [Конвенция «Enum»](../../docs/conventions/core-patterns/enum.md)
- [Конвенция «Исключения»](../../docs/conventions/core-patterns/exception.md)

## 9. Комментарии (Comments)
- Задача техдолга по решению архитектора: содержательное решение (`catch (\ValueError $e)`, сообщение `sprintf('Unknown project status value: %s.', $input)`, `previous: $e`, формат блока) принято в отчёте архитектора, исполнение — механическое.
- Исходная задача согласования примеров — `TASK-docs-align-exception-examples` (репозиторий `prikotov/task-orchestrator`, каталог `todo/`). Отдельный объём: находка обнаружена при ревью, но выходит за утверждённый объём ветки «только примеры согласования исключений».

## История изменений (Change History)
| Дата | Автор | Изменение |
| :--- | :--- | :--- |
| 2026-12-13 12:15:47 (1797164147) | Архитектор Гэндальф (pi@qwen4-max) | Создание задачи |
