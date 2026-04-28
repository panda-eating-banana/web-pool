# Web Pool — Fullstack Resume

Single-page resume site built with **PHP + MySQL + JavaScript**, packaged with **Docker Compose**.

## Stack
- **Frontend**: vanilla JS, responsive CSS, anchored menu, animations
- **Backend**: PHP 8.2 on Apache, PDO with prepared statements
- **Database**: MySQL 8 (official image), data persisted in a Docker volume

## Run

```sh
docker compose up --build
```

Then open http://localhost:8080.

The MySQL container auto-loads `db/init.sql` on first start, which creates the four required tables (`users`, `experiences`, `educations`, `skills`) and seeds a sample user with `id = 1`.

## Routes

| URL | Purpose |
|---|---|
| `/` | List of users with View / Edit links |
| `/view.php?user_id=1` | Read-only resume, sections collapse/expand |
| `/edit.php?user_id=1` | Editable resume — add / update / delete per section |
| `/api/?resource=...` | JSON CRUD endpoint used by `edit.php` |

## Project layout

```
.
├── Dockerfile              # PHP-Apache image
├── docker-compose.yml      # web + db services, network, volume
├── db/
│   └── init.sql            # Schema + seed data
└── src/
    ├── index.php           # User picker
    ├── view.php            # View route
    ├── edit.php            # Edit route
    ├── api/
    │   └── index.php       # CRUD endpoint
    ├── includes/
    │   └── db.php          # PDO helper
    └── assets/
        ├── css/style.css
        └── js/{view,edit}.js
```

## Notes
- All DB writes go through prepared statements.
- The `db_data` named volume keeps your data across restarts. Wipe it with `docker compose down -v` if you want a fresh DB.
- The web container mounts `./src` so PHP changes are picked up without rebuilding.

## Bonus implemented
- Sticky profile section on wide desktop (`.sticky-profile`, ≥1024px)
- Timeline view for experience and education
- Native `<input type="date">` calendar pickers
- Radio buttons for skill levels (beginner / proficient / expert)
- `<datalist>` of common skill suggestions on the skill name input
- Skill levels rendered as colored pills in view mode
- Skill **category** field (`technical` / `non-technical` / `language`) — view mode renders three subgroups
- **`experience_skills` join table** — pick which skills were used in each experience; tags rendered next to each experience on the view page
