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
- При создании Domain VO валидируйте и нормализуйте входные данные в конструкторе или фабричном методе. Каждый публичный способ создания обязан обеспечивать все инварианты VO независимо от источника данных.
- Проверяйте только реальные инварианты VO. Если дополнительных правил нет, достаточно строгой типизации и корректности вложенных VO; отдельные проверки ради формального соответствия не добавляйте.
- Тип исключения при нарушении инварианта или некорректном вводе — см. раздел «Тип исключения» ниже.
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

- Domain VO не выбрасывает SPL `\InvalidArgumentException` напрямую. При нарушении внутреннего доменного инварианта выбрасывайте проектное исключение, реализующее `DomainExceptionInterface` (из [Исключения](exception.md)): сам `DomainException` или более конкретный класс. Текст такого исключения предназначен для разработчика и логов.
- Если публичная фабрика по своему контракту принимает ввод клиента и её ошибка должна быть показана пользователю, выбрасывайте `ValidationException`. Сообщение пишется на языке интерфейса и объясняет, что необходимо исправить.
- Тип исключения — часть контракта фабрики: VO не определяет фактический источник данных и не выбирает класс исключения во время выполнения. Одинаковые фабрики только ради разных классов исключения для одного и того же инварианта не создавайте.
- В `catch` и `@throws` указывайте `DomainExceptionInterface` или `ValidationExceptionInterface`, а не базовые PHP-исключения. Нарушение инварианта не перехватывайте широким `catch` по `DomainException`: в проекте-потребителе клиентские исключения могут наследоваться от него, и внутренняя ошибка превратится в тихое предупреждение.

### Источник данных и инварианты

- Источник данных — ввод клиента, строка БД, ответ брокера, конфигурация — не отменяет проверку доменных инвариантов VO. Проверка схемы, типов или ограничений хранения источником не заменяет доменную проверку.
- Если объект только переносит сырые данные между адаптером и сценарием приложения и не выражает доменного понятия, это [DTO](dto.md) на границе Application/Integration. Если объект участвует в бизнес-логике как доменное значение, это VO — и его инварианты обеспечиваются при создании.
- Если исторические или внешние данные могут нарушить инвариант, обработайте это как явную ошибку данных на границе (`InfrastructureException` или `ConfigurationException` с исходным исключением в `previous`), а не обходом проверки.

### Embeddable VO

- Требования к доменной валидации и доменным исключениям относятся к Domain VO и не распространяются на Embeddable VO из `Domain\Entity\ValueObject`.
- Embeddable VO — техническая часть ORM-модели, а не самостоятельный доменный тип: используется только внутри сущности, зависеть от него нельзя (см. [Entity](../layers/domain/entity.md)).
- Инварианты значений при этом держит владеющая сущность на пути записи: ORM наполняет Embeddable в обход конструктора, поэтому проверки в самом Embeddable защищают только создание через `new`. Ограничения БД доменные инварианты не заменяют.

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

VO для данных клиента — текст ошибки показывается пользователю:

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

Внутренний инвариант — текст ошибки для разработчика:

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
- [ ] Каждый публичный способ создания Domain VO обеспечивает все объявленные инварианты; отсутствие дополнительных проверок обосновано строгими типами или корректностью вложенных VO, а не доверием к источнику данных.
- [ ] Внутреннее нарушение инварианта выбрасывает реализацию `DomainExceptionInterface`; ошибка ввода клиента — `ValidationException` с сообщением для пользователя. Прямой SPL `InvalidArgumentException` не используется.
- [ ] Объект, только переносящий сырые данные без доменного смысла, оформлен как DTO, а не как VO.
- [ ] Embeddable VO не используется как самостоятельный доменный тип; инварианты значений держит владеющая сущность.
- [ ] Зависимости соответствуют разделу «Зависимости»: примитивы, `DateTimeImmutable`, `Uuid`, `Enum`, другие VO и общие типы того же слоя и модуля.
- [ ] VO слоя Application не содержат бизнес-логики домена и не выражают доменные инварианты — только форматирование и преобразование данных.
- [ ] Если тип возвращается/передаётся в Domain как часть бизнес-решения и требует инвариантов, выбран VO, а не DTO.
- [ ] Методы чистые (pure); не изменяют состояние объекта и не зависят от внешнего контекста.
- [ ] Геттеры значений — `getXxx()`, для `bool` — `isXxx()`/`hasXxx()`; геттеров без префикса (`value()`, `name()`) нет.
- [ ] При необходимости предусмотрены `equals()` / `JsonSerializable` / методы преобразования (например, `toString()`).
- [ ] Для персистентности (только Embeddable VO): используется `#[Embeddable]` в ORM‑моделях.
