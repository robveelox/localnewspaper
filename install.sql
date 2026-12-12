CREATE TABLE IF NOT EXISTS admins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(80) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  slug VARCHAR(120) NOT NULL UNIQUE,
  description VARCHAR(255) DEFAULT NULL,
  sort_order INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS articles (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_id INT UNSIGNED DEFAULT NULL,
  title VARCHAR(220) NOT NULL,
  slug VARCHAR(240) NOT NULL UNIQUE,
  summary VARCHAR(400) NOT NULL,
  body MEDIUMTEXT NOT NULL,
  image VARCHAR(255) DEFAULT NULL,
  image_alt VARCHAR(220) DEFAULT NULL,
  status ENUM('draft','published') NOT NULL DEFAULT 'draft',
  seo_title VARCHAR(220) DEFAULT NULL,
  seo_description VARCHAR(320) DEFAULT NULL,
  published_at DATETIME DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_published (status, published_at),
  INDEX idx_category (category_id),
  CONSTRAINT fk_article_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS story_submissions (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  subject VARCHAR(220) NOT NULL,
  message TEXT NOT NULL,
  status ENUM('new','reviewed','archived') NOT NULL DEFAULT 'new',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO categories (name, slug, description, sort_order) VALUES
('Local News','local-news','The latest news and developments from across Eastbourne.',1),
('Community','community','People, groups, charities and initiatives making a difference.',2),
('What’s On','whats-on','Events, activities and things happening in Eastbourne.',6);
-- Eastbourne Updates: events calendar
-- Run once against the existing Eastbourne Updates database.
CREATE TABLE IF NOT EXISTS events (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(220) NOT NULL,
  slug VARCHAR(240) NOT NULL UNIQUE,
  event_type VARCHAR(80) DEFAULT NULL,
  event_date DATE NOT NULL,
  start_time TIME DEFAULT NULL,
  end_time TIME DEFAULT NULL,
  venue VARCHAR(180) NOT NULL,
  location VARCHAR(220) DEFAULT NULL,
  description TEXT NOT NULL,
  entry_info VARCHAR(220) DEFAULT NULL,
  extra_info TEXT DEFAULT NULL,
  booking_url VARCHAR(500) DEFAULT NULL,
  organizer VARCHAR(180) DEFAULT NULL,
  status ENUM('draft','published','cancelled') NOT NULL DEFAULT 'draft',
  is_demo TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_events_date_status (event_date, status),
  INDEX idx_events_demo (is_demo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Clearly marked demonstration listings. INSERT IGNORE makes this seed safe to run again.
INSERT IGNORE INTO events
(title, slug, event_type, event_date, start_time, end_time, venue, location, description, entry_info, extra_info, organizer, status, is_demo)
VALUES
('Eastbourne Farmers’ Market','demo-eastbourne-farmers-market','Market',DATE_ADD(CURDATE(), INTERVAL 0 DAY),'10:00:00','14:00:00','The Enterprise Centre','Eastbourne','A demonstration listing for a local market featuring independent traders, produce and handmade goods.','Free entry','DEMO EVENT — fictional example only. Not a confirmed event.','Eastbourne Updates demo','published',1),
('Christmas Lights & Carols','demo-christmas-lights-carols','Community',DATE_ADD(CURDATE(), INTERVAL 0 DAY),'18:30:00',NULL,'Grove Road','Eastbourne','A demonstration listing for a seasonal community gathering with music and lights.','Free','DEMO EVENT — fictional example only. Not a confirmed event.','Eastbourne Updates demo','published',1),
('Sunday Seafront Walk','demo-sunday-seafront-walk','Outdoors',DATE_ADD(CURDATE(), INTERVAL 1 DAY),'11:00:00','12:30:00','Wish Tower','Eastbourne seafront','A sample guided walk along the seafront with time to enjoy the views.','Free','DEMO EVENT — fictional example only. Not a confirmed event.','Eastbourne Updates demo','published',1),
('Local History Talk: Eastbourne Through the Years','demo-local-history-talk','Talk',DATE_ADD(CURDATE(), INTERVAL 2 DAY),'19:00:00',NULL,'The Beacon Centre','Eastbourne','A sample evening talk exploring the town’s changing streets, landmarks and local stories.','£5 suggested donation','DEMO EVENT — fictional example only. Not a confirmed event.','Eastbourne Updates demo','published',1),
('Community Choir Winter Concert','demo-community-choir-concert','Music',DATE_ADD(CURDATE(), INTERVAL 4 DAY),'17:30:00','19:00:00','All Saints’ Church','Eastbourne','A demonstration seasonal performance featuring familiar songs and local voices.','£8 / concessions','DEMO EVENT — fictional example only. Not a confirmed event.','Eastbourne Updates demo','published',1),
('Charity Coffee Morning','demo-charity-coffee-morning','Fundraiser',DATE_ADD(CURDATE(), INTERVAL 5 DAY),'09:00:00','11:30:00','The Fishermen’s Club','Eastbourne','A sample coffee morning with cakes and a friendly community get-together.','Donations welcome','DEMO EVENT — fictional example only. Not a confirmed event.','Eastbourne Updates demo','published',1),
('Live Comedy Night','demo-live-comedy-night','Live',DATE_ADD(CURDATE(), INTERVAL 5 DAY),'19:30:00',NULL,'The Lamb Inn','Eastbourne','A sample evening of live stand-up comedy in a local venue.','From £10','DEMO EVENT — fictional example only. Not a confirmed event.','Eastbourne Updates demo','published',1),
('Family Craft Workshop','demo-family-craft-workshop','Family',DATE_ADD(CURDATE(), INTERVAL 6 DAY),'10:30:00','12:00:00','Eastbourne Library','Eastbourne','A creative sample drop-in session for families with a hands-on activity.','Free','DEMO EVENT — fictional example only. Not a confirmed event.','Eastbourne Updates demo','published',1),
('Independent Makers’ Fair','demo-independent-makers-fair','Market',DATE_ADD(CURDATE(), INTERVAL 10 DAY),'10:00:00','16:00:00','The Welcome Building','Eastbourne','A sample fair celebrating independent makers, artists and small local businesses.','Free entry','DEMO EVENT — fictional example only. Not a confirmed event.','Eastbourne Updates demo','published',1),
('Eastbourne Open Mic Night','demo-eastbourne-open-mic','Live',DATE_ADD(CURDATE(), INTERVAL 15 DAY),'19:00:00',NULL,'The Dolphin','Eastbourne','An illustrative evening of music, spoken word and local performance.','Free entry','DEMO EVENT — fictional example only. Not a confirmed event.','Eastbourne Updates demo','published',1),
('Family Beach Clean','demo-family-beach-clean','Community',DATE_ADD(CURDATE(), INTERVAL 22 DAY),'11:00:00','13:00:00','Western Lawns','Eastbourne','A future example volunteer event bringing people together to care for the coastline.','Free','DEMO EVENT — fictional example only. Not a confirmed event.','Eastbourne Updates demo','published',1),
('Local Photography Exhibition','demo-local-photography-exhibition','Arts',DATE_ADD(CURDATE(), INTERVAL 29 DAY),'18:00:00','20:00:00','Towner Eastbourne','Eastbourne','A sample exhibition evening showcasing photography inspired by Eastbourne and the surrounding area.','Check venue','DEMO EVENT — fictional example only. Not a confirmed event.','Eastbourne Updates demo','published',1);
