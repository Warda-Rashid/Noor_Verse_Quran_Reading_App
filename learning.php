<?php
include 'config.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username']; 

$quran_count = 0;
$kalma_count = 0;
$hadith_count = 0;
$namaz_count = 0;

if (isset($conn)) {
    $q = mysqli_query($conn, "SELECT COUNT(DISTINCT item_id) as total FROM save_learning_progress WHERE username = '$username' AND topic_type = 'quran'");
    if($r = mysqli_fetch_assoc($q)) { $quran_count = $r['total']; }

    $q = mysqli_query($conn, "SELECT COUNT(DISTINCT item_id) as total FROM save_learning_progress WHERE username = '$username' AND topic_type = 'kalma'");
    if($r = mysqli_fetch_assoc($q)) { $kalma_count = $r['total']; }

    $q = mysqli_query($conn, "SELECT COUNT(DISTINCT item_id) as total FROM save_learning_progress WHERE username = '$username' AND topic_type = 'hadith'");
    if($r = mysqli_fetch_assoc($q)) { $hadith_count = $r['total']; }

    $q = mysqli_query($conn, "SELECT COUNT(DISTINCT item_id) as total FROM save_learning_progress WHERE username = '$username' AND topic_type = 'namaz'");
    if($r = mysqli_fetch_assoc($q)) { $namaz_count = $r['total']; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Islamic Learning Portal</title>
    <style>
        body { background-color: #FFF5F7; font-family: 'Segoe UI', sans-serif; margin: 0; padding: 0; }
        .navbar { background-color: #ffffff; border-bottom: 3px solid #D4AF37; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: relative; }
        .navbar h2 { color: #AA7C11; margin: 0; font-size: 24px; }
        .nav-right { display: flex; align-items: center; gap: 15px; }
        .back-btn { background-color: #D4AF37; color: white; padding: 8px 20px; border-radius: 20px; text-decoration: none; font-weight: bold; font-size: 14px; transition: 0.3s; }
        .back-btn:hover { background-color: #AA7C11; }
        .three-dots { font-size: 24px; cursor: pointer; color: #AA7C11; padding: 5px 12px; border-radius: 50%; user-select: none; font-weight: bold; }
        .three-dots:hover { background-color: #FFF0F2; }
        
        .progress-panel { display: none; position: absolute; top: 65px; right: 30px; background: white; border: 2px solid #D4AF37; border-radius: 12px; width: 260px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); z-index: 100; padding: 18px; }
        .progress-panel h4 { margin: 0 0 12px 0; color: #AA7C11; border-bottom: 2px solid #FFD1DC; padding-bottom: 6px; font-size: 16px; }
        .progress-item { display: flex; justify-content: space-between; font-size: 14px; color: #4A3E41; margin-bottom: 10px; padding: 4px 0; }
        .progress-item b { color: #AA7C11; background: #FFF0F2; padding: 2px 10px; border-radius: 10px; border: 1px solid #FFD1DC; }

        .learning-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 25px; max-width: 1200px; margin: 40px auto; padding: 0 20px; box-sizing: border-box; align-items: start; }
        .dropdown-card { background: white; border: 1px solid #FFD1DC; border-radius: 15px; padding: 25px; box-shadow: 0 4px 15px rgba(255, 209, 220, 0.3); display: flex; flex-direction: column; min-height: 140px; }
        .dropdown-card h3 { color: #AA7C11; margin-top: 0; font-size: 18px; margin-bottom: 15px; }
        .selector { width: 100%; padding: 12px; border: 2px solid #D4AF37; border-radius: 8px; background: #FFF0F2; font-size: 15px; font-weight: 600; color: #4A3E41; cursor: pointer; outline: none; }
        
        .display-output { display: none; margin-top: 15px; background: #FFFDF7; border-left: 5px solid #D4AF37; padding: 18px; border-radius: 8px; border: 1px solid #F3EBD3; text-align: left; animation: fadeIn 0.3s ease; }
        .arabic-text { font-size: 24px; text-align: right; color: #AA7C11; direction: rtl; line-height: 2.3; margin: 0 0 12px 0; font-family: 'Traditional Arabic', serif; word-wrap: break-word; }
        .translation-text { background: white; padding: 12px; border-radius: 6px; border: 1px solid #FFF0F2; color: #4A3E41; font-size: 14px; line-height: 1.6; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(5px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

    <div class="navbar">
        <h2>📖 Noorverse Learning Space</h2>
        <div class="nav-right">
            <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
            <div class="three-dots" onclick="toggleProgressPanel()">⋮</div>
        </div>
        
        <div class="progress-panel" id="progressPanel">
            <h4>📊 Your Total Progress</h4>
            <div class="progress-item"><span>Surahs Checked:</span> <b id="p-quran"><?php echo $quran_count; ?></b></div>
            <div class="progress-item"><span>Kalmas Read:</span> <b id="p-kalma"><?php echo $kalma_count; ?></b></div>
            <div class="progress-item"><span>Hadith Studied:</span> <b id="p-hadith"><?php echo $hadith_count; ?></b></div>
            <div class="progress-item"><span>Namaz Steps:</span> <b id="p-namaz"><?php echo $namaz_count; ?></b></div>
        </div>
    </div>

    <div class="learning-grid">
        <div class="dropdown-card">
            <h3>📖 Quranic Surah Selections</h3>
            <select class="selector" onchange="loadCategoryData('quran', this.value)">
                <option value="">-- Choose Surah/Ayat --</option>
                <option value="1">1. Surah Al-Fatiha</option>
                <option value="2">2. Ayat al-Kursi</option>
                <option value="3">3. Surah Al-Ikhlas</option>
                <option value="4">4. Surah Al-Falaq</option>
                <option value="5">5. Surah An-Nas</option>
                <option value="6">6. Surah Al-Asr</option>
                <option value="7">7. Surah Al-Kauthar</option>
                <option value="8">8. Surah Al-Kafirun</option>
                <option value="9">9. Surah An-Nasr</option>
                <option value="10">10. Surah Al-Qadr</option>
                <option value="11">11. Surah Al-Fil</option>
                <option value="12">12. Surah Quraish</option>
                <option value="13">13. Surah Al-Ma'un</option>
                <option value="14">14. Surah Al-Qari'ah</option>
                <option value="15">15. Surah Al-Baqarah (Last Verses)</option>
            </select>
            <div id="quran-output" class="display-output">
                <p class="arabic-text" id="quran-arabic"></p>
                <div class="translation-text" id="quran-trans"></div>
            </div>
        </div>

        <div class="dropdown-card">
            <h3>🌟 The 6 Beautiful Kalmas</h3>
            <select class="selector" onchange="loadCategoryData('kalma', this.value)">
                <option value="">-- Choose Kalma Number --</option>
                <option value="1">1. Kalma Tayyaba</option>
                <option value="2">2. Kalma Shahadat</option>
                <option value="3">3. Kalma Tamjeed</option>
                <option value="4">4. Kalma Tauheed</option>
                <option value="5">5. Kalma Astaghfar</option>
                <option value="6">6. Kalma Radde Kufr</option>
            </select>
            <div id="kalma-output" class="display-output">
                <p class="arabic-text" id="kalma-arabic"></p>
                <div class="translation-text" id="kalma-trans"></div>
            </div>
        </div>

        <div class="dropdown-card">
            <h3>📜 Authentic Hadith Selections</h3>
            <select class="selector" onchange="loadCategoryData('hadith', this.value)">
                <option value="">-- Choose Hadith Number --</option>
                <option value="1">Hadith 1: On Intentions</option>
                <option value="2">Hadith 2: Best Among You</option>
                <option value="3">Hadith 3: Cleanliness</option>
                <option value="4">Hadith 4: Good Word</option>
                <option value="5">Hadith 5: Modesty</option>
                <option value="6">Hadith 6: Sincerity</option>
                <option value="7">Hadith 7: Supplication</option>
                <option value="8">Hadith 8: Character</option>
                <option value="9">Hadith 9: Gratitude</option>
                <option value="10">Hadith 10: Status of Mother</option>
                <option value="11">Hadith 11: Seeking Knowledge</option>
                <option value="12">Hadith 12: Cheating</option>
            </select>
            <div id="hadith-output" class="display-output">
                <p class="arabic-text" id="hadith-arabic"></p>
                <div class="translation-text" id="hadith-trans"></div>
            </div>
        </div>

        <div class="dropdown-card">
            <h3>🧎 Namaz Step-by-Step Guide</h3>
            <select class="selector" onchange="loadCategoryData('namaz', this.value)">
                <option value="">-- Choose Prayer Action --</option>
                <option value="1">Step 1: Niyyah & Takbeer</option>
                <option value="2">Step 2: Al-Qiyam (Recitation)</option>
                <option value="3">Step 3: Ar-Ruku (Bowing)</option>
                <option value="4">Step 4: Qaumah (Standing Up)</option>
                <option value="5">Step 5: As-Sujud (Prostration)</option>
                <option value="6">Step 6: Tashahhud & Final Salaam</option>
            </select>
            <div id="namaz-output" class="display-output">
                <p class="arabic-text" id="namaz-arabic"></p>
                <div class="translation-text" id="namaz-trans"></div>
            </div>
        </div>
    </div>

    <script>
        const liveTracker = {
            quran: <?php echo $quran_count; ?>,
            kalma: <?php echo $kalma_count; ?>,
            hadith: <?php echo $hadith_count; ?>,
            namaz: <?php echo $namaz_count; ?>
        };

        const databaseReplica = {
            quran: {
                1: { arabic: "بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ ﴿١﴾ الْحَمْدُ لِلَّهِ رَبِّ الْعَالَمِينَ ﴿٢﴾ الرَّحْمَٰنِ الرَّحِيمِ ﴿٣﴾ مَالِكِ يَوْمِ الدِّيْنِ ﴿٤﴾ إِيَّاكَ نَعْبُدُ وَإِيَّاكَ نَسْتَعِينُ ﴿٥﴾ اهْدِنَا الصِّرَاطَ الْمُسْتَقِيمَ ﴿٦﴾ صِرَاطَ الَّذِينَ أَنْعَمْتَ عَلَيْهِمْ غَيْرِ الْمَغْضُوبِ عَلَيْهِمْ وَلَا الضَّالِّينَ ﴿٧﴾", trans: "<b>Surah Al-Fatiha:</b> In the name of Allah, the Entirely Merciful, the Especially Merciful. All praise is due to Allah, Lord of the worlds. The Entirely Merciful, the Especially Merciful. Sovereign of the Day of Recompense. It is You we worship and You we ask for help. Guide us to the straight path. The path of those upon whom You have bestowed favor, not of those who have earned Your anger or of those who are astray." },
                2: { arabic: "اللَّهُ لَا إِلَٰهَ إِلَّا هُوَ الْحَيُّ الْقَيُّومُ ۚ لَا تَأْخُذُهُ سِنَةٌ وَلَا نَوْمٌ ۚ لَّهُ مَا فِي السَّمَاوَاتِ وَمَا فِي الْأَرْضِ ۗ مَن ذَا الَّذِي يَشْفَعُ عِندَهُ إِلَّا بِإِذْنِهِ ۚ يَعْلَمُ مَا بَيْنَ أَيْدِيهِمْ وَمَا خَلْفَهُمْ ۖ وَلَا يُحِيطُونَ بِشَيْءٍ مِّنْ عِلْمِهِ إِلَّا بِمَا شَاءَ ۚ وَسِعَ كُرْسِيُّهُ السَّمَاوَاتِ وَالْأَرْضَ ۖ وَلَا يَئُودُهُ حِفْظُهُمَا ۚ وَهُ防 الْعَلِيُّ الْعَظِيمُ", trans: "<b>Ayat al-Kursi:</b> Allah - there is no deity except Him, the Ever-Living, the Sustainer of existence. Neither drowsiness overtakes Him nor sleep. To Him belongs whatever is in the heavens and whatever is on the earth. Who is it that can intercede with Him except by His permission? He knows what is before them and what will be after them, and they encompass not a thing of His knowledge except for what He wills. His Kursi extends over the heavens and the earth, and their preservation tires Him not. And He is the Most High, the Most Great." },
                3: { arabic: "قُلْ هُوَ اللَّهُ أَحَدٌ ﴿١﴾ اللَّهُ الصَّمَدُ ﴿٢﴾ لَمْ يَلِدْ وَلَمْ يُولَدْ ﴿٣﴾ وَلَمْ يَكُن لَّهُ كُفُوًا أَحَدٌ ﴿٤﴾", trans: "<b>Surah Al-Ikhlas:</b> Say, He is Allah, who is One. Allah, the Eternal Refuge. He neither begets nor is born, Nor is there to Him any equivalent." },
                4: { arabic: "قُلْ أَعُوذُ بِرَبِّ الْفَلَقِ ﴿١﴾ مِن شَرِّ مَا خَلَقَ ﴿٢﴾ وَمِن شَرِّ غَاسِقٍ إِذَا وَقَبchild ﴿٣﴾ وَمِن شَرِّ النَّفَّاثَاتِ فِي الْعُقَدِ ﴿٤﴾ وَمِن شَرِّ حَاسِدٍ إِذَا حَسَدَ ﴿٥﴾", trans: "<b>Surah Al-Falaq:</b> Say, I seek refuge in the Lord of daybreak. From the evil of that which He created. And from the evil of darkness when it settles. And from the evil of the blowers in knots. And from the evil of an envier when he envies." },
                5: { arabic: "قُلْ أَعُوذُ بِرَبِّ النَّاسِ ﴿١﴾ مَلِكِ النَّاسِ ﴿٢﴾ إِلَٰهِ النَّاسِ ﴿٣﴾ مِن شَرِّ الْوَسْوَاسِ الْخَنَّاسِ ﴿٤﴾ الَّذِي يُوَسْوِسُ فِي صُدُورِ النَّاسِ ﴿٥﴾ مِنَ الْجِنَّةِ وَالنَّاسِ ﴿٦﴾", trans: "<b>Surah An-Nas:</b> Say, I seek refuge in the Lord of mankind. The Sovereign of mankind. The God of mankind. From the evil of the retreating whisperer. Who whispers evil into the breasts of mankind. From among the jinn and mankind." },
                6: { arabic: "وَالْعَصْرِ ﴿١﴾ إِنَّ الْإِنسَانَ لَفِي خُسْرٍ ﴿٢﴾ إِلَّا الَّذِينَ آمَنُوا وَعَمِلُوا الصَّالِحَاتِ وَتَوَاصَوْا بِالْحَقِّ وَتَوَاصَوْا بِالصَّبْرِ ﴿٣﴾", trans: "<b>Surah Al-Asr:</b> By time, Indeed, mankind is in loss, Except for those who have believed and done righteous deeds and advised each other to truth and advised each other to patience." },
                7: { arabic: "إِنَّا أَعْطَيْنَاكَ الْكَوْثَرَ ﴿١﴾ فَصَلِّ لِرَبِّكَ وَانْحَرْ ﴿٢﴾ إِنَّ شَانِئَكَ هُوَ الْأَبْتَرُ ﴿٣﴾", trans: "<b>Surah Al-Kauthar:</b> Indeed, We have granted you, O Muhammad, Al-Kauthar. So pray to your Lord and sacrifice to Him alone. Indeed, your enemy is the one cut off." },
                8: { arabic: "قُلْ يَا أَيُّهَا الْكَافِرُونَ ﴿١﴾ لَا أَعْبُدُ مَا تَعْبُدُونَ ﴿٢﴾ وَلَا أَنتُمْ عَابِدُونَ مَا أَعْبُدُ ﴿٣﴾ وَلَا أَنَا عَابِدٌ مَّا عَبَدتُّمْ ﴿٤﴾ وَلَا أَنتُمْ عَابِدُونَ مَا أَعْبُدُ ﴿٥﴾ لَكُمْ دِينُكُمْ وَلِيَ دِينِ ﴿٦﴾", trans: "<b>Surah Al-Kafirun:</b> Say, O disbelievers, I do not worship what you worship. Nor are you worshippers of what I worship. Nor am I a worshipper of what you worship. Nor are you worshippers of what I worship. For you is your religion, and for me is my religion." },
                9: { arabic: "إِذَا جَاءَ نَصْرُ اللَّهِ وَالْفَتْحُ ﴿١﴾ وَرَأَيْتَ النَّاسَ يَدْخُلُونَ فِي دِينِ اللَّهِ أَفْوَاجًا ﴿٢﴾ فَسَبِّحْ بِحَمْدِ رَبِّكَ وَاسْتَغْفِرْهُ ۚ إِنَّهُ كَانَ تَوَّابًا ﴿٣﴾", trans: "<b>Surah An-Nasr:</b> When the victory of Allah has come and the conquest, And you see the people entering into the religion of Allah in multitudes, Then exalt Allah with praise of your Lord and ask forgiveness of Him. Indeed, He is ever Accepting of repentance." },
                10: { arabic: "إِنَّا أَنزلْنَاهُ فِي لَيْلَةِ الْقَدْرِ ﴿١﴾ وَمَا أَدْرَاكَ مَا لَيْلَةُ الْقَدْرِ ﴿٢﴾ لَيْلَةُ الْقَدْرِ خَيْرٌ مِّنْ أَلْفِ شَهْرٍ ﴿٣﴾ تَنَزَّلُ الْمَلَائِكَةُ وَالرُّوحُ فِيهَا بِإِذْنِ رَبِّهِم مِّن كُلِّ أَمْرٍ ﴿٤﴾ سَلَامٌ هِيَ حَتَّىٰ مَطْلَعِ الْفَجْرِ ﴿٥﴾", trans: "<b>Surah Al-Qadr:</b> Indeed, We sent the Quran down during the Night of Decree. And what can make you know what is the Night of Decree? The Night of Decree is better than a thousand months. The angels and the Spirit descend therein by permission of their Lord for every matter. Peace it is until the emergence of dawn." },
                11: { arabic: "أَلَمْ تَرَ كَيْفَ فَعَلَ رَبُّكَ بِأَصْحَابِ الْفِيلِ ﴿١﴾ أَلَمْ يَجْعَلْ كَيْدَهُمْ فِي تَضْلِيلٍ ﴿٢﴾ وَأَرْسَلَ عَلَيْهِمْ طَيْرًا أَبَابِيلَ ﴿٣﴾ تَرْمِيهِم بِحِجَارَةٍ مِّن سِجِّيلٍ ﴿٤﴾ فَجَعَلَهُمْ كَعَصْفٍ مَّأْكُولٍ ﴿٥﴾", trans: "<b>Surah Al-Fil:</b> Have you not considered, O Muhammad, how your Lord dealt with the companions of the elephant? Did He not make their plan into misguidance? And He sent against them birds in flocks, Striking them with stones of hard clay, And He made them like eaten straw." },
                12: { arabic: "لِإِيلَافِ قُرَيْشٍ ﴿١﴾ إِيلَافِهِمْ رِحْلَةَ الشِّتَاءِ وَالصَّيْفِ ﴿٢﴾ فَلْيَعْبُدُوا رَبَّ هَٰذَا الْبَيْتِ ﴿٣﴾ الَّذِي أَطْعَمَهُم مِّن جُوعٍ وَآمَنَهُم مِّنْ خَوْفٍ ﴿٤﴾", trans: "<b>Surah Quraish:</b> For the accustomed security of the Quraish. Their accustomed security in the caravan of winter and summer. Let them worship the Lord of this House, Who has fed them, saving them from hunger, and made them safe, saving them from fear." },
                13: { arabic: "أَرtَأَيْتَ الَّذِي يُكَذِّبُ بِالدِّينِ ﴿١﴾ فَذَٰلِكَ الَّذِي يَدُعُّ الْيَتِيمَ ﴿٢﴾ وَلَا يَحُضُّ عَلَىٰ طَعَامِ الْمِسْكِينِ ﴿٣﴾ فَوَيْلٌ لِّلْمُصَلِّينَ ﴿٤﴾ الَّذِينَ هُمْ عَن صَلَاتِهِمْ سَاهُونَ ﴿٥﴾ الَّذِينَ هُمْ يُرَاءُونَ ﴿٦﴾ وَيَمْنَعُونَ الْمَاعُونَ ﴿٧﴾", trans: "<b>Surah Al-Ma'un:</b> Have you seen the one who denies the Recompense? For that is the one who drives away the orphan, And does not encourage the feeding of the poor. So woe to those who pray, Who are heedless of their prayer, Who make show of their deeds, And withhold simple assistance." },
                14: { arabic: "الْقَارِعَةُ ﴿١﴾ مَا الْقَارِعَةُ ﴿٢﴾ وَمَا أَدْرَاكَ مَا الْقَارِعَةُ ﴿٣﴾ يَوْمَ يَكُونُ النَّاسُ كَالْفَرَاشِ الْمَبْثُوثِ ﴿٤﴾ وَتَكُونُ الْجِبَالُ كَالْعِهْنِ الْمَنفُوشِ ﴿٥﴾ فَأَمَّا مَن ثَقُلَتْ مَوَازِينُهُ ﴿٦﴾ فَهُوَ فِي عِيشَةٍ رَّاضِيَةٍ ﴿٧﴾ وَأَمَّا مَنْ خَفَّتْ مَوَازِينُهُ ﴿٨﴾ فَأُمُّهُ هَاوِيَةٌ ﴿٩﴾ وَمَا أَدْرَاكَ مَا هِيَهْ ﴿١٠﴾ نَارٌ حَامِيَةٌ ﴿١١﴾", trans: "<b>Surah Al-Qari'ah:</b> The Striking Calamity! What is the Striking Calamity? And what can make you know what is the Striking Calamity? It is the Day when mankind will be like moths, dispersed, And the mountains will be like wool, fluffed up. Then as for one whose scales are heavy with good deeds, He will be in a pleasant life. But as for one whose scales are light, His refuge will be an abyss. And what can make you know what that is? It is a Fire, intensely hot." },
                15: { arabic: "آمَنَ الرَّسُولُ بِمَا أُنزِلَ إِلَيْهِ مِن رَّبِّهِ وَالْمُؤْمِنُونَ ۚ كُلٌّ آمَنَ بِاللَّهِ وَمَلَائِكَتِهِ وَكُتُبِهِ وَرُسُلِهِ لَا نُفَرِّقُ بَيْنَ أَحَدٍ مِّن رُّسُلِهِ ۚ وَقَالُوا سَمِعْنَا وَأَطَعْنَا ۖ غُفْرَانَكَ رَبَّنَا وَإِلَيْكَ الْمَصِيرُ", trans: "<b>Surah Al-Baqarah (Verse 285):</b> The Messenger has believed in what was revealed to him from his Lord, and so have the believers. All of them have believed in Allah and His angels and His books and His messengers, saying, 'We make no distinction between any of His messengers.' And they say, 'We hear and we obey. We seek Your forgiveness, our Lord, and to You is the final destination.'" }
            },
            kalma: {
                1: { arabic: "لَا إِلٰهَ إِلَّا اللهُ مُحَمَّدٌ رَسُولُ اللهِ", trans: "<b>1st Kalma (Tayyaba):</b> There is no god but Allah, Muhammad (PBUH) is the messenger of Allah." },
                2: { arabic: "أَشْهَدُ أَنْ لَا إِلٰهَ إِلَّا اللهُ وَحْدَهُ لَا شَرِيكَ لَهُ وَأَشْهَدُ أَنَّ مُحَمَّدًا عَبْدُهُ وَرَسُولُهُ", trans: "<b>2nd Kalma (Shahadat):</b> I bear witness that there is no deity save Allah, who is One and has no partner; and I bear witness that Muhammad is His servant and apostle." },
                3: { arabic: "سُبْحَانَ اللهِ وَالْحَمْدُ لِلَّهِ وَلَا إِلٰهَ إِلَّا  وَاللهُ أَكْبَرُ وَلَا حَوْلَ وَلَا قُوَّةَ إِلَّا بِاللهِ الْعَلِيِّ الْعَظِيمِ", trans: "<b>3rd Kalma (Tamjeed):</b> Glory be to Allah, and all praise be to Allah, and there is no deity save Allah, and Allah is Supreme. And there is no power nor strength save with Allah, the Most High, the Most Great." },
                4: { arabic: "لَا إِلٰهَ إِلَّا اللهُ وَحْدَهُ لَا شَرِيكَ لَهُ، لَهُ الْمُلْكُ وَلَهُ الْحَمْدُ، يُحْيِي وَيُمِيتُ، وَهُوَ حَيٌّ لَا يَمُوتُ أَبَدًا أَبَدًا، ذُو الْجَلَالِ وَالْإِكْرَامِ، بِيَدِهِ الْخَيْرُ، وَهُوَ عَلَىٰ كُلِّ شَيْءٍ قَدِيرٌ", trans: "<b>4th Kalma (Tauheed):</b> There is no deity save Allah, who is One and has no partner. Sustenance belongs to Him, and praise is due to Him. He gives life and causes death, and He is Alive and never dies. Possessor of Majesty and Bounty. In His hand is all good, and He has power over all things." },
                5: { arabic: "أَسْتَغْفِرُ اللهَ رَبِّي مِنْ كُلِّ ذَنْبٍ أَذْنَبْتُهُ عَمْدًا أَوْ خَطَأً سِرًّا أَوْ عَلَانِيَةً وَأَتُوبُ إِلَيْهِ مِنَ الذَّنْبِ الَّذِي أَعْلَمُ وَمِنَ الذَّنْبِ الَّذِي لَا أَعْلَمُ إِنَّكَ أَنْتَ عَلَّامُ الْغُيُوبِ وَسَتَّارُ الْعُيُوبِ وَغَفَّارُ الذُّنُوبِ وَلَا حَوْلَ وَلَا قُوَّةَ إِلَّا بِاللهِ الْعَلِيِّ الْعَظِيمِ", trans: "<b>5th Kalma (Astaghfar):</b> I seek forgiveness from Allah, my Lord, for every sin I committed knowingly or unknowingly, secretly or openly, and I turn to Him in repentance from the sin that I know and from the sin that I do not know. Truly You are the Knower of the hidden, the Coverer of faults, and the Forgiver of sins." },
                6: { arabic: "اللَّهُمَّ إِنِّي أَعُوذُ بِكَ مِنْ أَنْ أُشْرِكَ بِكَ شَيْئًا وَأَنَا أَعْلَمُ بِهِ وَأَسْتغْفِرُكَ لِمَا لَا أَعْلَمُ بِهِ تُبْتُ عَنْهُ وَتَبَرَّأْتُ مِنَ الْكُفْرِ وَالشِّرْكِ وَالْكِذْبِ وَالْغِيبَةِ وَالْبِدْعَةِ وَالنَّمِيمَةِ وَالْفَوَاحِشِ وَالْبُهْتَانِ وَالْمَعَاصِي كُلِّهَا وَأَسْلَمْتُ وَأَقُولُ لَا إِلٰهَ إِلَّا اللهُ مُحَمَّدٌ رَسُولُ اللهِ", trans: "<b>6th Kalma (Radde Kufr):</b> O Allah! I seek refuge in You from associating anything with You knowingly, and I seek Your forgiveness for that which I do not know. I repent from it and free myself from disbelief, polytheism, falsehood, backbiting, innovation, slander, lewdness, calumny, and all sins. I submit and say: There is no deity save Allah, Muhammad is His messenger." }
            },
            hadith: {
                1: { arabic: "إِنَّمَا الْأَعْمَالُ بِالنِّيَّاتِ", trans: "<b>Hadith 1:</b> Actions are judged entirely by intentions." },
                2: { arabic: "خَيْرُكُمْ مَنْ Tَعَلَّمَ الْقُرْآنَ وَعَلَّمَهُ", trans: "<b>Hadith 2:</b> The best among you are those who learn the Quran and teach it." },
                3: { arabic: "الطُّهُورُ شَطْرُ الإِيمَانِ", trans: "<b>Hadith 3:</b> Cleanliness is half of faith." },
                4: { arabic: "الْكَلِمَةُ الطَّيِّبَةُ صَدَقَةٌ", trans: "<b>Hadith 4:</b> A good word is charity." },
                5: { arabic: "الْحَيَاءُ شُعْبَةٌ مِنَ يمَانِ", trans: "<b>Hadith 5:</b> Modesty is a branch of faith." },
                6: { arabic: "الدِّينُ النَّصِيحَةُ", trans: "<b>Hadith 6:</b> Religion is sincerity." },
                7: { arabic: "الدُّعَاءُ هُوَ الْعِبَادَةُ", trans: "<b>Hadith 7:</b> Supplication is the essence of worship." },
                8: { arabic: "أَكْمَلُ الْمُؤْمِنِينَ إِيمَانًا أَحْسَنُهُمْ خُلُقًا", trans: "<b>Hadith 8:</b> The most perfect believer is the one with the best character." },
                9: { arabic: "مَنْ لَا يَشْكُرِ النَّاسَ لَا يَشْكُرِ اللهَ", trans: "<b>Hadith 9:</b> He who does not thank people does not thank Allah." },
                10: { arabic: "الْجَنَّةُ تَحْتَ أَقْدَامِ الأُمَّهَاتِ", trans: "<b>Hadith 10:</b> Paradise lies under the feet of mothers." },
                11: { arabic: "طَلَبُ الْعِلْمِ فَرِيضَةٌ عَلَى كُلِّ مُسْلِمٍ", trans: "<b>Hadith 11:</b> Seeking knowledge is a duty upon every Muslim." },
                12: { arabic: "مَنْ غَشَّ فَلَيْسَ مِنَّا", trans: "<b>Hadith 12:</b> He who cheats is not one of us." }
            },
            namaz: {
                1: { arabic: "أَقُولُ نَوَيْتُ أَنْ أُصَلِّيَ لِلَّهِ تَعَالَىٰ ... الله أكبر", trans: "<b>Step 1 (Niyyah & Takbeer):</b> Make a sincere intention in your heart for the prayer. Raise both hands to ears and proclaim 'Allahu Akbar' aloud." },
                2: { arabic: "سُبْحَانَكَ اللَّهُمَّ وَبِحَمْدِكَ وَتَبَارَكَ اسْمُكَ وَتَعَالَىٰ جَدُّكَ وَلَا إِلَٰهَ غَيْرُكَ", trans: "<b>Step 2 (Al-Qiyam):</b> Fold hands below navel. Recite Sana, Surah Al-Fatiha, and another surah cleanly." },
                3: { arabic: "سُبْحَانَ رَبِّيَ الْعَظِيمِ", trans: "<b>Step 3 (Ar-Ruku):</b> Bow down keeping back straight. Recite 'Subhana Rabbiyal Azeem' 3 times." },
                4: { arabic: "سَمِعَ اللهُ لِمَنْ حَمِدَهُ ... رَبَّنَا وَلَكَ الْحَمْدُ", trans: "<b>Step 4 (Qaumah):</b> Stand back straight up from Ruku. Recite 'Sami Allahu Liman Hamidah' followed by 'Rabbana Lakal Hamd'." },
                5: { arabic: "سُبْحَانَ رَبِّيَ الأَعْلَى", trans: "<b>Step 5 (As-Sujud):</b> Prostrate with knees, hands, nose, and forehead touching. Recite 'Subhana Rabbiyal A'la' 3 times." },
                6: { arabic: "التَّحِيَّاتُ لِلَّهِ وَالصَّلَوَاتُ وَالطَّيِّبَاتُ السَّلَامُ عَلَيْكَ أَيُّهَا النَّبِيُّ وَرَحْمَةُ اللَّهِ وَبَرَكَاتُهُ السَّلَامُ عَلَيْنَا وَعَلَىٰ عِبَادِ اللَّهِ الصَّالِحِينَ أَشْهَدُ أَنْ لَا إِلَهَ إِلَّا اللَّهُ وَأَشْهَدُ أَنَّ مُحَمَّدًا عَبْدُهُ وَرَسُولُهُ", trans: "<b>Step 6 (Tashahhud & Salaam):</b> Sit comfortably. Recite Attahiyyat, Durood Ibrahim, and turn head right then left saying 'Assalamu Alaikum' to finish." }
            }
        };

        function toggleProgressPanel() {
            const panel = document.getElementById('progressPanel');
            panel.style.display = (panel.style.display === 'block') ? 'none' : 'block';
        }

        function loadCategoryData(category, id) {
            const outputBox = document.getElementById(`${category}-output`);
            if (id === "" || !databaseReplica[category][id]) { outputBox.style.display = 'none'; return; }

            document.getElementById(`${category}-arabic`).innerHTML = databaseReplica[category][id].arabic;
            document.getElementById(`${category}-trans`).innerHTML = databaseReplica[category][id].trans;
            outputBox.style.display = 'block';

            const xhr = new XMLHttpRequest();
            xhr.open("POST", "save_learning_progress.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    if(xhr.responseText.trim() === "SUCCESS_SAVED") {
                        liveTracker[category]++;
                        document.getElementById(`p-${category}`).innerText = liveTracker[category];
                    }
                }
            };
            xhr.send("topic_type=" + encodeURIComponent(category) + "&item_id=" + id);
        }
    </script>
</body>
</html>