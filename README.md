# 📱 Evalock
> **Smart Presentation Evaluation & Feedback System**

[![Flutter](https://img.shields.io/badge/Flutter-3.0%2B-02569B?logo=flutter)](https://flutter.dev)
[![Backend](https://img.shields.io/badge/PHP-8.0%2B-777BB4?logo=php)](https://www.php.net)
[![AI](https://img.shields.io/badge/AI-Google%20Gemini-4285F4?logo=google)](https://deepmind.google/technologies/gemini/)
[![Security](https://img.shields.io/badge/Security-Role%20Based-green)]()

**Evalock** is a Flutter-based mobile application designed to digitize the academic defense process. It bridges the gap between students and evaluators using real-time synchronization, role-based security, and AI-driven performance analysis.

## 🚀 Key Features

### 🎓 For Students
* **Secure Access:** Join specific presentation rooms via unique 4-digit codes.
* **AI Performance Analysis:** Get instant, AI-generated summaries of your performance (Powered by **Google Gemini**).
* **Preparation Mode:** Generate custom viva questions and slide outlines for any topic instantly.
* **Live Dashboard:** View real-time feedback and statistical breakdowns.

### 🛡️ For Evaluators & Admins
* **Role-Based Control:** Distinct panels for Super Admins, Creators, and Students.
* **Real-Time Grading:** Evaluate students live with instant server synchronization.
* **Custom Criteria:** Create dynamic evaluation rubrics (Quantitative marks vs. Qualitative comments).
* **Toggle Controls:** Instantly hide/show presentations or release/lock results.

## 📸 App Screenshots

| **Admin & Control** | **Student Performance** | **AI Analysis** |
|:---:|:---:|:---:|
| <img src="screenshots/1_admin_home.jpeg" width="250"> | <img src="screenshots/2_student_stats.jpeg" width="250"> | <img src="screenshots/3_ai_feedback.jpeg" width="250"> |
| **Secure Dashboard** <br> Manage visibility & results | **Performance Hub** <br> Visual stats & summaries | **Gemini AI Engine** <br> Instant personalized feedback |

<br>

| **Management Tools** | **AI Preparation** | **Secure Access** |
|:---:|:---:|:---:|
| <img src="screenshots/4_create_presentation.jpeg" width="250"> | <img src="screenshots/5_ai_prep.jpeg" width="250"> | <img src="screenshots/6_login.jpeg" width="250"> |
| **Dynamic Creation** <br> Custom codes & criteria | **Viva Prep Studio** <br> Generate slides & questions | **Authentication** <br> Secure university portal |

---

## 🛠️ Technology Stack

| Domain | Technology | Description |
| :--- | :--- | :--- |
| **Frontend** | **Flutter (Dart)** | Cross-platform mobile UI with Material Design & HCI principles. |
| **Backend** | **PHP (REST API)** | Custom lightweight API handling secure data transactions. |
| **Database** | **MySQL** | Relational database for storing users, logs, and evaluations. |
| **AI Engine** | **Google Gemini** | Generative AI for viva preparation and analysis. |
| **Notifications** | **OneSignal** | Push notifications for updates. |

---

## ⚙️ Installation & Setup

1.  **Clone the Repo:**
    ```bash
    git clone [https://github.com/useratnns/evalock.git](https://github.com/useratnns/evalock.git)
    ```
2.  **Install Dependencies:**
    ```bash
    flutter pub get
    ```
3.  **Configure API Keys:**
    * The source code contains placeholders (e.g., `YOUR_API_KEY`).
    * Navigate to `lib/screens/admin_dashboard.dart` and insert your own Google Gemini Key.
4.  **Run the App:**
    ```bash
    flutter run
    ```

---

## 👨‍💻 Development Team

* **Muhammad Usman** – Lead Developer, Backend Architecture & AI Integration
* **Muhammad Ahmad** – UI/UX Design, Support & Testing

---
*Developed for BSCS Final Year Project at Baba Guru Nanak University.*