# CRUD Mahasiswa PHP

A simple student data management system built with native PHP and MySQL.

## Features

* Add new student data
* Display student data
* Update student data
* Delete student data
* Validate duplicate NIM (NIM must be unique)

## Technologies Used

* PHP Native
* MySQL
* XAMPP
* phpMyAdmin

## Database Structure

Database name: `crud_mhs`

Table: `data_mahasiswa`

Columns:

* `id`
* `nama`
* `nim`
* `jurusan`

## How to Run

1. Clone this repository
2. Move the project folder into `xampp/htdocs/`
3. Start Apache and MySQL in XAMPP
4. Open phpMyAdmin
5. Import `crud_mhs.sql`
6. Run the project in browser:

```text
http://localhost/crud-mahasiswa-php/
```

## Notes

* NIM cannot be duplicated
* Make sure the database name matches the configuration in `koneksi.php`
