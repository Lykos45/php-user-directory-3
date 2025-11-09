# PHP User Directory – Create and Read Records

This project is for the **Create and Read Records** assignment in the PHP Programming course.

## Structure (simplified MVC)

- `register.php` – entry point that routes to the registration controller
- `profile.php` – entry point that displays a single user profile
- `controllers/UserController.php` – handles form display, validation, insert, redirect, and profile display
- `models/UserModel.php` – PDO-based model with `createUser()` and `getUserById()` using prepared statements
- `db_connect.php` – reusable PDO connection script
- `views/register.php` – registration form (uses Bootstrap and partials)
- `views/profile.php` – profile display (uses Bootstrap table)
- `views/partials/header.php` / `views/partials/footer.php` – shared layout partials

## Database

You must create a `users` table in your MySQL database (via phpMyAdmin) similar to:

```sql
CREATE TABLE IF NOT EXISTS users (
  id INT(11) NOT NULL AUTO_INCREMENT,
  username VARCHAR(75) NOT NULL,
  password VARCHAR(255) NOT NULL,
  PRIMARY KEY (id)
);
```

## AI Assistance

Parts of this project (structure, boilerplate, and some wording) were assisted by an AI tool (ChatGPT).  
All code has been reviewed, adapted, and tested by me before submission.

The HTML `<head>` includes:

```html
<meta name="description" content="This page includes content assisted by AI tools.">
```
