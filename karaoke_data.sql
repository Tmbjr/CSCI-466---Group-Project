/*****************************************************************************
CSCI 466-1                     GROUP PROJECT                    DUE: 04DEC2026

PROGRAMMERS: Tom Bernstein     - z2017107
             Shawn DeCorrevont - z1979724
             Kyler Dunn        - z2067174

PURPOSE:    The purpose of this script is to create the tables required to be
            used by the Karaoke Management System, in accordance with the 
            ER-Diagram and resulting relational schema that the group
            developed.
******************************************************************************/

INSERT INTO Artist (Artist_name) VALUES
('Queen'), ('Michael Jackson'), ('Adele'), ('Taylor Swift'), ('The Weeknd'),
('Journey'), ('Bon Jovi'), ('Bruno Mars'), ('Billie Eilish'), ('Ed Sheeran'),
('Coldplay'), ('Lady Gaga'), ('Linkin Park'), ('Nirvana'), ('ABBA'),
('Toto'), ('Radiohead'), ('Oasis'), ('Maroon 5'), ('The Killers');

INSERT INTO Song (Song_name, AID) VALUES

('Bohemian Rhapsody', 1), ('Billie Jean', 2), ('Rolling in the Deep', 3),
('Shake It Off', 4), ('Blinding Lights', 5), ('Don''t Stop Believin''', 6),
('Livin'' on a Prayer', 7), ('Just the Way You Are', 8), ('bad guy', 9),
('Shape of You', 10), ('Viva la Vida', 11), ('Bad Romance', 12),
('In the End', 13), ('Smells Like Teen Spirit', 14), ('Dancing Queen', 15),
('Africa', 16), ('Creep', 17), ('Wonderwall', 18),
('Sugar', 19), ('Mr. Brightside', 20),('We Will Rock You', 1),('Beat It', 2),                   
('Someone Like You', 3), ('Love Story', 4),('Uptown Funk', 8),('Perfect', 10),                 
('Yellow', 11), ('Poker Face', 12), ('Mamma Mia', 15), ('Somebody Told Me', 20);         


INSERT INTO Contributor (Contr_name) VALUES
('Freddie Mercury'), ('Michael Jackson'), ('Adele Adkins'), ('Paul Epworth'),
('Taylor Swift'), ('Max Martin'), ('Abel Tesfaye'), ('Steve Perry'),
('Jonathan Cain'), ('Jon Bon Jovi'), ('Richie Sambora'), ('Bruno Mars'),
('Philip Lawrence'), ('Billie Eilish'), ('Finneas O''Connell'), ('Ed Sheeran'),
('Chris Martin'), ('Lady Gaga'), ('RedOne'), ('Chester Bennington'),
('Mike Shinoda'), ('Kurt Cobain'), ('Benny Andersson'), ('Björn Ulvaeus'),
('David Paich'), ('Jeff Porcaro'), ('Thom Yorke'), ('Noel Gallagher'),
('Adam Levine'), ('Brandon Flowers'),('Brian May'), ('Dan Wilson'), ('Mark Ronson');


INSERT INTO ContributesTo (CID, SID, Contr_desc) VALUES
(1, 1, 'Songwriter'), 
(2, 2, 'Songwriter'), 
(3, 3, 'Songwriter'),
(4, 3, 'Songwriter / Producer'),
(5, 4, 'Songwriter'), 
(6, 4, 'Songwriter / Producer'),
(7, 5, 'Songwriter / Vocalist'), 
(6, 5, 'Songwriter / Producer'),
(8, 6, 'Songwriter'), 
(9, 6, 'Songwriter'), 
(10, 7, 'Songwriter'),
(11, 7, 'Songwriter'), 
(12, 8, 'Songwriter / Vocalist'),
(13, 8, 'Songwriter / Producer'), 
(14, 9, 'Vocalist / Songwriter'),
(15, 9, 'Producer / Songwriter'), 
(16, 10, 'Songwriter / Vocalist'),
(17, 11, 'Songwriter / Vocalist'), 
(18, 12, 'Songwriter / Vocalist'),
(19, 12, 'Producer / Songwriter'), 
(20, 13, 'Vocalist'),
(21, 13, 'Songwriter / Vocalist'), 
(22, 14, 'Songwriter / Vocalist'),
(23, 15, 'Composer'), 
(24, 15, 'Lyricist'), 
(25, 16, 'Songwriter'),
(26, 16, 'Songwriter'), 
(27, 17, 'Songwriter / Vocalist'),
(28, 18, 'Songwriter'), 
(29, 19, 'Vocalist / Songwriter'),
(30, 20, 'Songwriter / Vocalist'),
(31, 21, 'Songwriter'), 
(1, 21, 'Vocalist'),
(2, 22, 'Songwriter / Vocalist'),
(3, 23, 'Songwriter / Vocalist'), 
(32, 23, 'Songwriter / Producer'),
(5, 24, 'Songwriter / Vocalist'),
(33, 25, 'Producer / Songwriter'), 
(12, 25, 'Vocalist / Songwriter'),
(16, 26, 'Songwriter / Vocalist'),
(17, 27, 'Songwriter / Vocalist'),
(18, 28, 'Songwriter / Vocalist'), 
(19, 28, 'Producer / Songwriter'),
(23, 29, 'Composer'), 
(24, 29, 'Lyricist'),
(30, 30, 'Songwriter / Vocalist');


INSERT INTO Version (Version_desc, File_name, SID) VALUES
('Original-style instrumental', 'bohemian_original.mp4', 1),
('Piano accompaniment', 'bohemian_piano.mp4', 1),
('Original-style instrumental', 'billiejean_original.mp4', 2),
('Acoustic arrangement', 'billiejean_acoustic.mp4', 2),
('Original-style instrumental', 'rolling_original.mp4', 3),
('Piano accompaniment', 'rolling_piano.mp4', 3),
('Original-style instrumental', 'shake_original.mp4', 4),
('Slower tempo arrangement', 'shake_slow.mp4', 4),
('Original-style instrumental', 'blinding_original.mp4', 5),
('Acoustic arrangement', 'blinding_acoustic.mp4', 5),
('Original-style instrumental', 'believing_original.mp4', 6),
('Piano accompaniment', 'believing_piano.mp4', 6),
('Original-style instrumental', 'prayer_original.mp4', 7),
('Acoustic arrangement', 'prayer_acoustic.mp4', 7),
('Original-style instrumental', 'justtheway_original.mp4', 8),
('Piano accompaniment', 'justtheway_piano.mp4', 8),
('Original-style instrumental', 'badguy_original.mp4', 9),
('Slower tempo arrangement', 'badguy_slow.mp4', 9),
('Original-style instrumental', 'shape_original.mp4', 10),
('Acoustic arrangement', 'shape_acoustic.mp4', 10),
('Original-style instrumental', 'viva_original.mp4', 11),
('Piano accompaniment', 'viva_piano.mp4', 11),
('Original-style instrumental', 'romance_original.mp4', 12),
('Acoustic arrangement', 'romance_acoustic.mp4', 12),
('Original-style instrumental', 'intheend_original.mp4', 13),
('Piano accompaniment', 'intheend_piano.mp4', 13),
('Original-style instrumental', 'teen_original.mp4', 14),
('Acoustic arrangement', 'teen_acoustic.mp4', 14),
('Original-style instrumental', 'dancing_original.mp4', 15),
('Slower tempo arrangement', 'dancing_slow.mp4', 15),
('Original-style instrumental', 'africa_original.mp4', 16),
('Acoustic arrangement', 'africa_acoustic.mp4', 16),
('Original-style instrumental', 'creep_original.mp4', 17),
('Piano accompaniment', 'creep_piano.mp4', 17),
('Original-style instrumental', 'wonderwall_original.mp4', 18),
('Acoustic arrangement', 'wonderwall_acoustic.mp4', 18),
('Original-style instrumental', 'sugar_original.mp4', 19),
('Slower tempo arrangement', 'sugar_slow.mp4', 19),
('Original-style instrumental', 'brightside_original.mp4', 20),
('Acoustic arrangement', 'brightside_acoustic.mp4', 20),
('Original-style instrumental', 'wewillrock_original.mp4', 21),
('Stadium live backing', 'wewillrock_live.mp4', 21),
('Original-style instrumental', 'beatit_original.mp4', 22),
('Acoustic arrangement', 'beatit_acoustic.mp4', 22),
('Original-style instrumental', 'someonelikeyou_original.mp4', 23),
('Piano accompaniment', 'someonelikeyou_piano.mp4', 23),
('Original-style instrumental', 'lovestory_original.mp4', 24),
('Acoustic arrangement', 'lovestory_acoustic.mp4', 24),
('Original-style instrumental', 'uptownfunk_original.mp4', 25),
('Slower tempo arrangement', 'uptownfunk_slow.mp4', 25),
('Original-style instrumental', 'perfect_original.mp4', 26),
('Piano accompaniment', 'perfect_piano.mp4', 26),
('Original-style instrumental', 'yellow_original.mp4', 27),
('Acoustic arrangement', 'yellow_acoustic.mp4', 27),
('Original-style instrumental', 'pokerface_original.mp4', 28),
('Piano accompaniment', 'pokerface_piano.mp4', 28),
('Original-style instrumental', 'mammamia_original.mp4', 29),
('Slower tempo arrangement', 'mammamia_slow.mp4', 29),
('Original-style instrumental', 'somebodytold_original.mp4', 30),
('Acoustic arrangement', 'somebodytold_acoustic.mp4', 30);

INSERT INTO User (User_name) VALUES
('alex_m94'),('sarah.j'),('marcus_c'),('emily_r88'),
('david.t'),('chloe_a'),('ryan_p22'),('hannah.b'),
('jordan_t05'),('nathan_c');

INSERT INTO Request (Date_time, Payment_amt, Req_type, KFileID, UserID) VALUES
('2026-11-24 20:01:00', NULL, 'Free', 1, 1),
('2026-11-24 20:04:00', NULL, 'Free', 12, 3),
('2026-11-24 20:07:00', NULL, 'Free', 29, 2),
('2026-11-24 20:11:00', NULL, 'Free', 36, 3),
('2026-11-24 20:11:01', NULL, 'Free', 47, 5),
('2026-11-24 21:02:00', 5.00, 'Paid', 9, 1),
('2026-11-24 20:02:34', 20.00, 'Paid', 21, 9),
('2026-11-24 22:03:00', 9999.99, 'Paid', 13, 8),
('2026-11-24 23:01:00', 1160.01, 'Paid', 41, 7),
('2026-11-24 20:04:00', 34.99, 'Paid', 6, 6);

