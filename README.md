# Student Admissions Inquiry System

A ticket-based web application where students can ask the Admissions Department a question, report a problem, and follow the answer through to resolution — all in one threaded ticket. Built with **object-oriented PHP** and **MySQL**.

> Web Programming II project — Faculty of Computer, Al-Aqsa University, Gaza.

---

## Features

- **Student accounts** — register (first name, last name, email, password), login, logout, and edit profile. Passwords are hashed; sessions identify the signed-in user.
- **Admissions administrator** — a preconfigured admin account with a dashboard listing every ticket (student, subject, date, status). Each student sees only their own tickets.
- **Ticket workflow**
  - **Open** — the student submits a subject, category (registration / documents / general), and question. Status is set to *Open* automatically.
  - **In Progress** — the first Admissions reply moves the ticket to *In Progress*. Both sides keep replying in one chronological thread.
  - **Closed** — Admissions can close a ticket. Afterwards both parties can still read it, but the server rejects any further replies.
- **Activity log** — every open/close appends one line to `logs/ticket_activity.log` (timestamp, action, ticket id, user id), append-only, with no sensitive content.
- **Bonus** — status and category filters on the Admissions dashboard.

## Tech stack

- PHP 8.3 (OOP, PDO with prepared statements)
- MySQL / MariaDB
- Apache (XAMPP)
- Plain HTML & CSS (RTL Arabic UI)

## OOP structure

| Class | Responsibility |
|-------|----------------|
| `Database` | Manages the MySQL connection through PDO. |
| `User` | Registration, login, profile editing, lookups. |
| `Ticket` | Opening, closing, status changes, and ticket queries. |
| `TicketReply` | Adding replies and loading a ticket's thread. |
| `Logger` | Appends ticket activity to the log file. |

## Project structure

```
├── classes/            OOP classes (Database, User, Ticket, TicketReply, Logger)
├── css/style.css       Styles (RTL)
├── font/               Cairo font
├── images/logo.png     University logo
├── logs/               ticket_activity.log (created at runtime)
├── database.sql        Schema + sample data
├── init.php            Bootstrap: session, classes, connection, auth guards
├── index.php           Routes to the right dashboard or login
├── register.php        Sign up
├── login.php           Sign in
├── logout.php          Sign out
├── profile.php         Edit profile
├── dashboard.php       Student dashboard
├── admin_dashboard.php Admissions dashboard (+ filters)
├── ticket_create.php   Open a ticket
└── ticket_view.php     Thread, replies, close
```

## Setup

1. Install and start **XAMPP** (Apache + MySQL).
2. Place the project so Apache can serve it, e.g. copy it into `C:\xampp\htdocs\admissions` (or create a junction to it).
3. Import the database: open **phpMyAdmin → Import**, choose `database.sql`, and run it. This creates the `admissions_db` database with its three tables and sample data.
4. Open **http://localhost/admissions/** in your browser.

> Default connection settings (in `classes/Database.php`): host `localhost`, database `admissions_db`, user `root`, empty password — the XAMPP defaults. Adjust them if your MySQL differs.

## Demo accounts

| Role | Email | Password |
|------|-------|----------|
| Admissions admin | `admin@aqsa.edu` | `Admin@123` |
| Student | `ahmad@students.edu` | `Student@123` |
| Student | `sara@students.edu` | `Student@123` |

*(Sample accounts for local testing only.)*

## Demonstrating a ticket

1. Sign in as a **student** and open a new ticket (subject, category, question) → status becomes *Open*.
2. Sign in as the **admin**, open the ticket, and reply → status becomes *In Progress*.
3. The student replies in the same thread; the conversation shows in chronological order.
4. The admin closes the ticket → status becomes *Closed* and further replies are rejected.
5. Check `logs/ticket_activity.log` for the `OPENED` and `CLOSED` entries.

## Security

- Passwords hashed with `password_hash` / verified with `password_verify`.
- All queries use PDO prepared statements.
- Session-based role and ownership checks: students reach only their own tickets; only Admissions can close tickets; replies to closed tickets are rejected server-side.
