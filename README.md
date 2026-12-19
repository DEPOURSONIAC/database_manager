# database_manager

## 1. Overview

Database Manager is a local web application designed to manage and browse multiple SQLite databases through a single interface.

The application is developed using native procedural PHP, following an MVC (Model, View, Controller) architecture.

It runs on Linux with Apache2.

The goal is to provide a simple and lightweight interface for importing, managing, and exploring SQLite databases without modifying their contents.

## 2. Technologies

- PHP 8.4+
- SQLite
- PDO SQLite
- HTML5
- CSS3
- JavaScript
- Bootstrap 5
- Apache2

## 3. Objectives

- Import SQLite databases.
- Add existing databases.
- Display registered databases.
- Browse database contents.
- Explore tables and views.
- Display table data.
- Filter data by column.
- Sort and paginate results.
- Delete databases.
- Centralize database management from a home page.

## 4. Features

### 4.1. Home Page

The home page serves as the central entry point of the application.

It allows users to:

- Present the project.

### 4.2. Database Explorer

Each database has its own dedicated page.

This page allows users to:

- Display the name of the selected database.
- Display the list of tables and views.
- Select a table to browse.
- Access general database information.

### 4.3. Data Browsing

The data browsing feature allows users to select a table.

**Full Data Display**

- Display all data contained in a table.
- View results in an HTML table.

All database browsing operations are performed in read-only mode.

## 5. Constraints

- SQLite only.
- Local application.
- Native procedural PHP, without classes.
- MVC architecture.
- Read-only access to browsed databases.
- No SQL editor.
- No data modification.
- No table creation or modification.
- File imports and deletions must only be performed through the designated application features.
- Store each database in its own dedicated directory.
- Protect internal files against direct HTTP access.

## 6. Project Architecture

```text
DatabaseManager/
│
├── app/
│   ├── controllers/
│   │   ├── HomeController.php
│   │   ├── DatabaseController.php
│   │   ├── ImportController.php
│   │   └── TableController.php
│   │
│   ├── models/
│   │   ├── DatabaseModel.php
│   │   └── TableModel.php
│   │
│   └── views/
│       ├── home.php
│       ├── about.php
│       ├── databases.php
│       ├── database/
│       │   ├── index.php
│       │   └── table.php
│       └── import/
│           └── index.php
│
├── config/
│   ├── .htaccess
│   ├── application.db
│   ├── application.sql
│   ├── config.php
│   └── database.php
│
├── core/
│   ├── .htaccess
│   ├── bootstrap.php
│   ├── helpers.php
│   ├── router.php
│
├── includes/
│   ├── header.php
│   └── footer.php
│
├── public/
│   ├── index.php
│   ├── .htaccess
│   │
│   └── assets/
│       ├── css/
│       │   ├── style.css
│       │   ├── bootstrap.css
│       │   └── database.css
│       │
│       ├── js/
│       │   └── main.js
│       │
│       └── images/
│           └── logo.png
│
├── storage/
│   ├── databases/
│   │   ├── ecommerce/
│   │   │   ├── ecommerce.db
│   │   │   └── ecommerce.sql
│
│
└── README.md
```

## 7. Directory Responsibilities

| Directory | Purpose |
|---|---|
| app/controllers | Handles HTTP requests and coordinates application logic |
| app/models | Handles SQLite database access and data retrieval |
| app/views | Contains PHP/HTML user interfaces |
| config | Contains application configuration and the internal SQLite database |
| core | Handles initialization, routing, shared functions, and security |
| includes | Contains shared interface components |
| public | Application entry point and publicly accessible assets |
| storage/databases | Stores imported SQLite databases |

## 8. Database Storage and Organization

### 8.1. Main Directory

All databases managed by the application are stored in:

`storage/databases/`

Each database has its own dedicated directory, whose name must match the database name exactly.

### 8.2. File Organization

Each directory must contain exactly two files:

- `name.db`: SQLite database file used for browsing.
- `name.sql`: SQL script corresponding to the database.

The directory name, SQLite filename, and SQL script filename must be identical. Only the file extensions differ.

### 8.3. Directory Structure Example

```text
storage/
└── databases/
    │
    ├── ecommerce/
    │   ├── ecommerce.db
    │   └── ecommerce.sql
    │
    ├── blog/
    │   ├── blog.db
    │   └── blog.sql
    │
    └── inventory/
        ├── inventory.db
        └── inventory.sql
```

Another example for a database named `clients`:

```text
storage/databases/clients/
├── clients.db
└── clients.sql
```

### 8.4. Storage Rules

1. Each database must have its own directory.
2. The directory name must match the database name.
3. The SQLite file must have the same name as its directory, with the `.db` extension.
4. The SQL script must have the same name as its directory, with the `.sql` extension.
5. Each directory must contain only the files associated with its database.
6. Databases must be registered in the internal database `config/application.db`.
7. The `.db` file is the source of truth for database browsing.
8. The `.sql` file contains the exported SQL script corresponding to the database.

### 8.5. Internal Application Database

The `config/application.db` database is reserved exclusively for the internal operation of Database Manager.

It stores the information required to manage registered databases:

- Database ID.
- Database name.
- Associated directory name.
- Registration date.

It does not contain any data from external databases.

The `config/application.sql` file contains the SQL script required to create the structure of this internal database.

### 8.6. Database Import

When a SQLite database is imported:

1. The uploaded file is validated to ensure that it is a usable SQLite database.
2. The database name is determined and validated.
3. A directory with that name is created inside `storage/databases/`.
4. The SQLite file is placed in this directory and renamed to match the directory name.
5. The corresponding SQL script is generated.
6. A reference to the database is registered in `config/application.db`.
7. Temporary files are deleted.

Example after importing:

```text
storage/databases/
└── ecommerce/
    ├── ecommerce.db
    └── ecommerce.sql
```

### 8.7. Database Deletion

When a database is permanently deleted:

1. The user must be asked for confirmation.
2. The associated directory must be identified and validated.
3. The database files must be deleted.
4. The database directory must be removed.
5. The corresponding reference must be deleted from `config/application.db`.

Deletion must only be performed within authorized directories.

## 9. Security

The application must comply with the following security requirements:

### 9.1. SQLite Database Access

- Open external databases in SQLite read-only mode.
- Enable `PRAGMA query_only = ON`.
- Never perform modification operations on browsed databases.

### 9.2. File Protection

- Validate and secure file paths.
- Prevent access outside `storage/databases/`.
- Validate imported SQLite files.
- Validate database names and directory names.
- Prevent accidental overwriting of existing databases.
- Never expose internal directories directly through Apache.

### 9.3. Query Protection

- Escape all data displayed in HTML.
- Use prepared statements whenever necessary.
- Validate table and column names before using them in queries.

### 9.4. Server Configuration

- Use `public/` as the Apache document root.
- Block direct HTTP access to the `config/`, `core/`, and `storage/` directories.
- Run the application locally on `127.0.0.1` / `localhost`.

## 10. Development Roadmap

Development will be carried out progressively according to the following steps:

1. Project initialization and PHP configuration.
2. Implementation of the MVC architecture.
3. Apache2 configuration and entry point setup.
4. Creation of the internal SQLite database.
5. Development of database management features.
6. Development of SQLite database import functionality.
7. Development of database deletion functionality.
8. Development of the home page.
9. Development of the database explorer.
10. Development of table data browsing.
11. Documentation and finalization.

## 11. Acceptance Criteria

The application will be considered functional when it allows users to:

- Import a SQLite database.
- Add an existing database.
- Create a dedicated directory for each database.
- Generate both `.db` and `.sql` files using the same name as their directory.
- Register database references in the internal database.
- Display the total number of registered databases.
- List available databases.
- Open a database from the home page.
- Explore its tables and views.
- Browse the data contained in a table.
- Delete a database after confirmation.
- Correctly delete the database directory, its files, and its corresponding database reference.
- Guarantee that no data from browsed databases can be modified through the application.

## 12. Completed Features

1. Home
2. About
3. Databases
4. Database
5. Table
6. Import
7. Delete
8. Import

---

## 13. Setting Permissions

```bash
# Grant read and write permissions
sudo chmod -R a+rwx gestionnaire_bdd
```

- `sudo`: Executes the command with administrator privileges.
- `-R`: Applies permissions recursively to all files and subdirectories.

**End of Specifications.**