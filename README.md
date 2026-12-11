# Period Tracker

A web-based menstrual cycle tracking application designed to help individuals monitor their menstrual cycles, understand mood patterns, and maintain better awareness of their menstrual health.

The application provides a simple interface for users to create an account, record period information, and manage their tracking experience.

## Features

- **User Registration:** Create a personal account.
- **User Login:** Securely access the application using registered credentials.
- **Period Tracking:** Record and manage menstrual cycle information.
- **Mood Tracking:** Track mood-related information through a dedicated section.
- **Personal Dashboard:** Access tracking features from a central dashboard.
- **Database Integration:** Store and retrieve user and tracking information using MySQL.
- **Logout:** End the current user session.

## Tech Stack

| Technology | Purpose |
|---|---|
| HTML | Page structure |
| CSS | Styling and layout |
| JavaScript | Client-side interactions |
| PHP | Server-side functionality |
| MySQL | Database management |

## Project Structure

```text
periods_tracker/
│
├── dashboard.php      # User dashboard
├── db_connect.php     # Database connection
├── db_setup.sql       # Database setup script
├── index.html         # Main entry page
├── login.php          # User login
├── logout.php         # User logout
├── mood.php           # Mood tracking functionality
├── register.php       # User registration
├── save_period.php    # Save period information
├── script.js          # JavaScript functionality
├── style.css          # Application styling
└── tracker.php        # Period tracking page
```

## Getting Started

Follow these steps to run the project locally.

### Prerequisites

Make sure you have installed:

- PHP
- MySQL
- Apache Server
- XAMPP (recommended for local development)

### Installation

**1. Clone the repository**

```bash
git clone <your-repository-url>
```

**2. Move the project into the XAMPP directory**

Place the project folder inside:

```text
C:\xampp\htdocs\
```

**3. Start the local server**

Open the XAMPP Control Panel and start:

- Apache
- MySQL

**4. Create the database**

- Open `http://localhost/phpmyadmin`
- Create a database using the name expected by your application.
- Import the `db_setup.sql` file into that database.

**5. Configure the database connection**

Open `db_connect.php` and update the database credentials according to your local MySQL configuration.

**6. Run the application**

Open your browser and visit:

```text
http://localhost/periods_tracker/
```

You can now register an account and explore the application.

## Learning Outcomes

Through this project, I gained practical experience in:

- Building dynamic web applications using PHP.
- Connecting a PHP application with a MySQL database.
- Implementing user registration and login functionality.
- Working with database queries and storing user information.
- Using JavaScript to add client-side interactions.
- Organizing a multi-page web application.

## Future Improvements

- Improve cycle prediction and tracking insights.
- Add visual representations of cycle history.
- Enhance mood tracking and personalized insights.
- Improve responsive design and overall user experience.
- Add more detailed cycle-related analytics.

## Disclaimer

This application is intended for personal cycle tracking and informational purposes only. It is not a substitute for professional medical advice or diagnosis.

---

**Developed by Deekhita Bohidar**

