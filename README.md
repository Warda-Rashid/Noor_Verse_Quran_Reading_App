# Noor_Verse_Quran_Reading_App
# 📿 NoorVerse: An Interactive Islamic Learning & Progress Tracking Portal

**NoorVerse** is a web-based educational portal designed to provide users with an elegant, structured, and interactive platform for spiritual learning and self-assessment. Built using a backend PHP architecture connected to a localized XAMPP server environment, the system bridges fundamental Islamic learning materials with automated session tracking, active metrics tracking, and a digital tally utility.

---

## 🎨 Design & Aesthetic Theme
The application is designed around an inviting, clean, and professional color palette intended to provide a serene user experience:
* **Primary Background:** Baby Pink (`#FFF0F5`)
* **Card & Form Accents:** Deep Pink (`#FFB6C1` / `#FF69B4`)
* **Typography & Headers:** Metallic Gold (`#D4AF37` / `#AA7C11`)
* **Containers:** Pure White (`#FFFFFF`)

---

## 🚀 Key Features

### 👤 User Portal
* **Secure Authentication:** User registration and login forms protected by PHP Prepared Statements and secure `PASSWORD_BCRYPT` encryption.
* **Personalized Gateway:** Contextualized greetings (`Assalamu Alaikum, [Username]!`) with an automated "Verse of the Day" script that displays random Qur'anic reminders upon refresh.
* **Spiritual Learning Hub:**
    * **Al-Quran:** 15 curated Qur'anic Ayat complete with precise translations.
    * **Kalma Module:** Accessible presentation of the 6 Islamic Kalmas with step-by-step translations.
    * **Hadith Portal:** 15 moral and spiritual Hadith narrations with comprehensive meanings.
    * **Namaz Guide:** A step-by-step programmatic walk-through of daily prayer (Salah) requirements.
* **Interactive Utilities:**
    * **Non-Repeating Quiz Engine:** A dynamic 10-question evaluation form utilizing selection parameters to prevent question repetition within the same cycle.
    * **Digital Tasbhee Counter:** A lightweight JavaScript-powered tracking panel with an instantaneous global reset mechanism for daily Dhikr.
    * **Real-time Progress Tracker:** Connects to the user database to display historical test attempts, scores, and completion metrics.

### 🛠️ Administrative Control Panel
* **System Aggregations:** Access layer displaying metrics like total registered users, current system dataset sizes, and row balances using SQL count indicators.
* **Content Management (CRUD):** Scalability parameters allowing direct visibility over backend elements for updates or deletions inside the XAMPP database workspace.

---

## 💻 Tech Stack & Environment

* **Frontend Framework:** HTML5, CSS3 (Custom Variables, Flexbox, CSS Grid), JavaScript (ES6 state tracking)
* **Backend Logic:** PHP (Hypertext Preprocessor)
* **Database Management:** MySQL Server (Relational Design)
* **Environment & Tooling:** Visual Studio Code (IDE), XAMPP Control Panel (Apache & MySQL local server modules)

---


├── logout.php            # Active user session destruction setup
└── README.md             # Project documentation (this file)
