---
package: prikotov/coding-standard
name: Enum
type: rule
description: Правила использования нативных PHP-перечислений
---

# Перечисление (Enum)

**Перечисление (Enum)** — нативное средство PHP, предназначенное для представления конечного набора вариантов
значения (начиная с [PHP 8.1](https://www.php.net/manual/en/language.enumerations.php)).
Используются вместо набора констант. Чаще всего применяются для описания статусов, состояний или фиксированных атрибутов
сущностей и процессов.

## Общие правила

* Разрешены в любом слое (Domain, Application, Infrastructure, Integration, Presentation).
* `ApplicationEnum` — Enum уровня Application, используемый в публичных контрактах (DTO/UseCase), чтобы не "подтягивать" доменные Enum в Presentation/Integration. Для соответствия доменной модели используйте явные Mapper между `Domain\Enum` и `Application\Enum`.
* ❗ **Enum не содержит бизнес-логики**, зависимостей, магических методов и дополнительных констант.
* Используются [`backed enum`](https://www.php.net/manual/en/language.enumerations.backed.php) (int|string) при
  необходимости хранить/отображать читаемое значение.
* Названия самих `enum` — в `PascalCase` с постфиксом `Enum`.
* Названия `case` — в `camelCase`.
* Если Enum универсален и не связан с конкретным модулем (например: `LanguageEnum`, `GenderEnum`), его размещают в
  `ProjectName\Common\Enum`.

## Расположение

* Domain
  - `{ProjectName}\Common\Module\{ModuleName}\Domain\Enum\{Name}Enum`
* Application
  - `{ProjectName}\Common\Module\{ModuleName}\Application\Enum\{Name}Enum` — для общих Enum уровня Application
  - `{ProjectName}\Common\Module\{ModuleName}\Application\UseCase\{Name}\{Name}Enum` — для Enum, связанных строго с одним UseCase.
* Infrastructure
  - `{ProjectName}\Common\Module\{ModuleName}\Infrastructure\Enum\{Name}Enum`
  - `{ProjectName}\Common\Module\{ModuleName}\Infrastructure\Component\{SomeComponent}\Enum\{Name}Enum`
* Integration
  - `{ProjectName}\Common\Module\{ModuleName}\Integration\Enum\{Name}Enum`
* Presentation
  - `{ProjectName}\Web\Module\{ModuleName}\Enum\{Name}Enum`
* `Common`
  - `{ProjectName}\Common\Enum\{Name}Enum`

## Как используем

* ❗ Enum доступен только в своём модуле.
* Если требуется значение из чужого модуля → создаём собственный Enum (копию) и маппим через интеграционный сервис.
* Используем напрямую в сравнении или `match`, без вызова `->value`, когда это возможно.
* При попытке создать Enum из невалидного значения выбрасывается `ValueError`, оборачиваем его в `ValidationException`.

## Примеры

Пример создания Enum:

```php
<?php

declare(strict_types=1);

namespace ProjectName\Common\Module\Chat\Domain\Enum;

enum ChatMessageRoleEnum: int
{
    case system = 1;
    case user = 2;
    case assistant = 3;
    case tool = 4;
}
```

Пример использования Enum в `match`:

```php
<?php

declare(strict_types=1);

namespace ProjectName\Web\Component\Twig\Project;

use ProjectName\Common\Module\Project\Application\Enum\ProjectStatusEnum;
use InvalidArgumentException;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use ProjectName\Web\Component\Twig\Phoenix\Badge;

#[AsTwigComponent(template: 'components/Phoenix/Badge.html.twig')]
final class StatusBadge extends Badge
{
    public function mount(ProjectStatusEnum $status): void
    {
        $this->type = match ($status) {
            ProjectStatusEnum::new => Badge::WARNING,
            ProjectStatusEnum::closed => Badge::SECONDARY,
            ProjectStatusEnum::active => Badge::SUCCESS,
            ProjectStatusEnum::deleted => Badge::DANGER,
            // Инвариант: каждый case enum обязан иметь маппинг; новый case без маппинга — дефект кода компонента.
            // В Presentation допустим непосредственный \InvalidArgumentException (см. exception.md).
            // В web необработанное исключение уходит в обработчик ошибок фреймворка (HTTP 500).
            default => throw new InvalidArgumentException(sprintf('Unknown project status: "%s".', $status->value)),
        };

        $this->text = $status->value;
    }
}
```

Пример обработки исключения `\ValueError`:

```php
<?php

declare(strict_types=1);

use ProjectName\Common\Exception\ValidationException;
use ProjectName\Common\Module\Project\Application\Enum\ProjectStatusEnum;

try {
    $enum = ProjectStatusEnum::from($input);
} catch (\ValueError $e) {
    throw new ValidationException(sprintf('Unknown project status value: %s.', $input), previous: $e);
}
```

## Чек-лист для проведения ревью кода

- [ ] Enum реализован через `enum` (не `const`-хаки).
- [ ] У каждого варианта осмысленное имя.
- [ ] Enum не содержит бизнес-логики, выходящей за рамки значений.
- [ ] Тип `enum` (int/string/без типа) выбран обоснованно.
- [ ] При необходимости реализован `from()` с валидацией.
