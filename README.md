# mattjack.cloud

Personal portfolio site for Matt Jack — exploring quantitative trading, market data, and game theory.

**Live:** [mattjack.cloud](https://mattjack.cloud)

## Structure

```
/
├── index.php          # Homepage — portfolio & project showcase
├── game/              # The Trading Floor — options trading simulator
├── guide/             # The SIG Crash Course — interview prep guide
├── photos/            # Private photo library (password protected)
└── api/               # Leaderboard API for the game
```

## Projects

### The Trading Floor
An options trading simulator built for SIG interview prep. Players manage a portfolio across 10 rounds reacting to market conditions, volatility shifts, and breaking news events. Features a global leaderboard backed by MySQL.

- **Stack:** Vanilla JS, PHP, MySQL

### The SIG Crash Course
A comprehensive written guide covering options theory, the Greeks, game theory, EV-based decision making, probability puzzles, and what SIG actually looks for in candidates.

- **Stack:** Static HTML/CSS

### Photo Library
A private, password-protected photo gallery with upload, thumbnail generation, and image enhancement support.

- **Stack:** PHP, MySQL, ImageMagick

## Setup

### Requirements
- PHP 8.3+ with FPM
- MySQL 8+
- Nginx
- ImageMagick (for photo enhancement)

### Game database

```sql
CREATE DATABASE trading_floor;
CREATE USER 'trader'@'localhost' IDENTIFIED BY 'your_password';
GRANT ALL ON trading_floor.* TO 'trader'@'localhost';
```

### Photo library database

```sql
CREATE DATABASE photo_library;
CREATE USER 'photolibrary'@'localhost' IDENTIFIED BY 'your_password';
GRANT ALL ON photo_library.* TO 'photolibrary'@'localhost';
```

Then run `photos/setup.sql` to create the schema.

### Config files

```bash
cp api/db.example.php api/db.php
cp photos/config.example.php photos/config.php
# Edit both files with your credentials
```

### Nginx

The site runs behind Nginx with Certbot SSL. See `nginx.conf` for the server block config.
