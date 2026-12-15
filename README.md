
# Teamyong

ITM 112 and Free Elec 104 - Finals Project

## Project Overview

Teamyong is a web and mobile team member management system.
It integrates the existing Laravel web application with a
React Native mobile application using RESTful APIs.

Both applications share the same MySQL database, allowing
member information and profile pictures to be synchronized.

## Group Members

| Name | Role |
|---|---|
| Kenneth Castro | Leader |
| Shanice Lumen | Member |
| Alexzah Gwen Giangan | Member |
| Rey Steven Mediana | Member |
| Vincent Colorada | Member |

## Technologies Used

- Laravel 12
- PHP 8.2
- MySQL
- Laravel Sanctum
- React Native
- Expo SDK 58
- Expo SecureStore
- Expo Image Picker
- Expo Image Manipulator
- Expo FileSystem
- React Navigation
- HTML, CSS and JavaScript
- Git and GitHub

## System Features

### Web Application

- User authentication
- About Us and member profile cards
- Add, edit and delete members
- Upload and change profile pictures
- Member biography and course information
- Social media profile links
- Search members
- Responsive purple and yellow interface

### Mobile Application

- Token-based authentication
- Persistent login using SecureStore
- Dynamic member directory
- Detailed member profiles
- Add, edit and delete members
- Profile picture upload from phone gallery
- Automatic JPEG conversion and compression
- Search functionality
- Pull-to-refresh
- Loading indicators
- Error and validation handling
- Stack navigation
- Automatic directory refresh every 15 seconds

## System Architecture

React Native Mobile App
        |
        | REST API / JSON
        |
Laravel Backend and Web Application
        |
        | Database Connection
        |
MySQL Database

The web and mobile applications use one shared Laravel
backend and MySQL database.

## Requirements

- PHP 8.2 or compatible version
- Composer
- XAMPP with MySQL
- Node.js and npm compatible with Expo SDK 58
- Git
- Expo Go on a physical mobile device

## Laravel Setup

Open a terminal in the main project folder.

Install PHP dependencies:

    composer install

Create the environment configuration:

    Copy-Item .env.example .env

Generate the application key:

    php artisan key:generate

Start MySQL using XAMPP.

Create a database named team_db using phpMyAdmin.

Configure the database in the .env file:

    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=team_db
    DB_USERNAME=root
    DB_PASSWORD=

Adjust the database credentials when necessary.

Run the database migrations:

    php artisan migrate

For a new empty database only:

    php artisan db:seed --class=TeamSeeder

Configure public photo storage:

    php artisan storage:link

Clear cached configuration:

    php artisan optimize:clear

Start the Laravel development server:

    php artisan serve --host=0.0.0.0 --port=8000

Open the website:

    http://127.0.0.1:8000

Use an authorized local account to log in.

Do not overwrite an existing .env file or run migrate:fresh
on a database containing important records.

## Mobile Application Setup

Open another terminal in the mobile folder:

    cd mobile

Install dependencies:

    npm install

Check Expo compatibility:

    npx expo-doctor

Find the laptop IPv4 address:

    ipconfig

Update the SERVER constant in mobile/App.js using the
actual laptop IPv4 address.

Example:

    const SERVER = 'http://172.20.10.2:8000';

The IP address may change when reconnecting to a network.

Start Expo:

    npx expo start --clear

Scan the QR code using a physical mobile device with Expo Go.

Enter the correct Laravel server URL and authorized
account credentials on the login screen.

## Personal Hotspot Demonstration

The system can run locally without online hosting.

1. Enable mobile data and Personal Hotspot.
2. Connect the laptop to the phone hotspot.
3. Set the trusted hotspot network to Private in Windows.
4. Start XAMPP MySQL.
5. Start the Laravel server.
6. Check the laptop IPv4 address.
7. Update the mobile SERVER constant if necessary.
8. Start Expo and scan the QR code.
9. Log in and test the application.

The laptop must remain running during the demonstration.

## API Documentation

Base URL:

    http://YOUR-IP:8000/api

Required request header:

    Accept: application/json

For JSON requests:

    Content-Type: application/json

For protected endpoints:

    Authorization: Bearer YOUR_TOKEN

### API Endpoints

| Method | Endpoint | Payload | Authentication | Success |
|---|---|---|---|---|
| POST | /login | email, password | No | 200 |
| GET | /members | None | No | 200 |
| GET | /members/{id} | None | No | 200 |
| GET | /me | None | Yes | 200 |
| POST | /logout | None | Yes | 200 |
| POST | /members | Member fields | Yes | 201 |
| PUT | /members/{id} | Member fields | Yes | 200 |
| DELETE | /members/{id} | None | Yes | 204 |
| POST | /members/{id}/photo | Multipart photo | Yes | 200 |

### Member Payload

Required fields:

- fullname
- position
- course

Optional fields:

- email
- bio
- facebook_url
- github_url
- linkedin_url

Example JSON:

    {
      "fullname": "Sample Member",
      "position": "Member",
      "course": "BSIT",
      "bio": "Information Technology student",
      "facebook_url": null,
      "github_url": null,
      "linkedin_url": null
    }

Public member responses include the member ID, profile
information, social links and photo_url.

Private email addresses, passwords and tokens are not
included in public member responses.

### Profile Picture Upload

Endpoint:

    POST /api/members/{id}/photo

Request format:

    multipart/form-data

Field name:

    photo

Accepted formats:

- JPEG
- PNG
- WebP

Maximum file size: 5 MB.

The mobile application converts selected images to JPEG
before uploading them to Laravel.

### HTTP Status Codes

| Code | Description |
|---|---|
| 200 | Successful request |
| 201 | Member successfully created |
| 204 | Member successfully deleted |
| 401 | Invalid credentials or authentication token |
| 404 | Member not found |
| 422 | Validation error |
| 429 | Too many requests |
| 500 | Internal server error |

## Authentication and Security

Laravel Sanctum provides token-based authentication.

Mobile authentication tokens are stored using Expo
SecureStore and revoked during successful logout.

Create, update, delete and photo upload endpoints require
authentication.

Public profile information must only contain information
and pictures shared with the members' consent.

The local HTTP development server is intended for trusted
networks only. Production deployment requires HTTPS and
secure credentials.

## Data Synchronization

The website and mobile application share the same database.

Changes are available through the Laravel API after saving.
The mobile directory refreshes automatically every 15
seconds while focused and supports manual pull-to-refresh.

The system uses API polling rather than WebSocket-based
real-time communication.

## Testing Status

- Laravel website: Working
- MySQL database: Working
- REST API: Working
- Sanctum authentication: Working
- Persistent mobile login: Tested
- Mobile member creation: Working
- Mobile member updates: Working
- Mobile member deletion: Working
- Profile picture upload: Working
- Web and mobile synchronization: Tested
- Physical iPhone demonstration: Tested
- Personal Hotspot connection: Tested
- Expo Doctor compatibility check: Passed

The project has been tested locally using Expo Go.
Online hosting and standalone Android APK builds are
not included in the current demonstration setup.

## GitHub Repository

This repository contains both the Laravel backend and
the React Native mobile application.

Sensitive environment files, dependencies, database
backups and private profile pictures are excluded.

## Academic Purpose

Developed as a combined finals project for:

- ITM 112
- Free Elec 104 - Integrative Programming and Technologies 2

Teamyong - 2026
