---
type: docs
created: 2026-12-13 12:15:47 (1797164147)
due: 
started: 
completed: 2026-12-14 20:28:40 (1797254920)
cancelled: 
value: V1
complexity: C1
priority: P3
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

# TASK-docs-conventions-minor-alignment: Мелкое выравнивание конвенций: StatusBadge, полный пример репозитория, шаблон исключений

## 0. Простое описание (Human Brief)

### Проблема простыми словами (Problem)
- В смежных конвенциях живут два разных варианта одного компонента `StatusBadge`: `enum.md` даёт `new => Badge::PRIMARY` через локальную переменную `$type`, а `twig-component.md` — `new => Badge::WARNING` с прямым присваиванием. Один и тот же статус получает разные цвета в зависимости от того, какой файл открыл разработчик.
- Полный пример `docs/conventions/layers/infrastructure/examples/InMemoryServiceStatusRepository.php` написан в стиле `App\` вместо `ProjectName\` и расходится со сниппетом в `repository.md` (конструктор, docblock, импорты): полный пример и его краткий образец показывают разный код.
- Шаблон расположения исключений в `exception.md` (`{ProjectName}\Common\Exception\{Category}\{ExceptionName}Exception`) не описывает плоские общие классы и интерфейсы категорий (`Common\Exception\DomainException` и т.п.), которые фактически используют все примеры, `value-object.md` и `console-command.md`.

### Варианты или путь решения (Solution Sketch)
- Канонический вариант `StatusBadge` — `twig-component.md` (профильная конвенция); выровнять пример `enum.md` под него.
- Привести полный пример репозитория к стилю конвенций (`ProjectName\`) и синхронизировать со сниппетом.
- Уточнить в `exception.md`, что общие классы и интерфейсы категорий лежат непосредственно в `Common\Exception`, а шаблон `{Category}\…` — для именованных исключений; туда же перенести формулировку «новое исключение создавайте, только когда готовые не подходят».

### Ожидаемый результат (Expected Result)
- Смежные конвенции показывают один и тот же канонический вариант компонента; полный пример и сниппет репозитория согласованы; правило расположения исключений описывает оба случая — общие категории и именованные исключения. Разработчику не нужно выбирать между противоречивыми образцами.

## 1. Концепция и Цель (Concept and Goal)

### История (User Story)
> Как разработчик, я хочу видеть во всех конвенциях одинаковые образцы для одной и той же сущности, чтобы не выяснять, какой из двух вариантов канонический.

### Цель по SMART (Goal)
- Выровнять пример `StatusBadge` в `docs/conventions/core-patterns/enum.md` под канонический вариант `docs/conventions/layers/presentation/twig-component.md`; привести `docs/conventions/layers/infrastructure/examples/InMemoryServiceStatusRepository.php` к стилю `ProjectName\` и синхронизировать со сниппетом `repository.md`; уточнить раздел «Расположение» `docs/conventions/core-patterns/exception.md` про плоские классы категорий и перенести туда формулировку «новое исключение — только когда готовые не подходят».

## 2. Контекст и Границы (Context and Scope)
- **Где делаем:** `docs/conventions/core-patterns/enum.md` (пример `StatusBadge`), `docs/conventions/layers/presentation/twig-component.md` (канонический вариант — источник истины, не меняем), `docs/conventions/layers/infrastructure/examples/InMemoryServiceStatusRepository.php`, `docs/conventions/core-patterns/exception.md` (раздел «Расположение»).
- **Текущее поведение:** два разных варианта `StatusBadge` в смежных конвенциях; полный пример репозитория в стиле `App\` и в расхождении со сниппетом; шаблон исключений не описывает плоские классы категорий.
- **Границы (Out of Scope):** категории исключений в Domain/Infrastructure-примерах (утверждены); категория StatusBadge — непосредственный `\InvalidArgumentException` (решение владельца 2026-12-14); контракт `getById` — отдельная задача `TASK-docs-repository-getbyid-contract`; бросок предусловия в полном примере (выровнен отдельно); поведение кода приложения.

## 3. Требования, MoSCoW (Requirements)
### 🔴 Обязательно (Must Have)
- [ ] Пример `StatusBadge` в `enum.md` выровнен под канонический вариант `twig-component.md`.
- [ ] Полный пример `InMemoryServiceStatusRepository.php` приведён к стилю `ProjectName\` и синхронизирован со сниппетом.
- [ ] `exception.md` уточняет, что общие классы и интерфейсы категорий лежат непосредственно в `Common\Exception`, шаблон `{Category}\…` — для именованных исключений; формулировка «новое исключение создавайте, только когда готовые не подходят» перенесена туда же.
- [ ] В `exception.md` добавлено пояснение: `DomainException` — имя категории ошибки (нарушение бизнес-инварианта / неожиданный бизнес-кейс), а не указание на Domain-слой; общий класс `ProjectName\Common\Exception\DomainException` доступен во всех слоях, включая Presentation, и его бросок из Presentation не создаёт зависимости от Domain-слоя модуля (решение архитектора, отчёт `docs/agents/reports/system-architect/2026-12-14_10-58_statusbadge-example-owner-critique-decision.md`, репозиторий `prikotov/task-orchestrator`). Пояснение относится к Domain/VO-примерам; примеры StatusBadge используют непосредственный `\InvalidArgumentException` по решению владельца 2026-12-14 (отчёт `docs/agents/reports/system-architect/2026-12-14_13-29_presentation-invalidargument-rule-extension-formulation.md`, репозиторий `prikotov/task-orchestrator`).
- [ ] В примерах `StatusBadge` (`enum.md`, `twig-component.md`) — короткий комментарий над `default`-веткой: инвариант «каждый case enum обязан иметь маппинг»; новый case без маппинга — дефект кода компонента; в Presentation допустим непосредственный `\InvalidArgumentException` (раздел «Непосредственный `\InvalidArgumentException` в Presentation-слое» в `exception.md`, решение владельца 2026-12-14); в web необработанное исключение уходит в обработчик ошибок фреймворка (HTTP 500).
### ⚫ Won't Have (Не будем делать)
- Не менять канонический вариант в `twig-component.md` — он является источником истины (профильная конвенция).
- Не менять категории исключений и тексты сообщений в Domain/Infrastructure-примерах (`calculator.md`, `repository.md`, полный пример репозитория). Примеры StatusBadge приведены к непосредственному `\InvalidArgumentException` решением владельца 2026-12-14 (https://github.com/prikotov/coding-standard/pull/151); дальнейшие смены категорий не планируются.

## 4. План реализации (Implementation Plan)
1. [ ] Выровнять пример `enum.md` под канонический вариант `StatusBadge` из `twig-component.md` (`new => Badge::WARNING`, прямое присваивание).
2. [ ] Привести полный пример `examples/InMemoryServiceStatusRepository.php` к стилю конвенций (`ProjectName\`) и синхронизировать со сниппетом (конструктор, docblock, импорты).
3. [ ] Уточнить раздел «Расположение» `exception.md`: плоские общие классы/интерфейсы категорий — непосредственно в `Common\Exception`; шаблон `{Category}\{ExceptionName}Exception` — для именованных исключений; перенести формулировку «новое исключение создавайте, только когда готовые не подходят».
4. [ ] Скопировать изменённые файлы в зеркало `/home/dp/MyProjects/task-orchestrator/docs/conventions/` и проверить побайтную идентичность.

При исполнении допустима декомпозиция на подзадачи.

## 5. Критерии приёмки (Definition of Done)
- [ ] Примеры `StatusBadge` в `enum.md` и `twig-component.md` идентичны по цветам и способу присваивания.
- [ ] Полный пример репозитория в стиле `ProjectName\` и согласован со сниппетом.
- [ ] `exception.md` описывает плоские классы категорий и содержит перенесённую формулировку про новые исключения.
- [ ] `exception.md` содержит пояснение про `DomainException` как имя категории; примеры `StatusBadge` содержат комментарий над `default`-веткой; категории исключений в Domain/Infrastructure-примерах не меняются; примеры StatusBadge — непосредственный `\InvalidArgumentException` с комментарием над `default`-веткой.
- [ ] `composer check` зелёный; зеркала синхронизированы побайтно (`diff -rq` по `docs/conventions/`).

## 6. Самопроверка (Verification)
```bash
grep -n "Badge::" docs/conventions/core-patterns/enum.md docs/conventions/layers/presentation/twig-component.md
grep -n "^use App\\\\" docs/conventions/layers/infrastructure/examples/InMemoryServiceStatusRepository.php   # пусто
composer check
diff -rq docs/conventions /home/dp/MyProjects/task-orchestrator/docs/conventions
```

## 7. Риски и зависимости (Risks and Dependencies)
- Переупорядочивание примеров не должно смещать акцент задачи по категориям исключений — категории Domain/Infrastructure-примеров утверждены и не меняются; категория StatusBadge — непосредственный `\InvalidArgumentException` (решение владельца 2026-12-14).
- Задача в бэклоге: до её выполнения расхождения сохраняются; они некритичны (иллюстративные примеры), но противоречат правилу «один образец — одна конвенция».
- Изменение затрагивает зеркальную копию конвенций в `prikotov/task-orchestrator` (`docs/conventions/`); требуется побайтная синхронизация.

## 8. Источники (Sources)
- Отчёт архитектора `docs/agents/reports/system-architect/2026-12-13_18-38_task-docs-align-exception-examples-decisions.md` (репозиторий `prikotov/task-orchestrator`), находки Q8c, Q8d, Q8e и решение Q7.
- Отчёт архитектора `docs/agents/reports/system-architect/2026-12-14_13-29_presentation-invalidargument-rule-extension-formulation.md` (репозиторий `prikotov/task-orchestrator`) — формуляция решения владельца 2026-12-14 о расширении правила на весь Presentation-слой.
- [Конвенция «Enum»](../../docs/conventions/core-patterns/enum.md)
- [Конвенция «Twig Component»](../../docs/conventions/layers/presentation/twig-component.md)
- [Конвенция «Исключения»](../../docs/conventions/core-patterns/exception.md)
- [Конвенция «Репозиторий (Infrastructure)»](../../docs/conventions/layers/infrastructure/repository.md)

## 9. Комментарии (Comments)
- Задача техдолга (backlog) по решению архитектора: состав пунктов и канонические варианты определены в отчёте архитектора, исполнение — механическое; при исполнении допустима декомпозиция.
- Исходная задача согласования примеров — `TASK-docs-align-exception-examples` (репозиторий `prikotov/task-orchestrator`, каталог `todo/`). Пункт про шаблон исключений связан с решением: именованные исключения в учебных примерах не требуются, остаются общие классы категорий.
- Бросок предусловия `getById` в полном примере выровнен в ветке исходной задачи; прочие расхождения полного примера (`App\` против `ProjectName\`, конструктор, docblock) входят в эту задачу.

### Факт исполнения (2026-12-14, архитектор Гэндальф, верификация Пуаро — разделы 27–30 отчёта ревью)
- Исполнено в PR https://github.com/prikotov/coding-standard/pull/151: StatusBadge в `enum.md` выровнен под канон `twig-component.md`; полный пример репозитория в стиле `ProjectName\`, побайтно извлечён из сниппета; правила размещения исключений уточнены; добавлено пояснение про `DomainException` (категория, не слой — без упоминаний VO и без провенанса); комментарий над `default` добавлен в ОБА примера (включая `twig-component.md`; уточнение владельца: решения об исключении файла из PR не было, сальдо файла по ветке было нулевым — раздел 30 отчёта ревью).
- Уточнение трактовки Won't Have: «не менять канонический вариант в twig-component.md» относится к код-варианту (цвета, присваивание, тип исключения) — они не изменены; предписанный Must Have комментарий над `default` в вариант не входит.

## История изменений (Change History)
| Дата | Автор | Изменение |
| :--- | :--- | :--- |
| 2026-12-13 12:15:47 (1797164147) | Архитектор Гэндальф (pi@qwen4-max) | Создание задачи |
| 2026-12-14 11:00:46 (1797220846) | Тимлид Алекс (pi) | Добавлен 4-й пункт по критике владельца примера StatusBadge: пояснение «DomainException — категория, а не Domain-слой» в exception.md + комментарии над default-ветками примеров; решение архитектора — отчёт 2026-12-14_10-58_statusbadge-example-owner-critique-decision.md (task-orchestrator) |
| 2026-12-14 13:35:53 (1797230153) | Архитектор Гэндальф (pi@qwen4-max) | Решение владельца: расширение правила на весь Presentation-слой; пункты про комментарий и заморозку категорий переформулированы, пункт терминологии снят (исполнен в https://github.com/prikotov/coding-standard/pull/151); формуляция — отчёт 2026-12-14_13-29_presentation-invalidargument-rule-extension-formulation.md (task-orchestrator) |
