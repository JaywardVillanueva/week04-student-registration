# Student Registration System

## 1. Project Title

**Student Registration System — Laravel Forms, Validation, and File Upload**

This project was developed for **ITST 302 – Client-Server Technologies, Week 4 Laboratory Activity, Mini Project 03**. The application demonstrates Laravel form processing, server-side validation, flash messages, profile-picture upload, and MySQL database integration.

---

## 2. Introduction

A Student Registration System is a web-based application used to collect, validate, store, and display student information digitally. Instead of relying on paper-based registration, the system allows students to submit their information through an online form and receive immediate feedback when their submission is successful or contains invalid data.

Data validation is important because information entered by users cannot automatically be assumed to be correct or safe. Validation prevents incomplete, incorrectly formatted, duplicated, or inappropriate data from being stored in the database. It also improves the reliability of information used by other parts of an application.

Registration systems are common in enterprise applications such as universities, companies, hospitals, banks, and government systems. They provide a structured way to collect user information while connecting the interface, application logic, database, and file storage.

This project implements these concepts using Laravel, Blade templates, Laravel validation, Laravel Storage, and a MySQL database.

---

## 3. Objectives

The project objectives are to:

- Develop a registration form using Blade templates.
- Process client requests using a Laravel controller.
- Implement server-side validation.
- Prevent invalid submissions.
- Display validation errors and success flash messages.
- Upload and securely store a student profile picture.
- Store student information in a MySQL database.
- Display registered student details after successful registration.
- Understand Laravel's request lifecycle.
- Document the development process using Markdown.
- Practice Git version control and portfolio development.

---

## 4. Laravel Request Lifecycle

The registration request follows this general process:

**Browser → Route (`web.php`) → Controller (`StudentController@store`) → Validation (`$request->validate()`) → Model (`Student::create()`) → MySQL Database → Response**

### Step-by-step explanation

1. **Browser**  
   The student opens the registration page, enters the required information, selects a profile picture, and submits the form.

2. **Route (`web.php`)**  
   Laravel receives the HTTP request and uses the registered route to determine which controller method should process it.

3. **Controller (`StudentController@store`)**  
   The `store()` method receives the request and coordinates validation, file handling, database creation, and the final response.

4. **Validation (`$request->validate()`)**  
   Laravel checks whether the submitted information follows the defined validation rules. If validation fails, Laravel returns the user to the form with validation errors.

5. **Model (`Student::create()`)**  
   When the information is valid, the Student model is used to create the database record.

6. **Database (MySQL)**  
   The validated student information is stored in the `students` table. The database stores the profile-picture path rather than the image file itself.

7. **Response**  
   After successful registration, the application redirects the user to the student profile page and displays a success flash message.

### Request Lifecycle Diagram

The complete diagram is included in:

`documentation/laravel-request-lifecycle.svg`

---

## 5. Validation Rules

The project uses server-side validation to protect the database from invalid submissions.

| Field | Validation | Purpose |
|---|---|---|
| Student ID | `required`, `unique` | Ensures an ID is provided and prevents duplicate student IDs. |
| First Name | `required`, `string`, `max:100` | Ensures the first name is present and stored as text. |
| Last Name | `required`, `string`, `max:100` | Ensures the last name is present and stored as text. |
| Email | `required`, `email`, `unique` | Ensures a valid email format and prevents duplicate email addresses. |
| Mobile Number | `required`, `numeric` | Ensures a mobile number is supplied in numeric form. |
| Program | `required` | Prevents registration without a selected program. |
| Profile Picture | `required`, `image`, `mimes:jpg,jpeg,png`, `max:2048` | Allows only supported image formats and limits the uploaded file size. |

The activity also requires the other student-information fields such as middle name, gender, date of birth, year level, and address to be handled according to the form requirements.

### Why validation matters

Validation improves data quality and prevents incomplete or improperly formatted information from entering the system. Unique rules are especially important for identifiers such as Student ID and email addresses because duplicate values can make records difficult to distinguish.

Image validation is also important because uploaded files should not be treated as ordinary user input. Restricting the file type and file size reduces unnecessary storage usage and helps prevent inappropriate files from being uploaded.

---

## 6. File Upload

The registration system allows the student to upload a profile picture.

The project follows the activity requirements:

- The uploaded image is validated as an image.
- Supported formats are JPG, JPEG, and PNG.
- The maximum file size is 2048 KB.
- The file is stored using Laravel Storage.
- The database stores the file path.
- The uploaded image is displayed on the student profile page.
- The application uses `php artisan storage:link` so files stored in the public storage location can be accessed by the application.

The database therefore contains the reference/path to the image rather than storing the image itself as binary data.

---

## 7. Database Design

The system uses a single `students` table.

### Table Structure

| Column | Type | Constraint / Description |
|---|---|---|
| `id` | bigint | Primary key |
| `student_id` | string | Required, unique |
| `first_name` | string | Required |
| `middle_name` | string | Nullable / optional |
| `last_name` | string | Required |
| `email` | string | Required, unique |
| `mobile_number` | string | Required |
| `gender` | string | Required |
| `date_of_birth` | date | Required |
| `program` | string | Required |
| `year_level` | string | Required |
| `address` | text | Required |
| `profile_picture` | string | Stores uploaded image path |
| `created_at` | timestamp | Laravel timestamp |
| `updated_at` | timestamp | Laravel timestamp |

### Primary Key

The `id` column serves as the primary key. It uniquely identifies each row in the `students` table.

### Unique Constraints

`student_id` and `email` use unique constraints to prevent duplicate student identifiers and email addresses.

### ER Diagram

The complete ER diagram is included in:

`documentation/student-erd.svg`

Because this project only requires one table, there are no relationships between multiple entities to draw.

---

## 8. Registration Flowchart

The registration process follows this sequence:

**User Opens Registration Page → Fill Out Form → Submit Registration → Laravel Validation → Valid Data?**

If the data is valid:

**Save to Database → Upload Profile → Success Message → Student Profile Page**

If the data is invalid:

**Display Errors → return to the registration process**

The complete flowchart is included in:

`documentation/registration-flowchart.svg`

---

## 9. Screenshots

Screenshots should be placed inside the `screenshots/` folder.

Recommended screenshot files:

| Screenshot | Suggested Filename |
|---|---|
| Registration Form | `01-registration-form.png` |
| Validation Errors | `02-validation-errors.png` |
| Successful Registration | `03-successful-registration.png` |
| Flash Success Message | `04-flash-message.png` |
| Uploaded Profile Picture | `05-uploaded-profile-picture.png` |
| Student Profile Page | `06-student-profile.png` |
| Database Records | `07-students-table.png` |
| VS Code Project Structure | `08-project-structure.png` |
| GitHub Repository | `09-github-repository.png` |
| Terminal / Migration Output | `10-migration-output.png` |
| Browser Output | `11-browser-output.png` |

> **Important:** Insert your actual screenshots into these locations. Do not use sample or unrelated screenshots.

---

## 10. Problems Encountered and Solutions

This section should describe the actual problems encountered while developing and testing the application. The assignment specifically requires at least three challenges and their solutions.

### Problem 1 — [Replace with your actual problem]

**Problem:**  
Describe what went wrong, including the error message if one appeared.

**Solution:**  
Explain the change that fixed the problem and how you confirmed that the fix worked.

### Problem 2 — [Replace with your actual problem]

**Problem:**  
Describe the second issue encountered during development.

**Solution:**  
Explain how the issue was diagnosed and resolved.

### Problem 3 — [Replace with your actual problem]

**Problem:**  
Describe the third issue encountered during development.

**Solution:**  
Explain how the issue was resolved and tested.

> I left these three entries editable rather than inventing errors you may not have actually experienced. Replace them with your real errors before submitting.

---

## 11. Reflection

Developing the Student Registration System helped me understand that processing user input involves more than simply creating a form and saving the submitted information. A registration form is one of the main points where users interact with an application, so the system needs to make sure that the information being submitted is complete, correctly formatted, and safe to store. Through this activity, I learned how Laravel connects the browser, routes, controllers, validation, models, database, and response into one request lifecycle.

One of the most important lessons I learned was the importance of validation. Required fields prevent incomplete records, while unique rules help prevent duplicate Student IDs and email addresses. Email validation also makes sure that the entered address follows the expected format. Numeric validation helps control the type of information entered for the mobile number. File validation is especially important because uploaded files can introduce additional security and storage concerns. Limiting the accepted image types and file size makes the upload process more controlled.

I also learned why server-side validation is important even when client-side validation is available. Client-side validation can provide faster feedback to users, but it should not be the only protection because requests can still be sent directly to the server. Server-side validation gives the application another layer of control before information is saved to the database. This is important for maintaining data quality and protecting the application's backend.

The file-upload portion of the activity also showed me that files should be handled differently from ordinary text fields. Laravel Storage provides a structured way to store uploaded files, while the database can keep the path needed to retrieve the image. The `storage:link` command also demonstrated how Laravel connects publicly accessible files with the storage system.

Another useful lesson was understanding the relationship between the application and the database. The registration form collects information, the controller processes it, the model represents the database record, and MySQL permanently stores the resulting data. Seeing the submitted information appear in the `students` table made the request lifecycle easier to understand.

Overall, this project gave me practical experience with concepts that are common in real enterprise applications. Registration systems are used by schools, companies, hospitals, banks, and other organizations to collect structured information from users. The activity helped me see how validation, database integration, file management, and user feedback work together rather than functioning as separate features. It also improved my understanding of Laravel and gave me a better foundation for developing larger data-driven applications in the future.

---

## 12. References

Laravel. (n.d.). *Laravel documentation*. https://laravel.com/docs

MDN Web Docs. (n.d.). *MDN Web Docs*. https://developer.mozilla.org/

MySQL. (n.d.). *MySQL documentation*. https://dev.mysql.com/doc/

PHP Documentation Group. (n.d.). *PHP manual*. https://www.php.net/docs.php

Tailwind Labs. (n.d.). *Tailwind CSS documentation*. https://tailwindcss.com/docs

---

## 13. Documentation Files

The `documentation/` folder contains the required diagrams:

- `registration-flowchart.svg`
- `student-erd.svg`
- `laravel-request-lifecycle.svg`

---

## 14. Project Requirements Checklist

Before submission, verify that the following are complete:

- [ ] Registration form completed
- [ ] Required validation rules implemented
- [ ] Validation errors displayed
- [ ] Success flash message working
- [ ] Profile picture upload working
- [ ] Uploaded image displayed
- [ ] Student information stored in MySQL
- [ ] Student profile page displays registered information
- [ ] Public GitHub repository
- [ ] At least 10 meaningful Git commits
- [ ] Complete README.md
- [ ] Registration flowchart included
- [ ] Database ER diagram included
- [ ] Laravel request lifecycle diagram included
- [ ] Screenshots folder completed
- [ ] GitHub repository screenshot included
- [ ] Terminal/migration screenshot included
- [ ] Browser output screenshot included
- [ ] LinkedIn post prepared
- [ ] Demo GIF or short screen recording prepared
- [ ] Repository link submitted through the LMS

---

## 15. LinkedIn Portfolio Post

I developed a Student Registration System using Laravel for my Week 4 Client-Server Technologies laboratory activity.

The project focuses on form processing, server-side validation, flash messages, profile-picture file uploads, and MySQL database integration. I also learned how Laravel processes a request from the browser through routes, controllers, validation, models, and the database before returning a response to the user.

This project helped me better understand how user input should be validated and handled in a real web application, especially when dealing with database records and uploaded files.

**Demo:** Attach a short GIF or screen recording of the registration process.

**GitHub Repository:** [Insert your public GitHub repository link]

#Laravel #PHP #Validation #FileUpload #MySQL #GitHub #ClientServer #SoftwareEngineering #ComputerScience
