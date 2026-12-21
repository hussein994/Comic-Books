Développement d'un site web permettant aux utilisateurs de lire des descriptions de différentes bandes dessinées. Utilisation de PHP, HTML, CSS et JavaScript pour créer une expérience utilisateur interactive et engageante. 

## Run locally

```bash
php scripts/create_user.php <username>   # creates a login; the password is hashed with password_hash()
php -S localhost:8000
```

## Security notes

- Passwords are stored as bcrypt hashes (`password_hash` / `password_verify`), never in plain text.
- Login is checked again on the server (`logPage_exetract.php`), and the session ID is regenerated after login.
- All database queries use prepared statements, and the comic id is cast to an integer.
- The user database (`dblog.sqlite`) is created locally and is not committed.
