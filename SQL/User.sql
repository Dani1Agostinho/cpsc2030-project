PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS Users (
  user_id   INTEGER PRIMARY KEY AUTOINCREMENT,
  Full_Name TEXT NOT NULL,
  Username  TEXT NOT NULL UNIQUE,
  Email     TEXT NOT NULL UNIQUE,
  Password  TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS Anime (
  AnimeID     INTEGER PRIMARY KEY AUTOINCREMENT,
  Title       TEXT NOT NULL,
  Genre       TEXT,
  Author      TEXT,
  Description TEXT,
  ImageURL    TEXT
);

CREATE TABLE IF NOT EXISTS Liked_List (
  user_id INTEGER NOT NULL,
  AnimeID INTEGER NOT NULL,
  PRIMARY KEY (user_id, AnimeID),
  FOREIGN KEY (user_id) REFERENCES Users(user_id) ON DELETE CASCADE,
  FOREIGN KEY (AnimeID) REFERENCES Anime(AnimeID) ON DELETE CASCADE
);
INSERT INTO Users (Full_Name, Username, Email, Password) VALUES
  ('Maya Lin', 'mayalin', 'maya.lin@example.com', 'hashed_pw_maya_01'),
  ('Liam Patel', 'liampatel', 'liam.patel@example.com', 'hashed_pw_liam_02'),
  ('Chloe Tremblay', 'chloet', 'chloe.tremblay@example.com', 'hashed_pw_chloe_03'),
  ('Kenji Sato', 'kenjisato', 'kenji.sato@example.com', 'hashed_pw_kenji_04'),
  ('Elena Vance', 'elenavance', 'elena.vance@example.com', 'hashed_pw_elena_05');

INSERT INTO Anime (Title, Genre, Author, Description, ImageURL) VALUES
  ('Stormcaller', 'Fantasy, Action', 'Mina Aoyagi', 'A quiet student discovers she can pull lightning out of the clouds, and the academy that trains storm mages wants her for its front line. Between rival classmates and a sky that keeps growing darker, she has to decide who the storm is really for.', 'Anime/aahihi-ai-generated-8176907.jpg'),
  ('The Dragon Below', 'Adventure, Fantasy', 'Haruto Kimizuka', 'A village child befriends a pale dragon that has slept under the mountain for a thousand winters. When hunters arrive, the two must cross a frozen kingdom to find the place where dragons were meant to rest.', 'Anime/danielefalamesca-dragon-7967117.jpg'),
  ('The Azure Archivist', 'Fantasy, Mystery', 'Sora Nishikawa', 'In a library city ruled by robed scholars, one archivist guards a door nobody remembers opening. Each book she restores rewrites a little of the city, and not everyone wants the missing pages found.', 'Anime/dgsstudios-ai-generated-8404158.png'),
  ('Static Hearts', 'Sci-Fi, Drama', 'Rei Takanashi', 'A repair-shop girl rebuilds an old computer and starts receiving messages from someone who says they live ten years in the future. Every reply she sends changes the people around her, for better and for worse.', 'Anime/vilkasss-ai-generated-9346863.jpg'),
  ('Frostbound Valley', 'Adventure, Historical', 'Daichi Morimoto', 'A young hunter in a snowed-in valley follows a trail of red thread that leads far beyond the forest. The deeper he goes, the more he learns about the war that emptied his home.', 'Anime/u_5f6qkwzupj-winter-scene-10583378.png'),
  ('The Iron Oni', 'Action, Supernatural', 'Kazuki Hoshino', 'A samurai cursed with a horned iron mask hunts the spirits that forged it. Each fallen spirit frees a memory, and he starts to wonder whether the mask is protecting him or consuming him.', 'Anime/raniramli-ai-generated-8499583.png'),
  ('Bone Hood', 'Action, Dark Fantasy', 'Yuna Fujisawa', 'A girl in a red hood collects the skulls of monsters that preyed on her town. When she meets the thing that taught the monsters to hunt, she has to choose between revenge and the people she has left.', 'Anime/asketch-demon-6203297.jpg'),
  ('Red Room Confessions', 'Mystery, Psychological', 'Ayame Kuroiwa', 'A late-night radio host invites listeners to call in with their darkest secrets. When one caller describes a crime that has not happened yet, she has until dawn to work out who is lying.', 'Anime/kiberstalker-woman-8725575.jpg'),
  ('The Quiet Informant', 'Mystery, Thriller', 'Ren Sakurai', 'A soft-spoken fixer in a green jacket trades secrets between rival districts and never takes a side. His careful neutrality starts to crack when a client asks for the one favor he cannot refuse.', 'Anime/frank_rietsch-ai-generated-8982528.jpg'),
  ('Cloudwalk Summer', 'Adventure, Slice of Life', 'Hinata Ogawa', 'During one long summer holiday, a girl with a backpack finds a staircase that climbs into pink clouds. Every step up takes her to a small floating town with a problem only a visitor could solve.', 'Anime/merryjoeblog-ai-generated-7691654.jpg'),
  ('Little Seraph', 'Fantasy, Comedy', 'Tomoe Ishikawa', 'A pale boy with tiny wings moves into an ordinary apartment block, insisting he is only there to learn how to be normal. His neighbors quickly discover that miracles and everyday chores do not mix.', 'Anime/12433791-boy-9010985.png'),
  ('Mirror Lake', 'Romance, Drama', 'Sakura Matsuda', 'Two friends meet every sunset at the edge of a still lake, each hoping the other will speak first. As graduation approaches, the quiet between them gets harder to ignore.', 'Anime/thanh_nguyen_slq-girl-7877422.jpg'),
  ('Last Train to Summer', 'Slice of Life, Drama', 'Kenta Arai', 'A boy rides the last countryside train back to the town he left as a child. Over one bright season on the tracks and fields, he reconnects with the friends and the version of himself he left behind.', 'Anime/glowgens-ai-generated-8331633.png'),
  ('Midnight Rooftops', 'Drama, Psychological', 'Noa Hayashida', 'A teenager who cannot sleep climbs onto the rooftops of a sprawling city every night under the same pale moon. She slowly meets the other night owls who live above the streets and the secrets they keep.', 'Anime/artmethodlab-lofi-8340329.jpg'),
  ('The Lantern Tree', 'Fantasy, Family', 'Emi Tachibana', 'A small child follows glowing lights into the forest and finds a tree that grows lanterns instead of leaves. Each lantern holds a lost memory, and the child must return them before the lights go out.', 'Anime/pixellabs-clouds-8992041.jpg'),
  ('Wings of Blue', 'Music, Slice of Life', 'Mio Katsuragi', 'A shy singer with blue hair is followed everywhere by a flock of white birds that only appear when she sings. Joining a school choir for the first time, she learns to share her voice with other people.', 'Anime/andsproject-girl-8880144.svg'),
  ('Falling Upward', 'Adventure, Fantasy', 'Itsuki Nagase', 'A girl slips off the edge of her world and falls toward a moon that keeps getting closer instead of farther. Along the way she meets other travelers who fell before her and have built a life in the sky.', 'Anime/andsproject-girl-8435329_1920.png'),
  ('Blood Moon Drifter', 'Action, Dark Fantasy', 'Ryota Kurosawa', 'A lone swordsman wades through a flooded plain beneath a red moon, hunting the warlord who burned his clan. Every duel he wins costs him a little more of who he used to be.', 'Anime/elg21-anime-10027371.jpg'),
  ('Butterfly Letters', 'Drama, Fantasy', 'Haruka Mizuno', 'A young woman writes letters for people who cannot find the words, and blue butterflies carry each one to its reader. When a letter comes back unanswered, she sets out to find out why.', 'Anime/cr-ai-tive-ai-generated-8201925.png'),
  ('Neon Circuit', 'Action, Sci-Fi', 'Jun Shiratori', 'A pink-haired courier with illegal cyberware runs packages through a neon city that never sleeps. One delivery hides a secret that every gang and corporation in town wants, and she has one night to get it across.', 'Anime/sabrinabelle-ai-generated-8402016.jpg');

INSERT INTO Liked_List (user_id, AnimeID) VALUES
  (1, 1),  (1, 10), (1, 12), (1, 16),
  (2, 2),  (2, 3),  (2, 7),  (2, 13),
  (3, 1),  (3, 4),  (3, 8),  (3, 15),
  * (4, 5),  (4, 9),  (4, 11), (4, 14),
  (5, 17), (5, 18), (5, 19), (5, 20),
  (2, 1),  (4, 1),  (5, 1),
  (3, 10), (5, 10),
  (1, 17), (2, 17), (3, 17), (4, 17),
  (3, 7),  (5, 7),
  (1, 8),  (4, 8),
  (1, 3);