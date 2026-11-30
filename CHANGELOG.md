# Changelog

История релизов до v0.35.0 — в [GitHub Releases](https://github.com/prikotov/coding-standard/releases).

## v0.36.0 — 2026-11-30

[Сравнение v0.35.1...v0.36.0](https://github.com/prikotov/coding-standard/compare/v0.35.1...v0.36.0)

`coding-standard-init`: новый флаг `--no-config` — блок записи `.coding-standard.php` пропускается целиком (в том числе вместе с `--force`); документы-конвенции обновляются штатно. Проекты с кастомизированной конфигурацией обновляют документацию командой `--force --no-config` без риска потери проектных настроек. Обратная совместимость: без флага поведение прежнее. Покрыто автотестом `tests/Init/CodingStandardInitNoConfigTest.php`.

## v0.35.1 — 2026-11-29

[Сравнение v0.35.0...v0.35.1](https://github.com/prikotov/coding-standard/compare/v0.35.0...v0.35.1)

Конвенция «Объект-Значение»: инварианты VO обеспечиваются при каждом публичном способе создания независимо от источника данных; при недопустимых данных выбрасывается готовое проектное исключение (`DomainException`), прямое `InvalidArgumentException` запрещено; правила доменной валидации не распространяются на Embeddable VO. Изменена только документация, проверки не затронуты.

## v0.35.0 — 2026-11-25

[Сравнение v0.34.2...v0.35.0](https://github.com/prikotov/coding-standard/compare/v0.34.2...v0.35.0)

Изоляция Embeddable VO слоем `DomainEmbeddable` и замкнутый каталог типов Domain в Deptrac; приватные свойства VO и классификация их типов по namespace в PHPCS.

Несовместимое изменение (версия 0.x): проверки VO и `make deptrac` в проектах-потребителях начнут сообщать ранее скрытые нарушения.
