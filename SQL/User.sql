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
  Rating      REAL,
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

INSERT INTO Anime (Title, Genre, Author, Rating, Description, ImageURL) VALUES
  ('Frieren: Beyond Journey''s End', 'Adventure, Fantasy', 'Kanehito Yamada', 4.5, 'An elf mage reflects on life, memory, and human connection after defeating the Demon King.', 'Anime/frieren.jpg'),
  ('Attack on Titan', 'Action, Dark Fantasy', 'Hajime Isayama', 4.0, 'Humanity fights for survival behind giant walls against man-eating Titans.', 'Anime/aot.jpg'),
  ('Fullmetal Alchemist: Brotherhood', 'Action, Adventure, Fantasy', 'Hiromu Arakawa', 4.7, 'Two brothers search for the Philosopher''s Stone to restore their bodies after a failed alchemy ritual.', 'Anime/fmab.jpg'),
  ('Steins;Gate', 'Sci-Fi, Thriller', '5pb. / Nitroplus', 3.0, 'An eccentric self-proclaimed mad scientist accidentally discovers time travel via text messages.', 'Anime/steinsgate.jpg'),
  ('Vinland Saga', 'Action, Adventure, Historical', 'Makoto Yukimura', 4.3, 'A young Viking warrior seeks revenge before discovering the true meaning of peace.', 'Anime/vinlandsaga.jpg'),
  ('Demon Slayer: Kimetsu no Yaiba', 'Action, Supernatural', 'Koyoharu Gotouge', 2.7, 'A kind-hearted boy becomes a demon slayer to turn his sister back into a human.', 'Anime/demonslayer.jpg'),
  ('Jujutsu Kaisen', 'Action, Supernatural', 'Gege Akutami', 3.0, 'A high schooler swallows a cursed object and joins sorcerers battling curses.', 'Anime/jjk.jpg'),
  ('Death Note', 'Mystery, Psychological, Thriller', 'Tsugumi Ohba', 4.0, 'A high school genius finds a supernatural notebook that kills anyone whose name is written in it.', 'Anime/deathnote.jpg'),
  ('Cowboy Bebop', 'Action, Sci-Fi, Space Western', 'Hajime Yatate', 2.3, 'Bounty hunters travel through space aboard the Bebop while confronting their pasts.', 'Anime/cowboybebop.jpg'),
  ('Spirited Away', 'Adventure, Fantasy, Supernatural', 'Hayao Miyazaki', 4.7, 'A young girl enters a spirit world and must work at a bathhouse to free her transformed parents.', 'Anime/spiritedaway.jpg'),
  ('Mob Psycho 100', 'Action, Comedy, Supernatural', 'ONE', 3.7, 'An emotionally repressed esper tries to live a normal life while holding back immense psychic power.', 'Anime/mobpsycho100.jpg'),
  ('Kaguya-sama: Love Is War', 'Comedy, Romance', 'Aka Akasaka', 3.0, 'Two proud student council geniuses wage psychological mind games to force the other to confess love first.', 'Anime/kaguyasama.jpg'),
  ('Haikyuu!!', 'Comedy, Sports', 'Haruichi Furudate', 1.7, 'An undersized high schooler with leaping ability strives to reach the volleyball nationals.', 'Anime/haikyuu.jpg'),
  ('Monster', 'Drama, Mystery, Thriller', 'Naoki Urasawa', 2.7, 'A neurosurgeon tracks down a former patient who grew into a manipulative serial killer.', 'Anime/monster.jpg'),
  ('Spy x Family', 'Action, Comedy, Slice of Life', 'Tatsuya Endo', 2.7, 'A spy, an assassin, and a telepath form a fake family to keep peace between rival nations.', 'Anime/spyxfamily.jpg'),
  ('Bocchi the Rock!', 'Comedy, Music, Slice of Life', 'Aki Hamaji', 3.7, 'An anxious guitar prodigy joins a struggling band and slowly finds her voice.', 'Anime/bocchi.jpg'),
  ('Hunter x Hunter', 'Action, Adventure, Fantasy', 'Yoshihiro Togashi', 4.8, 'A young boy embarks on a perilous journey to become a Hunter and find his missing father.', 'Anime/hxh.jpg'),
  ('Chainsaw Man', 'Action, Dark Fantasy', 'Tatsuki Fujimoto', 2.0, 'An impoverished young man merges with his pet devil to become a chainsaw-wielding devil hunter.', 'Anime/chainsawman.jpg'),
  ('Violet Evergarden', 'Drama, Fantasy', 'Kana Akatsuki', 3.0, 'A former child soldier works as a letter writer to understand the meaning of love.', 'Anime/violetevergarden.jpg'),
  ('Cyberpunk: Edgerunners', 'Action, Sci-Fi', 'CD Projekt Red / Trigger', 4.3, 'A street kid tries to survive in a technology- and body-modification-obsessed city by becoming an edgerunner.', 'Anime/edgerunners.jpg');

INSERT INTO Liked_List (user_id, AnimeID) VALUES
  (1, 1),  (1, 10), (1, 12), (1, 16),
  (2, 2),  (2, 3),  (2, 7),  (2, 13),
  (3, 1),  (3, 4),  (3, 8),  (3, 15),
  (4, 5),  (4, 9),  (4, 11), (4, 14),
  (5, 17), (5, 18), (5, 19), (5, 20),
  (2, 1),  (4, 1),  (5, 1),
  (3, 10), (5, 10),
  (1, 17), (2, 17), (3, 17), (4, 17),
  (3, 7),  (5, 7),
  (1, 8),  (4, 8),
  (1, 3);