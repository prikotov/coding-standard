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
    * в `@throws` phpDoc также указываем интерфейсы; отступление — Presentation-слой:
      там допустим `@throws \InvalidArgumentException` (правила ниже).
* Не перехватываем базовые PHP-исключения (`\Throwable`, `\RuntimeException`, `\InvalidArgumentException`).
  Отступление одно — валидация внешнего ввода на границе CLI: там `\InvalidArgumentException` перехватывает
  команда (Presentation, правила ниже). В web Presentation перехват не выполняет — необработанное исключение
  уходит в обработчик ошибок фреймворка.

### Непосредственный `\InvalidArgumentException` в Presentation-слое

* Область: весь Presentation-слой — CLI-команды и их сервисы разбора входа, контроллеры, Twig-компоненты
  и расширения, формы, voter'ы, прочие сервисы Presentation. Допустимы броски и при валидации внешнего
  ввода, и при нарушении внутренних инвариантов Presentation (например, новый case enum без маппинга
  в компоненте). Решение владельца 2026-12-14 — осознанное расширение прежнего правила границы CLI.
* Бросок: сам класс `\InvalidArgumentException`, без подкласса и интерфейса. Отступление действует только
  для этого класса; остальные базовые PHP-исключения (`\RuntimeException`, `\LogicException`, `\Throwable`
  и т.д.) голое бросать нельзя — действует общее правило «реализация + интерфейс».
* Перехват: на весь Presentation-слой не распространяется. В CLI — по правилам частного случая ниже
  (ловит только команда). В web Presentation не перехватывает: необработанное исключение уходит
  в обработчик ошибок фреймворка (`ExceptionSubscriber`) и становится HTTP 500 — сигнал дефекта кода.
  Вне CLI-случая перехват базовых PHP-исключений в Presentation запрещён (маскировка дефектов,
  перехват библиотечных исключений).
* `@throws`: в Presentation-слое допустим `@throws \InvalidArgumentException` (сам класс);
  в остальных слоях — только интерфейсы.
* Границы: Domain/Application/Infrastructure — общее правило «реализация + интерфейс» без изменений.
  Запрет прямого `\InvalidArgumentException` для Value Object ([Value Object](value-object.md)) сохраняется
  и имеет приоритет над настоящим разрешением, в каком бы слое VO ни находился.
* Для ошибок клиентских данных в web канонический выбор — проектная категория `ValidationException`
  (HTTP 4xx); настоящее разрешение не рекомендует заменять проектные категории базовым исключением.

### Валидация внешнего ввода на границе CLI

* Область: некорректный внешний ввод команды — аргументы, опции и указанные ими файлы (не найден однозначно, не
  читается, некорректное содержимое).
* Бросок: сам класс `\InvalidArgumentException`, без подкласса и интерфейса — только в консольной (CLI) команде или её
  Presentation-сервисе разбора входа (сервис Presentation-слоя для разбора/валидации ввода команды, без
  бизнес-логики), до вызова Application.
* Перехват: только командой — `catch` вокруг блока разбора/валидации ввода, не охватывает вызов Application; сервис
  не перехватывает и результат команды не формирует.
* Результат: сообщение через `SymfonyStyle` и `Command::FAILURE` либо код из enum кодов завершения команды.
* Запрет: Domain/Application/Infrastructure — действует общее правило «реализация + интерфейс».
  Внутренние инварианты Presentation — бросок допустим по общему разрешению Presentation-слоя
  (раздел выше); дисциплина перехвата и результата настоящего подраздела относится к валидации
  внешнего ввода. Пример — в [Console Command](../layers/presentation/console-command.md).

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

Каждое проектное исключение реализует интерфейс (`*Interface`). В `catch` и `@throws` указывают интерфейс, а не класс — так код зависит от категории ошибки, а не от реализации (см. «Общие правила»). Непосредственный `\InvalidArgumentException` без проектного интерфейса допустим в Presentation-слое (раздел выше); в остальных слоях — только через проектное исключение с интерфейсом.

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
* В `catch` блоках используем интерфейсы; отступление — перехват `\InvalidArgumentException` CLI-командой при валидации внешнего ввода на границе CLI.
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
- [ ] Непосредственный `\InvalidArgumentException` брошен только кодом Presentation-слоя (включая внутренние инварианты Presentation); в Domain/Application/Infrastructure и в VO — проектное исключение с интерфейсом.
- [ ] `\InvalidArgumentException` перехвачен только CLI-командой — вокруг блока разбора/валидации ввода, без вызова Application в `catch`; в web перехвата нет — исключение уходит в обработчик ошибок фреймворка.
