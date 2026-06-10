================================================================================
PENDULUM360 API - COMPLETE REQUEST COLLECTION
Base URL: http://localhost/pendulum360_api/public
================================================================================

================================================================================
AUTHENTICATION
================================================================================

--- REGISTER ---
POST http://localhost/pendulum360_api/public/api/auth/register
Content-Type: application/json

{
  "fullname": "Chinedu Okonkwo",
  "email": "chinedu.okonkwo@email.com",
  "password": "SecurePass123!"
}

--- LOGIN ---
POST http://localhost/pendulum360_api/public/api/auth/login
Content-Type: application/json

{
  "email": "admin@pendulum360.com",
  "password": "Admin123!"
}

--- GET CURRENT USER ---
GET http://localhost/pendulum360_api/public/api/auth/me
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...

--- UPDATE PROFILE ---
PUT http://localhost/pendulum360_api/public/api/auth/profile
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
Content-Type: application/json

{
  "fullname": "Chinedu Okonkwo Updated",
  "bio": "Senior journalist covering politics and business in Nigeria."
}


================================================================================
ARTICLES
================================================================================

--- LIST ARTICLES ---
GET http://localhost/pendulum360_api/public/api/articles?page=1&per_page=10&category_id=2&search=election

--- TRENDING ARTICLES ---
GET http://localhost/pendulum360_api/public/api/articles/trending?limit=5

--- BREAKING NEWS ---
GET http://localhost/pendulum360_api/public/api/articles/breaking?limit=5

--- SINGLE ARTICLE ---
GET http://localhost/pendulum360_api/public/api/articles/nigeria-economy-shows-strong-growth-in-q2-2026

--- AUTHOR ARTICLES ---
GET http://localhost/pendulum360_api/public/api/articles/author/1?page=1&per_page=10

--- CREATE ARTICLE ---
POST http://localhost/pendulum360_api/public/api/articles
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
Content-Type: application/json

{
  "title": "Lagos State Launches New Metro Rail Line",
  "content": "The Lagos State Government has officially launched the Blue Line Metro Rail, connecting Marina to Mile 2. This $1.2 billion project is expected to reduce commute times by 70% and serve over 500,000 passengers daily. The rail line features 13 stations with modern facilities including WiFi, air conditioning, and disability access...",
  "excerpt": "Lagos State Government launches Blue Line Metro Rail connecting Marina to Mile 2, serving 500,000 passengers daily.",
  "category_id": 1,
  "featured_image": "pendulum_abc123def.jpg",
  "status": "published",
  "is_featured": 1,
  "is_breaking": 0
}

--- UPDATE ARTICLE ---
PUT http://localhost/pendulum360_api/public/api/articles/15
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
Content-Type: application/json

{
  "title": "Lagos State Launches New Metro Rail Line - Updated",
  "content": "Updated content with more details about the stations and timeline...",
  "status": "published",
  "is_featured": 1
}

--- DELETE ARTICLE ---
DELETE http://localhost/pendulum360_api/public/api/articles/15
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...


================================================================================
COMMENTS
================================================================================

--- GET ARTICLE COMMENTS ---
GET http://localhost/pendulum360_api/public/api/articles/5/comments

--- ADD COMMENT (AUTHENTICATED) ---
POST http://localhost/pendulum360_api/public/api/articles/5/comments
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
Content-Type: application/json

{
  "content": "This is a very insightful article. The analysis on economic growth is spot on!",
  "parent_id": null
}

--- ADD COMMENT (GUEST) ---
POST http://localhost/pendulum360_api/public/api/articles/5/comments
Content-Type: application/json

{
  "name": "Amina Ibrahim",
  "email": "amina.ibrahim@email.com",
  "content": "Great reporting! Would love to see more coverage on rural development.",
  "parent_id": null
}

--- REPLY TO COMMENT ---
POST http://localhost/pendulum360_api/public/api/articles/5/comments
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
Content-Type: application/json

{
  "content": "Thank you for your feedback! We will definitely cover more rural stories.",
  "parent_id": 12
}

--- PENDING COMMENTS (ADMIN) ---
GET http://localhost/pendulum360_api/public/api/comments/pending?page=1&per_page=20
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...

--- APPROVE COMMENT ---
PUT http://localhost/pendulum360_api/public/api/comments/12/approve
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...

--- DELETE COMMENT ---
DELETE http://localhost/pendulum360_api/public/api/comments/12
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...


================================================================================
REACTIONS
================================================================================

--- LIKE ARTICLE ---
POST http://localhost/pendulum360_api/public/api/articles/5/react
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
Content-Type: application/json

{
  "type": "like"
}

--- LOVE ARTICLE ---
POST http://localhost/pendulum360_api/public/api/articles/5/react
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
Content-Type: application/json

{
  "type": "love"
}

--- WOW REACTION ---
POST http://localhost/pendulum360_api/public/api/articles/5/react
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
Content-Type: application/json

{
  "type": "wow"
}

--- SAD REACTION ---
POST http://localhost/pendulum360_api/public/api/articles/5/react
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
Content-Type: application/json

{
  "type": "sad"
}

--- ANGRY REACTION ---
POST http://localhost/pendulum360_api/public/api/articles/5/react
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
Content-Type: application/json

{
  "type": "angry"
}

--- BOOKMARK ARTICLE ---
POST http://localhost/pendulum360_api/public/api/articles/5/react
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
Content-Type: application/json

{
  "type": "bookmark"
}

--- GET REACTION COUNTS ---
GET http://localhost/pendulum360_api/public/api/articles/5/reactions

--- GET USER BOOKMARKS ---
GET http://localhost/pendulum360_api/public/api/user/bookmarks?page=1&per_page=10
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...

--- GET MY REACTIONS ---
GET http://localhost/pendulum360_api/public/api/user/reactions?article_id=5
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...


================================================================================
CATEGORIES
================================================================================

--- LIST CATEGORIES ---
GET http://localhost/pendulum360_api/public/api/categories

--- SINGLE CATEGORY ---
GET http://localhost/pendulum360_api/public/api/categories/politics

--- CREATE CATEGORY ---
POST http://localhost/pendulum360_api/public/api/categories
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
Content-Type: application/json

{
  "name": "Agriculture",
  "description": "News and updates from Nigeria agricultural sector",
  "color": "#228B22",
  "icon": "leaf",
  "sort_order": 11
}

--- UPDATE CATEGORY ---
PUT http://localhost/pendulum360_api/public/api/categories/11
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
Content-Type: application/json

{
  "name": "Agriculture & Farming",
  "description": "Updated description",
  "color": "#006633",
  "is_active": 1
}

--- DELETE CATEGORY ---
DELETE http://localhost/pendulum360_api/public/api/categories/11
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...


================================================================================
UPLOAD
================================================================================

--- UPLOAD IMAGE ---
POST http://localhost/pendulum360_api/public/api/upload/image
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
Content-Type: multipart/form-data

------WebKitFormBoundary7MA4YWxkTrZu0gW
Content-Disposition: form-data; name="image"; filename="article-cover.jpg"
Content-Type: image/jpeg

<< ./article-cover.jpg
------WebKitFormBoundary7MA4YWxkTrZu0gW--

--- CKEditor UPLOAD ---
POST http://localhost/pendulum360_api/public/api/upload/ckeditor
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
Content-Type: multipart/form-data

------WebKitFormBoundary7MA4YWxkTrZu0gW
Content-Disposition: form-data; name="upload"; filename="editor-image.png"
Content-Type: image/png

<< ./editor-image.png
------WebKitFormBoundary7MA4YWxkTrZu0gW--


================================================================================
ADVERTS
================================================================================

--- LIST ALL ADVERTS ---
GET http://localhost/pendulum360_api/public/api/adverts?page=1&per_page=20
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...

--- GET ADVERTS BY POSITION ---
GET http://localhost/pendulum360_api/public/api/adverts/position/header?page=home

--- CREATE ADVERT ---
POST http://localhost/pendulum360_api/public/api/adverts
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
Content-Type: application/json

{
  "title": "GTBank Business Account Promo",
  "type": "banner",
  "position": "header",
  "image_url": "pendulum_advert_001.jpg",
  "link_url": "https://gtbank.com/business",
  "content": "Open a business account today and get free POS terminal!",
  "advertiser_name": "Guaranty Trust Bank",
  "advertiser_email": "marketing@gtbank.com",
  "start_date": "2026-06-01",
  "end_date": "2026-08-31",
  "priority": 5,
  "target_pages": "home,article"
}

--- UPDATE ADVERT ---
PUT http://localhost/pendulum360_api/public/api/adverts/3
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
Content-Type: application/json

{
  "title": "GTBank Business Account Promo - Updated",
  "is_active": 1,
  "priority": 8
}

--- DELETE ADVERT ---
DELETE http://localhost/pendulum360_api/public/api/adverts/3
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...

--- TRACK ADVERT CLICK ---
POST http://localhost/pendulum360_api/public/api/adverts/3/click

--- GET ADVERT STATS ---
GET http://localhost/pendulum360_api/public/api/adverts/3/stats
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...


================================================================================
PODCASTS
================================================================================

--- LIST PODCASTS ---
GET http://localhost/pendulum360_api/public/api/podcasts?page=1&per_page=10&category=News

--- FEATURED PODCASTS ---
GET http://localhost/pendulum360_api/public/api/podcasts/featured?limit=5

--- TRENDING PODCASTS ---
GET http://localhost/pendulum360_api/public/api/podcasts/trending?limit=10

--- PODCAST CATEGORIES ---
GET http://localhost/pendulum360_api/public/api/podcasts/categories

--- SINGLE PODCAST ---
GET http://localhost/pendulum360_api/public/api/podcasts/the-pendulum360-morning-brief-june-2026

--- CREATE PODCAST ---
POST http://localhost/pendulum360_api/public/api/podcasts
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
Content-Type: application/json

{
  "title": "Tech Talk Nigeria: The Rise of Fintech Startups",
  "description": "Exploring how fintech startups are revolutionizing banking in Nigeria. Featuring interviews with Paystack, Flutterwave, and Kuda founders.",
  "cover_image": "pendulum_podcast_001.jpg",
  "audio_url": "https://cdn.pendulum360.com/podcasts/tech-talk-046.mp3",
  "duration": 2700,
  "file_size": 32400000,
  "category": "Technology",
  "tags": "fintech, startups, banking, nigeria",
  "host": "Tunde Bakare",
  "guests": "Shola Akinlade, Olugbenga Agboola, Babs Ogundeyi",
  "transcript": "Full transcript of the episode...",
  "is_featured": 1,
  "is_premium": 0,
  "status": "published"
}

--- UPDATE PODCAST ---
PUT http://localhost/pendulum360_api/public/api/podcasts/5
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
Content-Type: application/json

{
  "title": "Tech Talk Nigeria: The Rise of Fintech Startups - Updated",
  "is_featured": 1,
  "status": "published"
}

--- DELETE PODCAST ---
DELETE http://localhost/pendulum360_api/public/api/podcasts/5
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...

--- TRACK PLAY ---
POST http://localhost/pendulum360_api/public/api/podcasts/5/play

--- TRACK DOWNLOAD ---
POST http://localhost/pendulum360_api/public/api/podcasts/5/download


================================================================================
VIDEOS
================================================================================

--- LIST VIDEOS ---
GET http://localhost/pendulum360_api/public/api/videos?page=1&per_page=12&category=News

--- FEATURED VIDEOS ---
GET http://localhost/pendulum360_api/public/api/videos/featured?limit=5

--- LIVE STREAMS ---
GET http://localhost/pendulum360_api/public/api/videos/live

--- VIDEO CATEGORIES ---
GET http://localhost/pendulum360_api/public/api/videos/categories

--- SINGLE VIDEO ---
GET http://localhost/pendulum360_api/public/api/videos/breaking-presidential-address-on-national-security

--- CREATE VIDEO ---
POST http://localhost/pendulum360_api/public/api/videos
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
Content-Type: application/json

{
  "title": "Exclusive: Interview with Central Bank Governor",
  "description": "In this exclusive interview, the CBN Governor discusses the new monetary policy, naira stability, and plans for digital currency adoption in Nigeria.",
  "thumbnail_url": "pendulum_video_thumb_001.jpg",
  "video_url": "https://www.youtube.com/embed/abc123def456",
  "video_type": "youtube",
  "duration": 1800,
  "category": "Business",
  "tags": "cbn, interview, monetary policy, naira",
  "is_featured": 1,
  "is_live": 0,
  "status": "published"
}

--- UPDATE VIDEO ---
PUT http://localhost/pendulum360_api/public/api/videos/5
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
Content-Type: application/json

{
  "title": "Exclusive: Interview with Central Bank Governor - Updated",
  "is_featured": 1
}

--- DELETE VIDEO ---
DELETE http://localhost/pendulum360_api/public/api/videos/5
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...


================================================================================
EVENTS
================================================================================

--- LIST EVENTS ---
GET http://localhost/pendulum360_api/public/api/events?page=1&per_page=10&type=conference

--- FEATURED EVENTS ---
GET http://localhost/pendulum360_api/public/api/events/featured

--- SINGLE EVENT ---
GET http://localhost/pendulum360_api/public/api/events/nigeria-tech-summit-2026

--- CREATE EVENT ---
POST http://localhost/pendulum360_api/public/api/events
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
Content-Type: application/json

{
  "title": "Nigeria Fintech Week 2026",
  "description": "A week-long celebration of financial technology innovation in Nigeria. Featuring hackathons, keynote speeches, startup pitches, and networking events.",
  "image_url": "pendulum_event_001.jpg",
  "event_type": "business",
  "venue": "Landmark Centre",
  "address": "Water Corporation Road, Victoria Island, Lagos",
  "start_date": "2026-11-15 09:00:00",
  "end_date": "2026-11-20 18:00:00",
  "registration_url": "https://fintechweek.ng/register",
  "ticket_price": 15000.00,
  "capacity": 3000,
  "is_featured": 1
}

--- UPDATE EVENT ---
PUT http://localhost/pendulum360_api/public/api/events/5
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
Content-Type: application/json

{
  "title": "Nigeria Fintech Week 2026 - Updated",
  "ticket_price": 20000.00,
  "capacity": 5000,
  "status": "upcoming"
}

--- DELETE EVENT ---
DELETE http://localhost/pendulum360_api/public/api/events/5
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...

--- REGISTER (AUTHENTICATED) ---
POST http://localhost/pendulum360_api/public/api/events/5/register
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
Content-Type: application/json

{
  "name": "Chinedu Okonkwo",
  "email": "chinedu.okonkwo@email.com",
  "phone": "+2348012345678",
  "ticket_type": "vip",
  "payment_status": "paid"
}

--- REGISTER (GUEST) ---
POST http://localhost/pendulum360_api/public/api/events/5/register
Content-Type: application/json

{
  "name": "Amina Ibrahim",
  "email": "amina.ibrahim@email.com",
  "phone": "+2348098765432",
  "ticket_type": "general"
}


================================================================================
NEWSLETTER
================================================================================

--- SUBSCRIBE ---
POST http://localhost/pendulum360_api/public/api/newsletter/subscribe
Content-Type: application/json

{
  "email": "subscriber@email.com",
  "name": "John Doe",
  "preferences": "daily,breaking"
}

--- UNSUBSCRIBE ---
POST http://localhost/pendulum360_api/public/api/newsletter/unsubscribe
Content-Type: application/json

{
  "email": "subscriber@email.com"
}

--- VERIFY EMAIL ---
GET http://localhost/pendulum360_api/public/api/newsletter/verify/abc123def456789

--- SUBSCRIBER STATS (ADMIN) ---
GET http://localhost/pendulum360_api/public/api/newsletter/stats
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...

--- LIST SUBSCRIBERS (ADMIN) ---
GET http://localhost/pendulum360_api/public/api/newsletter/subscribers?limit=50
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...

--- EXPORT CSV (ADMIN) ---
GET http://localhost/pendulum360_api/public/api/newsletter/export
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...


================================================================================
NOTIFICATIONS
================================================================================

--- GET NOTIFICATIONS ---
GET http://localhost/pendulum360_api/public/api/notifications?unread=0
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...

--- UNREAD COUNT ---
GET http://localhost/pendulum360_api/public/api/notifications/unread-count
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...

--- MARK AS READ ---
PUT http://localhost/pendulum360_api/public/api/notifications/15/read
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...

--- MARK ALL READ ---
PUT http://localhost/pendulum360_api/public/api/notifications/read-all
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...

--- DELETE NOTIFICATION ---
DELETE http://localhost/pendulum360_api/public/api/notifications/15
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...


================================================================================
NEWS IMPORT
================================================================================

--- IMPORT NIGERIA NEWS ---
GET http://localhost/pendulum360_api/public/api/news/import/nigeria
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...

--- IMPORT WORLD NEWS ---
GET http://localhost/pendulum360_api/public/api/news/import/world
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...


================================================================================
SAMPLE RESPONSES
================================================================================

--- SUCCESS (Article Created) ---
HTTP/1.1 201 Created
Content-Type: application/json

{
  "status": "success",
  "message": "Article created successfully",
  "data": {
    "article_id": 25,
    "slug": "lagos-state-launches-new-metro-rail-line"
  }
}

--- PAGINATED ---
HTTP/1.1 200 OK
Content-Type: application/json

{
  "status": "success",
  "message": "Data retrieved",
  "data": {
    "items": [],
    "pagination": {
      "total": 150,
      "per_page": 10,
      "current_page": 1,
      "total_pages": 15,
      "has_next": true,
      "has_prev": false
    }
  }
}

--- ERROR (Validation) ---
HTTP/1.1 422 Unprocessable Entity
Content-Type: application/json

{
  "status": "error",
  "message": "Validation failed",
  "errors": {
    "email": ["Email must be a valid email address"],
    "password": ["Password must be at least 6 characters"]
  }
}

--- ERROR (Unauthorized) ---
HTTP/1.1 401 Unauthorized
Content-Type: application/json

{
  "status": "error",
  "message": "Authorization token required"
}

--- ERROR (Permission Denied) ---
HTTP/1.1 403 Forbidden
Content-Type: application/json

{
  "status": "error",
  "message": "Permission denied: create_article required"
}

--- ERROR (Not Found) ---
HTTP/1.1 404 Not Found
Content-Type: application/json

{
  "status": "error",
  "message": "Article not found"
}


================================================================================
DEFAULT TEST ACCOUNTS
================================================================================

Super Admin:
  Email: admin@pendulum360.com
  Password: Admin123!

Editor:
  Email: editor@pendulum360.com
  Password: Editor123!

Journalist:
  Email: journalist@pendulum360.com
  Password: Journalist123!

Subscriber:
  Email: subscriber@pendulum360.com
  Password: Subscriber123!


================================================================================
END OF FILE
================================================================================