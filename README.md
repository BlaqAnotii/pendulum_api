# Pendulum360 API

Project structure scaffold.
# PENDULUM360 API

Premium News Platform Backend API - Pure PHP, No Composer Required.

## Setup Instructions

### 1. Database Setup
- Open phpMyAdmin
- Create database `pendulum360`
- Import `database/schema.sql`

### 2. Configuration
- Edit `config/Config.php` with your database credentials
- Update `JWT_SECRET` for production
- Add News API keys if using news import

### 3. File Permissions
Ensure these folders are writable:
- `storage/uploads/`
- `storage/logs/`

### 4. Apache Configuration
Point your domain to the `public/` folder.

### 5. API Base URL

## API Endpoints

### Authentication
| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | /api/auth/register | Register new user |
| POST | /api/auth/login | Login |
| GET | /api/auth/me | Get current user |
| PUT | /api/auth/profile | Update profile |

### Articles
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | /api/articles | List articles (paginated) |
| GET | /api/articles/trending | Trending articles |
| GET | /api/articles/breaking | Breaking news |
| GET | /api/articles/{slug} | Single article |
| GET | /api/articles/author/{id} | Author's articles |
| POST | /api/articles | Create article |
| PUT | /api/articles/{id} | Update article |
| DELETE | /api/articles/{id} | Delete article |

### Comments
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | /api/articles/{id}/comments | Get article comments |
| POST | /api/articles/{id}/comments | Add comment |
| GET | /api/comments/pending | Pending comments (admin) |
| PUT | /api/comments/{id}/approve | Approve comment |
| DELETE | /api/comments/{id} | Delete comment |

### Reactions
| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | /api/articles/{id}/react | Toggle reaction (like/love/wow/sad/angry/bookmark) |
| GET | /api/articles/{id}/reactions | Get reaction counts |
| GET | /api/user/bookmarks | Get user bookmarks |
| GET | /api/user/reactions | Get user reactions |

### Categories
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | /api/categories | List categories |
| GET | /api/categories/{slug} | Single category |
| POST | /api/categories | Create category |
| PUT | /api/categories/{id} | Update category |
| DELETE | /api/categories/{id} | Delete category |

### Upload
| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | /api/upload/image | Upload image |
| POST | /api/upload/ckeditor | CKEditor upload |

### Adverts
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | /api/adverts | List all adverts (admin) |
| GET | /api/adverts/position/{position} | Get active adverts by position |
| POST | /api/adverts | Create advert |
| PUT | /api/adverts/{id} | Update advert |
| DELETE | /api/adverts/{id} | Delete advert |
| POST | /api/adverts/{id}/click | Track click |
| GET | /api/adverts/{id}/stats | Get stats |

### Podcasts
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | /api/podcasts | List podcasts |
| GET | /api/podcasts/featured | Featured podcasts |
| GET | /api/podcasts/trending | Trending podcasts |
| GET | /api/podcasts/categories | Podcast categories |
| GET | /api/podcasts/{slug} | Single podcast |
| POST | /api/podcasts | Create podcast |
| PUT | /api/podcasts/{id} | Update podcast |
| DELETE | /api/podcasts/{id} | Delete podcast |
| POST | /api/podcasts/{id}/play | Track play |
| POST | /api/podcasts/{id}/download | Track download |

### Videos
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | /api/videos | List videos |
| GET | /api/videos/featured | Featured videos |
| GET | /api/videos/live | Live streams |
| GET | /api/videos/categories | Video categories |
| GET | /api/videos/{slug} | Single video |
| POST | /api/videos | Create video |
| PUT | /api/videos/{id} | Update video |
| DELETE | /api/videos/{id} | Delete video |

### Events
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | /api/events | List upcoming events |
| GET | /api/events/featured | Featured events |
| GET | /api/events/{slug} | Single event |
| POST | /api/events | Create event |
| PUT | /api/events/{id} | Update event |
| DELETE | /api/events/{id} | Delete event |
| POST | /api/events/{id}/register | Register for event |

### Newsletter
| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | /api/newsletter/subscribe | Subscribe |
| POST | /api/newsletter/unsubscribe | Unsubscribe |
| GET | /api/newsletter/verify/{token} | Verify email |
| GET | /api/newsletter/stats | Subscriber stats (admin) |
| GET | /api/newsletter/subscribers | List subscribers (admin) |
| GET | /api/newsletter/export | Export CSV (admin) |

### Notifications
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | /api/notifications | Get notifications |
| GET | /api/notifications/unread-count | Unread count |
| PUT | /api/notifications/{id}/read | Mark as read |
| PUT | /api/notifications/read-all | Mark all read |
| DELETE | /api/notifications/{id} | Delete notification |

### News Import
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | /api/news/import/nigeria | Import Nigeria news |
| GET | /api/news/import/world | Import world news |

## Default Admin
- Email: `admin@pendulum360.com`
- Password: `Admin123!`

## User Roles
- `super_admin` - Full access
- `editor` - Create, edit, publish, delete articles
- `journalist` - Create and edit own articles
- `subscriber` - Read only

## Query Parameters
Articles list supports:
- `?page=1` - Page number
- `?per_page=10` - Items per page
- `?category_id=1` - Filter by category
- `?search=keyword` - Search articles
- `?featured=1` - Featured articles only
- `?breaking=1` - Breaking news only

## Response Format
```json
{
  "status": "success",
  "message": "Operation successful",
  "data": { ... }
}

{
  "status": "error",
  "message": "Error description",
  "errors": { ... }
}