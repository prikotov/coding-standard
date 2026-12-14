---
type: docs
created: 2026-12-13 12:15:46 (1797164146)
due: 
started: 
completed: 2026-12-14 20:02:28 (1797253348)
cancelled: 
value: V2
complexity: C1
priority: P1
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

# TASK-docs-repository-getbyid-contract: Согласовать контракт и правила getById с ValidationException

## 0. Простое описание (Human Brief)

### Проблема простыми словами (Problem)
- Сигнатура `getById(?int $id = null, ?Uuid $uuid = null)` допускает вызов «не передан ни `$id`, ни `$uuid`», но контракт в `docs/conventions/layers/domain/repository.md` не описывает, какое исключение бросается в этом случае, а правила в `docs/conventions/layers/infrastructure/repository.md` не разделяют маппинг ошибок БД и проверку входных данных.
- Вызывающий код, который ловит только `NotFoundExceptionInterface`, не узнает об ошибке предусловия входа; смежные документы и примеры противоречат друг другу.

### Варианты или путь решения (Solution Sketch)
- Дополнить контракт `getById`: при отсутствии сущности выбрасывается `NotFoundExceptionInterface`, если не передан ни `$id`, ни `$uuid` — `ValidationExceptionInterface` (не nullable).
- Разграничить в правилах: маппинг ORM/SDK остаётся `NotFoundExceptionInterface`/`InfrastructureExceptionInterface`; валидация предусловия входа (не передан ни ID, ни UUID) — `ValidationExceptionInterface`.
- Удалить недостижимый финальный бросок в примере — после стража «оба null» и двух возвращающих веток все пути покрыты.

### Ожидаемый результат (Expected Result)
- Контракт и правила согласованы с примерами: разработчик видит в документации, какое исключение ждать для «неполного входа» и какое — для «сущность не найдена», и перехватывает правильный интерфейс.

### Факт исполнения (2026-12-14, решение архитектора Гэндальфа)
- Контракт getById в domain/repository.md: сущность отсутствует → NotFoundExceptionInterface; не передан ни id, ни uuid → ValidationExceptionInterface; в примере интерфейса добавлен @throws и use-импорт.
- infrastructure/repository.md: добавлено правило 5 — валидация предусловия входа (ValidationExceptionInterface) отделена от маппинга ORM/SDK (NotFoundExceptionInterface/InfrastructureExceptionInterface).
- Уточнение адреса пункта 3 плана: недостижимый финальный бросок удалён в Doctrine-сниппете внутри infrastructure/repository.md (утверждённый Sketch целил именно сниппет: «после стража „оба null“ и двух возвращающих веток»); в полном примере InMemoryServiceStatusRepository.php финальный бросок достижим (это обработка «оба null») и сохранён — подтверждено запуском примера при верификации (раздел 27 отчёта ревью).

## 1. Концепция и Цель (Concept and Goal)

### История (User Story)
> Как разработчик, я хочу видеть в контракте репозитория описанные исключения для обоих случаев (`ValidationExceptionInterface` при неполном входе и `NotFoundExceptionInterface` при отсутствии сущности), чтобы писать корректные перехваты и не полагаться на текст сообщения.

### Цель по SMART (Goal)
- В `docs/conventions/layers/domain/repository.md` и `docs/conventions/layers/infrastructure/repository.md` описать исключения метода `getById` для предусловия входа и поиска сущности, добавить `@throws ValidationExceptionInterface` и use-импорт в пример `PaymentRepositoryInterface`, добавить правило 5 о валидации предусловия до запроса и удалить недостижимый финальный `throw new NotFoundException(...)` из примера.

## 2. Контекст и Границы (Context and Scope)
- **Где делаем:** `docs/conventions/layers/domain/repository.md` (bullet `getById`, маппинг ORM/SDK, пример `PaymentRepositoryInterface`), `docs/conventions/layers/infrastructure/repository.md` (правило 4, новое правило 5, пример in-memory репозитория).
- **Текущее поведение:** контракт не отражает `ValidationException` для предусловия «не передан ни `$id`, ни `$uuid`»; в примере in-memory репозитория остаётся недостижимый финальный бросок.
- **Границы (Out of Scope):** категории исключений в четырёх согласованных примерах (утверждены решением архитектора); именованные исключения (решено не требовать); код приложения и тесты.

## 3. Требования, MoSCoW (Requirements)
### 🔴 Обязательно (Must Have)
- [ ] Контракт `getById` дополнен: при отсутствии сущности — `NotFoundExceptionInterface`, если не передан ни `$id`, ни `$uuid` — `ValidationExceptionInterface` (не nullable); ссылки на `exception.md` сохранены/добавлены.
- [ ] В примере `PaymentRepositoryInterface` добавлены `@throws ValidationExceptionInterface` рядом с `@throws NotFoundExceptionInterface` и `use ProjectName\Common\Exception\ValidationExceptionInterface;`.
- [ ] Маппинг ORM/SDK разграничен с валидацией предусловия входа.
- [ ] В правилах репозиториев (`docs/conventions/layers/infrastructure/repository.md`) добавлено правило 5 о валидации предусловия до запроса.
- [ ] Недостижимый финальный `throw new NotFoundException(...)` удалён из примера.
### ⚫ Won't Have (Не будем делать)
- Не менять категории исключений в четырёх согласованных примерах — они утверждены решением архитектора.
- Не добавлять именованные исключения — решено не требовать их в учебных примерах.

## 4. План реализации (Implementation Plan)
1. [ ] `docs/conventions/layers/domain/repository.md:20` (bullet `getById`): дополнить — «…при отсутствии сущности выбрасывает `NotFoundExceptionInterface`, если не передан ни `$id`, ни `$uuid` — `ValidationExceptionInterface` (не nullable)». Ссылки на `exception.md` сохранить/добавить.
2. [ ] `docs/conventions/layers/domain/repository.md:70` (пример `PaymentRepositoryInterface`): добавить `@throws ValidationExceptionInterface` рядом с `@throws NotFoundExceptionInterface` и `use ProjectName\Common\Exception\ValidationExceptionInterface;`.
3. [ ] `docs/conventions/layers/domain/repository.md:31` (маппинг ORM/SDK): добавить разграничение — маппинг ORM/SDK остаётся `NotFoundExceptionInterface`/`InfrastructureExceptionInterface`; валидация предусловия входа (не передан ни ID, ни UUID) — `ValidationExceptionInterface`.
4. [ ] `docs/conventions/layers/infrastructure/repository.md:21` (правило 4): оставить как правило маппинга Doctrine-исключений; добавить правило 5: «Предусловие входа валидируется до запроса: если не передан ни `$id`, ни `$uuid`, бросается `ValidationException` (см. Исключения)».
5. [ ] `docs/conventions/layers/infrastructure/repository.md:109`: удалить недостижимый финальный `throw new NotFoundException(...)` — после стража «оба null» и двух возвращающих веток все пути покрыты; мёртвый код в примере не нужен.
6. [ ] Синхронизировать изменённые файлы в зеркало `/home/dp/MyProjects/task-orchestrator/docs/conventions/` побайтно.

## 5. Критерии приёмки (Definition of Done)
- [ ] Контракт и правила согласованы с примерами.
- [ ] `composer check` и `validate-md-links` зелёные.
- [ ] Зеркала синхронизированы побайтно (`diff -rq` по `docs/conventions/`).

## 6. Самопроверка (Verification)
```bash
composer check
php bin/validate-md-links
diff -rq docs/conventions /home/dp/MyProjects/task-orchestrator/docs/conventions
grep -n "ValidationExceptionInterface" docs/conventions/layers/domain/repository.md
```

## 7. Риски и зависимости (Risks and Dependencies)
- До выполнения задачи сохраняется контролируемое временное расхождение: вызывающий Application, ловящий только `NotFoundExceptionInterface`, не поймает ошибку предусловия. Приемлемо: категория клиентской ошибки (4xx) по умолчанию распространяется (propagates) до слоя Presentation, а примеры иллюстративны.
- Зарегистрированная задача с уже принятым решением = контролируемое временное расхождение, а не осознанное отступление: контрактный пробел — дефект, подлежащий устранению.
- Изменение затрагивает зеркальную копию конвенций в `prikotov/task-orchestrator` (`docs/conventions/`); требуется побайтная синхронизация.

## 8. Источники (Sources)
- Отчёт архитектора `docs/agents/reports/system-architect/2026-12-13_18-38_task-docs-align-exception-examples-decisions.md` (репозиторий `prikotov/task-orchestrator`), раздел Q6 (F5).
- [Контракты репозитория (Domain)](../../docs/conventions/layers/domain/repository.md)
- [Правила репозитория (Infrastructure)](../../docs/conventions/layers/infrastructure/repository.md)
- [Конвенция «Исключения»](../../docs/conventions/core-patterns/exception.md)

## 9. Комментарии (Comments)
- Задача техдолга по решению архитектора: содержательные решения (формулировки контракта, правило 5, удаление мёртвого броска) приняты в отчёте архитектора, исполнение — механическое.
- Исходная задача согласования примеров — `TASK-docs-align-exception-examples` (репозиторий `prikotov/task-orchestrator`, каталог `todo/`). Отдельный объём (не в её ветке): правка текста правил и шестого файла выходит за объявленный объём «только примеры и use-импорты» и Definition of Done исходной задачи; расширение после апрува другим классом изменений (правила, не примеры) требует отдельного цикла.

## История изменений (Change History)
| Дата | Автор | Изменение |
| :--- | :--- | :--- |
| 2026-12-13 12:15:46 (1797164146) | Архитектор Гэндальф (pi@qwen4-max) | Создание задачи |
