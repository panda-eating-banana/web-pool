# Database

MySQL 8, schema in [`db/init.sql`](../db/init.sql). One row per group member in `users`; each list table (`experiences`, `educations`, `skills`) has many rows per user. The `experience_skills` join table (bonus) records which skills were used in each experience.

```mermaid
erDiagram
    users {
        int id PK
        varchar firstname
        varchar lastname
        varchar email
        varchar phone
        varchar picture
    }
    experiences {
        int id PK
        int user_id FK
        varchar name
        varchar description
        date startdate
        date enddate
    }
    educations {
        int id PK
        int user_id FK
        varchar name
        varchar description
        date startdate
        date enddate
    }
    skills {
        int id PK
        int user_id FK
        varchar name
        varchar level
        varchar category
    }
    experience_skills {
        int experience_id PK
        int skill_id PK
    }

    users       ||--o{ experiences       : has
    users       ||--o{ educations        : has
    users       ||--o{ skills            : has
    experiences ||--o{ experience_skills : ""
    skills      ||--o{ experience_skills : ""
```

## Notes

- `experience_skills` has a **composite primary key** `(experience_id, skill_id)`; both columns are also foreign keys (Mermaid only renders one key marker per column).
- All foreign keys cascade on delete: removing a user deletes their experiences/educations/skills; removing an experience or skill cleans up its rows in `experience_skills`.
- `enddate` is nullable — used for ongoing entries (rendered as "Present" in view mode).
- `skills.level` is free-text; the UI restricts it to `beginner` / `proficient` / `expert`.
- `skills.category` (bonus) is `technical` / `non-technical` / `language`, defaulting to `technical`.
- All tables use `utf8mb4` so accented characters (`Durães`, `Lycée`) round-trip cleanly.
