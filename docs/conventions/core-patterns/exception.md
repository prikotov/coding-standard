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
    * в `@throws` phpDoc также указываем интерфейсы, кроме узкого случая валидации внешнего ввода CLI, где
      допустим `@throws \InvalidArgumentException`.
* Не перехватываем базовые PHP-исключения (`\Throwable`, `\RuntimeException`, `\InvalidArgumentException`). Единственное
  исключение — `\InvalidArgumentException` при валидации внешнего ввода на границе CLI по правилам ниже.

### Исключение для валидации внешнего ввода CLI

На границе CLI допустимо бросать непосредственно `\InvalidArgumentException` (сам класс
`\InvalidArgumentException`, без подкласса/интерфейса) при ошибках внешнего ввода команды:

* аргумент или опция некорректны: отсутствует обязательное значение; нарушен формат идентификатора, неверный тип или
  недопустимый диапазон;
* файл, путь или идентификатор которого передан опцией/аргументом, не найден однозначно или не читается;
* содержимое такого файла некорректно: отсутствует обязательное поле; нарушен формат значения, неверный тип или
  недопустимый диапазон.

Такое исключение разрешено только в Presentation-команде и её Presentation-сервисе разбора входа **до** вызова
Application. **Presentation-сервис разбора входа** — сервис Presentation-слоя, который команда вызывает исключительно
для разрешения, чтения, разбора и валидации её внешнего ввода: аргументов, опций и содержимого указанных ими файлов.
Он не выполняет сценарий использования и не содержит бизнес-логику.

Перехватывать этот `\InvalidArgumentException` разрешено только Presentation-команде. Она показывает сообщение через
`SymfonyStyle` и возвращает код ошибки команды — `Command::FAILURE` либо специализированный код, определённый командой
(enum кодов завершения). Presentation-сервис разбора входа это исключение не перехватывает и результат команды не
формирует. Перехват ограничивают блоком разбора и валидации внешнего ввода: он не должен охватывать вызов Application.
Передавать `\InvalidArgumentException` в Domain/Application или использовать его для внутренних инвариантов запрещено —
там действуют общие правила проектных исключений и их интерфейсов. Подробнее и пример — в
[Console Command](../layers/presentation/console-command.md).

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

## Интерфейсы исключений

Каждое проектное исключение реализует интерфейс (`*Interface`). В `catch` и `@throws` указывают интерфейс, а не класс — так код зависит от категории ошибки, а не от реализации (см. «Общие правила»). Непосредственный `\InvalidArgumentException` без проектного интерфейса допустим только в описанном выше случае валидации внешнего ввода CLI.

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

* Общие исключения:

  ```
  {ProjectName}\Common\Exception\{Category}\{ExceptionName}Exception
  ```
* Частные исключения располагаются в своём модуле, в соответствующем слое:

  ```
  {ProjectName}\Common\Module\{ModuleName}\Domain\Exception\{ExceptionName}Exception
  ```
* Название исключения должно явно отражать причину ошибки.

## Как используем

* В каждом слое:
    * внешние исключения перехватываются и заменяются на свои;
    * наружу выбрасываются только исключения слоя или общие (`ProjectName\Common\Exception`).
* В `catch` блоках используем интерфейсы, кроме узкого случая валидации внешнего ввода CLI.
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
- [ ] В Presentation-слое исключения преобразуются в HTTP-ответы либо в сообщение и код завершения CLI-команды.
- [ ] Непосредственный `\InvalidArgumentException` бросается и перехватывается только для валидации внешнего ввода CLI до вызова Application; блок перехвата не охватывает вызов Application.
