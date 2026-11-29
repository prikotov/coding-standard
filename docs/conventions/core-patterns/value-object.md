---
package: prikotov/coding-standard
name: Value Object
type: rule
description: Правила создания и использования объектов-значений
---

# Объект-Значение (Value Object)

**Объект-Значение (Value Object, VO)** — неизменяемый объект, определяемый своими значениями, инкапсулирующий инварианты, валидацию и простые операции над своими значениями.

Источник: [Martin Fowler - ValueObject](https://martinfowler.com/bliki/ValueObject.html)

## Общие правила

- Класс `final readonly`, свойства приватные и строго типизированные.
- Константы (`const`) допускаются — `public` для доменных ограничений (лимиты, точность), `private` для внутренних деталей реализации.
- Нет идентификатора. Равенство определяется по значениям всех атрибутов. При необходимости, если VO участвует в сравнениях или бизнес-условиях, добавляйте явный метод `equals(self $other): bool`.
- Публичные статические методы — только фабрики `create*()` (например, `createFromEmail()`, `createDefault()`, `createEmpty()`).
- В конструкторе или фабрике данные валидируются и нормализуются. Каждый публичный способ создания обязан обеспечивать все инварианты VO независимо от источника данных.
- Проверяются только реальные инварианты: правил сверх строгих типов и корректности вложенных VO нет — отдельных проверок не нужно.
- Запрещены побочные эффекты, I/O и traits; допускаются только чистые операции над собственными значениями.
- Допустимы только простые и детерминированные преобразования и нормализация (например, тримминг, `mb_strtolower` для e-mail).
- `to*()` — конвертер в другой тип (`toString(): string`, `toArray(): array`, `toInt(): int`). `to*()` не должен возвращать `self`/`static`.
- Инстанс-методы — чистые операции над собственными значениями: геттер значения, вычисление нового VO или преобразование в другой тип. Побочные эффекты запрещены.
- Именование аксессоров (Accessor Naming) — по префиксу метода, чтобы читатель отличал взятие значения от операции. Общие префиксы методов — в [Стиле кода](../principles/code-style.md#методы).
- Геттер значения — `getXxx()` (`getValue(): string`, `getAmount(): int`); для `bool` — `isXxx()` или `hasXxx()`. Геттер без префикса запрещён (`value()`, `name()`, `figi()`): читатель не отличает взятие значения от вычисления или операции.
- Сеттеры запрещены: VO неизменяем, «изменение» значения — только новым экземпляром через `withXxx(): self`; исходный объект не меняется.
- Префикс отличает взятие значения от операций и конверсий: `with*()` — копия с изменённым значением; `add()`, `merge()` — вычисление нового VO; `to*()` — конверсия в другой тип; `create*()` — фабрика.
- Именование: постфикс `Vo` (например, EmailVo, MoneyVo) для явного отделения от Entity, DTO и других типов классов.
- Сериализация при необходимости — через `JsonSerializable`.

### Тип исключения

- Внутреннее нарушение инварианта — [проектное исключение](exception.md), реализующее `DomainExceptionInterface`: `DomainException` или конкретный класс, не SPL `\InvalidArgumentException`. Текст — для разработчика и логов.
- Фабрика принимает ввод клиента, и её ошибка показывается пользователю — `ValidationException`: текст на языке интерфейса, объясняет, что исправить.
- Тип исключения — часть контракта фабрики: VO не определяет источник во время выполнения. Одинаковые фабрики ради разных исключений не создавайте.
- В `catch` и `@throws` — интерфейсы `DomainExceptionInterface` и `ValidationExceptionInterface`, не базовые PHP-исключения. Широкий `catch` по `DomainException` для инвариантов запрещён: клиентские исключения проекта-потребителя наследуются от него — ошибка станет тихим предупреждением.

### Источник данных

- Источник (ввод клиента, строка БД, ответ брокера, конфигурация) не отменяет доменные инварианты; проверки схемы и типов их не заменяют.
- Объект сырых данных без доменного смысла — [DTO](dto.md); объект-доменное значение в бизнес-логике — VO с инвариантами.
- Исторические или внешние данные, нарушающие инвариант, — явная ошибка на границе (`InfrastructureException`/`ConfigurationException`, исходное — в `previous`), не обход проверки.

### Embeddable VO

- Доменная валидация и доменные исключения на Embeddable VO (`Domain\Entity\ValueObject`) не распространяются.
- Embeddable VO — часть ORM-модели, не доменный тип: только внутри сущности, зависеть от него нельзя ([Entity](../layers/domain/entity.md)).
- Инварианты значений при записи держит владеющая сущность: ORM наполняет Embeddable в обход конструктора, проверки защищают лишь `new`; ограничения БД их не заменяют.

## Зависимости

- Разрешены примитивы, `DateTimeImmutable`, `Uuid`, `Enum` и другие VO того же слоя.
- Разрешены общие (модуль-независимые) `Enum` и VO из `{ProjectName}\Common\Enum`, `{ProjectName}\Common\Component\…` и `{ProjectName}\Common\ValueObject`.
- Запрещена зависимость от Embeddable VO (`Domain\Entity\ValueObject\…`) — они являются частью сущности, см. [Entity](../layers/domain/entity.md#общие-правила).
- Запрещены Infrastructure, ORM/DB, внешние SDK, контейнер DI и любое глобальное состояние.
- Запрещены зависимости от других модулей и других слоёв.

## Расположение

- VO [слоя Domain](../layers/domain.md):

```
{ProjectName}\Common\Module\{ModuleName}\Domain\ValueObject\{Name}Vo
```

- Встраиваемые VO для ORM (Embeddable), применяемые внутри моделей сущностей:

```
{ProjectName}\Common\Module\{ModuleName}\Domain\Entity\ValueObject\{Name}Vo
```

- VO [слоя Application](../layers/application.md) (для представления сложных типов данных и инкапсуляции форматов представления, без бизнес-логики домена):

```
{ProjectName}\Common\Module\{ModuleName}\Application\ValueObject\{Name}Vo
{ProjectName}\Common\Module\{ModuleName}\Application\Dto\{Name}DtoVo
```

- VO [слоя Presentation](../layers/presentation.md) (если необходимы объекты представления):

```
{ProjectName}\\Web\\Module\\{ModuleName}\\...\\ValueObject\\{Name}Vo
Api\\v1\\Module\\{ModuleName}\\...\\ValueObject\\{Name}Vo
{ProjectName}\\Console\\Module\\{ModuleName}\\...\\ValueObject\\{Name}Vo
```

- VO [слоя Infrastructure](../layers/infrastructure.md) (служебные VO для компонентов/адаптеров):

```
Common\\Module\\{ModuleName}\\Infrastructure\\Component\\{Component}\\Vo\\{Name}Vo
Common\\Module\\{ModuleName}\\Infrastructure\\...\\ValueObject\\{Name}Vo
```

### Группировка сложных VO

Если VO состоит из нескольких классов (вспомогательные типы/подтипы), группируйте их по смыслу в подкаталоге:

```
{ProjectName}\Common\Module\{ModuleName}\Domain\ValueObject\{GroupName}\{Name}Vo
{ProjectName}\Common\Module\{ModuleName}\Domain\Entity\ValueObject\{GroupName}\{Name}Vo
```

## Как используем

- Используем как любой другой тип данных в пределах соответствующего слоя.
- Соблюдаем изоляцию слоёв: Value Object используются только в пределах своего слоя.
- [Сущности (Entity)](../layers/domain/entity.md) хранят VO в полях; изменения состояния — через методы сущности, создающие новые VO при необходимости.
- Для персистентности (только для Embeddable VO): составные VO объявляются как `#[Embeddable]` внутри ORM-моделей.

### Когда выбирать VO, а не DTO

- В Domain выбирайте `VO`, если объект выражает доменное понятие, содержит инварианты и должен быть безопасно переиспользуем внутри бизнес-логики.
- `DTO` используйте как транспорт данных на границах слоёв/модулей (Application, Integration, Presentation), когда инварианты домена не требуются.
- Иммутабельность сама по себе не делает объект `VO`: ключевой критерий — наличие доменного смысла и правил.

## Пример

Ошибка пользователю (ввод клиента):

```php
<?php

declare(strict_types=1);

namespace ProjectName\Common\Module\User\Domain\ValueObject;

use ProjectName\Common\Exception\ValidationException;

final readonly class EmailVo
{
    public const int MAX_LENGTH = 255;

    private function __construct(
        private string $value,
    ) {}

    /** Данные вводит клиент: текст ошибки показывается в форме. */
    public static function createFromEmail(string $email): self
    {
        $email = mb_strtolower(trim($email));
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new ValidationException('Укажите корректный e-mail.');
        }

        return new self($email);
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->getValue();
    }
}
```

Ошибка разработчику (внутренний инвариант):

```php
<?php

declare(strict_types=1);

namespace ProjectName\Common\Module\MarketData\Domain\ValueObject;

use DateTimeImmutable;
use ProjectName\Common\Exception\DomainException;

final readonly class PeriodRangeVo
{
    private function __construct(
        private DateTimeImmutable $from,
        private DateTimeImmutable $to,
    ) {}

    public static function createFromRange(DateTimeImmutable $from, DateTimeImmutable $to): self
    {
        if ($from > $to) {
            throw new DomainException('Начало периода не может быть позже окончания.');
        }

        return new self($from, $to);
    }

    public function getFrom(): DateTimeImmutable
    {
        return $this->from;
    }

    public function getTo(): DateTimeImmutable
    {
        return $this->to;
    }
}
```

## Чек-лист для проведения ревью кода

- [ ] Класс `final readonly`, без побочных эффектов и сеттеров: изменение значения — только новым экземпляром через `withXxx()`.
- [ ] Именование с постфиксом `Vo`; корректное расположение в соответствующем слое.
- [ ] Каждый публичный способ создания обеспечивает все инварианты независимо от источника данных.
- [ ] Нарушение инварианта — реализация `DomainExceptionInterface`; ввод клиента — `ValidationException`; без SPL `InvalidArgumentException`.
- [ ] Объект сырых данных без доменного смысла — DTO, не VO.
- [ ] Embeddable VO — не доменный тип; инварианты значений держит владеющая сущность.
- [ ] Зависимости соответствуют разделу «Зависимости»: примитивы, `DateTimeImmutable`, `Uuid`, `Enum`, другие VO и общие типы того же слоя и модуля.
- [ ] VO слоя Application не содержат бизнес-логики домена и не выражают доменные инварианты — только форматирование и преобразование данных.
- [ ] Если тип возвращается/передаётся в Domain как часть бизнес-решения и требует инвариантов, выбран VO, а не DTO.
- [ ] Методы чистые (pure); не изменяют состояние объекта и не зависят от внешнего контекста.
- [ ] Геттеры значений — `getXxx()`, для `bool` — `isXxx()`/`hasXxx()`; геттеров без префикса (`value()`, `name()`) нет.
- [ ] При необходимости предусмотрены `equals()` / `JsonSerializable` / методы преобразования (например, `toString()`).
- [ ] Для персистентности (только Embeddable VO): используется `#[Embeddable]` в ORM‑моделях.
