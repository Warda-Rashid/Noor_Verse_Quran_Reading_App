-- ============================================
-- QURAN APP DATABASE - FIXED VERSION
-- Steps: phpMyAdmin -> quran_app database select karo -> SQL tab -> Run
-- ============================================
 
USE quran_app;
 
-- ----------------------------------------
-- Users/Username Table (App uses 'username' table)
-- ----------------------------------------
CREATE TABLE IF NOT EXISTS `username` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
 
-- ----------------------------------------
-- Admin Table
-- ----------------------------------------
CREATE TABLE IF NOT EXISTS `admin` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
 
-- Default admin (username: admin, password: admin123)
INSERT IGNORE INTO admin (username, password) VALUES 
('admin', '$2y$10$fahPtsl6WK9NhajG/dulPubwAHdpM1kKzetf7ce0s4cLxhAD0iqBi');
 
-- ----------------------------------------
-- Ayat Table
-- ----------------------------------------
CREATE TABLE IF NOT EXISTS `ayat` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ayat_number INT NOT NULL,
    surah_name VARCHAR(100),
    arabic TEXT NOT NULL,
    translation TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
 
INSERT IGNORE INTO ayat (id, ayat_number, surah_name, arabic, translation) VALUES
(1,  1,  'Al-Fatihah', 'بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ', 'In the name of Allah, the Most Gracious, the Most Merciful.'),
(2,  2,  'Al-Fatihah', 'الْحَمْدُ لِلَّهِ رَبِّ الْعَالَمِينَ', 'All praise is due to Allah, the Lord of all the worlds.'),
(3,  3,  'Al-Fatihah', 'الرَّحْمَٰنِ الرَّحِيمِ', 'The Most Gracious, the Most Merciful.'),
(4,  4,  'Al-Fatihah', 'مَالِكِ يَوْمِ الدِّينِ', 'Master of the Day of Judgment.'),
(5,  5,  'Al-Fatihah', 'إِيَّاكَ نَعْبُدُ وَإِيَّاكَ نَسْتَعِينُ', 'You alone we worship, and You alone we ask for help.'),
(6,  6,  'Al-Fatihah', 'اهْدِنَا الصِّرَاطَ الْمُسْتَقِيمَ', 'Guide us to the Straight Path.'),
(7,  7,  'Al-Fatihah', 'صِرَاطَ الَّذِينَ أَنْعَمْتَ عَلَيْهِمْ غَيْرِ الْمَغْضُوبِ عَلَيْهِمْ وَلَا الضَّالِّينَ', 'The path of those upon whom You have bestowed favor, not of those who have earned Your anger or of those who go astray.'),
(8,  8,  'Al-Ikhlas', 'قُلْ هُوَ اللَّهُ أَحَدٌ', 'Say: He is Allah, the One and Only.'),
(9,  9,  'Al-Ikhlas', 'اللَّهُ الصَّمَدُ', 'Allah, the Eternal, the Absolute.'),
(10, 10, 'Al-Ikhlas', 'لَمْ يَلِدْ وَلَمْ يُولَدْ', 'He begets not, nor is He begotten.'),
(11, 11, 'Al-Ikhlas', 'وَلَمْ يَكُن لَّهُ كُفُوًا أَحَدٌ', 'And there is none equal or comparable unto Him.'),
(12, 12, 'Al-Falaq', 'قُلْ أَعُوذُ بِرَبِّ الْفَلَقِ', 'Say: I seek refuge with the Lord of the Daybreak.'),
(13, 13, 'Al-Falaq', 'مِن شَرِّ مَا خَلَقَ', 'From the evil of what He has created.'),
(14, 14, 'An-Nas', 'قُلْ أَعُوذُ بِرَبِّ النَّاسِ', 'Say: I seek refuge with the Lord of mankind.'),
(15, 15, 'An-Nas', 'مَلِكِ النَّاسِ', 'The King of mankind.');
 
-- ----------------------------------------
-- Kalma Table
-- ----------------------------------------
CREATE TABLE IF NOT EXISTS `kalma` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kalma_number INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    arabic TEXT NOT NULL,
    translation TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
 
INSERT IGNORE INTO kalma (id, kalma_number, name, arabic, translation) VALUES
(1, 1, 'Kalma Tayyab (The Word of Purity)', 'لَا إِلٰهَ إِلَّا اللهُ مُحَمَّدٌ رَسُولُ اللهِ', 'There is none worthy of worship except Allah, and Muhammad (peace be upon him) is the Messenger of Allah.'),
(2, 2, 'Kalma Shahadat (The Word of Testimony)', 'أَشْهَدُ أَنْ لَا إِلٰهَ إِلَّا اللهُ وَحْدَهُ لَا شَرِيكَ لَهُ وَأَشْهَدُ أَنَّ مُحَمَّدًا عَبْدُهُ وَرَسُولُهُ', 'I bear witness that there is none worthy of worship except Allah, the One alone, without any partner, and I bear witness that Muhammad is His servant and Messenger.'),
(3, 3, 'Kalma Tamjeed (The Word of Glorification)', 'سُبْحَانَ اللهِ وَالْحَمْدُ لِلَّهِ وَلَا إِلٰهَ إِلَّا اللهُ وَاللهُ أَكْبَرُ', 'Glory be to Allah, and all praise is for Allah, and there is none worthy of worship except Allah, and Allah is the Greatest.'),
(4, 4, 'Kalma Tauheed (The Word of Oneness)', 'لَا إِلٰهَ إِلَّا اللهُ وَحْدَهُ لَا شَرِيكَ لَهُ لَهُ الْمُلْكُ وَلَهُ الْحَمْدُ', 'There is no god except Allah, alone, with no partner. To Him belongs the dominion and to Him belongs all praise.'),
(5, 5, 'Kalma Astaghfar (The Word of Repentance)', 'أَسْتَغْفِرُ اللهَ رَبِّي مِنْ كُلِّ ذَنْبٍ أَذْنَبْتُهُ وَأَتُوبُ إِلَيْهِ', 'I seek forgiveness from Allah, my Lord, for every sin I have committed and I turn to Him in repentance.'),
(6, 6, 'Kalma Radd-e-Kufr (The Word of Rejecting Disbelief)', 'اللَّهُمَّ إِنِّي أَعُوذُ بِكَ مِنْ أَنْ أُشْرِكَ بِكَ شَيْئًا وَأَتُوبُ إِلَيْكَ', 'O Allah, I seek refuge in You from associating any partner with You knowingly, and I repent to You.');
 
-- ----------------------------------------
-- Hadees Table
-- ----------------------------------------
CREATE TABLE IF NOT EXISTS `hadees` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hadees_number INT NOT NULL,
    arabic TEXT,
    translation TEXT NOT NULL,
    narrator VARCHAR(150)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
 
INSERT IGNORE INTO hadees (id, hadees_number, translation, narrator) VALUES
(1,  1,  'Actions are judged by intentions, and every person will get the reward according to what he has intended.', 'Sahih Bukhari - Umar ibn al-Khattab (RA)'),
(2,  2,  'None of you truly believes until he loves for his brother what he loves for himself.', 'Sahih Bukhari & Muslim - Anas ibn Malik (RA)'),
(3,  3,  'The strong is not the one who overcomes people by his strength, but the strong is the one who controls himself while in anger.', 'Sahih Bukhari - Abu Hurairah (RA)'),
(4,  4,  'Whoever believes in Allah and the Last Day, let him speak good or remain silent.', 'Sahih Bukhari & Muslim - Abu Hurairah (RA)'),
(5,  5,  'A Muslim is the one from whose tongue and hand other Muslims are safe.', 'Sahih Bukhari - Abdullah ibn Amr (RA)'),
(6,  6,  'The best among you are those who have the best manners and character.', 'Sahih Bukhari - Abdullah ibn Amr (RA)'),
(7,  7,  'Cleanliness is half of faith.', 'Sahih Muslim - Abu Malik al-Ashari (RA)'),
(8,  8,  'Allah does not look at your appearance or wealth, but rather He looks at your hearts and your deeds.', 'Sahih Muslim - Abu Hurairah (RA)'),
(9,  9,  'Whoever does not show mercy to others, will not be shown mercy.', 'Sahih Bukhari - Jarir ibn Abdullah (RA)'),
(10, 10, 'Smiling in the face of your brother is charity.', 'Tirmidhi - Abu Dharr (RA)'),
(11, 11, 'The seeking of knowledge is obligatory for every Muslim.', 'Ibn Majah - Anas ibn Malik (RA)'),
(12, 12, 'Paradise lies at the feet of your mother.', 'Sunan an-Nasai - Muawiyah ibn Jahimah (RA)'),
(13, 13, 'The best of you are those who are best to their families.', 'Tirmidhi - Aisha (RA)'),
(14, 14, 'He who does not thank people, does not thank Allah.', 'Abu Dawud & Tirmidhi - Abu Hurairah (RA)'),
(15, 15, 'Make things easy for people, and do not make things difficult.', 'Sahih Bukhari & Muslim - Anas ibn Malik (RA)');
 
-- ----------------------------------------
-- Namaz Table
-- ----------------------------------------
CREATE TABLE IF NOT EXISTS `namaz` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    step_number INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
 
INSERT IGNORE INTO namaz (id, step_number, title, description) VALUES
(1,  1,  'Niyyah (Intention)', 'Stand facing the Qibla and make the intention in your heart for the specific prayer you wish to perform.'),
(2,  2,  'Takbeer-e-Tahreema', 'Raise both hands up to the ears and say "Allahu Akbar". Then place the right hand over the left on the chest.'),
(3,  3,  'Thana (Opening Supplication)', 'Recite quietly: Subhanaka Allahumma wa bihamdika, wa tabarakasmuka, wa ta\'ala jadduka, wa la ilaha ghayruk.'),
(4,  4,  'Surah Al-Fatihah', 'Recite A\'udhu billahi then Bismillah followed by the complete Surah Al-Fatihah.'),
(5,  5,  'Recite another Surah', 'Recite any short Surah such as Surah Al-Ikhlas, Al-Kawthar, or An-Nas.'),
(6,  6,  'Ruku (Bowing)', 'Say Allahu Akbar and bow down with hands on knees, back straight. Recite Subhana Rabbiyal Azeem three times.'),
(7,  7,  'Qawmah (Standing after Ruku)', 'Rise saying "Sami Allahu liman hamidah", then say "Rabbana lakal hamd".'),
(8,  8,  'Sujood (Prostration)', 'Say Allahu Akbar and prostrate. Recite Subhana Rabbiyal A\'la three times.'),
(9,  9,  'Jalsa (Sitting between two Sujood)', 'Sit briefly between the two prostrations saying Allahu Akbar each time.'),
(10, 10, 'Standing for Second Rakat', 'Rise for the second Rakat. Recite Bismillah, Surah Al-Fatihah, then another Surah.'),
(11, 11, 'Tashahhud', 'After second Sujood sit and recite At-Tahiyyatu lillahi was-salawatu wat-tayyibat...'),
(12, 12, 'Durood-e-Ibrahim', 'Recite: Allahumma salli ala Muhammadin wa ala ali Muhammad...'),
(13, 13, 'Dua', 'Recite: Rabbana atina fid-dunya hasanatan wa fil-akhirati hasanatan wa qina adhaban-naar.'),
(14, 14, 'Salaam (Closing)', 'Turn right and say "Assalamu alaikum wa rahmatullah", then turn left and repeat.');
 
-- ----------------------------------------
-- Quiz Table
-- ----------------------------------------
CREATE TABLE IF NOT EXISTS `quiz` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question TEXT NOT NULL,
    option_a VARCHAR(200) NOT NULL,
    option_b VARCHAR(200) NOT NULL,
    option_c VARCHAR(200) NOT NULL,
    option_d VARCHAR(200) NOT NULL,
    correct_option CHAR(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
 
INSERT IGNORE INTO quiz (id, question, option_a, option_b, option_c, option_d, correct_option) VALUES
(1,  'How many Surahs are in the Holy Quran?', '110', '114', '120', '124', 'B'),
(2,  'Which is the first Surah of the Holy Quran?', 'Al-Baqarah', 'Al-Fatihah', 'An-Nas', 'Al-Ikhlas', 'B'),
(3,  'How many Kalmas are there in Islam?', '5', '6', '7', '8', 'B'),
(4,  'Which is the Kalma of Purity (Tayyab)?', 'First Kalma', 'Second Kalma', 'Third Kalma', 'Fourth Kalma', 'A'),
(5,  'How many Rakats are in Fajr Fard prayer?', '2', '3', '4', '5', 'A'),
(6,  'What do we recite while bowing in Ruku?', 'Subhana Rabbiyal A\'la', 'Subhana Rabbiyal Azeem', 'Allahu Akbar', 'Bismillah', 'B'),
(7,  'What does "Bismillah" mean?', 'Praise be to Allah', 'In the name of Allah', 'Allah is the Greatest', 'There is no god but Allah', 'B'),
(8,  'Which Surah is known as "The Heart of the Quran"?', 'Ya-Sin', 'Al-Kahf', 'Ar-Rahman', 'Al-Mulk', 'A'),
(9,  'On which night was the Quran first revealed?', 'Laylat-ul-Bara\'at', 'Laylat-ul-Qadr', 'Laylat-ul-Miraj', 'Laylat-ul-Eid', 'B'),
(10, 'Who was the last Prophet of Allah?', 'Prophet Isa (AS)', 'Prophet Musa (AS)', 'Prophet Muhammad (PBUH)', 'Prophet Ibrahim (AS)', 'C');
 
-- ----------------------------------------
-- Progress Table (uses username table)
-- ----------------------------------------
CREATE TABLE IF NOT EXISTS `progress` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    section VARCHAR(100) NOT NULL,
    completed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES `username`(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
 
-- ----------------------------------------
-- Quiz Scores Table (uses username table)
-- ----------------------------------------
CREATE TABLE IF NOT EXISTS `quiz_scores` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    score INT NOT NULL,
    total_questions INT NOT NULL,
    time_taken INT NOT NULL,
    attempted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES `username`(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
 
-- ----------------------------------------
-- Save Learning Progress Table
-- ----------------------------------------
CREATE TABLE IF NOT EXISTS `save_learning_progress` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    content_type VARCHAR(50) NOT NULL,
    content_id INT NOT NULL,
    saved_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES `username`(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
 

 
-- ============================================
-- DONE! Tables created:
-- username, admin, ayat, kalma, hadees,
-- namaz, quiz, progress, quiz_scores,
-- save_learning_progress, bookmarks
-- ============================================