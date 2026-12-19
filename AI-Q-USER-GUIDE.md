# AI-Q User Guide

**Version 1.0**  
**Last Updated:** December 2026

AI-Q is a web-based examination and student performance analytics application. It helps teachers create assessments, students complete exams, and administrators manage users and platform activity.

## Table of Contents

1. [Introduction](#1-introduction)
2. [System Overview](#2-system-overview)
3. [User Roles](#3-user-roles)
4. [Getting Started](#4-getting-started)
5. [Navigation](#5-navigation)
6. [Features and Functions](#6-features-and-functions)
7. [Troubleshooting](#7-troubleshooting)
8. [Conclusion](#8-conclusion)

## 1. Introduction

### 1.1 What is AI-Q?

AI-Q centralizes exam preparation, exam delivery, and performance review. Teachers can build classes and exams, students can take timed assessments and review results, and administrators can monitor the system.

### 1.2 Key Benefits

**For Teachers**

- Create and manage classes and subjects.
- Build multiple-choice, true/false, and identification questions.
- Create exams manually or use the AI question builder.
- Publish, close, or reopen exams.
- Review exam and student performance analytics.
- Export reports and generate AI-assisted insights when Gemini is configured.

**For Students**

- Join classes with a class code.
- Take published exams with a time limit and access code.
- Review submitted answers and exam results.
- View exam history and performance information.

**For Administrators**

- Manage users and account status.
- Monitor classes and exams.
- Manage subjects and department directories.
- Review system analytics and activity logs.
- Export administrative reports.

### 1.3 System Requirements

- A computer or mobile device with a modern web browser.
- A stable internet or local network connection.
- An active registered account.
- A valid exam access code for code-based student exams.

## 2. System Overview

AI-Q follows a classroom examination workflow:

1. **Setup:** The administrator maintains users and system data.
2. **Class Setup:** A teacher creates a class and may add subjects.
3. **Exam Setup:** The teacher creates an exam and adds questions.
4. **Publishing:** The teacher publishes the exam and provides the required access details.
5. **Participation:** Students join classes or enter an exam access code and complete the timed exam.
6. **Review:** The system saves the attempt and calculates the result.
7. **Analytics:** Teachers and administrators review performance and export reports.

## 3. User Roles

### 3.1 Teacher

Teachers manage classroom and assessment activities.

Responsibilities:

- Create and manage classes.
- Create, edit, publish, and close exams.
- Add or generate exam questions.
- Monitor student attempts and performance.
- Generate or review AI-assisted analysis.
- Export class and analytics reports.

### 3.2 Student

Students participate in available assessments.

Responsibilities:

- Register or log in to the system.
- Join a class using its class code.
- Complete published class exams or enter an exam access code.
- Submit answers before the time limit expires.
- Review results, history, and feedback.

### 3.3 Administrator

Administrators oversee platform users and activity.

Responsibilities:

- Manage user accounts.
- Monitor and manage classes, subjects, and exams.
- Maintain department and section information.
- Review analytics and activity logs.
- Reset user passwords and export reports.

## 4. Getting Started

### 4.1 Creating an Account

1. Open the AI-Q website in a browser.
2. Select **Register**.
3. Enter the required account information.
4. Select the appropriate role.
5. Submit the registration form.
6. Sign in using the registered email and password.

Public registration supports teacher and student accounts. Administrator accounts are managed through the system's administrator workflow.

### 4.2 Logging In

1. Open the AI-Q login page.
2. Enter your email address and password.
3. Select **Log In**.
4. The system will open the dashboard associated with your role.

### 4.3 Forgot Password

1. On the login page, select **Forgot password?**.
2. Enter the email address associated with the account.
3. Submit the password reset request.
4. Open the reset link received by email.
5. Enter and confirm a new password.
6. Return to the login page and sign in.

Password reset emails depend on the mail settings configured for the installation.

### 4.4 Profile Management

Open **Profile** from the account menu to:

- Update profile information.
- Change the account password.
- Delete the account.

Use **Delete Account** only when the account is no longer needed.

## 5. Navigation

After logging in, AI-Q displays options based on the user's role.

### Teacher Navigation

- Dashboard
- Classes
- Exams
- Questions
- Analytics
- Performance
- Profile

### Student Navigation

- Student Overview
- Classes
- Enter Exam
- Exam History
- Feedback
- Profile

### Administrator Navigation

- Dashboard
- Users
- Classes
- Subjects
- Exams
- Department Directory
- Activity Logs
- System Settings

## 6. Features and Functions

### 6.1 Classes

#### Create a Class

1. Sign in as a teacher.
2. Open **Classes**.
3. Select **Add Class** or **Create Class**.
4. Enter the class name and required details.
5. Save the class.
6. Share the generated class code with students.

#### Edit a Class

1. Open **Classes**.
2. Select the class to update.
3. Change the available class details.
4. Save the changes.

#### Join a Class as a Student

1. Sign in as a student.
2. Open **Classes**.
3. Enter the class code.
4. Submit the join request.
5. The class will appear in the student's class list if accepted or if joining is allowed.

### 6.2 Exams

#### Create an Exam

1. Sign in as a teacher.
2. Open **Exams**.
3. Select **Create Exam**.
4. Enter the exam title, subject or class, instructions, and time limit.
5. Save the exam.

#### Add Questions

1. Open the created exam.
2. Select **Questions** or **Add Question**.
3. Enter the question text and the correct answer.
4. Choose the question type:
   - Multiple choice
   - True/false
   - Identification
5. Add choices when required.
6. Save the question.

Repeat until all exam questions have been added.

#### Use the AI Question Builder

1. Open an exam.
2. Select **AI Question Builder**.
3. Enter the topic or source information requested by the builder.
4. Generate the question set.
5. Review all generated questions and answers.
6. Edit or remove invalid items.
7. Save the selected questions to the exam.

AI generation depends on a valid Gemini API configuration.

#### Publish an Exam

1. Open the exam.
2. Confirm that the instructions and questions are complete.
3. Change the status to **Published**.

Published exams become available according to the exam and class settings. The exam access code can be found in the exam details.

#### Change or Close an Exam

1. Open **Exams**.
2. Select the exam.
3. Change its status to draft, published, or closed as needed.

Do not close an exam while students are still completing it unless the closure is intentional.

### 6.3 Taking an Exam

#### Enter an Exam with an Access Code

1. Sign in as a student.
2. Open **Enter Exam** or **Exam Code**.
3. Enter the exam access code.
4. Review the exam instructions.
5. Select **Begin Exam**.

#### Complete a Timed Exam

1. Read each question carefully.
2. Select or enter the answer.
3. Move between questions using the available controls.
4. Submit the exam before the timer expires.

If the exam is connected to a class, it may also be accessible through the student's class page.

#### View Exam Results

After submission:

1. Open **Exam History** or the exam result page.
2. Review the score and answered information.
3. Open individual result details if available.
4. Return to the dashboard or class page.

### 6.4 Analytics and Reports

#### Teacher Analytics

In **Analytics**, teachers can review:

- Exam averages and completion counts.
- Topic or question performance.
- Individual student performance.
- Predictions and recommendations.
- AI-assisted exam insights when Gemini is available.

#### Student Analytics

In the Student Overview and Exam History, students can review:

- Recent exam results.
- Exam history.
- Performance summaries.
- Available recommendations and feedback.

#### Export Reports

Where an **Export** button is available:

1. Open the report page.
2. Select the export action.
3. Save or open the downloaded file.

### 6.5 AI-Assisted Features

When Gemini is configured, AI-Q may provide:

- AI-generated exam questions.
- Exam insight drafts.
- Student performance analysis drafts.
- Performance predictions and recommendations.

AI output should be reviewed before it is used. If the API key is missing, the model is unavailable, or the service is temporarily unreachable, AI-Q should continue using local or rule-based results where supported.

### 6.6 Administrator Functions

#### Manage Users

1. Open **Users**.
2. Search or review the user list.
3. Add or update account details when the page allows it.
4. Reset a password or change account state through the available controls.

#### Monitor Classes and Subjects

Use **Classes**, **Subjects**, and **Department Directory** to review or maintain academic structures.

#### Monitor Exams

Use **Exams** to review exam records and their status.

#### Review Activity Logs

Open **Activity Logs** to inspect recorded system actions. Use **Export** if the activity report needs to be downloaded.

#### System Settings

Open **System Settings** to review and update settings exposed for administrator use.

## 7. Troubleshooting

### Cannot Log In

- Confirm that the email and password are correct.
- Use **Forgot password?** to reset the password.
- Confirm that the account is active.
- Contact an administrator if the account may be disabled.

### Cannot Register or Join a Class

- Confirm that the class code was entered correctly.
- Ask the teacher to verify that the class is active.
- Refresh the page and try again.

### Exam Code Is Invalid

- Confirm that the code was copied or entered without extra spaces.
- Ask the teacher to verify the code.
- Confirm that the exam is published and not closed.

### Exam Timer or Submission Issues

- Keep the browser open and connected to the network during the exam.
- Do not refresh or close the page unless necessary.
- Submit before the time limit expires.
- Contact the teacher if the attempt must be reviewed or reset.

### AI Question or Insight Is Not Generated

- Confirm that Gemini is configured by the administrator or installation owner.
- Verify the API key and model settings.
- Check internet connectivity and the application log.
- Review the availability or quota of the API account.

### Analytics or Reports Are Missing

- Confirm that at least one exam attempt has been submitted.
- Refresh the page after a submission completes.
- Confirm that the current user has the required role.
- Export again after checking the report filters.

### Page Will Not Load or Looks Broken

- Refresh the browser.
- Confirm that the Laravel server and Vite development server are running.
- Clear browser cache or try a private window.
- For an installation issue, see `AI-Q-INSTALLATION-GUIDE.md`.

## 8. Conclusion

AI-Q provides a complete workflow for creating, delivering, submitting, and reviewing examinations. Teachers can manage academic activities, students can complete assessments and review progress, and administrators can monitor system operation.

For installation and startup instructions, see `AI-Q-INSTALLATION-GUIDE.md`.
