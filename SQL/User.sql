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
  ('Frieren: Beyond Journey''s End', 'Adventure, Fantasy', 'Kanehito Yamada', 'An elf mage reflects on life, memory, and human connection after defeating the Demon King. Because elves live for centuries while humans age quickly, she sets out on a quiet, emotional journey to understand the companions she once traveled with.', 'Anime/frieren.jpg'),
  ('Attack on Titan', 'Action, Dark Fantasy', 'Hajime Isayama', 'Humanity fights for survival behind giant walls against man-eating Titans. When a massive Titan breaches their outer wall, Eren Yeager and his friends join the military to uncover the dark truth behind the Titans and the outside world.', 'Anime/aot.jpg'),
  ('Fullmetal Alchemist: Brotherhood', 'Action, Adventure, Fantasy', 'Hiromu Arakawa', 'Two brothers search for the Philosopher''s Stone to restore their bodies after a failed alchemy ritual. Edward and Alphonse Elric travel across a sprawling nation while uncovering a deep government conspiracy.', 'Anime/fmab.jpg'),
  ('Steins;Gate', 'Sci-Fi, Thriller', '5pb. / Nitroplus', 'An eccentric self-proclaimed mad scientist accidentally discovers time travel via text messages. What starts as playful experiments in Akihabara spirals into a tense race against fate and a shadowy organization.', 'Anime/steinsgate.jpg'),
  ('Vinland Saga', 'Action, Adventure, Historical', 'Makoto Yukimura', 'A young Viking warrior seeks revenge before discovering the true meaning of peace. Thorfinn grows up amid brutal raids and war until hardship forces him to question violence and build a land without slavery.', 'Anime/vinlandsaga.jpg'),
  ('Demon Slayer: Kimetsu no Yaiba', 'Action, Supernatural', 'Koyoharu Gotouge', 'A kind-hearted boy becomes a demon slayer to turn his sister back into a human. Tanjiro Kamado trains relentlessly and battles dangerous demons alongside fellow corps members in Taisho-era Japan.', 'Anime/demonslayer.jpg'),
  ('Jujutsu Kaisen', 'Action, Supernatural', 'Gege Akutami', 'A high schooler swallows a cursed object and joins sorcerers battling curses. Yuji Itadori gets pulled into the secret world of jujutsu sorcery as he tries to collect the remaining fingers of a powerful curse.', 'Anime/jjk.jpg'),
  ('Death Note', 'Mystery, Psychological, Thriller', 'Tsugumi Ohba', 'A high school genius finds a supernatural notebook that kills anyone whose name is written in it. Light Yagami tries to reshape the world as its god while matching wits with the elusive detective L.', 'Anime/deathnote.jpg'),
  ('Cowboy Bebop', 'Action, Sci-Fi, Space Western', 'Hajime Yatate', 'Bounty hunters travel through space aboard the Bebop while confronting their pasts. Spike Spiegel, Jet Black, Faye Valentine, Ed, and Ein take odd jobs across the solar system with jazz, action, and melancholy.', 'Anime/cowboybebop.jpg'),
  ('Spirited Away', 'Adventure, Fantasy, Supernatural', 'Hayao Miyazaki', 'A young girl enters a spirit world and must work at a bathhouse to free her transformed parents. Chihiro grows from a hesitant kid into someone brave and resourceful in a surreal realm of spirits and magic.', 'Anime/spiritedaway.jpg'),
  ('Mob Psycho 100', 'Action, Comedy, Supernatural', 'ONE', 'An emotionally repressed esper tries to live a normal life while holding back immense psychic power. Shigeo "Mob" Kageyama just wants to fit in and get stronger emotionally while working for a con-artist spirit medium.', 'Anime/mobpsycho100.jpg'),
  ('Kaguya-sama: Love Is War', 'Comedy, Romance', 'Aka Akasaka', 'Two proud student council geniuses wage psychological mind games to force the other to confess love first. Kaguya Shinomiya and Miyuki Shirogane overthink every interaction rather than simply admitting their feelings.', 'Anime/kaguyasama.jpg'),
  ('Haikyuu!!', 'Comedy, Sports', 'Haruichi Furudate', 'An undersized high schooler with leaping ability strives to reach the volleyball nationals. Shoyo Hinata teams up with his former rival Tobio Kageyama to turn Karasuno High''s volleyball team into contenders again.', 'Anime/haikyuu.jpg'),
  ('Monster', 'Drama, Mystery, Thriller', 'Naoki Urasawa', 'A neurosurgeon tracks down a former patient who grew into a manipulative serial killer. Dr. Kenzo Tenma travels across post-Cold War Europe trying to stop Johan Liebert and take responsibility for saving his life.', 'Anime/monster.jpg'),
  ('Spy x Family', 'Action, Comedy, Slice of Life', 'Tatsuya Endo', 'A spy, an assassin, and a telepath form a fake family to keep peace between rival nations. Twilight, Yor, and Anya hide big secrets from each other while navigating school interviews, missions, and everyday life.', 'Anime/spyxfamily.jpg'),
  ('Bocchi the Rock!', 'Comedy, Music, Slice of Life', 'Aki Hamaji', 'An anxious guitar prodigy joins a struggling band and slowly finds her voice. Hitori Gotoh spends years practicing guitar alone in her closet before stepping onto real stages with Kessoku Band.', 'Anime/bocchi.jpg'),
  ('Hunter x Hunter', 'Action, Adventure, Fantasy', 'Yoshihiro Togashi', 'A young boy embarks on a perilous journey to become a Hunter and find his missing father. Gon Freecss befriends Leorio, Kurapika, and Killua as they face deadly exams, Nen abilities, and high-stakes arcs.', 'Anime/hxh.jpg'),
  ('Chainsaw Man', 'Action, Dark Fantasy', 'Tatsuki Fujimoto', 'An impoverished young man merges with his pet devil to become a chainsaw-wielding devil hunter. Denji fights terrifying devils for Public Safety in exchange for basic living comforts and a shot at a normal life.', 'Anime/chainsawman.jpg'),
  ('Violet Evergarden', 'Drama, Fantasy', 'Kana Akatsuki', 'A former child soldier works as a letter writer to understand the meaning of love. As an Auto Memories Doll, Violet puts clients'' deepest emotions into words while healing from her own war experiences.', 'Anime/violetevergarden.jpg'),
  ('Cyberpunk: Edgerunners', 'Action, Sci-Fi', 'CD Projekt Red / Trigger', 'A street kid tries to survive in a technology- and body-modification-obsessed city by becoming an edgerunner. David Martinez gets pulled into Night City''s mercenary underworld where cyberware and ambition come at a steep price.', 'Anime/edgerunners.jpg');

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