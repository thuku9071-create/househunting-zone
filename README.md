# 🏠 HouseHunting Zone

**A web-based student housing search system designed for DeKUT University students.**

[Live Demo](https://househunting-zone.great-site.net)

## 📖 Project Overview
Finding off-campus housing is traditionally a physically demanding and time-consuming process. Students often waste hours walking through neighborhoods relying on word-of-mouth, only to find houses are fully booked or unsafe. 

**HouseHunting Zone** solves this by digitizing the experience. Instead of physical legwork, students can log in from their phones to browse verified listings, filter by budget or amenities (like Wi-Fi), and connect directly with landlords. This platform saves students time and energy while promoting safety through in-person verification warnings.

## ✨ Key Features

### 🔒 Role-Based Access Control
The system adapts to the user:
*   **Guests:** Can search and filter houses.
*   **Students:** Can save favorites and manage their profile.
*   **Landlords:** Can list new properties and manage their listings.
*   **Admin:** Full system oversight.

### 📶 Dynamic Amenity Filtering
Students can filter houses by specific needs, including a dedicated **Wi-Fi availability** indicator, which is crucial for modern students.

### 🛡️ User Safety First
The platform includes built-in safety tooltips on contact buttons, reminding students to **never send money before physically viewing a house** and verifying the landlord's identity.

### ❤️ Favorites System
Logged-in students can "heart" houses they like to compare them later without losing track.

## 🛠️ Tech Stack

*   **Backend:** PHP (Secure prepared statements to prevent SQL injection)
*   **Database:** MySQL
*   **Frontend:** HTML5, CSS3, JavaScript
*   **Hosting:** InfinityFree
*   **Security:** Google Safe Browsing Verified, Password Hashing (Bcrypt)

## 🚀 Installation & Setup

To run this project locally:

1.  **Clone the repository:**
    ```bash
    git clone https://github.com/thuku9071-create/househunting-zone.git
    ```
2.  **Database Setup:**
    *   Create a MySQL database (e.g., `househunting_db`).
    *   Import the SQL structure (tables: `users`, `houses`, `house_photos`, `favorites`).
3.  **Configuration:**
    *   Create a file named `db.php` in the root directory.
    *   Add your database credentials:
        ```php
        <?php
        $host = "localhost";
        $username = "your_username";
        $password = "your_password";
        $dbname = "househunting_db";
        $conn = new mysqli($host, $username, $password, $dbname);
        ?>
        ```
4.  **Run:** Open the folder in a local server environment like XAMPP or WSL.

## 🔮 Future Roadmap
*   **M-Pesa Integration:** For secure deposit handling (Phase 2).
*   **Custom Domain:** Migration to a `.co.ke` domain for enhanced trust.
*   **Map Integration:** Visualizing house locations relative to campus gates.

## 📄 License
This project is open-source and available for educational purposes.