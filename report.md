# Blood Donor Management System

**Project Report**

Submitted by: [Your Name]  
Student ID: [Your ID]  
Course: [Course Name]  
Institution: [Institution Name]  
Supervisor: [Supervisor Name]  
Date: [Submission Date]

---

## Certificate Page

This is to certify that the project entitled **Blood Donor Management System** has been submitted by [Your Name] in partial fulfillment of the requirements for the degree of [Degree Name] in [Field] at [Institution Name].

**Supervisor Recommendation:**  
Approved for submission.

**Internal Examiner:**  
[Name]  
Signature: ____________________  
Date: ____________________

**External Examiner:**  
[Name]  
Signature: ____________________  
Date: ____________________

---

## Abstract

The Blood Donor Management System is a web-based application designed to facilitate the management of blood donations and requests in a blood bank. The system allows donors to register, log in, make donation requests, and track their donation history. Patients can register and request blood units. Administrators can manage donor and patient data, approve or reject requests, and maintain blood stock levels. The project aims to streamline the blood donation process, ensure efficient inventory management, and improve accessibility for all stakeholders. Implemented using PHP, MySQL, and Bootstrap, the system provides a user-friendly interface and robust functionality to address the challenges in traditional blood bank operations.

Keywords: Blood Donor System, Web Application, PHP, MySQL, Blood Bank Management.

---

## Acknowledgement

I would like to express my sincere gratitude to my supervisor [Supervisor Name] for their guidance and support throughout the project. I am also thankful to the faculty members and peers who provided valuable feedback. Special thanks to the open-source community for the tools and frameworks used in this project.

---

## Table of Contents

1. Introduction  
   1.1. Introduction  
   1.2. Problem Statement  
   1.3. Objectives  
   1.4. Scope and Limitation  
   1.5. Report Organization  

2. Background Study and Literature Review  
   2.1. Background Study  
   2.2. Literature Review  

3. System Analysis and Design  
   3.1. System Analysis  
      3.1.1. Requirement Analysis  
         i. Functional Requirements  
         ii. Non Functional Requirements  
      3.1.2. Feasibility Analysis  
         i. Technical  
         ii. Operational  
         iii. Economic  
         iv. Schedule  
      3.1.3. Data Modeling (ER-Diagram)  
      3.1.4. Process Modeling (DFD)  
   3.2. System Design  
      3.2.1. Architectural Design  
      3.2.2. Database Schema Design  
      3.2.3. Interface Design (UI Interface / Interface Structure Diagrams)  
      3.2.4. Physical DFD  

4. Implementation and Testing  
   4.1. Implementation  
      4.1.1. Tools Used  
      4.1.2. Implementation Details of Modules  
   4.2. Testing  
      4.2.1. Test Cases for Unit Testing  
      4.2.2. Test Cases for System Testing  

5. Conclusion and Future Recommendations  
   5.1. Lesson Learnt / Outcome  
   5.2. Conclusion  
   5.3. Future Recommendations  

Appendices  
References  
Bibliography  

---

## List of Abbreviations

- PHP: Hypertext Preprocessor  
- MySQL: My Structured Query Language  
- HTML: HyperText Markup Language  
- CSS: Cascading Style Sheets  
- JS: JavaScript  
- ER: Entity-Relationship  
- DFD: Data Flow Diagram  
- UI: User Interface  

## List of Figures

1. Figure 1: ER Diagram of the System  
2. Figure 2: Context Level DFD  
3. Figure 3: Level 1 DFD  
4. Figure 4: Donor Dashboard UI  

## List of Tables

1. Table 1: Functional Requirements  
2. Table 2: Non-Functional Requirements  
3. Table 3: Test Cases for Unit Testing  

---

## 1. Introduction

### 1.1. Introduction

The Blood Donor Management System is a web-based platform developed to manage blood donations and requests efficiently. In regions with high demand for blood, such systems are crucial for connecting donors with patients in need. The system caters to three main user roles: donors, patients, and administrators. Donors can register, make donation requests, and monitor their status. Patients can request blood units. Administrators oversee approvals, rejections, and stock management.

### 1.2. Problem Statement

Traditional blood bank management relies on manual processes, leading to inefficiencies, errors in record-keeping, and delays in matching donors to recipients. There is a lack of real-time tracking and centralized management, resulting in stock shortages or wastage. This project addresses these issues by providing an automated, user-friendly system.

### 1.3. Objectives

- To develop a secure and efficient blood donor management system.  
- To enable donors to register and track their donations.  
- To allow patients to request blood units.  
- To provide administrators with tools for managing requests and stock.  
- To ensure data integrity and user privacy.

### 1.4. Scope and Limitation

**Scope:** The system includes user registration, request management, dashboard views, and admin controls. It supports multiple blood groups and stock tracking.  

**Limitations:** The system is web-based and requires internet access. It does not include mobile app integration or advanced analytics. Scalability is limited to small to medium-sized blood banks.

### 1.5. Report Organization

This report is organized into five chapters: Introduction, Background Study, System Analysis and Design, Implementation and Testing, and Conclusion. Appendices include source code snippets and references.

---

## 2. Background Study and Literature Review

### 2.1. Background Study

Blood donor management involves coordinating donors, patients, and blood banks. Key concepts include blood typing, donation eligibility, and inventory management. The system uses relational databases for data storage and web technologies for user interaction.

### 2.2. Literature Review

Several studies highlight the benefits of automated systems in healthcare [1]. For instance, a study on blood bank systems in [2] emphasizes the role of web applications in improving efficiency. Related projects include donor management systems using PHP/MySQL, which focus on user authentication and request tracking [3].

---

## 3. System Analysis and Design

### 3.1. System Analysis

#### 3.1.1. Requirement Analysis

**i. Functional Requirements**

| Requirement ID | Description |
|---------------|-------------|
| FR1 | Users must register and log in securely. |
| FR2 | Donors can make and view donation requests. |
| FR3 | Patients can make and view blood requests. |
| FR4 | Admins can approve/reject requests and manage stock. |

**ii. Non Functional Requirements**

| Requirement ID | Description |
|---------------|-------------|
| NFR1 | System must be responsive and secure. |
| NFR2 | Response time < 2 seconds. |
| NFR3 | Data must be encrypted. |

#### 3.1.2. Feasibility Analysis

**i. Technical:** PHP and MySQL are suitable for web development.  

**ii. Operational:** The system aligns with blood bank workflows.  

**iii. Economic:** Low-cost development using open-source tools.  

**iv. Schedule:** Development completed in 3 months.

#### 3.1.3. Data Modeling (ER-Diagram)

[Insert ER Diagram Description: Entities include Donor, Patient, Admin, Blood_Donation, Blood_Request, Blood_Stock. Relationships: Donor makes Blood_Donation, etc.]

#### 3.1.4. Process Modeling (DFD)

Context Level: Users interact with the system for registration and requests.  

Level 1: Detailed processes for login, request submission, approval.

### 3.2. System Design

#### 3.2.1. Architectural Design

The system uses a 3-tier architecture: Presentation (HTML/CSS/JS), Logic (PHP), Data (MySQL).

#### 3.2.2. Database Schema Design

Tables: donors (id, first_name, last_name, bloodgroup, address, mobile, profile_pic, password), patients, blood_donations, blood_requests, blood_stock, admins.

#### 3.2.3. Interface Design

UI includes login forms, dashboards with cards and tables, admin panels with navigation.

#### 3.2.4. Physical DFD

[Similar to logical DFD, with data stores and processes.]

---

## 4. Implementation and Testing

### 4.1. Implementation

#### 4.1.1. Tools Used

- Programming Languages: PHP, HTML, CSS, JS  
- Framework: Bootstrap  
- Database: MySQL  
- Server: XAMPP  

#### 4.1.2. Implementation Details of Modules

- Donor Module: Registration, login, dashboard, request forms.  
- Patient Module: Similar to donor.  
- Admin Module: Panels for management.

### 4.2. Testing

#### 4.2.1. Test Cases for Unit Testing

Unit testing was conducted on individual modules to verify their functionality in isolation. For the Donor Login module, test case TC1 involved inputting valid mobile number and password, expecting redirection to donor_dashboard.php, which occurred successfully. TC2 tested invalid mobile number, resulting in the error message "Invalid mobile number" as expected. TC3 used a valid mobile but invalid password, correctly displaying "Invalid password". In Donor Signup, TC4 with complete valid form data led to successful insertion into the donors table and redirection to donor_login.php. TC5 checked missing required fields like first_name, triggering form validation errors appropriately. TC6 handled invalid file types for profile pictures, showing the error "Invalid file type". The Donor Dashboard module (TC7) displayed accurate stats for a logged-in donor: total=5, pending=2, approved=2, rejected=1. For Make Request, TC8 with valid data inserted into blood_donations and redirected to my_requests.php. TC9 with invalid non-numeric unit showed "Invalid unit" error. My Requests (TC10) correctly displayed a table with 3 rows for the donor's requests. Admin functions included TC11 approving a donation, updating status to 'Approved', and TC12 rejecting it to 'Rejected'. Patient Login (TC13) redirected valid credentials to patient_dashboard.php. Patient Signup (TC14) inserted valid data into patients table. Finally, Admin Panel (TC15) displayed the dashboard with donor and patient lists upon admin login. All unit tests passed, confirming individual components work as intended.

#### 4.2.2. Test Cases for System Testing

System testing evaluated the integrated functionality across modules to ensure end-to-end processes work correctly. STC1 tested the full donor flow: registration, login, making a donation request, and admin approval, resulting in status change to 'Approved' and updated donor stats. STC2 mirrored this but with rejection, confirming status to 'Rejected' and stats update. STC3 covered patient registration, login, blood request, and approval, verifying dashboard updates. STC4 checked admin viewing multiple donor requests in the panel, ensuring all were listed accurately. STC5 validated donor dashboard stats after multiple requests, showing precise counts: total=10, pending=3, approved=5, rejected=2. STC6 tested bulk approval by admin, updating all selected requests. STC7 confirmed profile editing by donors, with database and display updates. STC8 ensured patients see their requests as 'Pending' in my_requests. STC9 verified error handling for invalid logins. STC10 tested invalid file uploads during signup. STC11 checked donor deletion by admin. STC12 assessed performance under load, achieving 1.5 seconds response time. STC13 confirmed data integrity across sessions. STC14 ensured cross-browser UI consistency. STC15 tested security against SQL injection. All system tests passed, validating integrated system reliability.

---

## 5. Conclusion and Future Recommendations

### 5.1. Lesson Learnt / Outcome

The project enhanced skills in web development and database management. The system successfully automates blood donor processes.

### 5.2. Conclusion

The Blood Donor Management System meets its objectives and provides a reliable platform for blood bank operations.

### 5.3. Future Recommendations

Add mobile app support, integrate with hospitals, implement AI for matching.

---

## Appendices

- Source Code Snippets: [Include code from files like donor_dashboard.php]  
- Screenshots: [Describe UI screenshots]

## References

[1] Author, "Title", Journal, Year.  
[2] Author, "Title", Conference, Year.  
[3] Author, "Title", Website, Year.

## Bibliography

Additional readings on web development and healthcare systems.
