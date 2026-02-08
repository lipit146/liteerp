# TaskBoard Extension for LiteERP

A Trello-like Kanban board that allows creating lists, task cards, and comments.

## Features

- Default lists (To Do, Doing, Done)
- Create, update, and move task cards
- Comment on cards with user attribution
- Bootstrap endpoint to seed default board and lists

## Installation

TaskBoard lives under app/extensions and follows LiteERP’s extension architecture.

Run migrations if needed:
```bash
php artisan migrate
```

## API Endpoints

- GET /api/task-board/boards — List boards
- GET /api/task-board/boards/{id}/lists — List lists of a board
- GET /api/task-board/lists/{id}/cards — List cards of a list
- POST /api/task-board/cards — Create card
- PUT /api/task-board/cards/{id} — Update card
- POST /api/task-board/cards/{id}/comments — Create comment
- GET /api/task-board/cards/{id}/comments — List comments
- POST /api/task-board/bootstrap — Seed default board and lists

## Frontend

React components are auto-loaded via autoload; API calls live in `Resources/js/services/taskBoardService.js`.

## Localization

Translations are provided in `lang/{en,vi,ja}/messages.php`. ServiceProvider registers the namespace `TaskBoard`.

## Notes

- Authentication reads via Sanctum guard when available, with fallback to default guard.
- Follows LiteERP conventions: ServiceProvider, Routes, Views, Hooks, Lang, Services.
