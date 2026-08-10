# Nepali Calendar

**Open-source Nepali calendar engine for PHP and Laravel**

Built by **Roshan Dhungana** 🇳🇵

A developer-friendly Nepali (Bikram Sambat) calendar package that provides accurate **AD ⇄ BS conversion**, Nepali date formatting, holidays, festivals, and important Nepali observances through a simple API.

---

## Why I built this

As a Nepali Laravel developer, I wanted a package that feels as complete as a Nepali calendar app while remaining transparent, lightweight, and fully open source. Existing libraries usually stop at date conversion; this project aims to provide the broader Nepali calendar ecosystem for web and mobile developers.

---

## Features

### Core calendar

* AD → BS conversion
* BS → AD conversion
* Accurate month-length dataset
* Immutable `NepaliDate` value object

### Nepali formatting

* Nepali Unicode digits (२०८३)
* English digits (2083)
* Nepali month names
* Nepali weekday names
* English transliteration (Shrawan, Bhadra, etc.)

### Holidays & festivals

* National holidays
* Major festivals (Dashain, Tihar, Teej, Holi, Shivaratri, Buddha Jayanti, etc.)
* Important observances (Constitution Day, Democracy Day, Martyrs’ Day, etc.)
* Holiday metadata (name, type, description)

### Laravel integration

* Blade directive `@bs()`
* Global helper `nepali_date()`
* Eloquent cast (planned)
* Validation rule (planned)

### Open data

All datasets are stored as JSON/PHP arrays in the repository and can be reviewed, corrected, and improved by the community.

---

## Installation

```bash
composer require roshandhungana/nepali-calendar
```

---

## Quick start

```php
use Roshan\NepaliCalendar\NepaliDate;

$date = NepaliDate::fromAd(2026, 8, 10);

echo $date->toBs(); // 2083-04-26
```

---

## Formatting

```php
$date->format('Y-m-d');        // 2083-04-26
$date->format('j F Y');        // २६ श्रावण २०८३
$date->format('l, j F Y');     // सोमबार, २६ श्रावण २०८३
$date->format('en', 'j F Y');  // 26 Shrawan 2083
```

---

## Holidays

```php
$holiday = NepaliDate::fromBs(2083, 1, 1)->holiday();

echo $holiday->name; // Nepali New Year
```

---

## Laravel example

```blade
@bs($reservation->created_at)
```

---

## Supported range

**1970 AD – 2100 AD** (initial release)

---

## Roadmap

### v1.0

* Conversion engine
* Formatting
* Holidays
* Laravel helper

### v1.1

* Festivals
* Carbon-like API
* Eloquent cast

### v1.2

* TypeScript export
* REST helper package

### v2.0

* Flutter/Dart package
* iCal export
* Reminder utilities

---

## Contributing

Calendar corrections and additional holiday data are especially welcome.

```bash
git clone https://github.com/your-username/nepali-calendar.git
cd nepali-calendar
composer install
composer test
```

---

## License

MIT License

---

## Author

**Roshan Dhungana**
Laravel Developer · Kathmandu, Nepal
