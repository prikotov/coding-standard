---
package: prikotov/coding-standard
name: Exception
type: rule
description: Правила проектирования и использования исключений
---

# Исключение (Exception)

**Исключение (Exception)** — часть интерфейса класса, модуля и архитектурного слоя. Оно сигнализирует о невозможности
продолжения работы и позволяет отделить корректные сценарии выполнения от ошибочных.

## Общие правила

* Исключение **является частью публичного интерфейса** класса, модуля и слоя.
* При оборачивании одного исключения в другое всегда передавать `previous`. Это сохраняет полный `trace` для логов.
* ❗ Классы одного слоя **не могут выбрасывать исключения других слоёв или библиотек**. Их нужно изолировать и
  оборачивать.
* Исключение кидается, если продолжение нормальной работы невозможно.
* По умолчанию тексты исключений не предназначены для показа пользователю (только для логирования). Исключение делается
  только для ошибок валидации.
* При перехвате:
    * *выбрасываем реализацию, ловим интерфейс* — в `catch` указываем интерфейсы (`DomainExceptionInterface`,
      `ValidationExceptionInterface` и т.д.).
    * в `@throws` phpDoc также указываем интерфейсы; отступление для Presentation — ниже.
* Не перехватываем базовые PHP-исключения (`\Throwable`, `\RuntimeException`, `\InvalidArgumentException`);
  единственное отступление по перехвату — валидация внешнего ввода на границе CLI (ниже).

### Непосредственный `\InvalidArgumentException` в Presentation-слое

* Область: весь Presentation-слой — например, CLI-команды и их сервисы разбора входа, контроллеры,
  Twig-компоненты и расширения, формы, voter'ы.
* Основания броска: валидация внешнего ввода и нарушение внутренних инвариантов Presentation —
  например, новый case enum без маппинга в компоненте.
* Бросок: только сам класс `\InvalidArgumentException` — без подкласса и без интерфейса.
* Перехват: разрешение броска на перехват не распространяется — ловит только CLI-команда
  (см. пункт о CLI ниже); вне CLI-случая перехват запрещён.
* В web перехвата нет: исключение доходит до обработчика ошибок фреймворка (`ExceptionSubscriber`)
  и становится HTTP 500 — сигнал дефекта кода.
* `@throws`: в Presentation допустим `@throws \InvalidArgumentException` (сам класс); в остальных слоях — только интерфейсы.
* Валидация внешнего ввода на границе CLI:
    * Область: некорректный внешний ввод команды — аргументы, опции и указанные ими файлы (не найден однозначно,
      не читается, некорректное содержимое).
    * Бросок: в консольной (CLI) команде или в её сервисе разбора входа (Presentation-сервис без бизнес-логики) —
      до вызова Application.
    * Перехват: только командой — `catch` вокруг блока разбора/валидации ввода; вызов Application в `catch`
      не попадает, сервис не перехватывает и результат команды не формирует.
    * Результат: сообщение через `SymfonyStyle` и `Command::FAILURE` либо код из enum кодов завершения команды.
    * Граница: перехват и результат выше — только для внешнего ввода. При нарушении внутренних инвариантов
      Presentation — бросок по общему разрешению слоя, без `catch` и кодов завершения.
      Пример — [Console Command](../layers/presentation/console-command.md).

## Категории

### Ошибки по вине клиента (Client Errors)

* Преобразуются в **HTTP-коды `4xx`** на слое Presentation.
* Используются в слоях: Application, Domain.

#### `ValidationException`

Клиент передал некорректные данные.
*Пример*: не указан получатель при отправке электронного письма.

#### `NotFoundException`

Клиент запросил несуществующие данные.
*Пример*: запрос статуса по несуществующему идентификатору.

#### `ConflictException`
Конфликт состояния ресурса.
*Пример*: пользователь с таким адресом электронной почты уже существует.

#### `AccessDeniedException`
Ошибка доступа в случае если ограничение продиктовано бизнес-правилами.
*Пример*: доступ к объекту запрещён текущему пользователю.

### Ошибки выполнения (Runtime Errors)

* Преобразуются в **HTTP-коды `5xx`**.
* Фреймворк по умолчанию выдаёт `500 Internal Server Error`.
* Ловить в контроллерах имеет смысл, если нужно уточнить сообщение (например, *Gateway Error*).

#### `InfrastructureException`

Ошибки окружения или внешних сервисов.
*Примеры*: `Redis` недоступен, интеграционный API вернул неожиданный ответ.

#### `ConfigurationException`

Неверные или отсутствующие параметры в конфигурации.

#### `DomainException`

Неожиданный бизнес-кейс.
*Пример*: попытка заправить бензином электромобиль.

* `DomainException` — имя категории ошибки (нарушение бизнес-инварианта / неожиданный бизнес-кейс), а не указание на Domain-слой.
* Общий класс `ProjectName\Common\Exception\DomainException` доступен во всех слоях, включая Presentation; бросок из Presentation не создаёт зависимости от Domain-слоя модуля.
* Пояснение относится к примерам Domain-слоя; примеры StatusBadge используют непосредственный `\InvalidArgumentException` (см. раздел «Непосредственный `\InvalidArgumentException` в Presentation-слое»).

## Интерфейсы исключений

Каждое проектное исключение реализует интерфейс (`*Interface`). В `catch` и `@throws` указывают интерфейс, а не класс — так код зависит от категории ошибки, а не от реализации (см. «Общие правила»); отступление — непосредственный `\InvalidArgumentException` в Presentation (раздел выше).

| Исключение | Интерфейс |
|------------|-----------|
| `ValidationException` | `ValidationExceptionInterface` |
| `NotFoundException` | `NotFoundExceptionInterface` |
| `ConflictException` | `ConflictExceptionInterface` |
| `AccessDeniedException` | `AccessDeniedExceptionInterface` |
| `InfrastructureException` | `InfrastructureExceptionInterface` |
| `ConfigurationException` | `ConfigurationExceptionInterface` |
| `DomainException` | `DomainExceptionInterface` |

## Зависимости

* Исключения сторонних библиотек перехватываются **сразу**.
* Далее они либо обрабатываются, либо маппятся в свои исключения.
* Новое исключение должно содержать предыдущее (`previous`).

## Расположение

* Общие классы и интерфейсы категорий (`DomainException`, `ValidationExceptionInterface` и т.п.) лежат непосредственно в `{ProjectName}\Common\Exception` — без подкаталога категории.
* Именованные общие исключения размещаются по шаблону:

  ```
  {ProjectName}\Common\Exception\{Category}\{ExceptionName}Exception
  ```
* Новое исключение создавайте, только когда готовые не подходят.
* Частные исключения располагаются в своём модуле, в соответствующем слое:

  ```
  {ProjectName}\Common\Module\{ModuleName}\Domain\Exception\{ExceptionName}Exception
  ```
* Название исключения должно явно отражать причину ошибки.

## Как используем

* В каждом слое внешние исключения перехватываются и заменяются на свои; наружу — только исключения слоя
  или общие (`ProjectName\Common\Exception`).
* На Presentation-слое исключения маппятся в HTTP-ошибки (4xx/5xx) либо в сообщение и код завершения CLI-команды.

## Пример

```php
<?php

declare(strict_types=1);

namespace ProjectName\Common\Module\User\Domain\Exception;

use ProjectName\Common\Exception\ValidationExceptionInterface;

final class WrongPhoneFormatException extends \InvalidArgumentException implements ValidationExceptionInterface
{
    public function __construct(string $phone, \Throwable $previous = null)
    {
        parent::__construct(sprintf('Wrong phone format: %s', $phone), 0, $previous);
    }
}
```

Перехват:

```php
try {
    $handler->handle($dto);
} catch (ValidationExceptionInterface $exception) {
    throw new BadRequestHttpException($exception->getMessage(), $exception);
} catch (InfrastructureExceptionInterface $exception) {
    throw new ServerErrorHttpException('Gateway Error', $exception);
}
```

## Чек-лист для проведения ревью кода

- [ ] Исключение относится к правильной категории (Domain/Application/Infrastructure/Presentation).
- [ ] Имя исключения заканчивается на `Exception`.
- [ ] Исключение не используется для управления потоком выполнения.
- [ ] Сообщение исключения информативно и не содержит секретов.
- [ ] На Presentation-слое исключения маппятся в HTTP-ошибки (4xx/5xx) либо в сообщение и код завершения CLI-команды.
- [ ] Непосредственный `\InvalidArgumentException`: бросок — только в Presentation-слое; перехват — только CLI-командой, в web перехвата нет.
