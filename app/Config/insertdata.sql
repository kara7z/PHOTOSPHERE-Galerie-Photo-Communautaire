-- =========================
-- INSERT DATA
-- =========================

INSERT INTO `user` (username, email, password, bio, pic_url, role)
VALUES
('john_doe','john@example.com','$2y$10$hash1','Landscape photographer','https://images.unsplash.com/photo-1502685104226-ee32379fefbe','basic'),
('sara_ali','sara@example.com','$2y$10$hash2','Street photographer','https://images.unsplash.com/photo-1524504388940-b1c1722653e1','premium'),
('mike_ph','mike@example.com','$2y$10$hash3','Wildlife lover','https://images.unsplash.com/photo-1500648767791-00dcc994a43e','basic'),
('amina_k','amina@example.com','$2y$10$hash4','Portrait artist','https://images.unsplash.com/photo-1534528741775-53994a69daeb','basic'),
('youssef_m','youssef@example.com','$2y$10$hash5','Urban explorer','https://images.unsplash.com/photo-1544005313-94ddf0286df2','premium'),
('lina_s','lina@example.com','$2y$10$hash6','Minimal photography','https://images.unsplash.com/photo-1517841905240-472988babdf9','basic'),
('omar_ph','omar@example.com','$2y$10$hash7','Travel photographer','https://images.unsplash.com/photo-1527980965255-d3b416303d12','premium'),
('fatima_z','fatima@example.com','$2y$10$hash8','Nature shots','https://images.unsplash.com/photo-1529626455594-4ff0802cfb7e','basic'),
('adam_r','adam@example.com','$2y$10$hash9','Drone photography','https://images.unsplash.com/photo-1506794778202-cad84cf45f1d','premium'),
('nora_b','nora@example.com','$2y$10$hash10','Night photography','https://images.unsplash.com/photo-1520813792240-56fc4a3765a7','basic');

INSERT INTO `post` (title, description, img_url, pic_url, user_id, status, img_size, img_width, img_height)
VALUES
('Mountain Sunrise','Sunrise over the mountains','https://images.unsplash.com/photo-1501785888041-af3ef285b470','https://images.unsplash.com/photo-1501785888041-af3ef285b470',1,'published',2100000,4000,3000),
('City Night','City lights at night','https://images.unsplash.com/photo-1499346030926-9a72daac6c63','https://images.unsplash.com/photo-1499346030926-9a72daac6c63',2,'published',1800000,3840,2160),
('Wild Fox','Fox in the wild','https://images.unsplash.com/photo-1474511320723-9a56873867b5','https://images.unsplash.com/photo-1474511320723-9a56873867b5',3,'published',1600000,3000,2000),
('Studio Portrait','Portrait with soft light','https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d','https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d',4,'published',1500000,2800,3500),
('Old City Streets','Historic urban street','https://images.unsplash.com/photo-1500530855697-b586d89ba3ee','https://images.unsplash.com/photo-1500530855697-b586d89ba3ee',5,'published',1700000,3500,2300),
('Minimal White','Minimal white setup','https://images.unsplash.com/photo-1495567720989-cebdbdd97913','https://images.unsplash.com/photo-1495567720989-cebdbdd97913',6,'published',1200000,2500,2500),
('Desert Road','Road in the desert','https://images.unsplash.com/photo-1500534314209-a25ddb2bd429','https://images.unsplash.com/photo-1500534314209-a25ddb2bd429',7,'published',2000000,4000,2667),
('Green Forest','Deep forest shot','https://images.unsplash.com/photo-1441974231531-c6227db76b6e','https://images.unsplash.com/photo-1441974231531-c6227db76b6e',8,'published',1900000,3600,2400),
('Drone City','City from above','https://images.unsplash.com/photo-1500534623283-312aade485b7','https://images.unsplash.com/photo-1500534623283-312aade485b7',9,'published',2300000,4200,2800),
('Night Street','Lonely night street','https://images.unsplash.com/photo-1504384308090-c894fdcc538d','https://images.unsplash.com/photo-1504384308090-c894fdcc538d',10,'published',1750000,3000,2000),
('Snow Mountains','Snowy peaks','https://images.unsplash.com/photo-1482192596544-9eb780fc7f66','https://images.unsplash.com/photo-1482192596544-9eb780fc7f66',1,'published',2200000,4200,3000),
('Golden Hour','Golden hour portrait','https://images.unsplash.com/photo-1529626455594-4ff0802cfb7e','https://images.unsplash.com/photo-1529626455594-4ff0802cfb7e',4,'published',1600000,3000,4000);

INSERT INTO `tag` (tag_name, usage_count)
VALUES
('nature',5),
('city',4),
('night',3),
('portrait',3),
('travel',2),
('minimal',1),
('wildlife',1),
('drone',1);

INSERT INTO post_tag (post_id, tag_name)
VALUES
(1,'nature'),(1,'travel'),
(2,'city'),(2,'night'),
(3,'wildlife'),
(4,'portrait'),
(5,'city'),
(6,'minimal'),
(7,'travel'),
(8,'nature'),
(9,'drone'),(9,'city'),
(10,'night'),
(11,'nature'),
(12,'portrait');

INSERT INTO `comment` (content, user_id)
VALUES
('Amazing shot!',2),
('Love the colors',3),
('This is beautiful',4),
('Great composition',5),
('Stunning photo!',6),
('Wow 😍',7),
('Perfect lighting',8),
('Incredible view',9),
('Nice capture',10),
('Very inspiring',1);

INSERT INTO `likePost` (user_id, post_id)
VALUES
(1,2),(1,3),(1,4),
(2,1),(2,5),(2,6),
(3,1),(3,7),
(4,2),(4,8),
(5,3),(5,9),
(6,4),(6,10),
(7,5),(7,11),
(8,6),(8,12),
(9,7),(9,1),
(10,8),(10,2);

INSERT INTO `album` (title, description, user_id, pic_count, pic_url, status, is_private)
VALUES
('Nature Album','Best nature photos',1,4,'https://images.unsplash.com/photo-1441974231531-c6227db76b6e','public',0),
('City Life','Urban exploration',2,4,'https://images.unsplash.com/photo-1499346030926-9a72daac6c63','public',0),
('Portraits','People and emotions',4,3,'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d','public',0);

INSERT INTO `album_photo` (album_id, photo_id)
VALUES
(1,1),(1,8),(1,11),
(2,2),(2,5),(2,9),
(3,4),(3,12);